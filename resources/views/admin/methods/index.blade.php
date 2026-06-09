@extends('layouts.admin')
@section('title', 'Metot ve Protokol Yönetimi')

@push('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
    <style>
        .small-date { font-size: 0.75rem; color: #6c757d; }
        .control-info { font-size: 0.8rem; line-height: 1.2; }
        .dt-buttons .btn { font-size: 0.85rem; font-weight: 600; margin-right: 5px; }
    </style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-book-medical me-2 text-primary"></i>Metot ve Protokoller
        </h1>
        <div>
             <a href="{{ route('admin.methods.report') }}" target="_blank" class="btn btn-dark shadow-sm fw-bold me-2">
                <i class="fas fa-print me-1"></i> Metot Form Yazdır
            </a>
            <button type="button" class="btn btn-success shadow-sm fw-bold me-2" data-bs-toggle="modal" data-bs-target="#bulkUploadModal">
                <i class="fas fa-file-import me-1"></i> Toplu Veri Yükle
            </button>
            <a href="{{ route('admin.methods.create') }}" class="btn btn-primary shadow-sm fw-bold">
                <i class="fas fa-plus fa-sm text-white-50 me-1"></i> Yeni Metot Tanımla
            </a>
        </div>
    </div>

    {{-- Başarı veya Hata Bildirimleri --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-light">
            <h6 class="m-0 font-weight-bold text-primary">Kayıtlı Metot Listesi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="methodsTable" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th width="40">NO</th>
                            <th>DOKUMAN / METOT ADI</th>
                            <th width="130">Doküman Tarihi / Son Rev. Tarihi</th>
                            <th>Deney Alanı</th>
                            <th>Takip Yöntemi</th>
                            <th>Kontrol Tarihi / Kontrol Eden</th>
                            <th width="60" class="text-center">Sürüm</th>
                            <th width="100" class="text-center">Durum</th>
                            <th width="140" class="text-center">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($methods as $index => $m)
                        <tr class="{{ $m->status == 'Published' ? 'table-success' : ($m->status == 'Archived' ? 'bg-light text-muted' : '') }}">
                            <td class="text-center fw-bold">{{ $index + 1 }}</td>
                            <td>
                                <span class="fw-bold text-primary">{{ $m->code }}</span>  
                                {{ $m->name }}
                                @if($m->technique)   
                                    <small class="text-muted fst-italic">({{ $m->technique }})</small> 
                                @endif
                            </td>
                            <td>
                                <div class="small-date">
                                    <i class="far fa-calendar-alt me-1"></i>{{ $m->document_date ? \Carbon\Carbon::parse($m->document_date)->format('d.m.Y') : '-' }}  
                                    <br>
                                    <i class="fas fa-history me-1"></i>{{ $m->last_revision_date ? \Carbon\Carbon::parse($m->last_revision_date)->format('d.m.Y') : '-' }}
                                </div>
                            </td>
                            <td>{{ $m->experiment_area }}</td>
                            <td>{{ $m->tracking_method }}</td>
                            <td>
                                <div class="control-info">
                                    <strong>{{ $m->control_date ? \Carbon\Carbon::parse($m->control_date)->format('d.m.Y') : '-' }}</strong>  
                                    <br>
                                    <span class="text-muted">{{ $m->controlled_by ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary rounded-pill">v{{ $m->version }}.0</span>
                            </td>
                            <td class="text-center">
                                @if($m->status == 'Draft') <span class="badge bg-warning text-dark">Taslak</span>
                                @elseif($m->status == 'Pending') <span class="badge bg-info text-dark">Onay Bekliyor</span>
                                @elseif($m->status == 'Published') <span class="badge bg-success">Yayında</span>
                                @else <span class="badge bg-secondary">Arşiv</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    {{-- Detay Butonu --}}
                                    <a href="{{ route('admin.methods.show', $m->id) }}" class="btn btn-sm btn-info text-white" title="Detay">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    {{-- Düzenleme Butonu --}}
                                    @if($m->status == 'Draft' || $m->status == 'Pending')
                                        <a href="{{ route('admin.methods.edit', $m->id) }}" class="btn btn-sm btn-warning text-dark" title="Düzenle">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif

                                    {{-- Revizyon Butonu --}}
                                    @if($m->status == 'Published')
                                        <form action="{{ route('admin.methods.revise', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yeni revizyon oluşturulsun mu?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-dark" title="Revizyon">
                                                <i class="fas fa-code-branch"></i>
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Onay Butonu --}}
                                    @if($m->status == 'Pending' && auth()->user()->hasRole('admin'))
                                        <form action="{{ route('admin.methods.approve', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Onaylıyor musunuz?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success text-white" title="Onayla">
                                                <i class="fas fa-check-double"></i>
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Soft Delete (Silme) Butonu --}}
                                    <form action="{{ route('admin.methods.destroy', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bu metot protokolünü silmek istediğinize emin misiniz? (İşlem geri alınabilir arşive kaldırılacaktır)')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Sil">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="bulkUploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Toplu Metot Yükleme</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.methods.bulk-store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info small">
                        Lütfen verilerinizi Excel formatında yükleyiniz.
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Dosya Seçin (.xlsx, .csv)</label>
                        <input type="file" name="file" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
                    <button type="submit" class="btn btn-success">Yüklemeyi Başlat</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#methodsTable').DataTable({
                "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" },
                dom: 'Bfrtip',
                buttons: [
                    { extend: 'excel', text: '<i class="fas fa-file-excel me-1"></i> Excel', className: 'btn btn-success btn-sm' },
                    { extend: 'pdf', text: '<i class="fas fa-file-pdf me-1"></i> PDF', className: 'btn btn-danger btn-sm' },
                    { extend: 'print', text: '<i class="fas fa-print me-1"></i> Yazdır', className: 'btn btn-secondary btn-sm' }
                ],
                "order": [[ 0, "asc" ]],
                "pageLength": 25
            });
        });
    </script>
@endpush