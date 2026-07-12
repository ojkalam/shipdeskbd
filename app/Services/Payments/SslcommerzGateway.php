<?php

namespace App\Services\Payments;

use App\Models\Payment;
use App\Models\SubscriptionInvoice;
use App\Services\Payments\Contracts\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SslcommerzGateway implements PaymentGateway
{
    /**
     * @param  array{store_id: ?string, store_password: ?string, sandbox: bool}  $config
     */
    public function __construct(protected array $config) {}

    public function name(): string
    {
        return 'sslcommerz';
    }

    protected function baseUrl(): string
    {
        return $this->config['sandbox']
            ? 'https://sandbox.sslcommerz.com'
            : 'https://securepay.sslcommerz.com';
    }

    public function initiate(SubscriptionInvoice $invoice, Payment $payment): string
    {
        $user = $invoice->tenant()->first()?->users()->oldest('id')->first();

        $response = Http::asForm()->post($this->baseUrl().'/gwprocess/v4/api.php', [
            'store_id' => $this->config['store_id'],
            'store_passwd' => $this->config['store_password'],
            'total_amount' => $invoice->amountInBdt(),
            'currency' => $invoice->currency,
            'tran_id' => $invoice->invoice_number,
            'success_url' => route('billing.callbacks.sslcommerz', ['outcome' => 'success']),
            'fail_url' => route('billing.callbacks.sslcommerz', ['outcome' => 'fail']),
            'cancel_url' => route('billing.callbacks.sslcommerz', ['outcome' => 'cancel']),
            'ipn_url' => route('billing.callbacks.sslcommerz-ipn'),
            'shipping_method' => 'NO',
            'product_name' => 'ShipDesk BD subscription: '.$invoice->plan()->first()?->name,
            'product_category' => 'SaaS Subscription',
            'product_profile' => 'non-physical-goods',
            'cus_name' => $user->name ?? 'ShipDesk Customer',
            'cus_email' => $user->email ?? 'customer@shipdeskbd.test',
            'cus_add1' => 'N/A',
            'cus_city' => 'Dhaka',
            'cus_country' => 'Bangladesh',
            'cus_phone' => '01700000000',
        ])->throw()->json();

        if (($response['status'] ?? null) !== 'SUCCESS' || empty($response['GatewayPageURL'])) {
            throw new PaymentGatewayException(
                'SSLCommerz session initiation failed: '.($response['failedreason'] ?? 'unknown reason')
            );
        }

        $payment->update(['gateway_payment_id' => $response['sessionkey'] ?? null]);

        return $response['GatewayPageURL'];
    }

    public function verify(Request $callback): PaymentResult
    {
        $valId = $callback->input('val_id');
        $tranId = $callback->input('tran_id');

        if (! is_string($valId) || $valId === '') {
            return PaymentResult::failed(
                'Missing val_id in SSLCommerz callback.',
                $callback->all(),
                is_string($tranId) ? $tranId : null,
            );
        }

        $data = Http::get($this->baseUrl().'/validator/api/validationserverAPI.php', [
            'val_id' => $valId,
            'store_id' => $this->config['store_id'],
            'store_passwd' => $this->config['store_password'],
            'format' => 'json',
            'v' => '1',
        ])->throw()->json();

        $successful = in_array($data['status'] ?? null, ['VALID', 'VALIDATED'], true);

        return new PaymentResult(
            successful: $successful,
            invoiceNumber: $data['tran_id'] ?? (is_string($tranId) ? $tranId : null),
            gatewayTrxId: $data['bank_tran_id'] ?? null,
            amountPaisa: (int) round(((float) ($data['amount'] ?? 0)) * 100),
            currency: $data['currency'] ?? null,
            message: $successful ? null : 'SSLCommerz validation returned '.($data['status'] ?? 'no status'),
            raw: is_array($data) ? $data : [],
        );
    }

    public function refund(Payment $payment, int $amountPaisa): RefundResult
    {
        $data = Http::get($this->baseUrl().'/validator/api/merchantTransIDvalidationAPI.php', [
            'bank_tran_id' => $payment->trx_id,
            'refund_amount' => number_format($amountPaisa / 100, 2, '.', ''),
            'refund_remarks' => 'ShipDesk BD subscription refund',
            'store_id' => $this->config['store_id'],
            'store_passwd' => $this->config['store_password'],
            'format' => 'json',
        ])->throw()->json();

        $successful = ($data['APIConnect'] ?? null) === 'DONE'
            && ($data['status'] ?? null) === 'success';

        return new RefundResult(
            successful: $successful,
            refundRef: $data['refund_ref_id'] ?? null,
            message: $successful ? null : 'SSLCommerz refund failed',
            raw: is_array($data) ? $data : [],
        );
    }
}
