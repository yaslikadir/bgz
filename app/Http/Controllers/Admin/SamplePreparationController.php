<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sample;
use App\Models\Offer;
use App\Models\SamplePreparation;
use App\Models\Device;
use App\Models\User;
use App\Models\SampleTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SamplePreparationController extends Controller
{
    public function index()
    {
        $activeOffers = Offer::with('customer')
            ->whereHas('samples', function($q) {
                $q->where('status', 'Kabul Edildi')
                  ->where(function($subQ) {
                      $subQ->whereNull('global_status')->orWhere('global_status', '!=', 'İmha Edildi');
                  });
            })->orderBy('created_at', 'desc')->get();

        $pendingPreps = SamplePreparation::with(['sample.offer.customer', 'technician'])
            ->whereIn('status', ['Bekliyor', 'İşlemde'])->latest()->get();

        $completedPreps = SamplePreparation::with(['sample', 'technician'])
            ->where('status', 'Tamamlandı')->latest('completed_at')->take(50)->get();

        // YENİ: Dijital Ayak İzi İçin Laboratuvar Teslim Logları
        $labReceivedSamples = Sample::with(['offer.customer', 'acceptor', 'labAcceptor'])
            ->whereNotNull('lab_accepted_at')
            ->orderBy('lab_accepted_at', 'desc')
            ->take(300)
            ->get()
            ->groupBy('offer_id');

        $devices = Device::where('is_active', true)->get();
        $users = User::where('is_active', true)->get(); 

        return view('admin.sample_preparations.index', compact('activeOffers', 'pendingPreps', 'completedPreps', 'devices', 'users', 'labReceivedSamples'));
    }

    /** YENİ: Teslim Alınmayı Bekleyen Numuneleri Getir */
    public function getPendingReceiptSamples(Request $request)
    {
        $offerId = $request->offer_id;
        if (!$offerId) return response()->json(['status' => 'error', 'message' => 'Geçersiz Teklif']);

        $samples = Sample::with(['offer.customer', 'acceptor', 'storageLocation'])
                         ->where('offer_id', $offerId)
                         ->where('status', 'Kabul Edildi')
                         ->whereNull('lab_accepted_at') // HENÜZ LABORATUVARA TESLİM ALINMAMIŞLAR
                         ->get();

        if ($samples->isEmpty()) return response()->json(['status' => 'empty', 'message' => 'Bu teklife ait laboratuvara teslim alınacak yeni numune yok.']);
        return response()->json(['status' => 'success', 'data' => $samples]);
    }

    /** YENİ: Numuneleri Laboratuvara Teslim Al ve Logla */
    public function receiveSamples(Request $request)
    {
        $request->validate(['sample_ids' => 'required|array|min:1']);

        try {
            DB::beginTransaction();
            $userId = Auth::id();
            $count = 0;

            foreach($request->sample_ids as $id) {
                $sample = Sample::find($id);
                if (!$sample || $sample->lab_accepted_at != null) continue;

                // Teslim alma bilgilerini kaydet
                $sample->update([
                    'lab_accepted_by' => $userId,
                    'lab_accepted_at' => now(),
                    'lab_acceptance_note' => $request->note,
                    'global_status' => 'Laboratuvara Alındı'
                ]);

                // Dijital Ayak İzi
                SampleTransaction::create([
                    'sample_id' => $sample->id,
                    'user_id' => $userId,
                    'action_type' => 'LAB_HANDOVER',
                    'from_location' => $sample->storageLocation->name ?? 'Numune Kabul',
                    'to_location' => 'Laboratuvar İşlem Alanı',
                    'description' => "Numune analizci tarafından teslim alındı. Not: " . ($request->note ?? '-')
                ]);
                $count++;
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => $count . ' adet numune laboratuvara teslim alındı.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Hata: ' . $e->getMessage()], 500);
        }
    }

    /** MEVCUT: Ön İşlem Atanacakları Getir (SADECE TESLİM ALINMIŞLARI GETİRİR ARTIK) */
    public function getAcceptedSamples(Request $request)
    {
        $offerId = $request->offer_id;
        if (!$offerId) return response()->json(['status' => 'error', 'message' => 'Geçersiz Teklif']);

        $samples = Sample::with(['offer.customer'])
                         ->where('offer_id', $offerId)
                         ->where('status', 'Kabul Edildi')
                         ->whereNotNull('lab_accepted_at') // YALNIZCA LABORATUVARIN TESLİM ALDIKLARI
                         ->where(function($q) {
                             $q->where('global_status', 'Laboratuvara Alındı')
                               ->orWhereNull('global_status');
                         })->get();

        if ($samples->isEmpty()) return response()->json(['status' => 'empty', 'message' => 'Önce numuneleri teslim almalısınız. İşlem atanacak numune bulunamadı.']);
        return response()->json(['status' => 'success', 'data' => $samples]);
    }

    public function storeMultiple(Request $request)
    {
        $request->validate(['sample_ids' => 'required|array|min:1', 'process_name' => 'required|string']);
        try {
            DB::beginTransaction();
            $createdCount = 0;
            foreach($request->sample_ids as $sampleId) {
                $sample = Sample::find($sampleId);
                if (!$sample || $sample->global_status == 'İmha Edildi') continue;

                SamplePreparation::create([
                    'sample_id' => $sample->id,
                    'process_name' => $request->process_name,
                    'technician_id' => $request->technician_id,
                    'status' => 'Bekliyor'
                ]);
                $sample->update(['global_status' => 'Ön İşlem Bekliyor']);
                $createdCount++;
            }
            DB::commit();
            return response()->json(['status' => 'success', 'message' => $createdCount . ' adet numuneye ön işlem atandı.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Hata: ' . $e->getMessage()], 500);
        }
    }

    public function start($id)
    {
        $prep = SamplePreparation::findOrFail($id);
        $prep->update(['status' => 'İşlemde', 'started_at' => now(), 'technician_id' => Auth::id()]);
        $prep->sample->update(['global_status' => 'Ön İşlemde']);
        return back()->with('success', 'İşlem başlatıldı.');
    }

    public function complete(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $prep = SamplePreparation::findOrFail($id);
            $prep->update([
                'status' => 'Tamamlandı', 'completed_at' => now(),
                'method_used' => $request->method_used, 'consumables_used' => $request->consumables_used,
                'observations' => $request->observations, 'device_id' => $request->device_id
            ]);
            $prep->sample->update(['global_status' => 'Analize Hazır']);

            SampleTransaction::create([
                'sample_id' => $prep->sample_id, 'user_id' => Auth::id(),
                'action_type' => 'PREP_COMPLETE', 'from_location' => 'Ön Hazırlık',
                'to_location' => 'Analiz Sırası',
                'description' => "{$prep->process_name} işlemi tamamlandı. Numune analize hazır."
            ]);
            DB::commit();
            return back()->with('success', 'Ön işlem tamamlandı, numune analize hazır.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Hata: ' . $e->getMessage());
        }
    }
}