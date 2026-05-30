@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 mt-4">
    
    {{-- BAŞLIK ALANI --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h3 mb-0 text-gray-800">
                Sipariş Detayı: <span class="text-primary">{{ $order->order_no }}</span>
            </h2>
            <p class="text-muted small mb-0">
                Sipariş Tarihi: {{ $order->ordered_at->format('d.m.Y H:i') }}
            </p>
        </div>
        <div>
            <a href="{{ route('admin.purchase.orders.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Listeye Dön
            </a>
        </div>
    </div>

    @php
        // SİPARİŞ TÜRÜNÜ BELİRLE (Hizmet mi, Fiziksel Malzeme mi?)
        $isServiceOrder = false;
        foreach($order->offer->items as $item) {
            // Eğer siparişin içindeki herhangi bir kalemin kategorisi "Hizmet" ise, bu bir hizmet siparişidir.
            if(isset($item->requestItem->material->category->name) && str_contains(strtolower($item->requestItem->material->category->name), 'hizmet')) {
                $isServiceOrder = true;
                break;
            }
        }
    @endphp

    <div class="row">
        {{-- SOL KOLON: SİPARİŞ BİLGİLERİ VE ÜRÜNLER --}}
        <div class="col-lg-8">
            
            {{-- DURUM VE TEDARİKÇİ KARTLARI --}}
            <div class="row g-3 mb-4">
                {{-- Tedarikçi Kartı --}}
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-start-lg border-primary">
                        <div class="card-body">
                            <div class="small text-muted fw-bold text-uppercase mb-1">Tedarikçi Firma</div>
                            <div class="h5 font-weight-bold text-gray-800">{{ $order->supplier->company_name }}</div>
                            <div class="small text-muted">
                                <i class="fas fa-user me-1"></i> Yetkili: {{ $order->supplier->contact_name ?? '-' }}<br>
                                <i class="fas fa-phone me-1"></i> Tel: {{ $order->supplier->phone ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Durum Kartı --}}
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-start-lg border-{{ $order->status == 'Completed' ? 'success' : ($order->status == 'Cancelled' ? 'danger' : 'warning') }}">
                        <div class="card-body">
                            <div class="small text-muted fw-bold text-uppercase mb-1">Sipariş Durumu</div>
                            <div class="h5 font-weight-bold">
                                @switch($order->status)
                                    @case('Ordered')
                                        @if($isServiceOrder)
                                            <span class="text-primary"><i class="fas fa-user-cog me-2"></i>HİZMET BEKLENİYOR</span>
                                            <div class="small text-muted fw-normal mt-1">Hizmetin verilmesi/tamamlanması bekleniyor.</div>
                                        @else
                                            <span class="text-primary"><i class="fas fa-truck-loading me-2"></i>MAL BEKLENİYOR</span>
                                            <div class="small text-muted fw-normal mt-1">Sipariş geçildi, ürün teslimatı bekleniyor.</div>
                                        @endif
                                        @break
                                    @case('GoodsReceived')
                                        @if($isServiceOrder)
                                            <span class="text-warning"><i class="fas fa-check-double me-2"></i>HİZMET ALINDI</span>
                                            <div class="small text-muted fw-normal mt-1">Hizmet onaylandı. Fatura bekleniyor.</div>
                                        @else
                                            <span class="text-warning"><i class="fas fa-boxes me-2"></i>KISMİ/TAM TESLİMAT</span>
                                            <div class="small text-muted fw-normal mt-1">Mal kabul işlemi yapıldı. Fatura bekleniyor.</div>
                                        @endif
                                        @break
                                    @case('Completed')
                                        <span class="text-success"><i class="fas fa-check-circle me-2"></i>TAMAMLANDI</span>
                                        <div class="small text-muted fw-normal mt-1">Süreç başarıyla sonlandırıldı.</div>
                                        @break
                                    @case('Cancelled')
                                        <span class="text-danger"><i class="fas fa-times-circle me-2"></i>İPTAL EDİLDİ</span>
                                        @break
                                @endswitch
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SİPARİŞ KALEMLERİ --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light fw-bold">
                    <i class="fas {{ $isServiceOrder ? 'fa-clipboard-list' : 'fa-boxes' }} me-1"></i> Sipariş Kalemleri (Tekliften Gelen)
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light small text-uppercase">
                            <tr>
                                <th class="ps-3">Malzeme / Hizmet</th>
                                <th class="text-center">Miktar</th>
                                <th class="text-end">Birim Fiyat</th>
                                <th class="text-end">Toplam</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->offer->items as $item)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-bold">{{ $item->requestItem->material->name ?? 'Silinmiş Malzeme' }}</div>
                                    <div class="small text-muted">{{ $item->description }}</div>
                                </td>
                                <td class="text-center fw-bold">
                                    {{ number_format($item->quantity, 2) }} {{ $item->requestItem->unit ?? '' }}
                                </td>
                                <td class="text-end">
                                    {{ number_format($item->unit_price, 2, ',', '.') }} {{ $order->offer->currency }}
                                </td>
                                <td class="text-end fw-bold text-dark">
                                    {{ number_format($item->net_total, 2, ',', '.') }} {{ $order->offer->currency }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Genel Toplam (KDV Hariç):</td>
                                <td class="text-end fw-bold text-primary fs-6">
                                    {{ number_format($order->offer->grand_total, 2, ',', '.') }} {{ $order->offer->currency }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- TALEP BİLGİSİ (Referans) --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted"><i class="fas fa-link me-1"></i> Bağlı Talep Kaydı:</span>
                        <a href="{{ route('admin.purchase.requests.show', $order->purchase_request_id) }}" class="btn btn-link btn-sm fw-bold text-decoration-none">
                            {{ $order->request->request_no }} <i class="fas fa-external-link-alt ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        {{-- SAĞ KOLON: OPERASYONEL İŞLEMLER (AKILLI PANEL) --}}
        <div class="col-lg-4">
            
            {{-- ADIM 1: MAL VEYA HİZMET KABULÜ --}}
            <div class="card shadow-sm mb-3 border-primary">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    @if($isServiceOrder)
                        <span class="fw-bold"><i class="fas fa-handshake me-2"></i> 1. Hizmet Kabul Onayı</span>
                    @else
                        <span class="fw-bold"><i class="fas fa-dolly me-2"></i> 1. Mal Kabul İşlemleri</span>
                    @endif
                </div>
                
                <div class="card-body p-0">
                    
                    {{-- EĞER SİPARİŞ HİZMET İSE: Basit Onay Formu --}}
                    @if($isServiceOrder)
                        @if($order->status == 'Ordered')
                        <div class="p-3">
                            <div class="alert alert-info small">
                                Bu bir hizmet siparişidir. İrsaliye veya depo girişi gerekmez. Hizmet başarıyla tamamlandığında onaylayınız.
                            </div>
                            <form action="{{ route('admin.purchase.orders.update-delivery', $order->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="delivery_note_no" value="HİZMET-ONAYI-{{ date('ymd') }}">
                                <div class="mb-3">
                                    <label class="small fw-bold">Hizmetin Tamamlanma/Onay Tarihi <span class="text-danger">*</span></label>
                                    <input type="date" name="delivery_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary fw-bold">
                                        <i class="fas fa-check-double me-1"></i> HİZMETİ ONAYLA
                                    </button>
                                </div>
                            </form>
                        </div>
                        @else
                        <div class="p-4 text-center">
                            <i class="fas fa-clipboard-check fa-3x text-success mb-2"></i>
                            <h6 class="fw-bold text-success mb-0">Hizmet Onayı Verilmiş</h6>
                            <p class="small text-muted mt-1 mb-0">Tarih: {{ $order->delivery_date ?? '-' }}</p>
                        </div>
                        @endif

                    {{-- EĞER SİPARİŞ FİZİKSEL MALZEME İSE: İrsaliye ve Depo Formu --}}
                    @else
                        @if($order->status != 'Completed' && $order->status != 'Cancelled')
                        <div class="p-3 border-bottom bg-light">
                            <div class="d-grid">
                                <a href="{{ route('admin.purchase.orders.delivery-form', $order->id) }}" class="btn btn-outline-primary fw-bold">
                                    <i class="fas fa-plus-circle me-1"></i> YENİ MAL KABUL GİRİŞİ YAP
                                </a>
                            </div>
                            <div class="text-center x-small text-muted mt-2">
                                Parçalı teslimat veya tam teslimat girişi için tıklayınız.
                            </div>
                        </div>
                        @endif

                        {{-- TESLİMAT GEÇMİŞİ LİSTESİ --}}
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0" style="font-size: 0.85rem;">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-3">Tarih</th>
                                        <th>İrsaliye</th>
                                        <th class="text-center">Kalem</th>
                                        <th>Detay</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($order->deliveries as $delivery)
                                    <tr>
                                        <td class="ps-3">{{ $delivery->delivery_date->format('d.m.Y') }}</td>
                                        <td class="fw-bold">{{ $delivery->delivery_note_no }}</td>
                                        <td class="text-center">{{ $delivery->items->count() }}</td>
                                        <td>
                                            <button class="btn btn-xs btn-link text-decoration-none p-0" type="button" data-bs-toggle="collapse" data-bs-target="#del{{ $delivery->id }}">
                                                Göster <i class="fas fa-chevron-down"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="collapse bg-light" id="del{{ $delivery->id }}">
                                        <td colspan="4" class="p-2">
                                            <table class="table table-bordered bg-white mb-0 x-small w-100">
                                                <thead>
                                                    <tr class="text-muted">
                                                        <th>Ürün</th>
                                                        <th class="text-center">Gelen</th>
                                                        <th class="text-center text-success">Kabul</th>
                                                        <th class="text-center text-danger">Red</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($delivery->items as $dItem)
                                                    <tr>
                                                        <td>{{ $dItem->orderItem->requestItem->material->name }}</td>
                                                        <td class="text-center fw-bold">{{ $dItem->quantity_received + 0 }}</td>
                                                        <td class="text-center text-success">{{ $dItem->quantity_accepted + 0 }}</td>
                                                        <td class="text-center text-danger">
                                                            @if($dItem->quantity_rejected > 0)
                                                                <strong>{{ $dItem->quantity_rejected + 0 }}</strong>
                                                                <i class="fas fa-info-circle ms-1" title="{{ $dItem->rejection_reason }}"></i>
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">
                                            Henüz mal kabul girişi yapılmadı.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            {{-- 2. ADIM: FATURA / KAPAMA --}}
            <div class="card shadow-sm mb-3 {{ $order->status == 'GoodsReceived' ? 'border-warning' : '' }}">
                <div class="card-header {{ $order->status == 'GoodsReceived' ? 'bg-warning text-dark' : 'bg-light text-muted' }} fw-bold">
                    <i class="fas fa-file-invoice-dollar me-2"></i> 2. Fatura Girişi
                    @if($order->status == 'Completed')
                        <i class="fas fa-check-circle float-end mt-1 text-success"></i>
                    @endif
                </div>
                <div class="card-body">
                    {{-- Fatura girişi ancak en az bir mal/hizmet kabul yapıldıysa görünür --}}
                    @if($order->status == 'GoodsReceived')
                        <div class="alert alert-warning small text-dark">
                            <i class="fas fa-exclamation-triangle me-1"></i> 
                            {{ $isServiceOrder ? 'Hizmet onayı verildi.' : 'Mal kabul işlemleri başladı.' }} 
                            Fatura bilgilerini girerek süreci tamamlayın.
                        </div>
                        <form action="{{ route('admin.purchase.orders.complete', $order->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="small fw-bold">Fatura No <span class="text-danger">*</span></label>
                                <input type="text" name="invoice_no" class="form-control" required placeholder="Örn: FAT-2026/99">
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold">Fatura Tarihi <span class="text-danger">*</span></label>
                                <input type="date" name="invoice_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold">Fatura / Rapor Dosyası (İsteğe Bağlı)</label>
                                <input type="file" name="invoice_file" class="form-control form-control-sm">
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success fw-bold text-white">
                                    <i class="fas fa-check-double me-1"></i> SİPARİŞİ TAMAMLA
                                </button>
                            </div>
                        </form>
                    @elseif($order->status == 'Completed')
                        <table class="table table-sm table-borderless mb-0 small">
                            <tr>
                                <td class="text-muted">Fatura No:</td>
                                <td class="fw-bold">{{ $order->invoice_no }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Fatura Tarihi:</td>
                                <td class="fw-bold">{{ $order->invoice_date ? \Carbon\Carbon::parse($order->invoice_date)->format('d.m.Y') : '-' }}</td>
                            </tr>
                            @if($order->invoice_file)
                            <tr>
                                <td colspan="2" class="pt-2">
                                    <a href="{{ asset('storage/'.$order->invoice_file) }}" target="_blank" class="btn btn-xs btn-outline-dark w-100">
                                        <i class="fas fa-paperclip me-1"></i> Dosyayı Görüntüle
                                    </a>
                                </td>
                            </tr>
                            @endif
                        </table>
                        <div class="alert alert-success small mt-3 mb-0 text-center fw-bold">
                            <i class="fas fa-check-circle me-1"></i> SİPARİŞ TAMAMLANDI
                        </div>
                    @elseif($order->status == 'Ordered')
                        <div class="text-center text-muted small py-3">
                            <i class="fas fa-lock me-1"></i> Fatura girişi için önce 
                            <strong>{{ $isServiceOrder ? 'Hizmet Kabulü' : 'Mal Kabul' }}</strong> yapmalısınız.
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection