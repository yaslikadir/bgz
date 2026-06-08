@extends('layouts.admin')

{{-- DATATABLES VE STİL DOSYALARI --}}
@push('style')
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css" rel="stylesheet">
<style>
    /* SB Admin & DataTables CSS Düzeltmeleri */
    div.dt-buttons .btn { margin-right: 5px; font-size: 0.85rem; font-weight: 600; }
    div.dataTables_wrapper div.dataTables_filter { text-align: right; }
    div.dataTables_wrapper div.dataTables_filter input { border-radius: 5px; border: 1px solid #ddd; padding: 5px 10px; margin-left: 0.5rem; }
    div.dataTables_wrapper div.dataTables_length select { border-radius: 5px; border: 1px solid #ddd; padding: 5px 10px; }
    div.dataTables_wrapper div.dataTables_paginate ul.pagination { justify-content: flex-end; margin-top: 10px; }
    div.dataTables_wrapper .row { align-items: center; }
    .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
</style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-3">
    {{-- ÜST BİLGİ VE EYLEM MENÜSÜ --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="mb-0 text-dark fw-bold">Müşteri Kartı: {{ $customer->name }}</h5>
            <small class="text-muted">Kod: {{ $customer->customer_code }} | Durum: 
                <span class="badge {{ $customer->is_active ? 'bg-success' : 'bg-danger' }}">
                    {{ $customer->is_active ? 'Aktif' : 'Pasif' }}
                </span>
            </small>
        </div>
        
        <div class="dropdown">
            <button class="btn btn-orange btn-sm dropdown-toggle text-white shadow-sm" type="button" data-bs-toggle="dropdown">
                <i class="me-1" data-feather="zap"></i> Eylem Menüsü
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li><a class="dropdown-item small" href="{{ route('admin.contacts.create', ['customer_id' => $customer->id]) }}"><i class="me-2 text-primary" data-feather="user-plus"></i> Kontak Ekle</a></li>
                <li><a class="dropdown-item small" href="{{ route('admin.activities.create', ['customer_id' => $customer->id]) }}"><i class="me-2 text-info" data-feather="calendar"></i> Aktivite Ekle</a></li>
                <li><a class="dropdown-item small" href="{{ route('admin.requests.create', ['customer_id' => $customer->id]) }}"><i class="me-2 text-warning" data-feather="bell"></i> Yeni Talep Oluştur</a></li>
                <li><a class="dropdown-item small" href="{{ route('admin.offers.create', ['customer_id' => $customer->id]) }}"><i class="me-2 text-success" data-feather="file-text"></i> Yeni Teklif Hazırla</a></li>
            </ul>
        </div>
    </div>

    {{-- TAB MENÜSÜ --}}
    <ul class="nav nav-tabs admin-tabs border-bottom-0" id="customerTabs" role="tablist">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-bilgi">Müşteri Bilgileri</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-kontak">Kontaklar <span class="badge bg-light text-dark ms-1">{{ $customer->contacts->count() }}</span></a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-aktivite">Aktiviteler <span class="badge bg-light text-dark ms-1">{{ $customer->activities->count() }}</span></a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-talep">Talepler <span class="badge bg-light text-dark ms-1">{{ $customer->requests->count() }}</span></a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-teklif">Teklifler <span class="badge bg-light text-dark ms-1">{{ $customer->offers->count() }}</span></a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-dokuman">Dokümanlar</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-email">Email</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-hareket">Müşteri Hareketleri</a></li>
    </ul>

    {{-- TAB İÇERİKLERİ --}}
    <div class="tab-content border rounded-bottom bg-white shadow-sm p-4">
        
        {{-- 1. TAB: MÜŞTERİ BİLGİLERİ --}}
        <div class="tab-pane fade show active" id="tab-bilgi">
            <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST">
                @csrf @method('PUT')

                {{-- EĞER VEYA GİZLİ BİR HATA VARSA BURADA KIRMIZIYLA ÇIKACAK --}}
                @if ($errors->any())
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row gx-4">
    {{-- SOL KOLON --}}
    <div class="col-xl-4 border-end">
        <h6 class="text-orange small fw-bold text-uppercase mb-3">Müşteri Temel Bilgileri</h6>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Müşteri Kodu:</label>
            <div class="col-sm-8"><input name="customer_code" class="form-control form-control-sm bg-light fw-bold" value="{{ $customer->customer_code }}" readonly></div>                        
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm text-danger font-weight-bold">Müşteri Adı:*</label>
            <div class="col-sm-8"><input name="name" class="form-control form-control-sm" type="text" value="{{ $customer->name }}" required></div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Firma Ünvanı:</label>
            <div class="col-sm-8"><input name="official_title" class="form-control form-control-sm" type="text" value="{{ $customer->official_title }}"></div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Müşteri Tipi:</label>
            <div class="col-sm-8">
                <select name="customer_type" class="form-select form-select-sm">
                    <option value="">Seçiniz</option>
                    @foreach($types ?? [] as $type)
                        <option value="{{ $type->value }}" @selected($customer->customer_type == $type->value)>{{ $type->label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm font-weight-bold">Kategori:</label>
            <div class="col-sm-8">
                <select name="category" class="form-select form-select-sm">
                    <option value="">Seçiniz</option>
                    @foreach($categories ?? [] as $cat)
                        <option value="{{ $cat->value }}" @selected($customer->category == $cat->value)>{{ $cat->label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm font-weight-bold">Sektör:</label>
            <div class="col-sm-8">
                <select name="sector" class="form-select form-select-sm">
                    <option value="">Seçiniz</option>
                    @foreach($sectors ?? [] as $s)
                        <option value="{{ $s->value }}" @selected($customer->sector == $s->value)>{{ $s->label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        {{-- YENİ EKLENEN: MÜŞTERİ KAYNAĞI --}}
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm font-weight-bold">Kaynak:</label>
            <div class="col-sm-8">
                <select name="source" class="form-select form-select-sm">
                    <option value="">Seçiniz</option>
                    @foreach($sources ?? [] as $src)
                        <option value="{{ $src->value }}" @selected($customer->source == $src->value)>{{ $src->label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row mb-2 text-area-row">
            <label class="col-sm-4 col-form-label col-form-label-sm">Açıklama:</label>
            <div class="col-sm-8"><textarea name="description" class="form-control form-control-sm" rows="3">{{ $customer->description }}</textarea></div>
        </div>
    </div>

    {{-- ORTA KOLON --}}
    <div class="col-xl-4 border-end">
        <h6 class="text-orange small fw-bold text-uppercase mb-3">İletişim & Adres Bilgileri</h6>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm text-danger font-weight-bold">Telefon 1:*</label>
            <div class="col-sm-8"><input name="phone1" class="form-control form-control-sm" type="text" value="{{ $customer->phone1 }}" required></div>
        </div>
        {{-- YENİ EKLENENLER: TEL 2, MOBİL, FAKS --}}
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Telefon 2:</label>
            <div class="col-sm-8"><input name="phone2" class="form-control form-control-sm" type="text" value="{{ $customer->phone2 }}"></div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Cep Telefonu:</label>
            <div class="col-sm-8"><input name="mobile" class="form-control form-control-sm" type="text" value="{{ $customer->mobile }}"></div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Faks:</label>
            <div class="col-sm-8"><input name="fax" class="form-control form-control-sm" type="text" value="{{ $customer->fax }}"></div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Email 1:</label>
            <div class="col-sm-8"><input name="email" class="form-control form-control-sm" type="email" value="{{ $customer->email }}"></div>
        </div>
        {{-- YENİ EKLENEN: EMAİL 2 VE WEB SİTESİ --}}
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Email 2:</label>
            <div class="col-sm-8"><input name="email2" class="form-control form-control-sm" type="email" value="{{ $customer->email2 }}"></div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Web Sitesi:</label>
            <div class="col-sm-8"><input name="website" class="form-control form-control-sm" type="text" value="{{ $customer->website }}"></div>
        </div>

        {{-- YENİ EKLENENLER: ÜLKE, İLÇE, POSTA KODU --}}
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Ülke:</label>
            <div class="col-sm-8"><input name="country" class="form-control form-control-sm" type="text" value="{{ $customer->country ?? 'Türkiye' }}"></div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Şehir:</label>
            <div class="col-sm-8">
                <select name="city" class="form-select form-select-sm">
                    <option value="">Seçiniz</option>
                    @foreach($cities ?? [] as $city)
                        <option value="{{ $city->value }}" @selected($customer->city == $city->value)>{{ $city->label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">İlçe:</label>
            <div class="col-sm-8"><input name="district" class="form-control form-control-sm" type="text" value="{{ $customer->district }}"></div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Posta Kodu:</label>
            <div class="col-sm-8"><input name="postal_code" class="form-control form-control-sm" type="text" value="{{ $customer->postal_code }}"></div>
        </div>
        <div class="row mb-2 text-area-row">
            <label class="col-sm-4 col-form-label col-form-label-sm">Adres 1:</label>
            <div class="col-sm-8"><textarea name="address1" class="form-control form-control-sm" rows="2">{{ $customer->address1 }}</textarea></div>
        </div>
        {{-- YENİ EKLENEN: ADRES 2 --}}
        <div class="row mb-2 text-area-row">
            <label class="col-sm-4 col-form-label col-form-label-sm">Adres 2:</label>
            <div class="col-sm-8"><textarea name="address2" class="form-control form-control-sm" rows="2">{{ $customer->address2 }}</textarea></div>
        </div>
    </div>

    {{-- SAĞ KOLON --}}
    <div class="col-xl-4">
        <h6 class="text-orange small fw-bold text-uppercase mb-3">Finansal Veriler</h6>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Vergi Dairesi:</label>
            <div class="col-sm-8"><input name="tax_office" class="form-control form-control-sm" type="text" value="{{ $customer->tax_office }}"></div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Vergi No:</label>
            <div class="col-sm-8"><input name="tax_number" class="form-control form-control-sm" type="text" value="{{ $customer->tax_number }}"></div>
        </div>
        {{-- YENİ EKLENENLER: RİSK DURUMU, İSKONTO --}}
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Risk Durumu:</label>
            <div class="col-sm-8"><input name="risk_status" class="form-control form-control-sm" type="text" value="{{ $customer->risk_status }}"></div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">İskonto Oranı (%):</label>
            <div class="col-sm-8"><input name="discount_rate" class="form-control form-control-sm" type="number" step="0.01" value="{{ $customer->discount_rate }}"></div>
        </div>
        <div class="row mb-2 text-success fw-bold">
            <label class="col-sm-4 col-form-label col-form-label-sm">Bakiye:</label>
            <div class="col-sm-8"><input class="form-control form-control-sm text-end bg-light fw-bold text-success" value="{{ number_format($customer->balance, 2) }}" readonly></div>
        </div>

        <h6 class="text-orange small fw-bold text-uppercase mt-4 mb-3">Sosyal Medya</h6>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">LinkedIn:</label>
            <div class="col-sm-8"><input name="linkedin" class="form-control form-control-sm" type="text" value="{{ $customer->linkedin }}"></div>
        </div>
        {{-- YENİ EKLENENLER: FB, INSTA, TWITTER, SKYPE --}}
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Facebook:</label>
            <div class="col-sm-8"><input name="facebook" class="form-control form-control-sm" type="text" value="{{ $customer->facebook }}"></div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Instagram:</label>
            <div class="col-sm-8"><input name="instagram" class="form-control form-control-sm" type="text" value="{{ $customer->instagram }}"></div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Twitter:</label>
            <div class="col-sm-8"><input name="twitter" class="form-control form-control-sm" type="text" value="{{ $customer->twitter }}"></div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-4 col-form-label col-form-label-sm">Skype:</label>
            <div class="col-sm-8"><input name="skype" class="form-control form-control-sm" type="text" value="{{ $customer->skype }}"></div>
        </div>
    </div>
</div>

                <div class="text-center mt-5 border-top pt-4">
                    <button type="submit" class="btn btn-success px-5 shadow-sm"><i class="me-1" data-feather="save"></i> Kaydet</button>
                    <a href="{{ route('admin.customers.create') }}" class="btn btn-primary px-4 shadow-sm ms-2"><i class="me-1" data-feather="plus-circle"></i> Yeni Kayıt</a>
                    <button type="button" class="btn {{ $customer->is_active ? 'btn-danger' : 'btn-warning' }} text-white px-4 shadow-sm ms-2" onclick="confirmToggle()">
                        <i class="me-1" data-feather="{{ $customer->is_active ? 'user-x' : 'user-check' }}"></i>
                        {{ $customer->is_active ? 'Pasif Yap' : 'Aktif Yap' }}
                    </button>
                </div>
            </form>
        </div>

        {{-- 2. TAB: KONTAKLAR --}}
        <div class="tab-pane fade" id="tab-kontak">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0 fw-bold"><i data-feather="users" class="me-1"></i> Müşteri Yetkilileri</h6>
                <a href="{{ route('admin.contacts.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-orange text-white shadow-sm">
                    <i data-feather="plus"></i> Yeni Kontak Ekle
                </a>
            </div>
            <table class="table table-sm table-bordered small shadow-sm">
                <thead class="bg-light">
                    <tr>
                        <th>Kontak Adı</th>
                        <th>Ünvan</th>
                        <th>Telefon</th>
                        <th>Email</th>
                        <th>Durum</th>
                        <th width="80">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customer->contacts ?? [] as $contact)
                    <tr>
                        <td class="fw-bold">{{ $contact->full_name }}</td>
                        <td>{{ $contact->title }}</td>
                        <td>{{ $contact->mobile_phone }}</td>
                        <td>{{ $contact->email }}</td>
                        <td><span class="badge {{ $contact->is_active ? 'bg-success' : 'bg-danger' }}">{{ $contact->is_active ? 'Aktif' : 'Pasif' }}</span></td>
                        <td><a href="{{ route('admin.contacts.edit', $contact->id) }}" class="btn btn-icon btn-transparent-dark btn-sm"><i data-feather="edit"></i></a></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-3 text-muted">Kayıtlı kontak bulunamadı.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 3. TAB: AKTİVİTELER --}}
        <div class="tab-pane fade" id="tab-aktivite">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0 fw-bold"><i data-feather="calendar" class="me-1"></i> Görüşme ve Aktiviteler</h6>
                <a href="{{ route('admin.activities.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-info text-white shadow-sm">
                    <i data-feather="plus"></i> Aktivite Ekle
                </a>
            </div>
            <table class="table table-sm table-bordered small shadow-sm">
                <thead class="bg-light text-info">
                    <tr>
                        <th>Tarih</th>
                        <th>Tür</th>
                        <th>Konu</th>
                        <th>Görüşen</th>
                        <th>Durum</th>
                        <th width="80">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customer->activities ?? [] as $activity)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($activity->activity_date)->format('d.m.Y H:i') }}</td>
                        <td>{{ $activity->type }}</td>
                        <td class="fw-bold">{{ $activity->subject }}</td>
                        <td>{{ $activity->user->name ?? 'Sistem' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $activity->status }}</span></td>
                        <td><a href="{{ route('admin.activities.edit', $activity->id) }}" class="btn btn-icon btn-transparent-dark btn-sm"><i data-feather="edit"></i></a></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-3 text-muted">Henüz bir görüşme kaydı girilmemiş.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 4. TAB: TALEPLER --}}
        <div class="tab-pane fade" id="tab-talep">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0 fw-bold"><i data-feather="bell" class="me-1"></i> Müşteri Talepleri</h6>
                <a href="{{ route('admin.requests.create') }}" class="btn btn-sm btn-warning text-white shadow-sm">
                    <i data-feather="plus"></i> Talep Oluştur
                </a>
            </div>
            <table class="table table-sm table-bordered small shadow-sm">
                <thead class="bg-light text-warning">
                    <tr>
                        <th>Talep No</th>
                        <th>Tarih</th>
                        <th>Tip</th>
                        <th>Kaynak</th>
                        <th>Durum</th>
                        <th width="80">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customer->requests ?? [] as $req)
                    <tr>
                        <td class="fw-bold">
                            <a href="{{ route('admin.requests.edit', $req->id) }}" class="text-decoration-none text-dark" target="_blank">
                                <i class="fas fa-external-link-alt text-muted me-1 small"></i>{{ $req->request_no }}
                            </a>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($req->request_date)->format('d.m.Y') }}</td>
                        <td>{{ $req->request_type }}</td>
                        <td>{{ $req->request_source }}</td>
                        <td>
                            @if($req->request_status == 'Beklemede') <span class="badge bg-warning text-dark">Bekliyor</span>
                            @elseif($req->request_status == 'Onaylandı') <span class="badge bg-success">Onaylandı</span>
                            @else <span class="badge bg-secondary">{{ $req->request_status }}</span> @endif
                        </td>
                        <td><a href="{{ route('admin.requests.edit', $req->id) }}" class="btn btn-icon btn-transparent-dark btn-sm"><i data-feather="eye"></i></a></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-3 text-muted">Müşteriye ait talep bulunamadı.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 5. TAB: TEKLİFLER --}}
        <div class="tab-pane fade" id="tab-teklif">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0 fw-bold"><i data-feather="file-text" class="me-1"></i> Verilen Teklifler</h6>
                <a href="{{ route('admin.offers.create') }}" class="btn btn-sm btn-primary shadow-sm">
                    <i data-feather="plus"></i> Teklif Oluştur
                </a>
            </div>
            <table class="table table-sm table-bordered small shadow-sm">
                <thead class="bg-light text-primary">
                    <tr>
                        <th>Teklif No</th>
                        <th>Tarih</th>
                        <th>Konu / Kapsam</th>
                        <th class="text-end">Tutar</th>
                        <th>Durum</th>
                        <th width="80">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customer->offers ?? [] as $offer)
                    <tr>
                        <td class="fw-bold">
                            <a href="{{ route('admin.offers.edit', $offer->id) }}" class="text-decoration-none text-dark" target="_blank">
                                <i class="fas fa-external-link-alt text-muted me-1 small"></i>{{ $offer->offer_no }}
                            </a>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($offer->offer_date)->format('d.m.Y') }}</td>
                        <td>{{ $offer->subject }}</td>
                        <td class="text-end fw-bold">{{ number_format($offer->grand_total, 2, ',', '.') }} {{ $offer->currency }}</td>
                        <td>
                            @if($offer->status == 'Açık') <span class="badge bg-primary">Açık</span>
                            @elseif($offer->status == 'Onaylandı') <span class="badge bg-success">Onaylandı</span>
                            @elseif($offer->status == 'İptal' || $offer->status == 'Silindi') <span class="badge bg-danger">{{ $offer->status }}</span>
                            @else <span class="badge bg-secondary">{{ $offer->status }}</span> @endif
                        </td>
                        <td><a href="{{ route('admin.offers.edit', $offer->id) }}" class="btn btn-icon btn-transparent-dark btn-sm"><i data-feather="eye"></i></a></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-3 text-muted">Müşteriye ait teklif bulunamadı.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 6. TAB: DOKÜMANLAR (DATATABLES ENTEGRASYONU) --}}
        <div class="tab-pane fade" id="tab-dokuman">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0 fw-bold"><i data-feather="folder" class="me-1"></i> Rapor ve Evraklar</h6>
            </div>
            
            <div class="table-responsive">
                <table id="documentsTable" class="table table-hover table-striped table-bordered small w-100">
                    <thead class="bg-light text-primary">
                        <tr>
                            <th>Teklif No</th>
                            <th>Numune / Barkod</th>
                            <th>Rapor Tarihi</th>
                            <th>Durum</th>
                            <th class="text-center">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customer->offers ?? [] as $offer)
                            @foreach($offer->samples ?? [] as $sample)
                                @if($sample->report_file) 
                                    <tr>
                                        <td class="fw-bold">
                                            <a href="{{ route('admin.offers.edit', $offer->id) }}" class="text-decoration-none text-dark" target="_blank">
                                                <i class="fas fa-external-link-alt text-muted me-1 small"></i>{{ $offer->offer_no }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-dark">{{ $sample->barcode }}</span>
                                            @if($sample->description)
                                                <br><span class="text-muted small">{{ Str::limit($sample->description, 50) }}</span>
                                            @endif
                                        </td>
                                        <td data-order="{{ $sample->completed_at ? \Carbon\Carbon::parse($sample->completed_at)->timestamp : 0 }}">
                                            {{ $sample->completed_at ? \Carbon\Carbon::parse($sample->completed_at)->format('d.m.Y H:i') : '-' }}
                                        </td>
                                        <td>
                                            <span class="badge bg-success">Tamamlandı</span>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('public.report.show', $sample->barcode) }}" target="_blank" class="btn btn-sm btn-primary shadow-sm">
                                                <i class="fas fa-eye me-1"></i> Görüntüle
                                            </a>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 7. TAB: EMAİL (Boş Şablon) --}}
        <div class="tab-pane fade py-5 text-center text-muted" id="tab-email">
            <i data-feather="mail" class="mb-2" style="width: 48px; height: 48px;"></i>
            <p>Email geçmişi burada listelenecek.</p>
        </div>

        {{-- 8. TAB: HAREKETLER (Boş Şablon) --}}
        <div class="tab-pane fade py-5 text-center text-muted" id="tab-hareket">
            <i data-feather="activity" class="mb-2" style="width: 48px; height: 48px;"></i>
            <p>Log kayıtları ve sistem hareketleri burada listelenecek.</p>
        </div>

    </div>
