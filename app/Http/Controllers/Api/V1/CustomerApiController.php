<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Customers\FindOrCreateCustomer;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BulkCustomersRequest;
use App\Models\Customer;
use App\Support\Tenancy\TenantContext;
use Illuminate\Http\JsonResponse;

class CustomerApiController extends Controller
{
    /**
     * Bulk upsert customers by phone (POST /api/v1/customers/bulk).
     */
    public function bulk(
        BulkCustomersRequest $request,
        FindOrCreateCustomer $findOrCreate,
        TenantContext $context,
    ): JsonResponse {
        $created = 0;
        $attached = 0;

        foreach ($request->validated('customers') as $row) {
            $existed = Customer::query()->where('phone', $row['phone'])->exists();

            $findOrCreate->handle((int) $context->id(), $row['phone'], $row);

            $existed ? $attached++ : $created++;
        }

        return response()->json(['created' => $created, 'updated' => $attached]);
    }
}
