@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 mt-4">
    <h4 class="mb-3 text-primary fw-bold"><i class="fas fa-dolly me-2"></i>Mal Kabul & Kalite Kontrol Girişi</h4>
    
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body bg-light">
            <div class="row">
                <div class="col-md-4"><strong>Sipariş No:</strong> {{ $order->order_no }}</div>
                <div class="col-md-4"><strong>Tedarikçi:</strong> {{ $order->supplier->company_name }}</div>
                <div class="col-md-4"><strong>Talep Eden:</strong> {{ $order->request->requester->name }}</div>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.purchase.orders.store-delivery', $order->id) }}" method="POST">
        @csrf
        
        {{-- İRSALİYE BİLGİLERİ --}}
        <div class="card mb-4 shadow-sm">
            <div class="card-header fw-bold">1. İrsaliye Bilgileri</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="small fw-bold">İrsaliye No <span class="text-danger">*</span></label>
                        <input type="text" name="delivery_note_no" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="small fw-bold">Teslim Tarihi <span class="text-danger">*</span></label>
                        <input type="date" name="delivery_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="small fw-bold">Notlar</label>
                        <input type="text" name="notes" class="form-control" placeholder="Örn: Kolilerde ezik var...">
                    </div>
                </div>
            </div>
        </div>

        {{-- KALİTE KONTROL TABLOSU --}}
        <div class="card mb-4 shadow-sm">
            <div class="card-header fw-bold bg-primary text-white">2. Ürün Kontrolü ve Sayımı</div>
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="bg-light text-center small">
                        <tr>
                            <th style="width: 30%">Malzeme</th>
                            <th style="width: 10%">Sipariş Edilen</th>
                            <th style="width: 10%">Daha Önce Gelen</th>
                            <th style="width: 10%">KALAN</th>
                            <th style="width: 12%" class="bg-primary-soft">GELEN MİKTAR</th>
                            <th style="width: 12%" class="bg-danger-soft">RED / İADE</th>
                            <th>Red Nedeni</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->offer->items as $item)
                        @if($item->remaining_qty > 0) {{-- Sadece gelmesi gereken malı göster --}}
                        <tr>
                            <td>
                                <strong>{{ $item->requestItem->material->name }}</strong>
                                <div class="small text-muted">{{ $item->description }}</div>
                            </td>
                            <td class="text-center">{{ $item->quantity + 0 }}</td>
                            <td class="text-center text-muted">{{ $item->received_so_far + 0 }}</td>
                            <td class="text-center fw-bold">{{ $item->remaining_qty + 0 }}</td>
                            
                            {{-- GİRİŞ ALANLARI --}}
                            <td class="bg-primary-soft p-1">
                                <input type="number" step="0.01" 
                                       name="items[{{ $item->id }}][received_qty]" 
                                       class="form-control text-center fw-bold border-primary" 
                                       placeholder="0" max="{{ $item->remaining_qty }}">
                            </td>
                            <td class="bg-danger-soft p-1">
                                <input type="number" step="0.01" 
                                       name="items[{{ $item->id }}][rejected_qty]" 
                                       class="form-control text-center text-danger" 
                                       placeholder="0">
                            </td>
                            <td class="p-1">
                                <input type="text" 
                                       name="items[{{ $item->id }}][reason]" 
                                       class="form-control form-control-sm" 
                                       placeholder="Açıklama...">
                            </td>
                        </tr>
                        @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <a href="{{ route('admin.purchase.orders.show', $order->id) }}" class="btn btn-secondary">İptal</a>
            <button type="submit" class="btn btn-success fw-bold px-5">
                <i class="fas fa-save me-2"></i> KAYDET
            </button>
        </div>
    </form>
</div>
@endsection