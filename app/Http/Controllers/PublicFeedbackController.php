<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeedbackForm;
use App\Models\Feedback;
use Illuminate\Support\Str;

class PublicFeedbackController extends Controller
{
    // 1. FORMU GÖSTERME (lab.com/form/sikayet-bildir)
    public function show($slug)
    {
        // Sadece aktif olan formu bul, yoksa 404 ver
        $form = FeedbackForm::where('slug', $slug)
                    ->where('is_active', true)
                    ->with('fields') // Soruları da çek
                    ->firstOrFail();

        return view('public.feedback.show', compact('form'));
    }

    // 2. FORMU KAYDETME
    public function store(Request $request, $slug)
    {
        $form = FeedbackForm::where('slug', $slug)->where('is_active', true)->firstOrFail();

        // A) DİNAMİK VALIDASYON (ZORUNLU ALAN KONTROLÜ)
        // Veritabanındaki kurallara göre doğrulama yapıyoruz.
        $rules = [];
        foreach ($form->fields as $field) {
            if ($field->is_required) {
                // Eğer dosya ise 'file', değilse 'string' kuralı
                $ruleType = ($field->type == 'file') ? 'file|max:10240' : 'required'; 
                $rules[$field->name] = $ruleType;
            }
        }
        
        // Ekstra güvenlik: Google Recaptcha buraya eklenebilir.
        $request->validate($rules);

        // B) DOSYA YÜKLEME İŞLEMİ
        $submittedData = $request->except(['_token']);
        
        // Eğer dosya yüklenmişse, storage'a kaydet ve yolunu data'ya ekle
        foreach ($form->fields as $field) {
            if ($field->type == 'file' && $request->hasFile($field->name)) {
                $path = $request->file($field->name)->store('feedback_attachments', 'public');
                $submittedData[$field->name] = $path; // Dosya yolunu kaydet
            }
        }

        // C) TEMEL MÜŞTERİ BİLGİLERİNİ AYIKLA (Opsiyonel)
        // Formda bu isimde alanlar varsa ana tabloya, yoksa JSON içine gider.
        $guestName = $submittedData['fullname'] ?? 'Misafir';
        $guestEmail = $submittedData['email'] ?? null;
        $guestPhone = $submittedData['phone'] ?? null;

        // D) VERİTABANINA KAYIT
        // Takip Kodu: FB-{YIL}-{Rastgele} (Örn: FB-2024-X9Y2)
        $trackingCode = 'FB-' . date('Y') . '-' . strtoupper(Str::random(6));

        $feedback = Feedback::create([
            'feedback_form_id' => $form->id,
            'tracking_code' => $trackingCode,
            'guest_name' => $guestName,
            'guest_email' => $guestEmail,
            'guest_phone' => $guestPhone,
            'data' => $submittedData, // Tüm cevaplar JSON olarak burada
            'status' => 'Pending'
        ]);

        // E) BAŞARI SAYFASINA YÖNLENDİR
        return redirect()->route('public.feedback.success', ['code' => $trackingCode]);
    }

    // 3. TEŞEKKÜR VE TAKİP EKRANI
    public function success($code)
    {
        return view('public.feedback.success', compact('code'));
    }

    

    // 4. SORGULAMA EKRANI (FORM)
    public function trackingForm()
    {
        return view('public.feedback.tracking_form');
    }

    // 5. SORGULAMA SONUCU
    public function track(Request $request)
    {
        $request->validate([
            'tracking_code' => 'required|string|min:10'
        ], [
            'tracking_code.required' => 'Lütfen takip kodunuzu giriniz.',
            'tracking_code.min' => 'Takip kodu en az 10 karakter olmalıdır.'
        ]);

        // Kodu bul
        $feedback = \App\Models\Feedback::with(['form', 'activities'])
                        ->where('tracking_code', $request->tracking_code)
                        ->first();

        if (!$feedback) {
            return back()->withErrors(['tracking_code' => 'Bu koda ait bir kayıt bulunamadı. Lütfen kodu kontrol ediniz.']);
        }

        return view('public.feedback.tracking_result', compact('feedback'));
    }
}