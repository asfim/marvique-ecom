<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        if (Auth::guard('web')->check()) {
            return redirect()->route('user.dashboard');
        }

        $previousUrl = url()->previous();
        $loginUrl = route('user.login');
        $registerUrl = route('user.register');
        $submitUrl = route('user.login.submit');

        $prevHost = parse_url($previousUrl, PHP_URL_HOST);

        if (request()->headers->has('referer')
            && $previousUrl
            && $previousUrl !== $loginUrl
            && $previousUrl !== $registerUrl
            && $previousUrl !== $submitUrl
            && ($prevHost === null || $prevHost === request()->getHost())
        ) {
            session()->put('url.intended', $previousUrl);
        }

        return view('frontend.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        // 1. Attempt Admin / Super Admin / Staff login first
        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            if (Auth::guard('web')->check()) {
                Auth::guard('web')->logout();
            }

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        // 2. Attempt Customer login
        if (Auth::guard('web')->attempt($credentials, $remember)) {
            if (Auth::guard('admin')->check()) {
                Auth::guard('admin')->logout();
            }

            $request->session()->regenerate();

            return redirect()->intended(route('user.dashboard'));
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