</div>

{{-- AKTİF/PASİF YAPMA FORMU --}}
<form id="toggle-status-form" action="{{ route('admin.customers.toggle', $customer->id) }}" method="POST" style="display: none;">
    @csrf @method('PATCH')
</form>

@push('scripts')
{{-- DataTables Çekirdek ve Bootstrap 5 --}}
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

{{-- Buttons Eklentileri (Excel ve Print için) --}}
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script> 
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script>
    // ----------------------------------------------------------------------
    // GLOBAL FONKSİYON TANIMLAMASI
    // ----------------------------------------------------------------------
    function confirmToggle() {
        const status = "{{ $customer->is_active ? 'PASİF' : 'AKTİF' }}";
        if(confirm(`Müşteri kaydını ${status} duruma getirmek istiyor musunuz?`)) {
            document.getElementById('toggle-status-form').submit();
        }
    }

    // ----------------------------------------------------------------------
    // SAYFA YÜKLENDİKTEN SONRA ÇALIŞACAK KODLAR
    // ----------------------------------------------------------------------
    $(document).ready(function() {
        // İkonların render edildiğinden emin olalım (toSvg hatasını önler)
        if (typeof feather !== 'undefined') {
            feather.replace();
        }

        // --- TAB HAFIZASI (Sayfa yenilendiğinde aynı tabda kalmayı sağlar) ---
        var activeTab = localStorage.getItem('activeCustomerTab');
        if (activeTab) {
            $('.nav-tabs a[href="' + activeTab + '"]').tab('show');
        }
        $('.nav-tabs a').on('shown.bs.tab', function(e) {
            localStorage.setItem('activeCustomerTab', $(e.target).attr('href'));
        });

        // --- DATATABLES BAŞLATMA ---
        $('#documentsTable').DataTable({
            // SB Admin ve Bootstrap 5'e uygun DOM yapısı
            dom: "<'row mb-3'<'col-sm-12 col-md-6 d-flex align-items-center gap-2'B l><'col-sm-12 col-md-6'f>>" +
                 "<'row'<'col-sm-12'tr>>" +
                 "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel me-1"></i> Excel',
                    className: 'btn btn-success btn-sm',
                    exportOptions: { columns: [ 0, 1, 2, 3 ] } 
                },
                {
                    extend: 'print',
                    text: '<i class="fas fa-print me-1"></i> Yazdır',
                    className: 'btn btn-secondary btn-sm',
                    exportOptions: { columns: [ 0, 1, 2, 3 ] }
                }
            ],
            
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "Tümü"]
            ],
            
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json"
            },
            
            order: [[ 2, "desc" ]], 
            responsive: true
        });
    });
</script>
@endpush
@endsection