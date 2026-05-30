@extends('layouts.admin') {{-- Kendi ana layout adınıza göre değiştirin --}}

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-database me-2"></i> Sistem Yedekleme Yönetimi</h5>
                    
                    <form action="{{ route('admin.backups.create') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="button" class="btn btn-info btn-sm text-white" data-bs-toggle="modal" data-bs-target="#logModal" id="btnRefreshLogs">
    <i class="fas fa-terminal me-1"></i> Son İşlem Detayları
</button>
                        <button type="submit" class="btn btn-light btn-sm text-primary fw-bold" onclick="return confirm('Yedekleme işlemi başlatılacak. Devam etmek istiyor musunuz?')">
                            <i class="fas fa-sync-alt me-1"></i> Şimdi Yedek Al
                        </button>
                    </form>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="alert alert-info border-0">
                        <i class="fas fa-cloud me-2"></i> Yedekleriniz otomatik olarak <strong> (ISO 27001 Uyumlu)</strong> alanına şifrelenmiş ZIP formatında aktarılmaktadır.
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Dosya Adı</th>
                                    <th>Dosya Boyutu</th>
                                    <th>Oluşturulma Tarihi</th>
                                    <th class="text-end" style="width: 150px;">İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($backups as $backup)
                                <tr>
                                    <td><i class="fas fa-file-archive text-warning me-2"></i>{{ $backup['file_name'] }}</td>
                                    <td><span class="badge bg-secondary">{{ $backup['file_size'] }}</span></td>
                                    <td>{{ $backup['last_modified'] }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.backups.download', $backup['file_name']) }}" class="btn btn-sm btn-success" title="İndir">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        
                                        <form action="{{ route('admin.backups.destroy', $backup['file_name']) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bu yedeği kalıcı olarak silmek istediğinize emin misiniz?')" title="Sil">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i>
                                        <p>Henüz bir yedek bulunmuyor.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="logModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Sistem İşlem Logları</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-black">
                <pre id="logOutput" class="text-success p-2" style="height: 400px; overflow-y: scroll; font-size: 12px;"></pre>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('btnRefreshLogs').addEventListener('click', function() {
    fetch("{{ route('admin.backups.logs') }}")
        .then(response => response.json())
        .then(data => {
            document.getElementById('logOutput').innerText = data.output;
            // Scroll'u en alta çek
            const logBox = document.getElementById('logOutput');
            logBox.scrollTop = logBox.scrollHeight;
        });
});
</script>

@endsection