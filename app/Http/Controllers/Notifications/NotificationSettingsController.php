<?php

namespace App\Http\Controllers\Notifications;

use App\Http\Controllers\Controller;
use App\Support\Tenancy\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class NotificationSettingsController extends Controller
{
    public function index(TenantContext $context): View
    {
        Gate::authorize('notifications.manage');

        $tenant = $context->get();
        abort_if($tenant === null, 404);

        $events = [];
        foreach (array_keys(config('sms.events')) as $event) {
            $events[$event] = [
                'label' => config('sms.events.'.$event.'.label'),
                ...$tenant->smsSettingFor($event),
            ];
        }

        return view('notifications.index', [
            'tenant' => $tenant,
            'events' => $events,
            'placeholders' => ['{customer_name}', '{order_number}', '{total}', '{shop_name}', '{tracking_id}', '{courier}'],
        ]);
    }

    public function update(Request $request, TenantContext $context): RedirectResponse
    {
        Gate::authorize('notifications.manage');

        $tenant = $context->get();
        abort_if($tenant === null, 404);

        $eventKeys = array_keys(config('sms.events'));

        $validated = $request->validate([
            'events' => ['required', 'array'],
            ...collect($eventKeys)->mapWithKeys(fn (string $event) => [
                "events.{$event}.enabled" => ['sometimes', 'boolean'],
                "events.{$event}.template" => ['required', 'string', 'max:500'],
            ])->all(),
        ]);

        $settings = $tenant->settings ?? [];

        foreach ($eventKeys as $event) {
            $settings['sms_notifications'][$event] = [
                'enabled' => (bool) ($validated['events'][$event]['enabled'] ?? false),
                'template' => $validated['events'][$event]['template'],
            ];
        }

        $tenant->update(['settings' => $settings]);

        return back()->with('status', 'notifications-updated');
    }
}
