@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 mt-3">
    <form action="{{ route('admin.contacts.update', $contact->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row gx-3">
            
            <div class="col-xl-4">
                <h6 class="text-orange small fw-bold mb-3 text-uppercase">Kontak Bilgileri</h6>
                <div class="card shadow-none border p-3 bg-light-gray">
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm text-orange">Kontak Adı:*</label>
                        <div class="col-sm-8"><input name="full_name" class="form-control form-control-sm" type="text" value="{{ $contact->full_name }}" required></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm text-orange">Müşteri Adı:*</label>
                        <div class="col-sm-8">
                            <select name="customer_id" class="form-select form-select-sm" required>
                                <option value="">Seçiniz</option>
                                @foreach($customers as $cust)
                                    <option value="{{ $cust->id }}" @selected($contact->customer_id == $cust->id)>{{ $cust->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Ünvan:</label>
                        <div class="col-sm-8"><input name="title" class="form-control form-control-sm" type="text" value="{{ $contact->title }}"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Departman:</label>
                        <div class="col-sm-8"><input name="department" class="form-control form-control-sm" type="text" value="{{ $contact->department }}"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">İş Telefonu:</label>
                        <div class="col-sm-4"><input name="work_phone" class="form-control form-control-sm" type="text" value="{{ $contact->work_phone }}"></div>
                        <label class="col-sm-1 col-form-label col-form-label-sm px-0 fw-bold">Dahili:</label>
                        <div class="col-sm-3"><input name="extension" class="form-control form-control-sm" type="text" value="{{ $contact->extension }}"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Cep Telefonu:</label>
                        <div class="col-sm-8"><input name="mobile_phone" class="form-control form-control-sm" type="text" value="{{ $contact->mobile_phone }}"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Email:</label>
                        <div class="col-sm-8"><input name="email" class="form-control form-control-sm" type="email" value="{{ $contact->email }}"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Email 2:</label>
                        <div class="col-sm-8"><input name="email2" class="form-control form-control-sm" type="email" value="{{ $contact->email2 }}"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Faks:</label>
                        <div class="col-sm-8"><input name="fax" class="form-control form-control-sm" type="text" value="{{ $contact->fax }}"></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <h6 class="text-orange small fw-bold mb-3 text-uppercase">Diğer Bilgiler</h6>
                <div class="card shadow-none border p-3 bg-light-gray">
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Adres Tipi:</label>
                        <div class="col-sm-8">
                            <select name="address_type" class="form-select form-select-sm">
                                <option value="İş" @selected($contact->address_type == 'İş')>İş</option>
                                <option value="Ev" @selected($contact->address_type == 'Ev')>Ev</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Karar Durumu:</label>
                        <div class="col-sm-8">
                            <select name="decision_status" class="form-select form-select-sm">
                                <option value="">Seçiniz</option>
                                @foreach($decisionStatuses as $ds)
                                    <option value="{{ $ds->value }}" @selected($contact->decision_status == $ds->value)>{{ $ds->label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">İlişki:</label>
                        <div class="col-sm-8">
                            <select name="relationship_status" class="form-select form-select-sm">
                                <option value="">Seçiniz</option>
                                @foreach($relationships as $rs)
                                    <option value="{{ $rs->value }}" @selected($contact->relationship_status == $rs->value)>{{ $rs->label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Durum:</label>
                        <div class="col-sm-8">
                            <select name="is_active" class="form-select form-select-sm">
                                <option value="1" @selected($contact->is_active == 1)>Aktif</option>
                                <option value="0" @selected($contact->is_active == 0)>Pasif</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Cinsiyet:</label>
                        <div class="col-sm-8">
                            <select name="gender" class="form-select form-select-sm">
                                <option value="">Seçiniz</option>
                                @foreach($genders as $g)
                                    <option value="{{ $g->value }}" @selected($contact->gender == $g->value)>{{ $g->label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Doğum Tarihi:</label>
                        <div class="col-sm-8"><input name="birth_date" class="form-control form-control-sm" type="date" value="{{ $contact->birth_date ? \Carbon\Carbon::parse($contact->birth_date)->format('Y-m-d') : '' }}"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Açıklama:</label>
                        <div class="col-sm-8"><textarea name="notes" class="form-control form-control-sm" rows="3">{{ $contact->notes }}</textarea></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="p-3">
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm fw-bold">Asistanı:</label>
                        <div class="col-sm-8"><input name="assistant_name" class="form-control form-control-sm" type="text" value="{{ $contact->assistant_name }}"></div>
                    </div>
                    <div class="row mb-4">
                        <label class="col-sm-4 col-form-label col-form-label-sm fw-bold">Asistan Tel:</label>
                        <div class="col-sm-8"><input name="assistant_phone" class="form-control form-control-sm" type="text" value="{{ $contact->assistant_phone }}"></div>
                    </div>

                    <div class="text-center mt-4">
                        <h6 class="text-orange small fw-bold mb-3 text-start">KARTVİZİT</h6>
                        <div class="d-flex justify-content-center gap-2 mb-3">
                            <button type="button" class="btn btn-outline-dark btn-sm shadow-sm px-3" onclick="document.getElementById('cardInput').click()">Gözat...</button>
                            {{-- Not: Silme işlemi için ayrı bir ajax rotası gerekebilir, şimdilik sadece UI olarak bıraktım --}}
                            <button type="button" class="btn btn-outline-dark btn-sm shadow-sm px-3">Kartviziti Sil</button>
                        </div>
                        <div class="cardvizit-circle mx-auto">
                            @if($contact->business_card_path)
                                <img id="cardPreview" src="{{ asset($contact->business_card_path) }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                            @else
                                <div id="previewPlaceholder" class="text-danger fw-bold small text-center">
                                    <i data-feather="image" style="width: 50px; height: 50px;"></i>
                                    <br>KURUMSAL
                                </div>
                                <img id="cardPreview" style="display: none; width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                            @endif
                        </div>
                        <input type="file" name="business_card" id="cardInput" class="d-none" accept="image/*">
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5 border-top pt-4">
            <button type="submit" class="btn btn-success px-5 shadow-sm rounded-pill">Güncelle</button>
            <a href="{{ route('admin.contacts.index') }}" class="btn btn-primary px-5 shadow-sm rounded-pill ms-2">Vazgeç</a>
        </div>
    </form>
</div>

<style>
    .text-orange { color: #FF6600 !important; }
    .bg-light-gray { background-color: #F8F9FA; }
    .cardvizit-circle {
        width: 180px; height: 180px;
        border: 3px solid #FF3300;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        background: white;
        overflow: hidden; /* Resmi dairenin içinde tutmak için */
    }
</style>

@push('scripts')
<script>
    // Resim seçildiğinde önizlemeyi gösteren JavaScript
    document.getElementById('cardInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('cardPreview');
                const placeholder = document.getElementById('previewPlaceholder');
                
                preview.src = e.target.result;
                preview.style.display = 'block';
                
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
@endsection