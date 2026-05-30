@extends('layouts.admin')

@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xl px-4">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title text-primary">
                        <div class="page-header-icon"><i data-feather="user-plus"></i></div>
                        Yeni Kullanıcı Tanımlama
                    </h1>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-xl px-4">
    <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            {{-- SOL KOLON: Kullanıcı Bilgileri --}}
            <div class="col-xl-4">
                <div class="card mb-4 shadow-sm border-start-lg border-start-primary">
                    <div class="card-header text-primary text-uppercase small fw-700">Kullanıcı Bilgileri</div>
                    <div class="card-body">
                        <div class="mb-2">
                            <label class="small mb-1">Ad & Soyad:*</label>
                            <input class="form-control form-control-sm" name="name" type="text" required value="{{ old('name') }}">
                        </div>
                        <div class="mb-2">
                            <label class="small mb-1">Kullanıcı Adı:*</label>
                            <input class="form-control form-control-sm" name="username" type="text" required value="{{ old('username') }}">
                        </div>
                        <div class="row gx-2">
                            <div class="col-md-6 mb-2">
                                <label class="small mb-1">Şifre:*</label>
                                <input class="form-control form-control-sm" name="password" type="password" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="small mb-1">Şifre (Tekrar):*</label>
                                <input class="form-control form-control-sm" name="password_confirmation" type="password" required>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="small mb-1">Kullanıcı Tipi (Rol):*</label>
                            <select name="role" class="form-select" required>
                                <option value="">Seçiniz...</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}">
                                        @if($role->name == 'admin') Sistem Yöneticisi
                                        @elseif($role->name == 'manager') Laboratuvar Müdürü
                                        @elseif($role->name == 'quality_manager') Kalite Yöneticisi
                                        @elseif($role->name == 'analyst') Analist / Personel
                                        @elseif($role->name == 'sample_officer') Numune Kabul Sorumlusu
                                        @else {{ ucfirst($role->name) }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-2">
                            <label class="small mb-1 text-primary fw-bold">Bağlı Olduğu Departman:*</label>
                            <select class="form-select form-select-sm border-primary" name="department_id" required>
                                <option value="">Departman Seçiniz</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }} ({{ $dept->code }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted small">Personelin "Grup Yetkisi" bu seçime göre çalışacaktır.</small>
                        </div>

                        <div class="mb-2">
                            <label class="small mb-1">Email:*</label>
                            <input class="form-control form-control-sm" name="email" type="email" required value="{{ old('email') }}">
                        </div>
                        <div class="mb-2">
                            <label class="small mb-1">Ünvan:*</label>
                            <input class="form-control form-control-sm" name="title" type="text" required value="{{ old('title') }}">
                        </div>
                        <div class="mb-2">
                            <label class="small mb-1">Kullanıcı Kodu:</label>
                            <input class="form-control form-control-sm" name="user_code" type="text" value="{{ old('user_code') }}">
                        </div>
                        <div class="row gx-2">
                            <div class="col-md-6 mb-2">
                                <label class="small mb-1">Ev Telefonu:</label>
                                <input class="form-control form-control-sm" name="home_phone" type="tel" value="{{ old('home_phone') }}">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="small mb-1">Cep Telefonu:</label>
                                <input class="form-control form-control-sm" name="mobile_phone" type="tel" value="{{ old('mobile_phone') }}">
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="small mb-1">Ev Adresi:</label>
                            <textarea class="form-control form-control-sm" name="address" rows="2">{{ old('address') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ORTA KOLON: Diğer Bilgiler --}}
            <div class="col-xl-5">
                <div class="card mb-4 shadow-sm border-start-lg border-start-danger">
                    <div class="card-header text-danger text-uppercase small fw-700">Özlük & Diğer Bilgiler</div>
                    <div class="card-body">
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Cinsiyet:*</label>
                            <div class="col-sm-8">
                                 <select class="form-select form-select-sm" name="gender" required>
                                    <option value="">Seçiniz</option>
                                    <option value="Bay" {{ (old('gender') == 'Bay') ? 'selected' : '' }}>Bay</option>
                                    <option value="Bayan" {{ (old('gender') == 'Bayan') ? 'selected' : '' }}>Bayan</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Doğum Yeri:</label>
                            <div class="col-sm-8"><input class="form-control form-control-sm" name="birth_place" type="text" value="{{ old('birth_place') }}"></div>
                        </div>

                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Doğum Tarihi:</label>
                            <div class="col-sm-8"><input class="form-control form-control-sm" name="birth_date" type="date" value="{{ old('birth_date') }}"></div>
                        </div>

                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">İşe Giriş Tarihi:</label>
                            <div class="col-sm-8"><input class="form-control form-control-sm" name="hire_date" type="date" value="{{ old('hire_date') }}"></div>
                        </div>

                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Kimlik No:</label>
                            <div class="col-sm-8"><input class="form-control form-control-sm" name="tc_no" type="text" maxlength="11" value="{{ old('tc_no') }}"></div>
                        </div>

                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Kan Grubu:</label>
                            <div class="col-sm-8">
                                <select class="form-select form-select-sm" name="blood_group">
                                    <option value="">Seçiniz</option>
                                    @foreach($bloodGroups as $group)
                                        <option value="{{ $group->key }}">{{ $group->value }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Eğitim Durumu:</label>
                            <div class="col-sm-8">
                                <select class="form-select form-select-sm" name="education_status">
                                    <option value="">Seçiniz</option>
                                    @foreach($educationList as $edu)
                                        <option value="{{ $edu->key }}">{{ $edu->value }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Medeni Hali:</label>
                            <div class="col-sm-8">
                                <select class="form-select form-select-sm" name="marital_status">
                                    <option value="">Seçiniz</option>
                                    @foreach($maritalStatusList as $status)
                                        <option value="{{ $status->key }}">{{ $status->value }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Banka Hesap No:</label>
                            <div class="col-sm-8"><input class="form-control form-control-sm" name="bank_account" type="text" value="{{ old('bank_account') }}"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SAĞ KOLON: Resim ve İmza --}}
            <div class="col-xl-3">
                <div class="card mb-4 shadow-sm border-start-lg border-start-warning">
                    <div class="card-header text-warning text-uppercase small fw-700">Görsel Materyaller</div>
                    <div class="card-body text-center">
                        <label class="small mb-2 fw-bold d-block">Profil Resmi</label>
                        <div class="mb-3">
                            {{-- Varsayılan Avatar --}}
                            <img class="img-account-profile rounded-circle border shadow-sm mb-3" 
                                 src="{{ asset('assets/img/illustrations/profiles/profile-1.png') }}" 
                                 style="width: 120px; height: 120px; object-fit: cover;">
                            
                            <input type="file" name="profile_photo" class="form-control form-control-sm">
                        </div>
                        
                        <hr class="my-4">
                        
                        <label class="small mb-2 fw-bold d-block">İmza & Kaşe</label>
                        <div class="mb-2">
                            <div class="border rounded bg-light d-flex align-items-center justify-content-center mb-2" style="height: 80px; border-style: dashed !important;">
                                <i data-feather="edit-3" class="text-muted"></i>
                            </div>
                            <input type="file" name="signature_stamp" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mb-5">
            <button class="btn btn-success px-5 shadow-sm" type="submit">
                <i class="me-1" data-feather="check-circle"></i> Kullanıcıyı Kaydet
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-primary px-4 shadow-sm">
                <i class="me-1" data-feather="list"></i> Listeye Dön
            </a>
            <button class="btn btn-danger px-4 shadow-sm" type="reset">
                <i class="me-1" data-feather="refresh-ccw"></i> Temizle
            </button>
        </div>
    </form>
</div>
@endsection