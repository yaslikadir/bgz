<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sample;
use App\Models\Offer;
use App\Models\CustomerRequest;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RecycleBinController extends Controller
{
    public function index()
    {
        $deletedSamples = Sample::onlyTrashed()->with(['offer.customer'])->orderBy('deleted_at', 'desc')->get();
        $deletedOffers = Offer::onlyTrashed()->with(['customer'])->orderBy('deleted_at', 'desc')->get();
        
        // Yeni Eklenenler:
        $deletedRequests = CustomerRequest::onlyTrashed()->with(['customer'])->orderBy('deleted_at', 'desc')->get();
        // Müşteri modelinde Global Scope olduğu için withoutGlobalScopes() kullanmak faydalıdır.
        $deletedCustomers = Customer::withoutGlobalScopes()->onlyTrashed()->orderBy('deleted_at', 'desc')->get();

        return view('admin.recycle_bin.index', compact('deletedSamples', 'deletedOffers', 'deletedRequests', 'deletedCustomers'));
    }

    // --- NUMUNELER ---
    public function restoreSample($id) { return $this->restoreRecord(Sample::class, $id, 'Numune'); }
    public function forceDeleteSample($id) { return $this->forceDeleteRecord(Sample::class, $id, 'Numune'); }

    // --- TEKLİFLER ---
    public function restoreOffer($id) { return $this->restoreRecord(Offer::class, $id, 'Teklif'); }
    public function forceDeleteOffer($id) { return $this->forceDeleteRecord(Offer::class, $id, 'Teklif'); }

    // --- TALEPLER ---
    public function restoreRequest($id) { return $this->restoreRecord(CustomerRequest::class, $id, 'Talep'); }
    public function forceDeleteRequest($id) { return $this->forceDeleteRecord(CustomerRequest::class, $id, 'Talep'); }

    // --- MÜŞTERİLER ---
    public function restoreCustomer($id) { 
        // Müşteride global scope (yetki filtresi) olduğu için withoutGlobalScopes ile bulmalıyız
        try {
            $record = Customer::withoutGlobalScopes()->onlyTrashed()->findOrFail($id);
            $record->restore();
            return response()->json(['status' => 'success', 'message' => "Müşteri başarıyla geri yüklendi."]);
        } catch (\Exception $e) {
            Log::error("Müşteri geri yükleme hatası: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Sistem hatası oluştu.'], 500);
        }
    }
    
    public function forceDeleteCustomer($id) { 
        try {
            $record = Customer::withoutGlobalScopes()->onlyTrashed()->findOrFail($id);
            $record->forceDelete();
            return response()->json(['status' => 'success', 'message' => "Müşteri kalıcı olarak silindi."]);
        } catch (\Exception $e) {
            Log::error("Müşteri kalıcı silme hatası: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Sistem hatası oluştu.'], 500);
        }
    }

    // --- YARDIMCI FONKSİYONLAR (Kod tekrarını önlemek için) ---
    private function restoreRecord($modelClass, $id, $modelName)
    {
        try {
            $record = $modelClass::onlyTrashed()->findOrFail($id);
            $record->restore();
            return response()->json(['status' => 'success', 'message' => "{$modelName} başarıyla geri yüklendi."]);
        } catch (\Exception $e) {
            Log::error("{$modelName} geri yükleme hatası: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Sistem hatası oluştu.'], 500);
        }
    }

    private function forceDeleteRecord($modelClass, $id, $modelName)
    {
        try {
            $record = $modelClass::onlyTrashed()->findOrFail($id);
            $record->forceDelete();
            return response()->json(['status' => 'success', 'message' => "{$modelName} veritabanından kalıcı olarak silindi."]);
        } catch (\Exception $e) {
            Log::error("{$modelName} kalıcı silme hatası: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Sistem hatası oluştu.'], 500);
        }
    }
}