<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        if (auth()->user()->is_locked) {
            // Đăng xuất ngay lập tức và thông báo lỗi
            Auth::guard('web')->logout();

            // Hủy bỏ session
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Quay lại trang login với thông báo
            return redirect()->route('login')->withErrors([
                'email' => 'Tài khoản của bạn đã bị khóa.',
            ]);
        }

        $request->session()->regenerate();

        if ($request->filled('redirect')) {
            return redirect()->to($request->input('redirect'));
        }

        if(trim(auth()->user()->role) === 'admin'){
            return redirect()->route('admin');
        }

        return redirect()->route('index');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('trangchu');
    }
}
