@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-edit me-2 text-warning"></i>Görevi Düzenle</h1>
        <a href="{{ route('admin.tasks.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Listeye Dön
        </a>
    </div>

    <form action="{{ route('admin.tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            {{-- SOL KOLON: GÖREV BİLGİLERİ --}}
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-light border-left-warning">
                        <h6 class="m-0 font-weight-bold text-primary">GÖREV BİLGİLERİ</h6>
                    </div>
                    <div class="card-body">
                        {{-- Görev Tanımı --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-danger">Görev Tanımı:*</label>
                            <input type="text" name="title" class="form-control" required value="{{ old('title', $task->title) }}">
                        </div>

                        {{-- Görevi Atayan (Readonly - Değişmez) --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Görevi Atayan:</label>
                            <input type="text" class="form-control bg-light" value="{{ $task->creator->name ?? '-' }}" readonly>
                        </div>

                        {{-- Tip ve Durum --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Görev Tipi:</label>
                                <select name="type" class="form-select select2">
                                    <option value="">Seçiniz...</option>
                                    @foreach($taskTypes as $type)
                                        <option value="{{ $type->label }}" {{ $task->type == $type->label ? 'selected' : '' }}>
                                            {{ $type->label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-danger">Görev Durumu:*</label>
                                <select name="status" class="form-select select2" required>
                                    @foreach($taskStatuses as $status)
                                        <option value="{{ $status->label }}" {{ $task->status == $status->label ? 'selected' : '' }}>
                                            {{ $status->label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Tarihler --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-danger">Görev Başlangıç:*</label>
                            <input type="datetime-local" name="start_date" class="form-control" required 
                                   value="{{ $task->start_date ? $task->start_date->format('Y-m-d\TH:i') : '' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Tahmini Bitiş Tarihi:</label>
                            <input type="datetime-local" name="due_date" class="form-control"
                                   value="{{ $task->due_date ? $task->due_date->format('Y-m-d\TH:i') : '' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Hatırlatma Tarihi:</label>
                            <input type="datetime-local" name="reminder_date" class="form-control"
                                   value="{{ $task->reminder_date ? $task->reminder_date->format('Y-m-d\TH:i') : '' }}">
                        </div>

                        {{-- Öncelik --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Görev Önceliği:</label>
                            <select name="priority" class="form-select">
                                @foreach($taskPriorities as $priority)
                                    <option value="{{ $priority->label }}" {{ $task->priority == $priority->label ? 'selected' : '' }}>
                                        {{ $priority->label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Sorumlular (Multi Select - Check Relation) --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Sorumlu Kişiler:</label>
                            <select name="responsibles[]" class="form-select select2" multiple required>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" 
                                        {{ $task->responsibles->contains($user->id) ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Bilgilenecekler (Multi Select - Check Relation) --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Bilgilenecek Kişiler (CC):</label>
                            <select name="observers[]" class="form-select select2" multiple>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ $task->observers->contains($user->id) ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ORTA KOLON: AÇIKLAMA --}}
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-light border-left-warning">
                        <h6 class="m-0 font-weight-bold text-warning">GÖREVİN AÇIKLAMASI</h6>
                    </div>
                    <div class="card-body p-0">
                        <textarea name="description" id="taskDescription" class="form-control border-0" style="height: 600px; resize: none;">{{ old('description', $task->description) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- SAĞ KOLON: İLİŞKİLENDİRME VE DETAYLAR --}}
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-light border-left-info">
                        <h6 class="m-0 font-weight-bold text-info">DİĞER BİLGİLER & BAĞLANTILAR</h6>
                    </div>
                    <div class="card-body">
                        {{-- Kodlar --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Aktivite Kodu:</label>
                            <input type="text" class="form-control bg-light" value="{{ $task->code }}" readonly>
                        </div>

                        {{-- İlişkiler --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Bağlı Müşteri:</label>
                            <select name="customer_id" class="form-select select2">
                                <option value="">Müşteri Seçiniz...</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->id }}" {{ $task->customer_id == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Bağlı Teklif:</label>
                            <select name="offer_id" class="form-select select2">
                                <option value="">Teklif Seçiniz...</option>
                                @foreach($offers as $o)
                                    <option value="{{ $o->id }}" {{ $task->offer_id == $o->id ? 'selected' : '' }}>
                                        {{ $o->offer_no }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Bağlı Plan:</label>
                            <select name="measurement_plan_id" class="form-select select2">
                                <option value="">Plan Seçiniz...</option>
                                @foreach($plans as $p)
                                    <option value="{{ $p->id }}" {{ $task->measurement_plan_id == $p->id ? 'selected' : '' }}>
                                        {{ $p->plan_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <hr>

                        {{-- İlerleme ve Bitiş --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Tamamlanan (%):</label>
                            <div class="d-flex align-items-center">
                                <input type="range" class="form-range flex-grow-1 me-2" min="0" max="100" step="10" id="progressRange" name="progress" value="{{ $task->progress }}">
                                <span class="badge bg-primary" id="progressValue">{{ $task->progress }}%</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Gerçekleşen Bitiş:</label>
                            <input type="datetime-local" name="actual_end_date" class="form-control"
                                   value="{{ $task->actual_end_date ? $task->actual_end_date->format('Y-m-d\TH:i') : '' }}">
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="is_calendar" id="isCalendar" {{ $task->is_calendar ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold small" for="isCalendar">
                                Ajandaya Ekle
                            </label>
                        </div>

                    </div>
                </div>
                
                {{-- GÜNCELLE BUTONU --}}
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-warning btn-lg shadow text-white">
                        <i class="fas fa-save me-2"></i> GÖREVİ GÜNCELLE
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Select2 Başlat
        $('.select2').select2({ theme: 'bootstrap-5', width: '100%' });

        // Range Slider Değerini Göster
        $('#progressRange').on('input', function() {
            $('#progressValue').text($(this).val() + '%');
        });
    });
</script>
@endpush