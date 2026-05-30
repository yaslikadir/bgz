<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalysisMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MethodManagementController extends Controller
{
    public function index()
    {
        $methods = AnalysisMethod::orderBy('code')->orderBy('version', 'desc')->get();
        return view('admin.methods.index', compact('methods'));
    }

    public function create()
    {
        return view('admin.methods.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:255',
        ]);

        AnalysisMethod::create([
            'code' => strtoupper($request->code),
            'name' => $request->name,
            'technique' => $request->technique,
            'description' => $request->description,
            'procedure' => $request->procedure,
            'equipment_needs' => $request->equipment_needs,
            'chemical_needs' => $request->chemical_needs,
            'document_date' => $request->document_date,
            'last_revision_date' => $request->last_revision_date,
            'experiment_area' => $request->experiment_area,
            'tracking_method' => $request->tracking_method,
            'control_date' => $request->control_date,
            'controlled_by' => $request->controlled_by,
            'status' => 'Draft',
            'version' => 1,
            'created_by' => Auth::id()
        ]);

        return redirect()->route('admin.methods.index')->with('success', 'Metot taslağı oluşturuldu.');
    }

    public function show($id)
    {
        $method = AnalysisMethod::with(['creator', 'approver'])->findOrFail($id);
        
        // Bu metodun diğer versiyonlarını da bulalım (Geçmiş takibi için)
        $history = AnalysisMethod::where('code', $method->code)
                                 ->where('id', '!=', $method->id)
                                 ->orderBy('version', 'desc')
                                 ->get();

        return view('admin.methods.show', compact('method', 'history'));
    }

    public function edit($id)
    {
        $method = AnalysisMethod::findOrFail($id);

        if ($method->status == 'Published' || $method->status == 'Archived') {
            return back()->with('error', 'Yayınlanmış veya arşivlenmiş metotlar düzenlenemez. Lütfen "Yeni Revizyon" oluşturun.');
        }

        return view('admin.methods.edit', compact('method'));
    }

    public function update(Request $request, $id)
    {
        $method = AnalysisMethod::findOrFail($id);
        
        if ($method->status != 'Draft' && $method->status != 'Pending') {
            return back()->with('error', 'Sadece taslaklar güncellenebilir.');
        }

        $method->update([
            'name' => $request->name,
            'technique' => $request->technique,
            'description' => $request->description,
            'procedure' => $request->procedure,
            'equipment_needs' => $request->equipment_needs,
            'chemical_needs' => $request->chemical_needs,
            'document_date' => $request->document_date,
            'last_revision_date' => $request->last_revision_date,
            'experiment_area' => $request->experiment_area,
            'tracking_method' => $request->tracking_method,
            'control_date' => $request->control_date,
            'controlled_by' => $request->controlled_by,
        ]);

        if ($request->has('submit_for_approval')) {
            $method->update(['status' => 'Pending']);
            return redirect()->route('admin.methods.index')->with('success', 'Metot güncellendi ve onaya gönderildi.');
        }

        return back()->with('success', 'Taslak güncellendi.');
    }

    /**
     * REVİZYON OLUŞTURMA (CRITICAL PROCESS)
     */
    public function revise($id)
    {
        $oldMethod = AnalysisMethod::findOrFail($id);

        // Yeni Sürüm Oluştur
        $newMethod = $oldMethod->replicate(); // Verileri kopyala
        $newMethod->version = $oldMethod->version + 1; // Sürümü artır
        $newMethod->status = 'Draft'; // Durumu başa sar
        $newMethod->created_by = Auth::id();
        $newMethod->approved_by = null;
        $newMethod->approved_at = null;
        $newMethod->save();

        return redirect()->route('admin.methods.edit', $newMethod->id)
                         ->with('success', 'Yeni revizyon (v' . $newMethod->version . ') oluşturuldu. Düzenlemeye başlayabilirsiniz.');
    }

    /**
     * ONAYLAMA (Admin Only)
     */
    public function approve($id)
    {
        // 1. Spatie Role Kontrolü (Daha güvenli)
        if (!Auth::user()->hasRole('admin')) { 
            return back()->with('error', 'Bu işlem için yetkiniz bulunmamaktadır.');
        }

        try {
            DB::beginTransaction();
            
            $method = AnalysisMethod::findOrFail($id);

            // Sadece 'Pending' olanlar onaylanabilir
            if ($method->status !== 'Pending') {
                return back()->with('error', 'Sadece onaya sunulmuş (Pending) metotlar onaylanabilir.');
            }

            // 1. Aynı koda sahip diğer tüm "Published" metotları "Archived" yap.
            AnalysisMethod::where('code', $method->code)
                          ->where('status', 'Published')
                          ->update(['status' => 'Archived']);

            // 2. Bu metodu yayınla
            $method->update([
                'status' => 'Published',
                'approved_by' => Auth::id(),
                'approved_at' => now()
            ]);

            DB::commit();
            return back()->with('success', 'Metot protokolü onaylandı ve yayına alındı. Eski sürüm arşivlendi.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Hata: ' . $e->getMessage());
        }
    }

    public function report()
{
    $methods = AnalysisMethod::orderBy('code')->get();
    return view('admin.methods.reportmetot', compact('methods'));
}
}