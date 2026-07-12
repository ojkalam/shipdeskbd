<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Billing\StartTrial;
use App\Actions\Tenancy\CreateTenant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request: creates the tenant and its owner.
     */
    public function store(
        RegisterRequest $request,
        CreateTenant $createTenant,
        StartTrial $startTrial,
    ): RedirectResponse {
        $user = $createTenant->handle($request->string('business_name')->value(), [
            'name' => $request->string('name')->value(),
            'email' => $request->string('email')->value(),
            'password' => $request->string('password')->value(),
        ]);

        $startTrial->handle($user->tenant()->firstOrFail());

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
