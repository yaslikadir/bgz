@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 mt-3">
    <form action="{{ route('admin.contacts.update', $contact->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row gx-3">
            <div class="col-xl-4">
                <div class="card shadow-none border mb-4">
                    <div class="card-header bg-dark text-white py-1 small">KONTAK BİLGİLERİ</div>
                    <div class="card-body p-3">
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm text-orange fw-bold">Kontak Adı:*</label>
                            <div class="col-sm-8"><input name="full_name" class="form-control form-control-sm" type="text" value="{{ $contact->full_name }}" required></div>
                        </div>
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm text-orange fw-bold">Müşteri Adı:*</label>
                            <div class="col-sm-8">
                                <select name="customer_id" class="form-select form-select-sm" required>
                                    @foreach($customers as $cust)
                                        <option value="{{ $cust->id }}" @selected($contact->customer_id == $cust->id)>{{ $cust->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Cep Telefonu:</label>
                            <div class="col-sm-8"><input name="mobile_phone" class="form-control form-control-sm" type="text" value="{{ $contact->mobile_phone }}"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card shadow-none border mb-4">
                    <div class="card-header bg-dark text-white py-1 small">DİĞER BİLGİLER</div>
                    <div class="card-body p-3">
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Kontak Durumu:</label>
                            <div class="col-sm-8">
                                <select name="is_active" class="form-select form-select-sm">
                                    <option value="1" @selected($contact->is_active == 1)>Aktif</option>
                                    <option value="0" @selected($contact->is_active == 0)>Pasif</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2 text-area-row">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Açıklama:</label>
                            <div class="col-sm-8"><textarea name="notes" class="form-control form-control-sm" rows="4">{{ $contact->notes }}</textarea></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card shadow-none border mb-4">
                    <div class="card-body p-3 text-center">
                        <div class="card-preview-circle mx-auto mt-4">
                            @if($contact->business_card_path)
                                <img id="cardPreview" src="{{ asset($contact->business_card_path) }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                            @else
                                <div id="previewPlaceholder" class="text-muted small"><i data-feather="image"></i><br>Kartvizit</div>
                            @endif
                        </div>
                        <input type="file" name="business_card" id="cardInput" class="d-none">
                        <button type="button" class="btn btn-outline-secondary btn-sm mt-3" onclick="document.getElementById('cardInput').click()">Değiştir...</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-2 border-top pt-3">
            <button type="submit" class="btn btn-success btn-sm px-5 shadow-sm">Güncelle</button>
            <a href="{{ route('admin.contacts.index') }}" class="btn btn-primary btn-sm px-5 shadow-sm">Vazgeç</a>
        </div>
    </form>
</div>
@endsection