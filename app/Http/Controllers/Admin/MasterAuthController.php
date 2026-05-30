<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MasterAuthController extends Controller
{
    // Şifre sorma ekranını göster
    public function show()
    {
        return view('admin.master_login');
    }

    public function verify(Request $request)
    {
        // .env dosyasındaki şifre ile eşleşiyor mu?
        if ($request->password === env('MASTER_PAGE_PASSWORD')) {
            // Eşleştiyse kilit açıldı bilgisini session'a yaz
            session(['master_unlocked' => true]);
            
            // DÜZELTİLEN KISIM: Gideceği yer yoksa doğrudan yedekleme (backups) sayfasına gönder
            return redirect(session('url.intended', route('admin.backups.index')));
        }

        // Şifre yanlışsa
        return back()->with('error', 'Hatalı şifre! Bu alana giriş yetkiniz yok.');
    }
}