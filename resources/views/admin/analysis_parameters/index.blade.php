@extends('layouts.admin')
@section('title', 'Analiz Tanımlama ve Planlama')

@push('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
<div class="container-fluid px-4 mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-vial me-2 text-primary"></i>Analiz Tanımlama & Kütüphane
        </h1>
        <div>
            <button class="btn btn-outline-secondary me-2" data-bs-toggle="modal" data-bs-target="#unitModal">
                <i class="fas fa-ruler-combined me-1"></i> Birim Ekle
            </button>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="fas fa-plus-circle me-1"></i> Yeni Analiz Tanımla
            </button>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tanımlı Analiz Parametreleri</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle dt-table" width="100%">
                    <thead class="bg-light">
                        <tr>
                            <th>Analiz Adı</th>
                            <th>Metot / Standart</th>
                            <th>Birim</th>
                            <th>Limitler (Min-Max)</th>
                            <th>Süre (Gün)</th>
                            <th>Durum</th>
                            <th width="100">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($parameters as $p)
                        <tr>
                            <td>
                                <span class="fw-bold">{{ $p->name }}</span>
                                @if($p->is_accredited)
                                    <span class="badge bg-success ms-1" title="Akredite Analiz"><i class="fas fa-certificate"></i></span>
                                @endif
                            </td>
                            <td>
                                <div class="small fw-bold">{{ $p->method_name ?? '-' }}</div>
                                <div class="small text-muted">{{ $p->standard_ref ?? '' }}</div>
                            </td>
                            <td>{{ $p->unit->symbol ?? '-' }}</td>
                            <td>
                                @if($p->limit_min || $p->limit_max)
                                    <span class="badge bg-light text-dark border">
                                        {{ $p->limit_min ?? '0' }} - {{ $p->limit_max ?? '∞' }}
                                    </span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info text-dark"><i class="fas fa-clock me-1"></i> {{ $p->tat }} Gün</span>
                            </td>
                            <td class="text-center">
                                @if($p->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Pasif</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning text-white btn-edit" 
                                    data-val="{{ json_encode($p) }}" title="Düzenle">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.analysis-parameters.destroy', $p->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Silmek istediğinize emin misiniz?')" title="Sil">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- 1. ANALİZ EKLEME MODALI --}}
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('admin.analysis-parameters.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Yeni Analiz Parametresi Tanımla</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        {{-- Temel Bilgiler --}}
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Analiz Adı <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Örn: Kimyasal Oksijen İhtiyacı (KOİ)" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kullanılan Metot</label>
                            <input type="text" name="method_name" class="form-control" placeholder="Örn: SM 5220 B">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Birim</label>
                            <select name="unit_id" class="form-select">
                                <option value="">Seçiniz...</option>
                                @foreach($units as $u) <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->symbol }})</option> @endforeach
                            </select>
                        </div>

                        <hr class="my-2">
                        
                        {{-- Standart ve Limitler --}}
                        <div class="col-md-12">
                            <h6 class="text-primary small fw-bold">REFERANS VE LİMİTLER</h6>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Referans Standart</label>
                            <input type="text" name="standard_ref" class="form-control form-control-sm" placeholder="Örn: TS 266">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Alt Limit (Min)</label>
                            <input type="text" name="limit_min" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Üst Limit (Max)</label>
                            <input type="text" name="limit_max" class="form-control form-control-sm">
                        </div>

                        <hr class="my-2">

                        {{-- Planlama --}}
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Analiz Süresi (Gün)</label>
                            <input type="number" name="tat" class="form-control" value="3" min="1" required>
                            <div class="form-text small">Raporlama için tahmini süre.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Birim Fiyat (₺)</label>
                            <input type="number" name="price" class="form-control" step="0.01" value="0.00">
                        </div>
                        <div class="col-md-4 pt-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_accredited" id="accCheck">
                                <label class="form-check-label fw-bold" for="accCheck">Akredite Analiz (TURKAK)</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary w-100">KAYDET</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- 2. DÜZENLEME MODALI --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="editForm"> @csrf 
            <input type="hidden" name="id" id="edit_id">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title text-dark">Analizi Düzenle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    {{-- Edit formu Create ile aynı yapıda, ID'ler farklı --}}
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Analiz Adı</label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Metot</label>
                            <input type="text" name="method_name" id="edit_method_name" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Birim</label>
                            <select name="unit_id" id="edit_unit_id" class="form-select">
                                <option value="">Seçiniz...</option>
                                @foreach($units as $u) <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->symbol }})</option> @endforeach
                            </select>
                        </div>
                        {{-- Limitler --}}
                        <div class="col-md-4">
                            <label class="form-label small">Referans Std.</label>
                            <input type="text" name="standard_ref" id="edit_standard_ref" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Min</label>
                            <input type="text" name="limit_min" id="edit_limit_min" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Max</label>
                            <input type="text" name="limit_max" id="edit_limit_max" class="form-control form-control-sm">
                        </div>
                        {{-- Diğer --}}
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Süre (Gün)</label>
                            <input type="number" name="tat" id="edit_tat" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Fiyat</label>
                            <input type="number" name="price" id="edit_price" class="form-control" step="0.01">
                        </div>
                        <div class="col-md-4 pt-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_accredited" id="edit_is_accredited">
                                <label class="form-check-label fw-bold" for="edit_is_accredited">Akredite</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-warning text-dark fw-bold" id="btnUpdate">GÜNCELLE</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- 3. BİRİM EKLEME MODALI (HIZLI) --}}
<div class="modal fade" id="unitModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <form action="{{ route('admin.analysis-parameters.store-unit') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-secondary text-white">
                    <h5 class="modal-title small">Yeni Birim</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label>Birim Adı</label>
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="Miligram/Litre">
                    </div>
                    <div class="mb-2">
                        <label>Sembol</label>
                        <input type="text" name="symbol" class="form-control form-control-sm" placeholder="mg/L">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-secondary btn-sm w-100">Kaydet</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('.dt-table').DataTable({ "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" } });

        // Düzenleme Butonu İşlevi
        $('.btn-edit').click(function() {
            let data = $(this).data('val');
            
            // Verileri Edit Modalına Doldur
            $('#edit_id').val(data.id);
            $('#edit_name').val(data.name);
            $('#edit_method_name').val(data.method_name);
            $('#edit_unit_id').val(data.unit_id);
            $('#edit_standard_ref').val(data.standard_ref);
            $('#edit_limit_min').val(data.limit_min);
            $('#edit_limit_max').val(data.limit_max);
            $('#edit_tat').val(data.tat);
            $('#edit_price').val(data.price);
            $('#edit_is_accredited').prop('checked', data.is_accredited == 1);

            $('#editModal').modal('show');
        });

        // AJAX Güncelleme
        $('#btnUpdate').click(function() {
            let form = $('#editForm');
            $.ajax({
                url: "{{ route('admin.analysis-parameters.update') }}",
                type: "POST",
                data: form.serialize(),
                success: function(response) {
                    $('#editModal').modal('hide');
                    location.reload(); // Sayfayı yenile (Basit çözüm)
                },
                error: function() {
                    alert('Hata oluştu!');
                }
            });
        });
    });
</script>
@endpush