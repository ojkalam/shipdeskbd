<?php

namespace App\Http\Controllers\Couriers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Couriers\StoreCourierAccountRequest;
use App\Jobs\SyncCourierAreas;
use App\Models\CourierAccount;
use App\Models\CourierArea;
use App\Services\Couriers\CourierManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourierAccountController extends Controller
{
    public function index(CourierManager $couriers): View
    {
        Gate::authorize('viewAny', CourierAccount::class);

        return view('couriers.index', [
            'accounts' => CourierAccount::query()->withCount('shipments')->orderBy('courier')->get(),
            'couriers' => $couriers->available(),
            'credentialFields' => $couriers->credentialFields(),
            'areaCounts' => CourierArea::query()
                ->selectRaw('courier, count(*) as total')
                ->groupBy('courier')
                ->pluck('total', 'courier'),
        ]);
    }

    public function store(StoreCourierAccountRequest $request): RedirectResponse
    {
        $credentials = array_filter(
            (array) $request->input('credentials', []),
            fn ($value) => $value !== null && $value !== '',
        );

        if ($request->boolean('sandbox')) {
            $credentials['sandbox'] = true;
        }

        CourierAccount::create([
            'courier' => $request->string('courier')->value(),
            'label' => $request->string('label')->value(),
            'credentials' => $credentials,
        ]);

        return back()->with('status', 'courier-account-created');
    }

    public function toggle(CourierAccount $account): RedirectResponse
    {
        Gate::authorize('update', $account);

        $account->update(['is_active' => ! $account->is_active]);

        return back()->with('status', 'courier-account-updated');
    }

    public function syncAreas(CourierAccount $account): RedirectResponse
    {
        Gate::authorize('syncAreas', $account);

        SyncCourierAreas::dispatch($account->id);

        return back()->with('status', 'area-sync-queued');
    }
}
