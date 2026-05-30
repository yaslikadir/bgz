@extends('layouts.admin')

@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xl px-4">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title text-primary">
                        <div class="page-header-icon"><i data-feather="user-check"></i></div>
                        Kullanıcı Düzenle: {{ $user->name }}
                    </h1>
                </div>
                <div class="col-12 col-xl-auto mb-3">
                    <a class="btn btn-sm btn-light text-primary shadow-sm border" href="{{ route('admin.users.index') }}">
                        <i class="me-1" data-feather="arrow-left"></i> Listeye Dön
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-xl px-4">
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            {{-- SOL KOLON: Kullanıcı Bilgileri --}}
            <div class="col-xl-4">
                <div class="card mb-4 shadow-sm border-start-lg border-start-primary">
                    <div class="card-header text-primary text-uppercase small fw-700">Kullanıcı Bilgileri</div>
                    <div class="card-body">
                        <div class="mb-2">
                            <label class="small mb-1">Ad & Soyad:*</label>
                            <input class="form-control form-control-sm" name="name" type="text" value="{{ $user->name }}" required>
                        </div>
                        <div class="mb-2">
                            <label class="small mb-1">Kullanıcı Adı:*</label>
                            <input class="form-control form-control-sm" name="username" type="text" value="{{ $user->username }}" required>
                        </div>
                        <div class="row gx-2">
                            <div class="col-md-6 mb-2">
                                <label class="small mb-1">Yeni Şifre:</label>
                                <input class="form-control form-control-sm" name="password" type="password" placeholder="Değişmeyecekse boş bırakın">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="small mb-1">Şifre (Tekrar):</label>
                                <input class="form-control form-control-sm" name="password_confirmation" type="password">
                            </div>
                        </div>

                        {{-- DÜZELTİLEN ALAN: Rol Seçimi --}}
                        <div class="mb-2">
                            <label class="small mb-1">Kullanıcı Tipi (Rol):*</label>
                            <select name="role" class="form-select" required>
                                <option value="">Seçiniz...</option>
                                @foreach($roles as $role)
                                    {{-- Spatie Permission Paketi Kullanıyorsanız: --}}
                                    <option value="{{ $role->name }}" 
                                        {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                        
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
                                    <option value="{{ $dept->id }}" {{ $user->department_id == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }} ({{ $dept->code }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted" style="font-size: 0.65rem;">Level 2 yetki grubu bu departmana göre filtrelenir.</small>
                        </div>

                        <div class="mb-2">
                            <label class="small mb-1">Email:*</label>
                            <input class="form-control form-control-sm" name="email" type="email" value="{{ $user->email }}" required>
                        </div>
                        <div class="mb-2">
                            <label class="small mb-1">Ünvan:*</label>
                            <input class="form-control form-control-sm" name="title" type="text" value="{{ $user->title }}" required>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ORTA KOLON: Özlük Bilgileri --}}
            <div class="col-xl-5">
                <div class="card mb-4 shadow-sm border-start-lg border-start-danger">
                    <div class="card-header text-danger text-uppercase small fw-700">Özlük & Diğer Bilgiler</div>
                    <div class="card-body">
                        {{-- DİNAMİK CİNSİYET --}}
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Cinsiyet:*</label>
                            <div class="col-sm-8">
                                <select class="form-select form-select-sm" name="gender" required>
                                    <option value="">Seçiniz</option>
                                    <option value="Bay" {{ (old('gender', $user->gender) == 'Bay') ? 'selected' : '' }}>Bay</option>
                                    <option value="Bayan" {{ (old('gender', $user->gender) == 'Bayan') ? 'selected' : '' }}>Bayan</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">TC Kimlik No:</label>
                            <div class="col-sm-8"><input class="form-control form-control-sm" name="tc_no" type="text" value="{{ $user->tc_no }}"></div>
                        </div>

                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">İşe Giriş Tarihi:</label>
                            <div class="col-sm-8"><input class="form-control form-control-sm" name="hire_date" type="date" value="{{ $user->hire_date ? \Carbon\Carbon::parse($user->hire_date)->format('Y-m-d') : '' }}"></div>
                        </div>

                        {{-- DİNAMİK KAN GRUBU --}}
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Kan Grubu:</label>
                            <div class="col-sm-8">
                                <select class="form-select form-select-sm" name="blood_group">
                                    <option value="">Seçiniz</option>
                                    @foreach($bloodGroups as $group)
                                        <option value="{{ $group->value }}" {{ $user->blood_group == $group->value ? 'selected' : '' }}>
                                            {{ $group->label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- DİNAMİK EĞİTİM DURUMU --}}
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Eğitim Durumu:</label>
                            <div class="col-sm-8">
                                <select class="form-select form-select-sm" name="education_status">
                                    <option value="">Seçiniz</option>
                                    @foreach($educationList as $edu)
                                        <option value="{{ $edu->value }}" {{ $user->education_status == $edu->value ? 'selected' : '' }}>
                                            {{ $edu->label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- DİNAMİK MEDENİ HAL --}}
                        <div class="row mb-2">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Medeni Hali:</label>
                            <div class="col-sm-8">
                                <select class="form-select form-select-sm" name="marital_status">
                                    <option value="">Seçiniz</option>
                                    @foreach($maritalStatusList as $status)
                                        <option value="{{ $status->value }}" {{ $user->marital_status == $status->value ? 'selected' : '' }}>
                                            {{ $status->label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <label class="col-sm-4 col-form-label col-form-label-sm">Ev Adresi:</label>
                            <div class="col-sm-8">
                                <textarea class="form-control form-control-sm" name="address" rows="3">{{ $user->address }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SAĞ KOLON: Görseller --}}
            <div class="col-xl-3">
                <div class="card mb-4 shadow-sm border-start-lg border-start-warning">
                    <div class="card-header text-warning text-uppercase small fw-700">Görsel Materyaller</div>
                    <div class="card-body text-center">
                        <label class="small mb-2 fw-bold d-block">Profil Resmi</label>
                        <div class="mb-3">
                            <img class="img-account-profile rounded-circle border shadow-sm mb-3" 
                                 src="{{ $user->profile_photo_url }}" 
                                 style="width: 120px; height: 120px; object-fit: cover;">
                            
                            <input type="file" name="profile_photo" class="form-control form-control-sm">
                        </div>
                        
                        <hr class="my-4">
                        
                        <label class="small mb-2 fw-bold d-block">İmza & Kaşe</label>
                        <div class="mb-2">
                            @if($user->signature_stamp)
                                <img class="img-fluid rounded border shadow-sm mb-2" src="{{ asset($user->signature_stamp) }}" style="max-height: 80px;">
                            @else
                                <div class="border rounded bg-light d-flex align-items-center justify-content-center mb-2" style="height: 80px; border-style: dashed !important;">
                                    <i data-feather="edit-3" class="text-muted"></i>
                                </div>
                            @endif
                            <input type="file" name="signature_stamp" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-2 mb-5">
            <button class="btn btn-success px-5 shadow-sm" type="submit">
                <i class="me-1" data-feather="save"></i> Bilgileri Güncelle
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-light px-4 shadow-sm border ms-2">İptal Et</a>
        </div>
    </form>
</div>
@endsection