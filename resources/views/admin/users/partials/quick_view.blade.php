<div class="card shadow-sm border h-100">
    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
        <h6 class="m-0 fw-bold text-primary">Personel Detayları</h6>
        <div class="dropdown no-caret">
            <a class="btn btn-transparent-dark btn-icon dropdown-toggle" href="{{ route('admin.users.edit', $user->id) }}"><i data-feather="edit-3"></i></a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 text-center border-end">
                <img class="rounded-circle mb-3 shadow-sm border p-1" src="{{ $user->profile_photo ? asset($user->profile_photo) : asset('assets/img/illustrations/profiles/profile-1.png') }}" style="width: 120px; height: 120px; object-fit: cover;">
                <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
                <p class="text-muted small">{{ $user->title }}</p>
                <div class="badge bg-light text-primary border">Kod: {{ $user->user_code }}</div>
            </div>
            <div class="col-md-8 ps-md-4">
                <div class="row g-3 small">
                    <div class="col-6"><span class="text-muted d-block">E-posta</span><strong>{{ $user->email }}</strong></div>
                    <div class="col-6"><span class="text-muted d-block">Telefon</span><strong>{{ $user->mobile_phone ?? '-' }}</strong></div>
                    <div class="col-6"><span class="text-muted d-block">TC No</span><strong>{{ $user->tc_no ?? '-' }}</strong></div>
                    <div class="col-6"><span class="text-muted d-block">Kan Grubu</span><span class="badge bg-danger-soft text-danger">{{ $user->blood_group ?? '-' }}</span></div>
                    <div class="col-6"><span class="text-muted d-block">İşe Giriş</span><strong>{{ $user->hire_date ? $user->hire_date->format('d.m.Y') : '-' }}</strong></div>
                    
                </div>
                <hr>
                <div class="d-flex gap-2">
                    <a href="mailto:{{ $user->email }}" class="btn btn-sm btn-light border flex-grow-1 shadow-none"><i class="me-1" data-feather="mail"></i> E-posta</a>
                    <a href="tel:{{ $user->mobile_phone }}" class="btn btn-sm btn-light border flex-grow-1 shadow-none"><i class="me-1" data-feather="phone"></i> Ara</a>
                </div>
            </div>
        </div>
    </div>
</div>