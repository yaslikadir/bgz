@extends('layouts.admin')

@section('title', 'Kullanıcı Logları')

@push('css')
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
@endpush

@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-fluid px-4">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i data-feather="database"></i></div>
                        Sistem Hareket Kayıtları (Loglar)
                    </h1>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-fluid px-4">
    <div class="card">
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>Kullanıcı</th>
                        <th>İşlem</th>
                        <th>Açıklama</th>
                        <th>IP Adresi</th>
                        <th>Tarih</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar me-2"><img class="avatar-img img-fluid" src="{{ asset('assets/img/illustrations/profiles/profile-1.png') }}" /></div>
                                {{ $log->user->name ?? 'Sistem' }}
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-blue-soft text-blue">{{ $log->action }}</span>
                        </td>
                        <td class="small">{{ $log->description }}</td>
                        <td><code class="text-xs">{{ $log->ip_address }}</code></td>
                        <td>{{ $log->created_at->format('d.m.Y H:i:s') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script>
        window.addEventListener('DOMContentLoaded', event => {
            const datatablesSimple = document.getElementById('datatablesSimple');
            if (datatablesSimple) {
                new simpleDatatables.DataTable(datatablesSimple, {
                    labels: {
                        placeholder: "Loglarda ara...",
                        perPage: "kayıt göster",
                        noRows: "Henüz bir hareket kaydı bulunmuyor",
                        info: "{rows} kayıttan {start} ile {end} arası gösteriliyor",
                    }
                });
            }
        });
    </script>
@endpush