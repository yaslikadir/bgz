@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="card shadow-none border">
        <div class="card-header bg-dark text-white py-2 d-flex justify-content-between align-items-center">
            <h6 class="m-0">Kapsam Tipleri</h6>
            <button type="button" class="btn btn-xs btn-success" id="addRow">
                <i class="me-1" data-feather="plus"></i> Yeni Ekle
            </button>
        </div>
        <div class="card-body p-0">
            <form id="bulkForm">
                @csrf
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0 small align-middle" id="scopeTable">
                        <thead class="bg-light">
                            <tr>
                                <th width="50" class="text-center text-danger">Sil</th>
                                <th>Kapsam Tipi</th>
                                <th width="200">Kod</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($types as $type)
                            <tr>
                                <td class="text-center">
                                    <button type="button" class="btn btn-link text-danger p-0 delete-btn" data-id="{{ $type->id }}">
                                        <i data-feather="trash-2" style="width: 14px;"></i>
                                    </button>
                                </td>
                                <td class="p-0">
                                    <input type="text" name="items[{{ $type->id }}][name]" class="form-control form-control-sm border-0 rounded-0" value="{{ $type->name }}" required>
                                </td>
                                <td class="p-0">
                                    <input type="text" name="items[{{ $type->id }}][code]" class="form-control form-control-sm border-0 rounded-0" value="{{ $type->code }}">
                                </td>
                            </tr>
                            @empty
                            <tr id="empty-row">
                                <td colspan="3" class="text-center py-4 text-muted">Henüz kayıt bulunamadı. Yeni butonuna basarak ekleme yapabilirsiniz.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="bg-light p-3 border-top text-center">
                    <button type="button" class="btn btn-sm btn-success px-5 shadow-sm" id="saveAll">
                        <i class="me-1" data-feather="save"></i> Değişiklikleri Kaydet
                    </button>
                    <a href="{{ route('admin.scope-types.index') }}" class="btn btn-sm btn-outline-danger px-4 ms-2">İptal Et</a>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Gizli Silme Formu --}}
<form id="deleteForm" method="POST" style="display:none;">
    @csrf 
    @method('DELETE')
</form>

@endsection

@push('scripts')
{{-- ÖNEMLİ: Axios kütüphanesini buraya dahil ediyoruz --}}
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
    $(document).ready(function() {
        let newId = 0;

        // --- Yeni Satır Ekleme ---
        $('#addRow').on('click', function() {
            // Eğer "kayıt yok" yazısı varsa kaldır
            $('#empty-row').remove();
            
            newId++;
            let row = `
            <tr class="table-warning">
                <td class="text-center text-muted small">Yeni</td>
                <td class="p-0">
                    <input type="text" name="items[new_${newId}][name]" class="form-control form-control-sm border-0 rounded-0 shadow-none bg-light" placeholder="Kapsam adı..." required>
                </td>
                <td class="p-0">
                    <input type="text" name="items[new_${newId}][code]" class="form-control form-control-sm border-0 rounded-0 shadow-none bg-light" placeholder="Kod...">
                </td>
            </tr>`;
            $('#scopeTable tbody').append(row);
        });

        // --- Toplu Kayıt İşlemi ---
        $('#saveAll').on('click', function() {
            const btn = $(this);
            const originalContent = btn.html();
            const form = document.getElementById('bulkForm');
            const formData = new FormData(form);

            // Butonu kilitle ve yükleniyor yap
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Kaydediliyor...');

            axios.post('{{ route("admin.scope-types.bulkUpdate") }}', formData)
                .then(response => {
                    if(response.data.success) {
                        // Başarılı uyarısı ve sayfa yenileme
                        window.location.reload();
                    } else {
                        alert('Hata: ' + response.data.message);
                        btn.prop('disabled', false).html(originalContent);
                    }
                })
                .catch(error => {
                    console.error('Hata Detayı:', error);
                    let msg = 'Sunucu hatası oluştu!';
                    if (error.response && error.response.data.message) {
                        msg = error.response.data.message;
                    }
                    alert(msg);
                    btn.prop('disabled', false).html(originalContent);
                });
        });

        // --- Tekli Silme İşlemi ---
        $(document).on('click', '.delete-btn', function() {
            if(confirm('Bu kapsam tipini silmek istediğinize emin misiniz?')) {
                let id = $(this).data('id');
                let url = '{{ route("admin.scope-types.destroy", ":id") }}'.replace(':id', id);
                $('#deleteForm').attr('action', url).submit();
            }
        });
        
        // Feather ikonlarını başlat
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    });
</script>
@endpush