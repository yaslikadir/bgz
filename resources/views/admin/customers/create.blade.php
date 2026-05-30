

@extends('layouts.admin')

@if ($errors->any())
    <div class="alert alert-danger border-left-danger alert-dismissible fade show" role="alert">
        <strong>Hata!</strong> Formda bazı eksikler var:
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif


@section('content')
<div class="container-fluid px-4 mt-3">
    <form action="{{ route('admin.customers.store') }}" method="POST">
        @csrf
        <div class="row gx-3">
            <div class="col-xl-4">
                <div class="card shadow-none border mb-4">
                    <div class="card-header bg-dark text-white py-1 small">MÜŞTERİ BİLGİLERİ</div>
                    <div class="card-body p-3">
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Müşteri Kodu:</label>
                            <div class="col-sm-8">
                                <input name="customer_code" class="form-control form-control-sm bg-light fw-bold" type="text" value="{{ $customerCode }}" readonly>
                                <small class="text-muted" style="font-size: 10px;">* Sistem tarafından otomatik üretilmiştir.</small>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm text-danger">Müşteri Adı:*</label>
                            <div class="col-sm-8"><input name="name" class="form-control form-control-sm" type="text" required></div>
                        </div>
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Firma Ünvanı:</label>
                            <div class="col-sm-8"><input name="official_title" class="form-control form-control-sm" type="text"></div>
                        </div>
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Müşteri Tipi:</label>
                            <div class="col-sm-8">
                                <select name="customer_type" class="form-select form-select-sm">
                                    <option value="">Seçiniz</option>
                                    @foreach($types as $type) <option value="{{ $type->value }}">{{ $type->label }}</option> @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Kategori:</label>
                            <div class="col-sm-8">
                                <select name="category" class="form-select form-select-sm">
                                    <option value="">Seçiniz</option>
                                    @foreach($categories as $cat) <option value="{{ $cat->value }}">{{ $cat->label }}</option> @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Sektör:</label>
                            <div class="col-sm-8">
                                <select name="sector" class="form-select form-select-sm">
                                    <option value="">Seçiniz</option>
                                    @foreach($sectors as $s) <option value="{{ $s->value }}">{{ $s->label }}</option> @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2 text-area-row">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Açıklama:</label>
                            <div class="col-sm-8"><textarea name="description" class="form-control form-control-sm" rows="3"></textarea></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card shadow-none border mb-4">
                    <div class="card-header bg-dark text-white py-1 small">İLETİŞİM BİLGİLERİ</div>
                    <div class="card-body p-3">
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm text-danger">Telefon:*</label>
                            <div class="col-sm-8"><input name="phone1" class="form-control form-control-sm" type="text" required></div>
                        </div>
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Email:</label>
                            <div class="col-sm-8"><input name="email" class="form-control form-control-sm" type="email"></div>
                        </div>
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Şehir:</label>
                            <div class="col-sm-8">
                                <select name="city" class="form-select form-select-sm">
                                    <option value="">Seçiniz</option>
                                    @foreach($cities as $city) <option value="{{ $city->value }}">{{ $city->label }}</option> @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Adres Satırı 1:</label>
                            <div class="col-sm-8"><textarea name="address1" class="form-control form-control-sm" rows="2"></textarea></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card shadow-none border mb-4">
                    <div class="card-header bg-dark text-white py-1 small">FİNANS BİLGİLERİ</div>
                    <div class="card-body p-3">
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Vergi Dairesi:</label>
                            <div class="col-sm-8"><input name="tax_office" class="form-control form-control-sm" type="text"></div>
                        </div>
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Vergi Numarası:</label>
                            <div class="col-sm-8"><input name="tax_number" class="form-control form-control-sm" type="text"></div>
                        </div>
                    </div>
                </div>
                <div class="card shadow-none border">
                    <div class="card-header bg-dark text-white py-1 small">SOSYAL MEDYA</div>
                    <div class="card-body p-3">
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">LinkedIn:</label>
                            <div class="col-sm-8"><input name="linkedin" class="form-control form-control-sm" type="text"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-2 border-top pt-3">
            <button type="submit" class="btn btn-success btn-sm px-5 shadow-sm">
                <i class="me-1" data-feather="save"></i> Kaydet
            </button>
            <button type="reset" class="btn btn-primary btn-sm px-5 shadow-sm">
                <i class="me-1" data-feather="plus-circle"></i> Yeni Kayıt
            </button>
        </div>
    </form>
</div>
@endsection