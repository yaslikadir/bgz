@extends('layouts.admin')

@section('content')
<ul class="nav nav-tabs px-4 border-bottom-0 bg-light" id="defTab" role="tablist">
    <li class="nav-item"><a class="nav-link active fw-bold" href="#">Form Sabitleri</a></li>
    <li class="nav-item"><a class="nav-link text-muted" href="#">Müşteri Adres Tipleri</a></li>
    <li class="nav-item"><a class="nav-link text-muted" href="#">Ülke Sabitleri</a></li>
</ul>

<div class="container-fluid px-4 mt-2">
    <div class="d-flex justify-content-end align-items-center mb-3 p-2 bg-light border rounded">
        <button type="button" class="btn btn-sm btn-success px-3 me-2" id="saveAll">Uygula</button>
        <button type="button" class="btn btn-sm btn-outline-secondary me-2">Değişiklikleri Kaydet</button>
        <button type="button" class="btn btn-sm btn-outline-danger">İptal Et</button>
    </div>

    <div class="row">
        <div class="col-xl-3">
            <div class="accordion border shadow-none" id="sidebarMenu">
                @foreach($menuGroups as $title => $subGroups)
                <div class="accordion-item shadow-none border-0 border-bottom">
                    <h2 class="accordion-header">
                        <button class="accordion-button py-2 bg-dark text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ str()->slug($title) }}">
                            {{ $title }}
                        </button>
                    </h2>
                    <div id="collapse{{ str()->slug($title) }}" class="accordion-collapse collapse show">
                        <div class="list-group list-group-flush small">
                            @foreach($subGroups as $key => $label)
                            <a href="?group={{ $key }}" class="list-group-item list-group-item-action {{ $activeGroup == $key ? 'bg-warning-soft fw-bold' : '' }}">
                                <i data-feather="chevron-right" class="me-1"></i> {{ $label }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="col-xl-9">
            <div class="card shadow-none border">
                <form id="bulkForm">
                    @csrf
                    <input type="hidden" name="group_key" value="{{ $activeGroup }}">
                    <table class="table table-sm table-bordered mb-0 align-middle" id="itemsTable">
                        <thead class="bg-success-soft text-success">
                            <tr>
                                <th width="30"><input type="checkbox"></th>
                                <th width="50">#</th>
                                <th width="50">#</th>
                                <th>Sabit Adı</th>
                                <th width="100">Sıra No</th>
                                <th width="120">Renk</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($definitions as $def)
                            <tr>
                                <td><input type="checkbox"></td>
                                <td class="small text-muted">Yeni</td>
                                <td class="text-danger small" style="cursor:pointer">Sil</td>
                                <td><input type="text" name="items[{{ $def->id }}][label]" class="form-control form-control-sm border-0" value="{{ $def->label }}"></td>
                                <td><input type="number" name="items[{{ $def->id }}][sort_order]" class="form-control form-control-sm border-0" value="{{ $def->sort_order }}"></td>
                                <td><input type="color" name="items[{{ $def->id }}][color_code]" class="form-control form-control-color w-100 border-0 shadow-none" value="{{ $def->color_code }}"></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="p-2 border-top">
                        <button type="button" class="btn btn-link btn-sm text-success p-0" id="addRow">+ Yeni Satır Ekle</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    let newId = 0;
    // Satır Ekleme
    document.getElementById('addRow').addEventListener('click', () => {
        newId++;
        const row = `<tr>
            <td><input type="checkbox"></td>
            <td class="small text-muted">Yeni</td>
            <td class="text-danger small" onclick="this.closest('tr').remove()" style="cursor:pointer">Sil</td>
            <td><input type="text" name="items[new_${newId}][label]" class="form-control form-control-sm border-0" placeholder="Yeni Sabit"></td>
            <td><input type="number" name="items[new_${newId}][sort_order]" class="form-control form-control-sm border-0" value="0"></td>
            <td><input type="color" name="items[new_${newId}][color_code]" class="form-control form-control-color w-100 border-0" value="#ffffff"></td>
        </tr>`;
        document.querySelector('#itemsTable tbody').insertAdjacentHTML('beforeend', row);
    });

    // Toplu Kayıt
    document.getElementById('saveAll').addEventListener('click', () => {
        const formData = new FormData(document.getElementById('bulkForm'));
        axios.post('{{ route("admin.definitions.bulkUpdate") }}', formData)
            .then(() => { alert('Veriler uygulandı!'); location.reload(); })
            .catch(() => alert('Hata oluştu!'));
    });
</script>
@endpush