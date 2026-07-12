<?php

namespace App\Services\Payments;

use App\Models\Payment;
use App\Models\SubscriptionInvoice;
use App\Services\Payments\Contracts\PaymentGateway;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class BkashGateway implements PaymentGateway
{
    /**
     * @param  array{app_key: ?string, app_secret: ?string, username: ?string, password: ?string, sandbox: bool}  $config
     */
    public function __construct(protected array $config) {}

    public function name(): string
    {
        return 'bkash';
    }

    protected function baseUrl(): string
    {
        return $this->config['sandbox']
            ? 'https://tokenized.sandbox.bka.sh/v1.2.0-beta'
            : 'https://tokenized.pay.bka.sh/v1.2.0-beta';
    }

    /**
     * Grant (and cache) an id token for the tokenized checkout API.
     */
    protected function token(): string
    {
        return Cache::remember('bkash.id_token', now()->addMinutes(50), function (): string {
            $data = Http::withHeaders([
                'username' => $this->config['username'],
                'password' => $this->config['password'],
            ])->post($this->baseUrl().'/tokenized/checkout/token/grant', [
                'app_key' => $this->config['app_key'],
                'app_secret' => $this->config['app_secret'],
            ])->throw()->json();

            if (empty($data['id_token'])) {
                throw new PaymentGatewayException(
                    'bKash token grant failed: '.($data['statusMessage'] ?? 'no id_token in response')
                );
            }

            return $data['id_token'];
        });
    }

    protected function client(): PendingRequest
    {
        return Http::withHeaders([
            'Authorization' => $this->token(),
            'X-APP-Key' => (string) $this->config['app_key'],
        ]);
    }

    public function initiate(SubscriptionInvoice $invoice, Payment $payment): string
    {
        $data = $this->client()->post($this->baseUrl().'/tokenized/checkout/create', [
            'mode' => '0011',
            'payerReference' => $invoice->invoice_number,
            'callbackURL' => route('billing.callbacks.bkash'),
            'amount' => $invoice->amountInBdt(),
            'currency' => $invoice->currency,
            'intent' => 'sale',
            'merchantInvoiceNumber' => $invoice->invoice_number,
        ])->throw()->json();

        if (($data['statusCode'] ?? null) !== '0000' || empty($data['bkashURL'])) {
            throw new PaymentGatewayException(
                'bKash payment creation failed: '.($data['statusMessage'] ?? 'unknown reason')
            );
        }

        $payment->update(['gateway_payment_id' => $data['paymentID'] ?? null]);

        return $data['bkashURL'];
    }

    public function verify(Request $callback): PaymentResult
    {
        $paymentId = $callback->input('paymentID');
        $status = $callback->input('status');

        if (! is_string($paymentId) || $paymentId === '') {
            return PaymentResult::failed('Missing paymentID in bKash callback.', $callback->all());
        }

        if ($status !== 'success') {
            return new PaymentResult(
                successful: false,
                gatewayPaymentId: $paymentId,
                message: 'bKash checkout was not completed (status: '.(is_string($status) ? $status : 'unknown').').',
                raw: $callback->all(),
            );
        }

        $data = $this->client()
            ->post($this->baseUrl().'/tokenized/checkout/execute', ['paymentID' => $paymentId])
            ->json();

        // Execute can time out or return an in-flight error; fall back to the query API.
        if (($data['statusCode'] ?? null) !== '0000') {
            $data = $this->client()
                ->post($this->baseUrl().'/tokenized/checkout/payment/status', ['paymentID' => $paymentId])
                ->throw()
                ->json();
        }

        $successful = ($data['statusCode'] ?? null) === '0000'
            && ($data['transactionStatus'] ?? null) === 'Completed';

        return new PaymentResult(
            successful: $successful,
            invoiceNumber: $data['merchantInvoiceNumber'] ?? null,
            gatewayTrxId: $data['trxID'] ?? null,
            gatewayPaymentId: $paymentId,
            amountPaisa: (int) round(((float) ($data['amount'] ?? 0)) * 100),
            currency: $data['currency'] ?? null,
            message: $successful ? null : 'bKash payment not completed: '.($data['statusMessage'] ?? 'unknown'),
            raw: is_array($data) ? $data : [],
        );
    }

    public function refund(Payment $payment, int $amountPaisa): RefundResult
    {
        $data = $this->client()->post($this->baseUrl().'/tokenized/checkout/payment/refund', [
            'paymentID' => $payment->gateway_payment_id,
            'trxID' => $payment->trx_id,
            'amount' => number_format($amountPaisa / 100, 2, '.', ''),
            'reason' => 'Subscription refund',
            'sku' => 'subscription',
        ])->throw()->json();

        $successful = ($data['statusCode'] ?? null) === '0000'
            && in_array($data['transactionStatus'] ?? null, ['Completed', 'Refunded'], true);

        return new RefundResult(
            successful: $successful,
            refundRef: $data['refundTrxID'] ?? null,
            message: $successful ? null : 'bKash refund failed: '.($data['statusMessage'] ?? 'unknown'),
            raw: is_array($data) ? $data : [],
        );
    }
}
