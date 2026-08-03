<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Update last login
            $user->update(['last_login_at' => now()]);

            return $this->redirectByRole($user);
        }

        throw ValidationException::withMessages([
            'email' => 'These credentials do not match our records.',
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function redirectAfterLogin($user): RedirectResponse
    {
        return $this->redirectByRole($user);
    }

    private function redirectByRole($user): RedirectResponse
    {
        return match($user->user_type) {
            'super_admin'    => redirect()->route('admin.dashboard'),
            'business_owner' => $this->redirectBusinessOwner($user),
            'business_staff' => redirect()->route('staff.dashboard'),
            'customer'       => redirect()->route('customer.dashboard'),
            default          => redirect()->route('login'),
        };
    }

    private function redirectBusinessOwner($user): RedirectResponse
    {
        $business = $user->ownedBusiness()->first();

        if (! $business || ! $business->onboarding_completed) {
            return redirect()->route('onboarding.step', $business?->onboarding_step ?? 1);
        }

        return redirect()->route('business.dashboard');
    }
}
