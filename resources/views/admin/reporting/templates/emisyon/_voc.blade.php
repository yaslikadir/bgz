<div class="card shadow-sm border-0 bg-white" id="voc_export_area_{{ $sample->id }}">
    <div class="card-header bg-success text-white py-2 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold" style="font-size: 0.85rem;">
            <i class="fas fa-smog me-2"></i> VOC (Uçucu Organik Bileşikler) Detaylı Emisyon Çıktı Tablosu
        </h6>
        <div>
            <span class="badge bg-white text-success fw-bold me-2">SKHKKY Mevzuat Uygunluk Analizi</span>
            <button type="button" class="btn btn-sm btn-light text-success fw-bold py-0 px-2 btn-copy-voc" data-target="#voc_export_area_{{ $sample->id }}">
                <i class="fas fa-copy"></i> Kopyala
            </button>
        </div>
    </div>
    <div class="card-body p-2">
        @if(!empty($vocData) && count($vocData['items']) > 0)
            <table class="table table-sm table-bordered align-middle text-center mb-0" style="font-size: 0.8rem;">
                <thead class="table-dark">
                    <tr>
                        <th class="text-start">Bileşik / Madde Adı</th>
                        <th>Sınıfı</th>
                        <th>1. Ölçüm (mg)</th>
                        <th>2. Ölçüm (mg)</th>
                        <th>3. Ölçüm (mg)</th>
                        <th>Konsantrasyon (mg/Nm³)</th>
                        <th>Kütlesel Debi (kg/saat)</th>
                        <th>Karbon Cinsinden Debi (kg/saat)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vocData['items'] as $item)
                        <tr>
                            <td class="text-start fw-bold text-secondary">{{ $item['name'] }}</td>
                            <td><span class="badge bg-secondary">{{ $item['class'] }}</span></td>
                            
                            {{-- YENİ: Yuvarlama kaldırıldı, virgülden sonra gereksiz sıfırlar silindi (Tam Hassasiyet) --}}
                            <td>{{ str_replace('.', ',', rtrim(rtrim($item['measurements']['m1'], '0'), '.')) }}</td>
                            <td>{{ str_replace('.', ',', rtrim(rtrim($item['measurements']['m2'], '0'), '.')) }}</td>
                            <td>{{ str_replace('.', ',', rtrim(rtrim($item['measurements']['m3'], '0'), '.')) }}</td>
                            
                            <td class="text-primary fw-bold">{{ number_format($item['concentration'], 2, ',', '.') }}</td>
                            <td class="text-danger fw-bold">{{ number_format($item['mass_flow'], 4, ',', '.') }}</td>
                            <td class="text-dark fw-bold">{{ number_format($item['carbon_flow'], 4, ',', '.') }}</td>
                        </tr>
                    @endforeach

                    <tr class="table-light"><td colspan="8" class="p-1"></td></tr>
                    
                    {{-- Sınıf Toplamları --}}
                    <tr class="table-warning fw-bold text-dark">
                        <td colspan="2" class="text-start"><i class="fas fa-calculator me-1"></i> 1. Sınıf Organik Bileşikler Toplamı</td>
                        <td colspan="3" class="text-muted small">Sınır Değer: 20 mg/Nm³ (Debi > 0.1 kg/sa ise)</td>
                        <td>{{ number_format($vocData['summary']['1. Sınıf']['concentration'], 2, ',', '.') }}</td>
                        <td>{{ number_format($vocData['summary']['1. Sınıf']['mass_flow'], 4, ',', '.') }}</td>
                        <td>{{ number_format($vocData['summary']['1. Sınıf']['carbon_flow'], 4, ',', '.') }}</td>
                    </tr>
                    <tr class="table-warning fw-bold text-dark">
                        <td colspan="2" class="text-start"><i class="fas fa-calculator me-1"></i> 2. Sınıf Organik Bileşikler Toplamı</td>
                        <td colspan="3" class="text-muted small">Sınır Değer: 100 mg/Nm³ (Debi > 2 kg/sa ise)</td>
                        <td>{{ number_format($vocData['summary']['2. Sınıf']['concentration'], 2, ',', '.') }}</td>
                        <td>{{ number_format($vocData['summary']['2. Sınıf']['mass_flow'], 4, ',', '.') }}</td>
                        <td>{{ number_format($vocData['summary']['2. Sınıf']['carbon_flow'], 4, ',', '.') }}</td>
                    </tr>
                    <tr class="table-warning fw-bold text-dark">
                        <td colspan="2" class="text-start"><i class="fas fa-calculator me-1"></i> 3. Sınıf Organik Bileşikler Toplamı</td>
                        <td colspan="3" class="text-muted small">Sınır Değer: 150 mg/Nm³ (Debi > 3 kg/sa ise)</td>
                        <td>{{ number_format($vocData['summary']['3. Sınıf']['concentration'], 2, ',', '.') }}</td>
                        <td>{{ number_format($vocData['summary']['3. Sınıf']['mass_flow'], 4, ',', '.') }}</td>
                        <td>{{ number_format($vocData['summary']['3. Sınıf']['carbon_flow'], 4, ',', '.') }}</td>
                    </tr>
                    
                    {{-- Genel Toplam (TOC) --}}
                    <tr class="table-info fw-bold text-dark">
                        <td colspan="2" class="text-start"><i class="fas fa-chart-pie me-1"></i> GENEL TOPLAM (TOC)</td>
                        <td colspan="3" class="text-muted small">Karbon Cinsinden Toplam Değerler</td>
                        <td>{{ number_format($vocData['summary']['Toplam']['concentration'], 2, ',', '.') }}</td>
                        <td>{{ number_format($vocData['summary']['Toplam']['mass_flow'], 4, ',', '.') }}</td>
                        <td class="text-success fs-6">{{ number_format($vocData['summary']['Toplam']['carbon_flow'], 4, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        @else
            <div class="text-center py-3 text-muted fst-italic">
                <i class="fas fa-exclamation-triangle text-warning me-1"></i> Bu numune için henüz formüle edilmiş VOC veri girdisi bulunamadı.
            </div>
        @endif
    </div>
</div>