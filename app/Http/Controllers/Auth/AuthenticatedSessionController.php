<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();
        $targetRoute = $user ? $user->dashboardRoute() : 'home';
        $intendedUrl = $request->session()->pull('url.intended');

        if (is_string($intendedUrl) && $user && $this->isIntendedAllowedForRole($request, $intendedUrl, $user->role->value)) {
            return redirect()->to($intendedUrl);
        }

        return redirect()->route($targetRoute);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * Pastikan URL tujuan setelah login tidak mengarah ke host luar atau rute khusus peran lain.
     */
    private function isIntendedAllowedForRole(Request $request, string $intendedUrl, string $userRole): bool
    {
        $intendedHost = parse_url($intendedUrl, PHP_URL_HOST);

        if (is_string($intendedHost) && $intendedHost !== '' && $intendedHost !== $request->getHost()) {
            return false;
        }

        $path = ltrim((string) parse_url($intendedUrl, PHP_URL_PATH), '/');
        $firstSegment = explode('/', $path)[0] ?? '';

        foreach (UserRole::cases() as $role) {
            if ($firstSegment === $role->value && $role->value !== $userRole) {
                return false;
            }
        }

        return true;
    }
}
