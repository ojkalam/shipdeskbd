<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ApiKeyController extends Controller
{
    public function index(): View
    {
        Gate::authorize('api.manage');

        return view('api-keys.index', [
            'keys' => ApiKey::query()->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('api.manage');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        $generated = ApiKey::generate();

        ApiKey::create([
            'name' => $validated['name'],
            'key_prefix' => $generated['key_prefix'],
            'key_hash' => $generated['key_hash'],
            'created_by' => $request->user()->id,
        ]);

        // Shown exactly once.
        return back()->with('new_api_key', $generated['plain']);
    }

    public function revoke(ApiKey $apiKey): RedirectResponse
    {
        Gate::authorize('api.manage');

        $apiKey->update(['is_active' => false]);

        return back()->with('status', 'api-key-revoked');
    }
}
