@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 mt-3">
    <form action="{{ route('admin.contacts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row gx-3">
            
            <div class="col-xl-4">
                <h6 class="text-orange small fw-bold mb-3 text-uppercase">Kontak Bilgileri</h6>
                <div class="card shadow-none border p-3 bg-light-gray">
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm text-orange">Kontak Adı:*</label>
                        <div class="col-sm-8"><input name="full_name" class="form-control form-control-sm" type="text" required></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm text-orange">Müşteri Adı:*</label>
                        <div class="col-sm-8">
                            <select name="customer_id" class="form-select form-select-sm" required>
                                <option value="">Seçiniz</option>
                                @foreach($customers as $cust)
                                    <option value="{{ $cust->id }}" @selected(request('customer_id') == $cust->id)>{{ $cust->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Ünvan:</label>
                        <div class="col-sm-8"><input name="title" class="form-control form-control-sm" type="text"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Departman:</label>
                        <div class="col-sm-8"><input name="department" class="form-control form-control-sm" type="text"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">İş Telefonu:</label>
                        <div class="col-sm-4"><input name="work_phone" class="form-control form-control-sm" type="text"></div>
                        <label class="col-sm-1 col-form-label col-form-label-sm px-0 fw-bold">Dahili:</label>
                        <div class="col-sm-3"><input name="extension" class="form-control form-control-sm" type="text"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Cep Telefonu:</label>
                        <div class="col-sm-8"><input name="mobile_phone" class="form-control form-control-sm" type="text"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Email:</label>
                        <div class="col-sm-8"><input name="email" class="form-control form-control-sm" type="email"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Email 2:</label>
                        <div class="col-sm-8"><input name="email2" class="form-control form-control-sm" type="email"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Faks:</label>
                        <div class="col-sm-8"><input name="fax" class="form-control form-control-sm" type="text"></div>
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
                                <option value="İş">İş</option>
                                <option value="Ev">Ev</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Karar Durumu:</label>
                        <div class="col-sm-8"><input name="decision_status" class="form-select form-select-sm"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">İlişki:</label>
                        <div class="col-sm-8"><input name="relationship_status" class="form-select form-select-sm"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Durum:</label>
                        <div class="col-sm-8">
                            <select name="is_active" class="form-select form-select-sm">
                                <option value="1">Aktif</option>
                                <option value="0">Pasif</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Cinsiyet:</label>
                        <div class="col-sm-8"><input name="gender" class="form-control form-control-sm"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Doğum Tarihi:</label>
                        <div class="col-sm-8"><input name="birth_date" class="form-control form-control-sm" type="date"></div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Açıklama:</label>
                        <div class="col-sm-8"><textarea name="notes" class="form-control form-control-sm" rows="3"></textarea></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="p-3">
                    <div class="row mb-2">
                        <label class="col-sm-4 col-form-label col-form-label-sm fw-bold">Asistanı:</label>
                        <div class="col-sm-8"><input name="assistant_name" class="form-control form-control-sm" type="text"></div>
                    </div>
                    <div class="row mb-4">
                        <label class="col-sm-4 col-form-label col-form-label-sm fw-bold">Asistan Tel:</label>
                        <div class="col-sm-8"><input name="assistant_phone" class="form-control form-control-sm" type="text"></div>
                    </div>

                    <div class="text-center mt-4">
                        <h6 class="text-orange small fw-bold mb-3 text-start">KARTVİZİT</h6>
                        <div class="d-flex justify-content-center gap-2 mb-3">
                            <button type="button" class="btn btn-outline-dark btn-sm shadow-sm px-3">Gözat...</button>
                            <button type="button" class="btn btn-outline-dark btn-sm shadow-sm px-3">Kartviziti Sil</button>
                        </div>
                        <div class="cardvizit-circle mx-auto">
                             <div class="text-danger fw-bold small">
                                <i data-feather="image" style="width: 50px; height: 50px;"></i>
                                <br>KURUMSAL
                             </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5 border-top pt-4">
            <button type="submit" class="btn btn-success px-5 shadow-sm rounded-pill">Kaydet</button>
            <button type="reset" class="btn btn-primary px-5 shadow-sm rounded-pill ms-2">Yeni Kayıt</button>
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
    }
</style>
@endsection