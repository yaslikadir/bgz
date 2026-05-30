@extends('layouts.admin')
@section('title', 'Veri Robotları')

@section('content')
<div class="container-fluid px-4 mt-4">
    <h1 class="mb-4">Veri Robotları Yönetimi</h1>
    
    <div class="row">
        @foreach($bots as $bot)
        <div class="col-lg-6 mb-4">
            <div class="card h-100 border-start-lg border-start-{{ $bot['color'] }} shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title text-{{ $bot['color'] }} mb-0">{{ $bot['name'] }}</h5>
                        <span class="badge bg-{{ $bot['color'] }}">{{ $bot['status'] }}</span>
                    </div>
                    <p class="text-muted small">{{ $bot['description'] }}</p>
                    
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="border rounded p-2 text-center bg-light">
                                <small class="d-block text-muted">Toplam Veri</small>
                                <span class="fw-bold">{{ $bot['total_data'] }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-2 text-center bg-light">
                                <small class="d-block text-muted">Son İşlem</small>
                                <span class="fw-bold">{{ $bot['last_run'] ? \Carbon\Carbon::parse($bot['last_run'])->diffForHumans() : '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('admin.bots.run', $bot['key']) }}" method="POST">
                        @csrf
                        
                        @if($bot['has_date_filter'])
                        <div class="mb-3">
                            <label class="small text-muted mb-1">Şu tarihten sonrasını çek:</label>
                            <input type="date" name="start_date" class="form-control form-control-sm">
                        </div>
                        @endif

                        <div class="d-grid">
                            <button type="submit" class="btn btn-outline-{{ $bot['color'] }}">
                                <i class="fas fa-sync-alt me-1"></i> Şimdi Tara
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection