@extends('layouts.admin')
@section('title', 'İşlem Tarihçesi ve Süreç Takibi')

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <style>
        /* === HARİKA YATAY STEPPER TASARIMI (MODAL İÇİN) === */
        .stepper-wrapper {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 20px 0 40px 0;
            padding: 0 20px;
        }

        .stepper-item {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            z-index: 1;
        }

        .stepper-item::before {
            content: '';
            position: absolute;
            top: 25px;
            left: -50%;
            width: 100%;
            height: 4px;
            background-color: #e9ecef;
            z-index: -1;
            transition: background-color 0.5s ease;
        }

        .stepper-item:first-child::before { display: none; }

        .step-counter {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #e9ecef;
            color: #6c757d;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
            font-weight: bold;
            border: 4px solid #fff;
            box-shadow: 0 0 0 3px #e9ecef;
            transition: all 0.5s ease;
        }

        .step-name {
            margin-top: 15px;
            font-weight: 700;
            color: #6c757d;
            text-align: center;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .step-desc { font-size: 0.75rem; color: #adb5bd; text-align: center; margin-top: 5px; min-height: 35px; }

        /* === DURUM RENKLERİ === */
        .stepper-item.completed .step-counter { background-color: #198754; color: #fff; box-shadow: 0 0 0 3px #198754; }
        .stepper-item.completed::before { background-color: #198754; }
        .stepper-item.completed .step-name { color: #198754; }

        .stepper-item.active .step-counter { background-color: #ffc107; color: #000; box-shadow: 0 0 0 4px rgba(255, 193, 7, 0.4); animation: pulse 2s infinite; }
        .stepper-item.active::before { background-color: #198754; } 
        .stepper-item.active .step-name { color: #d39e00; }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(255, 193, 7, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0); }
        }

        .detail-card { border-radius: 15px; transition: transform 0.2s; border: none; }
        .detail-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
        
        .dt-table th, .dt-table td { vertical-align: middle; font-size: 0.85rem; }
    </style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-4 mb-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-route me-2 text-primary"></i>Tüm Süreçler & İşlem Tarihçesi</h1>
        <button onclick="location.reload()" class="btn btn-outline-success fw-bold shadow-sm"><i class="fas fa-sync me-1"></i> Listeyi Yenile</button>
    </div>

    {{-- ANA LİSTE TABLOSU --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-list me-1 text-primary"></i> Tekliflerin Anlık Durum Panosu</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0 dt-table" width="100%">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">Teklif No</th>
                            <th>Müşteri Bilgisi</th>
                            <th class="text-center">Talep Durumu</th>
                            <th class="text-center">Numune Süreci</th>
                            <th class="text-center">Analiz Süreci</th>
                            <th class="text-center">Raporlama Süreci</th>
                            <th class="text-center">Fatura Süreci</th>
                            <th class="text-center pe-3" width="100">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-bold text-primary fs-6 ps-3">TK-2026-0010</td>
                            <td class="fw-bold text-secondary">Boğaziçi Üniversitesi</td>
                            <td class="text-center"><span class="badge bg-success">Onaylandı</span></td>
                            <td class="text-center"><span class="badge bg-success">12/12 Kabul Edildi</span></td>
                            <td class="text-center"><span class="badge bg-warning text-dark">%65 Tamamlandı</span></td>
                            <td class="text-center"><span class="badge bg-secondary">Bekliyor</span></td>
                            <td class="text-center"><span class="badge bg-secondary">Bekliyor</span></td>
                            <td class="text-center pe-3">
                                <button class="btn btn-sm btn-dark w-100 fw-bold btn-view-lifecycle" data-id="1" data-no="TK-2026-0010">
                                    <i class="fas fa-search me-1"></i> Detay
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-primary fs-6 ps-3">TK-2026-0045</td>
                            <td class="fw-bold text-secondary">Akademi Çevre A.Ş.</td>
                            <td class="text-center"><span class="badge bg-success">Onaylandı</span></td>
                            <td class="text-center"><span class="badge bg-success">Kabul Edildi</span></td>
                            <td class="text-center"><span class="badge bg-success">Tamamlandı</span></td>
                            <td class="text-center"><span class="badge bg-success">Raporlandı</span></td>
                            <td class="text-center"><span class="badge bg-success">Ödendi</span></td>
                            <td class="text-center pe-3">
                                <button class="btn btn-sm btn-dark w-100 fw-bold btn-view-lifecycle" data-id="2" data-no="TK-2026-0045">
                                    <i class="fas fa-search me-1"></i> Detay
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-primary fs-6 ps-3">TK-2026-0080</td>
                            <td class="fw-bold text-secondary">Yeni Müşteri Ltd.</td>
                            <td class="text-center"><span class="badge bg-warning text-dark">Onay Bekliyor</span></td>
                            <td class="text-center"><span class="badge bg-secondary">-</span></td>
                            <td class="text-center"><span class="badge bg-secondary">-</span></td>
                            <td class="text-center"><span class="badge bg-secondary">-</span></td>
                            <td class="text-center"><span class="badge bg-secondary">-</span></td>
                            <td class="text-center pe-3">
                                <button class="btn btn-sm btn-dark w-100 fw-bold btn-view-lifecycle" data-id="3" data-no="TK-2026-0080">
                                    <i class="fas fa-search me-1"></i> Detay
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- YAŞAM DÖNGÜSÜ (LIFECYCLE) DETAY MODALI --}}
<div class="modal fade" id="lifecycleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg bg-light">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-project-diagram me-2"></i> Süreç Detayları - Teklif: <span id="modalLifecycleNo" class="text-warning"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-4">
                {{-- YÜKLENİYOR SPINNER --}}
                <div id="loadingArea" class="text-center py-5">
                    <i class="fas fa-circle-notch fa-spin fa-3x text-primary mb-3"></i>
                    <h5 class="text-muted">Laboratuvar derinliklerinden veriler toplanıyor...</h5>
                </div>

                <div id="timelineContent" style="display: none;">
                    {{-- YATAY STEPPER --}}
                    <div class="card shadow-sm border-0 mb-4 bg-white rounded-3">
                        <div class="card-body py-4">
                            <div class="stepper-wrapper" id="mainStepper">
                                </div>
                        </div>
                    </div>

                    {{-- DETAY KARTLARI --}}
                    <div class="row g-4" id="detailsGrid">
                        </div>
                </div>
            </div>
            
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">KAPAT</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    
    // DataTables Kurulumu
    $('.dt-table').DataTable({
        "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" },
        "order": [],
        "dom": '<"d-flex justify-content-between p-3"<"h6 text-muted mb-0"><"dt-search-large"f>>rt<"bottom p-3"ip><"clear">'
    });

    // MOCK DATA (SAHTE VERİ TABANI)
    const mockDatabase = {
        "1": { 
            steps: [
                { id: 'talep', name: 'Talep & Teklif', icon: 'fa-file-signature', status: 'completed', desc: 'Onaylandı.' },
                { id: 'numune', name: 'Numune Kabul', icon: 'fa-vials', status: 'completed', desc: '12/12 Numune Alındı.' },
                { id: 'analiz', name: 'Analiz Süreci', icon: 'fa-microscope', status: 'active', desc: '%65 Tamamlandı.' },
                { id: 'rapor', name: 'Raporlama', icon: 'fa-file-pdf', status: 'pending', desc: 'Bekliyor.' },
                { id: 'fatura', name: 'Finans & Fatura', icon: 'fa-file-invoice-dollar', status: 'pending', desc: 'Bekliyor.' }
            ],
            details: [
                { title: 'Teklif Detayı', icon: 'fa-file-contract', color: 'primary', content: '<b>Teklif No:</b> TK-2026-0010<br><b>Müşteri:</b> Boğaziçi Üniv.<br><b>Onay Tarihi:</b> 01.06.2026' },
                { title: 'Numune Durumu', icon: 'fa-box', color: 'success', content: 'Toplam 12 numune kabul edildi.<br>Ön işlemleri yapıldı ve depoya alındı.<br><b>Teslim Alan:</b> Murat Yılmaz' },
                { title: 'Analiz İlerlemesi', icon: 'fa-flask', color: 'warning', content: 'Gereken Toplam Parametre: 48<br>Sonucu Girilen: 31<br><b>İlerleme:</b> %65<br><div class="progress mt-2" style="height:5px;"><div class="progress-bar bg-warning" style="width: 65%;"></div></div>' }
            ]
        },
        "2": { 
            steps: [
                { id: 'talep', name: 'Talep & Teklif', icon: 'fa-file-signature', status: 'completed', desc: 'Onaylandı.' },
                { id: 'numune', name: 'Numune Kabul', icon: 'fa-vials', status: 'completed', desc: 'Kabul Edildi.' },
                { id: 'analiz', name: 'Analiz Süreci', icon: 'fa-microscope', status: 'completed', desc: 'Tüm analizler bitti.' },
                { id: 'rapor', name: 'Raporlama', icon: 'fa-file-pdf', status: 'completed', desc: 'Rapor imzalandı.' },
                { id: 'fatura', name: 'Finans & Fatura', icon: 'fa-file-invoice-dollar', status: 'completed', desc: 'Fatura Kesildi.' }
            ],
            details: [
                { title: 'Teklif Detayı', icon: 'fa-file-contract', color: 'primary', content: '<b>Teklif No:</b> TK-2026-0045<br><b>Müşteri:</b> Akademi Çevre A.Ş.<br><b>Bedel:</b> 45.000 TL' },
                { title: 'Rapor Durumu', icon: 'fa-check-double', color: 'success', content: 'Rapor No: R-2026-015<br>E-İmza atıldı ve müşteriye e-posta ile iletildi.' },
                { title: 'Finans Bilgisi', icon: 'fa-lira-sign', color: 'success', content: '<b>Fatura No:</b> GIB-202600014<br><b>Durum:</b> Ödendi<br><b>Tahsilat:</b> Hasan Bey (Mali İşler)' }
            ]
        },
        "3": { 
            steps: [
                { id: 'talep', name: 'Talep & Teklif', icon: 'fa-file-signature', status: 'active', desc: 'Onay Bekliyor.' },
                { id: 'numune', name: 'Numune Kabul', icon: 'fa-vials', status: 'pending', desc: '-' },
                { id: 'analiz', name: 'Analiz Süreci', icon: 'fa-microscope', status: 'pending', desc: '-' },
                { id: 'rapor', name: 'Raporlama', icon: 'fa-file-pdf', status: 'pending', desc: '-' },
                { id: 'fatura', name: 'Finans & Fatura', icon: 'fa-file-invoice-dollar', status: 'pending', desc: '-' }
            ],
            details: [
                { title: 'Teklif Detayı', icon: 'fa-clock', color: 'warning', content: '<b>Teklif No:</b> TK-2026-0080<br><b>Durum:</b> Taslak / Onay Bekliyor<br><b>Oluşturan:</b> Tuğba Daşcı' },
                { title: 'Sistem Uyarısı', icon: 'fa-exclamation-triangle', color: 'danger', content: 'Müşteri teklifi henüz onaylamadığı için laboratuvar süreçleri başlatılamamaktadır.' }
            ]
        }
    };

    // Detay Butonuna Tıklanınca Modal Açma ve Çizim
    $('.btn-view-lifecycle').on('click', function() {
        let id = $(this).data('id');
        let no = $(this).data('no');
        
        $('#modalLifecycleNo').text(no);
        $('#timelineContent').hide();
        $('#loadingArea').show();
        
        let modal = new bootstrap.Modal(document.getElementById('lifecycleModal'));
        modal.show();

        // 0.8 saniye gecikme efekti (AJAX hissi için)
        setTimeout(() => {
            renderTimeline(mockDatabase[id]);
            $('#loadingArea').hide();
            $('#timelineContent').fadeIn(300);
        }, 800);
    });

    // Modal İçi Çizim Fonksiyonu
    function renderTimeline(data) {
        let stepperHtml = '';
        data.steps.forEach(step => {
            let statusClass = step.status === 'completed' ? 'completed' : (step.status === 'active' ? 'active' : '');
            stepperHtml += `
            <div class="stepper-item ${statusClass}">
                <div class="step-counter shadow-sm"><i class="fas ${step.icon}"></i></div>
                <div class="step-name">${step.name}</div>
                <div class="step-desc">${step.desc}</div>
            </div>`;
        });
        $('#mainStepper').html(stepperHtml);

        let detailsHtml = '';
        data.details.forEach(det => {
            detailsHtml += `
            <div class="col-md-4">
                <div class="card detail-card shadow-sm h-100 border-top border-4 border-${det.color} bg-white">
                    <div class="card-body">
                        <h6 class="fw-bold text-${det.color} mb-3"><i class="fas ${det.icon} me-2"></i>${det.title}</h6>
                        <p class="card-text text-secondary mb-0" style="font-size: 0.9rem;">${det.content}</p>
                    </div>
                </div>
            </div>`;
        });
        $('#detailsGrid').html(detailsHtml);
    }
});
</script>
@endpush