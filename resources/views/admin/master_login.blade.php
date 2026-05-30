@extends('layouts.admin')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="card border-0 shadow-lg" style="max-width: 400px; width: 100%;">
        <div class="card-body p-5 text-center">
            
            <div class="mb-4">
                <i class="fas fa-user-shield fa-4x text-primary mb-3"></i>
                <h4 class="fw-bold">Yüksek Güvenlikli Alan</h4>
                <p class="text-muted small">Bu sayfaya erişmek için ana yönetici (Master) şifresi gereklidir.</p>
            </div>

            <form action="{{ route('admin.master.verify') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <input type="password" name="password" class="form-control form-control-lg text-center" placeholder="Şifreyi Giriniz" required autofocus>
                </div>
                
                <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">
                    <i class="fas fa-unlock me-2"></i> Kilidi Aç
                </button>
            </form>

        </div>
    </div>
</div>
@endsection