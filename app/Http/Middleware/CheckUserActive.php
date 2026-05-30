<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckUserActive
{
    public function handle(Request $request, Closure $next): Response
    {
        // Kullanıcı giriş yapmış mı ve hesabı pasif mi?
        if (Auth::check() && !Auth::user()->is_active) {
            Auth::logout(); // Oturumu sonlandır

            $request->session()->invalidate(); // Session'ı geçersiz kıl
            $request->session()->regenerateToken(); // CSRF token'ı yenile

            // Hata mesajıyla login sayfasına yönlendir
            return redirect()->route('login')->withErrors([
                'email' => 'Hesabınız yönetici tarafından pasife alınmıştır. Lütfen Bilgi İşlem ile iletişime geçin.',
            ]);
        }

        return $next($request);
    }
}