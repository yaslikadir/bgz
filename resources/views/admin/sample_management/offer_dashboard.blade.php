@extends('layouts.admin')
@section('title', 'Teklif Bazlı Numune Kabul')

@push('css')
<style>
    .offer-dashboard {
        --od-ink: #18323c;
        --od-muted: #607681;
        --od-line: #dce7e8;
        --od-green: #087d65;
        --od-green-dark: #06634f;
        --od-amber: #95600b;
        color: var(--od-ink);
        max-width: 1600px;
        margin: 0 auto;
        padding: 24px 28px 42px;
    }
    .offer-dashboard *, .offer-dashboard *::before, .offer-dashboard *::after { box-sizing: border-box; }
    .offer-dashboard a:focus-visible, .offer-dashboard button:focus-visible,
    .offer-dashboard input:focus-visible, .offer-dashboard select:focus-visible,
    .offer-dashboard summary:focus-visible, .offer-dashboard [tabindex]:focus-visible {
        outline: 3px solid #2a9e84;
        outline-offset: 3px;
    }
    .od-topline { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 17px; }
    .od-back { display: inline-flex; align-items: center; gap: 9px; color: #42616b; font-size: .86rem; font-weight: 700; text-decoration: none; }
    .od-back:hover { color: var(--od-green-dark); text-decoration: underline; }
    .od-topline-label { color: #566f78; font-size: .68rem; font-weight: 800; letter-spacing: .11em; text-transform: uppercase; }
    .od-hero {
        position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between;
        gap: 28px; padding: 28px 32px; border-radius: 16px; background: #103744;
        color: #fff; box-shadow: 0 10px 28px rgba(20, 54, 64, .13);
    }
    .od-hero::after { content: ''; position: absolute; width: 250px; height: 250px; right: -85px; top: -150px; border: 38px solid rgba(255,255,255,.045); border-radius: 50%; pointer-events: none; }
    .od-hero-copy, .od-hero-meta { position: relative; z-index: 1; }
    .od-eyebrow { color: #9dd8c8; font-size: .69rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
    .od-hero h1 { margin: 8px 0 7px; color: #fff; font-size: clamp(1.55rem, 2.5vw, 2rem); line-height: 1.2; font-weight: 750; letter-spacing: -.025em; }
    .od-hero p { max-width: 650px; margin: 0; color: #d1e3e4; font-size: .88rem; line-height: 1.55; }
    .od-hero-meta { display: grid; grid-template-columns: minmax(125px, .8fr) minmax(155px, 1.2fr); gap: 20px; min-width: 360px; max-width: 48%; padding: 16px 20px; border: 1px solid rgba(213,239,233,.2); border-radius: 11px; background: rgba(255,255,255,.07); }
    .od-hero-meta-label { display: block; margin-bottom: 5px; color: #b4d4d2; font-size: .68rem; font-weight: 700; letter-spacing: .07em; text-transform: uppercase; }
    .od-hero-meta-value { display: block; color: #fff; font-size: .95rem; font-weight: 700; line-height: 1.4; overflow-wrap: anywhere; }
    .od-section-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 14px; margin: 26px 0 13px; }
    .od-kicker { display: block; margin-bottom: 4px; color: #566f78; font-size: .68rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
    .od-section-head h2, .od-panel h2 { margin: 0; color: #18323c; font-size: 1.08rem; line-height: 1.3; font-weight: 750; }
    .od-section-note { color: #566f78; font-size: .77rem; text-align: right; }
    .od-metrics { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
    .od-metric { min-width: 0; min-height: 138px; padding: 16px 17px 15px; border: 1px solid var(--od-line); border-radius: 12px; background: #fff; box-shadow: 0 3px 12px rgba(34, 69, 77, .035); }
    .od-metric-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; }
    .od-metric-label { padding-top: 3px; color: #4d6770; font-size: .76rem; line-height: 1.35; font-weight: 700; }
    .od-metric-icon { flex: 0 0 32px; display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 9px; background: #eaf3f3; color: #426c75; font-size: .83rem; }
    .od-metric--green .od-metric-icon { background: #e5f5ef; color: #087c61; }
    .od-metric--amber .od-metric-icon { background: #fff2da; color: #9b6816; }
    .od-metric--review { border-color: #efdfbd; background: #fffdfa; }
    .od-metric--review .od-metric-icon { background: #fff0d5; color: #a36c16; }
    .od-metric-value { margin-top: 4px; color: #18323c; font-size: 1.7rem; font-weight: 750; letter-spacing: -.035em; line-height: 1.12; font-variant-numeric: tabular-nums; }
    .od-metric-detail { margin: 6px 0 0; color: #566f78; font-size: .7rem; line-height: 1.4; }
    .od-overlap-note { display: flex; gap: 9px; margin: 12px 0 0; color: #526d76; font-size: .76rem; line-height: 1.5; }
    .od-overlap-note i { color: #188a75; margin-top: 2px; }
    .od-insights { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 12px; margin-top: 20px; }
    .od-panel { min-width: 0; border: 1px solid var(--od-line); border-radius: 12px; background: #fff; box-shadow: 0 3px 12px rgba(34, 69, 77, .035); }
    .od-insight-panel { padding: 21px 22px; }
    .od-panel-heading { display: flex; justify-content: space-between; align-items: flex-start; gap: 14px; }
    .od-panel-subtitle { margin: 6px 0 0; color: #566f78; font-size: .76rem; line-height: 1.5; }
    .od-pill { display: inline-flex; align-items: center; gap: 6px; flex-shrink: 0; padding: 5px 8px; border-radius: 6px; background: #ecf5f2; color: #08735b; font-size: .67rem; font-weight: 750; }
    .od-progress-row { display: flex; align-items: flex-end; justify-content: space-between; gap: 12px; margin-top: 23px; }
    .od-progress-value { color: #087961; font-size: 2.3rem; font-weight: 750; line-height: 1; letter-spacing: -.045em; font-variant-numeric: tabular-nums; }
    .od-progress-count { color: #526d76; font-size: .76rem; line-height: 1.45; text-align: right; }
    .od-progress-count strong { color: #26444d; font-size: .89rem; }
    .od-progress-track { height: 10px; margin-top: 15px; overflow: hidden; border-radius: 20px; background: #e6efed; }
    .od-progress-fill { display: block; height: 100%; border-radius: inherit; background: #119575; }
    .od-progress-caption { display: flex; justify-content: space-between; gap: 10px; margin-top: 9px; color: #566f78; font-size: .7rem; }
    .od-progress-explanation { margin: 19px 0 0; padding-top: 13px; border-top: 1px solid #edf2f2; color: #607780; font-size: .73rem; line-height: 1.5; }
    .od-plan-summary { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; margin-top: 17px; }
    .od-plan-stat { min-width: 0; padding: 10px 11px; border: 1px solid #edf2f2; border-radius: 8px; background: #f8fbfa; }
    .od-plan-stat span { display: block; color: #566f78; font-size: .7rem; }
    .od-plan-stat strong { display: block; margin-top: 3px; color: #26444d; font-size: 1.12rem; line-height: 1.2; font-variant-numeric: tabular-nums; }
    .od-plan-list-title { margin: 15px 0 4px; color: #566f78; font-size: .68rem; font-weight: 750; letter-spacing: .04em; text-transform: uppercase; }
    .od-plan-list { list-style: none; margin: 0; padding: 0; }
    .od-plan-list li { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; padding: 6px 0; border-bottom: 1px solid #eef3f2; color: #4d6770; font-size: .75rem; }
    .od-plan-list li:last-child { border-bottom: 0; }
    .od-plan-list li span { overflow-wrap: anywhere; white-space: pre-line; }
    .od-plan-list strong { flex-shrink: 0; color: #26444d; font-variant-numeric: tabular-nums; }
    .od-plan-empty { margin: 9px 0 0; color: #566f78; font-size: .75rem; }
    .od-scope { display: flex; gap: 11px; margin-top: 14px; padding: 12px 15px; border: 1px solid #d8e8e6; border-radius: 9px; background: #f3f9f7; color: #506e73; font-size: .76rem; line-height: 1.55; }
    .od-scope i { margin-top: 3px; color: #18856d; }
    .od-scope strong { color: #2b5958; }
    .od-table-panel { margin-top: 23px; overflow: hidden; }
    .od-table-intro { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; padding: 21px 22px 17px; }
    .od-table-intro .od-pill { background: #f0f4f5; color: #56717a; }
    .od-table-tools { display: flex; align-items: center; flex-wrap: wrap; justify-content: flex-end; gap: 9px; }
    .od-button--excel { border-color: #187245; background: #18804a; white-space: nowrap; }
    .od-button--excel:hover { border-color: #105b36; background: #105b36; }
    .od-filter-form { display: flex; align-items: flex-end; flex-wrap: wrap; gap: 10px; padding: 15px 22px 17px; border-top: 1px solid #edf2f2; border-bottom: 1px solid #e6eeee; background: #f8fbfa; }
    .od-field { flex: 1 1 220px; min-width: 0; }
    .od-field--status { flex: 0 1 230px; }
    .od-field label { display: block; margin-bottom: 6px; color: #47636c; font-size: .72rem; font-weight: 750; }
    .od-input-wrap { position: relative; }
    .od-input-wrap i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #7a9096; font-size: .8rem; pointer-events: none; }
    .offer-dashboard .od-control { display: block; width: 100%; min-height: 41px; padding: 9px 11px; border: 1px solid #cadada; border-radius: 7px; background-color: #fff; color: #243f47; font-size: .82rem; line-height: 1.35; }
    .offer-dashboard .od-input-wrap .od-control { padding-left: 35px; }
    .offer-dashboard .od-control::placeholder { color: #566f78; opacity: 1; }
    .od-button { display: inline-flex; align-items: center; justify-content: center; gap: 7px; min-height: 41px; padding: 9px 15px; border: 1px solid #08765e; border-radius: 7px; background: #087d65; color: #fff; font-size: .8rem; line-height: 1.3; font-weight: 700; text-decoration: none; cursor: pointer; }
    .od-button:hover { border-color: #065d4b; background: #065d4b; color: #fff; text-decoration: none; }
    .od-button--plain { border-color: #cbdada; background: #fff; color: #48636b; }
    .od-button--plain:hover { border-color: #99b7b4; background: #f2f8f6; color: #174a42; }
    .od-results-bar { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 12px 22px; color: #566f78; font-size: .74rem; }
    .od-results-bar strong { color: #2e4d55; }
    .od-scroll-hint { display: inline; text-align: right; }
    .od-table-scroll { width: 100%; overflow-x: auto; }
    .od-table { width: 100%; min-width: 1160px; border-collapse: collapse; table-layout: fixed; }
    .od-table th { padding: 11px 15px; border-top: 1px solid #e8efee; border-bottom: 1px solid #e2ebea; background: #f5f8f8; color: #566f78; font-size: .68rem; font-weight: 800; letter-spacing: .055em; line-height: 1.4; text-align: left; text-transform: uppercase; vertical-align: top; }
    .od-table td { padding: 15px; border-bottom: 1px solid #edf2f1; color: #35525b; font-size: .77rem; line-height: 1.5; vertical-align: top; overflow-wrap: anywhere; }
    .od-table tbody tr:hover { background: #fbfdfc; }
    .od-barcode { color: #164e4b; font-size: .81rem; font-weight: 750; }
    .od-cell-label { display: block; margin-bottom: 2px; color: #566f78; font-size: .7rem; font-weight: 700; letter-spacing: .02em; }
    .od-cell-text { display: block; white-space: pre-line; overflow-wrap: anywhere; }
    .od-cell-sub { display: block; margin-top: 8px; }
    .od-extra { margin-top: 10px; }
    .od-extra summary { width: fit-content; color: #08735b; font-size: .73rem; font-weight: 700; cursor: pointer; }
    .od-extra dl { margin: 8px 0 0; padding: 10px; border: 1px solid #e2ecea; border-radius: 7px; background: #f8fbfa; }
    .od-extra dt { margin: 7px 0 2px; color: #566f78; font-size: .68rem; font-weight: 700; }
    .od-extra dt:first-child { margin-top: 0; }
    .od-extra dd { margin: 0; color: #294a52; white-space: pre-line; overflow-wrap: anywhere; }
    .od-extra-note { margin: 7px 0 0; color: #566f78; font-size: .68rem; line-height: 1.4; }
    .od-status { display: inline-block; max-width: 100%; padding: 4px 8px; border-radius: 6px; background: #edf4f3; color: #416660; font-size: .7rem; line-height: 1.35; font-weight: 700; overflow-wrap: anywhere; }
    .od-status--pending { background: #fff3dc; color: #855811; }
    .od-status--complete { background: #e6f5ee; color: #116b51; }
    .od-time { display: block; color: #294a52; font-weight: 700; font-variant-numeric: tabular-nums; }
    .od-person { display: block; margin-top: 4px; color: #566f78; }
    .od-location-code { display: block; color: #294a52; font-weight: 700; }
    .od-empty { padding: 44px 20px; text-align: center; }
    .od-empty-icon { display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 12px; background: #edf5f3; color: #5b837c; }
    .od-empty h3 { margin: 12px 0 4px; color: #294a52; font-size: .94rem; font-weight: 750; }
    .od-empty p { margin: 0; color: #566f78; font-size: .78rem; line-height: 1.55; }
    .od-empty a { display: inline-block; margin-top: 10px; color: #08765e; font-size: .78rem; font-weight: 700; }
    .od-pagination { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; padding: 15px 22px; color: #566f78; font-size: .75rem; }
    .od-pagination-nav { display: flex; align-items: center; flex-wrap: wrap; gap: 7px; }
    .od-page-link, .od-page-disabled { display: inline-flex; align-items: center; gap: 6px; min-height: 35px; padding: 7px 11px; border: 1px solid #d4e1e0; border-radius: 6px; font-size: .74rem; font-weight: 700; text-decoration: none; }
    .od-page-link { background: #fff; color: #385b61; }
    .od-page-link:hover { border-color: #98bdb4; background: #f2f8f6; color: #086b56; text-decoration: none; }
    .od-page-disabled { background: #f6f8f8; color: #a0afb2; }
    .od-page-current { padding: 0 4px; color: #536e75; font-weight: 700; white-space: nowrap; }
    .od-sr-only { position: absolute !important; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
    @media (max-width: 1050px) {
        .od-hero { align-items: flex-start; flex-direction: column; }
        .od-hero-meta { width: 100%; max-width: none; min-width: 0; }
        .od-metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 767px) {
        .offer-dashboard { padding: 18px 15px 32px; }
        .od-topline-label { display: none; }
        .od-hero { gap: 20px; padding: 23px 21px; }
        .od-hero-meta { gap: 12px; padding: 13px 14px; }
        .od-metrics { gap: 9px; }
        .od-metric { min-height: 135px; padding: 13px; }
        .od-metric-value { font-size: 1.5rem; }
        .od-insights { grid-template-columns: 1fr; }
        .od-section-head { align-items: flex-start; flex-direction: column; gap: 4px; }
        .od-section-note { text-align: left; }
        .od-table-intro, .od-filter-form, .od-results-bar, .od-pagination { padding-left: 16px; padding-right: 16px; }
        .od-table-tools { width: 100%; justify-content: space-between; }
        .od-field, .od-field--status { flex: 1 1 100%; }
        .od-filter-form .od-button { flex: 1 1 auto; }
        .od-scroll-hint { display: inline; }
    }
    @media (max-width: 390px) {
        .od-hero-meta { grid-template-columns: 1fr; }
        .od-metric-label { font-size: .72rem; }
        .od-plan-summary { gap: 5px; }
        .od-plan-stat { padding: 9px 7px; }
    }
</style>
@endpush

@section('content')
@php
    $formatCount = static function ($value) {
        return number_format((int) $value, 0, ',', '.');
    };
    $progressRate = min(100, max(0, (float) $stats['acceptance_rate']));
    $formattedRate = number_format($progressRate, 1, ',', '.');
    $customerName = $offer->customer->name ?? $offer->customer->company_name ?? 'Belirtilmemiş';
    $offerNumber = $offer->offer_no ?: '#'.$offer->id;
    $hasFilters = trim((string) $filters['barcode']) !== '' || $filters['status'] !== '';
    $samples->appends(['barcode' => $filters['barcode'], 'status' => $filters['status']]);
    $metrics = [
        ['label' => 'Kayıtlı numune', 'value' => $stats['total'], 'detail' => 'Teklife ait toplam kayıt', 'icon' => 'fa-vial', 'tone' => ''],
        ['label' => 'Barkodlu', 'value' => $stats['barcoded'], 'detail' => 'Barkodu bulunan numune', 'icon' => 'fa-barcode', 'tone' => ''],
        ['label' => 'Bekleyen', 'value' => $stats['pending'], 'detail' => 'Pending; iki kabul tarihi de boş', 'icon' => 'fa-hourglass-half', 'tone' => 'amber'],
        ['label' => 'Kabul edilmiş', 'value' => $stats['accepted'], 'detail' => 'Kabul tarihi bulunan numune', 'icon' => 'fa-check-circle', 'tone' => 'green'],
        ['label' => 'Lab teslimini bekleyen', 'value' => $stats['await_lab'], 'detail' => 'Kabul var; lab teslim tarihi yok', 'icon' => 'fa-clock', 'tone' => 'amber'],
        ['label' => 'Lab teslim', 'value' => $stats['lab_received'], 'detail' => 'Lab teslim tarihi bulunan numune', 'icon' => 'fa-flask', 'tone' => 'green'],
        ['label' => 'Durumu tamamlandı', 'value' => $stats['completed'], 'detail' => 'status değeri Tamamlandı olan numune', 'icon' => 'fa-clipboard-check', 'tone' => 'green'],
        ['label' => 'Kontrol gerekli', 'value' => $stats['needs_review'], 'detail' => 'Durum / tarih kontrolü gerektirir', 'icon' => 'fa-exclamation-triangle', 'tone' => 'review'],
    ];
    $extraFieldLabels = [
        'packaging_type' => 'Ambalaj tipi',
        'arrival_type' => 'Geliş şekli',
        'sampling_location' => 'Alındığı yer',
        'sampling_start_date' => 'Alış başlangıç tarihi',
        'sampling_end_date' => 'Alış bitiş tarihi',
        'transport_method' => 'Taşıma koşulu',
        'is_protected' => 'Korumalı',
        'environment_temp' => 'Ortam sıcaklığı',
        'seal_number' => 'Mühür numarası',
        'total_volume' => 'Toplam hacim',
        'lab_acceptance_note' => 'Lab teslim notu',
    ];
@endphp

<div class="offer-dashboard">
    <div class="od-topline">
        <a class="od-back" href="{{ url('/admin/sample-management') . '#historyPane' }}"><i class="fas fa-arrow-left" aria-hidden="true"></i> Numune yönetimine dön</a>
        <span class="od-topline-label">Numune yönetimi / Teklif görünümü</span>
    </div>

    <header class="od-hero">
        <div class="od-hero-copy">
            <span class="od-eyebrow">Teklif bazlı takip</span>
            <h1>Numune kabulüne genel bakış</h1>
            <p>Teklife ait numunelerin kabul, laboratuvar teslim ve kayıt durumlarını tek görünümde takip edin.</p>
        </div>
        <div class="od-hero-meta" aria-label="Teklif bilgileri">
            <div><span class="od-hero-meta-label">Teklif numarası</span><span class="od-hero-meta-value">{{ $offerNumber }}</span></div>
            <div><span class="od-hero-meta-label">Müşteri</span><span class="od-hero-meta-value">{{ $customerName }}</span></div>
        </div>
    </header>

    <section aria-labelledby="od-summary-title">
        <div class="od-section-head">
            <div><span class="od-kicker">Durum özeti</span><h2 id="od-summary-title">Numuneler bir bakışta</h2></div>
            <span class="od-section-note">Teklifin tüm zamanlara ait kayıtları</span>
        </div>
        <div class="od-metrics">
            @foreach($metrics as $metric)
                <div class="od-metric {{ $metric['tone'] ? 'od-metric--'.$metric['tone'] : '' }}">
                    <div class="od-metric-top"><div class="od-metric-label">{{ $metric['label'] }}</div><span class="od-metric-icon"><i class="fas {{ $metric['icon'] }}" aria-hidden="true"></i></span></div>
                    <div class="od-metric-value">{{ $formatCount($metric['value']) }}</div>
                    <p class="od-metric-detail">{{ $metric['detail'] }}</p>
                </div>
            @endforeach
        </div>
        <p class="od-overlap-note"><i class="fas fa-info-circle" aria-hidden="true"></i><span><strong>Sayaçlar birbiriyle kesişebilir.</strong> Aynı numune birden fazla duruma dahil olabilir; bu nedenle sayaçlar toplanmamalıdır. Kontrol gerektiren kayıtlar, durum ve tarihleri açısından incelenmelidir.</span></p>
    </section>

    <div class="od-insights">
        <section class="od-panel od-insight-panel" aria-labelledby="od-progress-title">
            <div class="od-panel-heading">
                <div><span class="od-kicker">Kabul takibi</span><h2 id="od-progress-title">Kabul ilerlemesi</h2><p class="od-panel-subtitle">Kabul tarihi bulunan numunelerin kayıtlı numunelere oranı</p></div>
                <span class="od-pill"><i class="fas fa-chart-bar" aria-hidden="true"></i> Numune</span>
            </div>
            <div class="od-progress-row">
                <div class="od-progress-value">%{{ $formattedRate }}</div>
                <div class="od-progress-count"><strong>{{ $formatCount($stats['accepted']) }} / {{ $formatCount($stats['total']) }}</strong><br>kabul edilmiş / kayıtlı numune</div>
            </div>
            <div class="od-progress-track" role="progressbar" aria-label="Numune kabul ilerlemesi" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $progressRate }}" aria-valuetext="Yüzde {{ $formattedRate }}">
                <span class="od-progress-fill" style="width: {{ $progressRate }}%"></span>
            </div>
            <div class="od-progress-caption"><span>Başlangıç</span><span>%100</span></div>
            <p class="od-progress-explanation">Bu oran, kabul tarihi olan numune sayısının kayıtlı numune sayısına bölünmesiyle hesaplanır; <strong>plan tamamlanma oranı değildir.</strong> @if((int) $stats['total'] === 0) Kayıtlı numune bulunmadığından oran yorumlanamaz. @endif</p>
        </section>

        <section class="od-panel od-insight-panel" aria-labelledby="od-plans-title">
            <div class="od-panel-heading">
                <div><span class="od-kicker">Ölçüm planları</span><h2 id="od-plans-title">Plan kayıtları</h2><p class="od-panel-subtitle">Ölçüm planı kayıtlarının durum dağılımı</p></div>
                <span class="od-pill">{{ $formatCount($plans['total']) }} kayıt</span>
            </div>
            <div class="od-plan-summary">
                <div class="od-plan-stat"><span>Planlandı</span><strong>{{ $formatCount($plans['planned']) }}</strong></div>
                <div class="od-plan-stat"><span>Tamamlandı</span><strong>{{ $formatCount($plans['completed']) }}</strong></div>
                <div class="od-plan-stat"><span>Diğer</span><strong>{{ $formatCount($plans['other']) }}</strong></div>
            </div>
            <div class="od-plan-list-title">Duruma göre kayıt sayısı</div>
            <ul class="od-plan-list">
                @forelse($plans['statuses'] as $planStatus)
                    <li><span>{{ filled($planStatus['status']) ? $planStatus['status'] : 'Durum belirtilmemiş' }}</span><strong>{{ $formatCount($planStatus['count']) }}</strong></li>
                @empty
                    <li class="od-plan-empty">Durum kırılımı bulunmuyor.</li>
                @endforelse
            </ul>
            <p class="od-progress-explanation">Buradaki sayılar <strong>ölçüm planı kayıtlarına</strong> aittir; planlanan numune veya barkod adedi değildir.</p>
        </section>
    </div>

    <aside class="od-scope" aria-label="Görünüm kapsamı hakkında bilgi">
        <i class="fas fa-info-circle" aria-hidden="true"></i>
        <div><strong>Tüm zamanlar görünümü.</strong> Bu panel teklifin tüm zamanlara ait verilerini gösterir. Geçmiş Kabul tablosu ise varsayılan olarak son 3 aylık görünümü sunar; bu yüzden sayılar farklı olabilir. Aşağıdaki filtreler yalnızca numune listesini etkiler.</div>
    </aside>

    <section class="od-panel od-table-panel" aria-labelledby="od-samples-title">
        <div class="od-table-intro">
            <div><span class="od-kicker">Kayıt detayları</span><h2 id="od-samples-title">Numune listesi</h2><p class="od-panel-subtitle">Barkod, durum ve her iki kabul aşamasına ait bilgileri inceleyin.</p></div>
            <div class="od-table-tools">
                <a class="od-button od-button--excel" href="{{ request()->fullUrlWithQuery(['export' => 'xlsx', 'page' => null]) }}" title="Tüm eşleşen numuneleri XLSX olarak indir">
                    <i class="fas fa-file-excel" aria-hidden="true"></i> Excel indir (.xlsx)
                </a>
                <span class="od-pill"><i class="fas fa-layer-group" aria-hidden="true"></i> {{ $formatCount($samples->perPage()) }} / sayfa</span>
            </div>
        </div>

        <form class="od-filter-form" method="GET" action="{{ url()->current() }}" role="search" aria-label="Numune listesi filtreleri">
            <div class="od-field">
                <label for="od-barcode">Barkod ara</label>
                <div class="od-input-wrap"><i class="fas fa-search" aria-hidden="true"></i><input class="od-control" id="od-barcode" name="barcode" type="search" value="{{ $filters['barcode'] }}" placeholder="Barkod girin" autocomplete="off"></div>
            </div>
            <div class="od-field od-field--status">
                <label for="od-status">Durum</label>
                <select class="od-control" id="od-status" name="status">
                    <option value="" {{ $filters['status'] === '' ? 'selected' : '' }}>Tüm durumlar</option>
                    <option value="pending" {{ $filters['status'] === 'pending' ? 'selected' : '' }}>Bekleyen</option>
                    <option value="accepted" {{ $filters['status'] === 'accepted' ? 'selected' : '' }}>Kabul edilmiş</option>
                    <option value="await_lab" {{ $filters['status'] === 'await_lab' ? 'selected' : '' }}>Lab teslimini bekleyen</option>
                    <option value="lab_received" {{ $filters['status'] === 'lab_received' ? 'selected' : '' }}>Lab teslim</option>
                    <option value="completed" {{ $filters['status'] === 'completed' ? 'selected' : '' }}>Durumu tamamlandı</option>
                    <option value="needs_review" {{ $filters['status'] === 'needs_review' ? 'selected' : '' }}>Kontrol gerektiren kayıtlar</option>
                </select>
            </div>
            <button class="od-button" type="submit"><i class="fas fa-filter" aria-hidden="true"></i> Filtrele</button>
            <a class="od-button od-button--plain" href="{{ url()->current() }}">Temizle</a>
        </form>

        <div class="od-results-bar">
            <span><strong>{{ $formatCount($samples->total()) }}</strong> {{ $hasFilters ? 'filtrelenmiş kayıt' : 'kayıt' }}@if($samples->firstItem()) · {{ $formatCount($samples->firstItem()) }}–{{ $formatCount($samples->lastItem()) }} gösteriliyor @endif</span>
            <span class="od-scroll-hint"><i class="fas fa-arrows-alt-h" aria-hidden="true"></i> Tabloyu yatay kaydırın</span>
        </div>

        @if($samples->isNotEmpty())
            <div class="od-table-scroll" role="region" aria-label="Numune detay tablosu; gerekirse yatay kaydırın" tabindex="0">
                <table class="od-table">
                    <caption class="od-sr-only">Teklife ait numuneler ve kabul detayları</caption>
                    <colgroup><col style="width: 13%"><col style="width: 23%"><col style="width: 15%"><col style="width: 17%"><col style="width: 17%"><col style="width: 15%"></colgroup>
                    <thead><tr><th scope="col">Barkod</th><th scope="col">Analiz / Açıklama</th><th scope="col">Kayıt durumu</th><th scope="col">Numune kabulü</th><th scope="col">Laboratuvar teslimi</th><th scope="col">Depo konumu</th></tr></thead>
                    <tbody>
                        @foreach($samples as $sample)
                            @php
                                $sampleStatus = $sample->status === 'Pending' ? 'Beklemede (Pending)' : ($sample->status ?: 'Belirtilmemiş');
                                $statusClass = $sample->status === 'Pending' ? 'od-status--pending' : ($sample->status === 'Tamamlandı' ? 'od-status--complete' : '');
                                $sampleAttributes = $sample->getAttributes();
                                $extraDetails = [];
                                $hasLoadedExtraField = false;
                                foreach ($extraFieldLabels as $field => $label) {
                                    if (!array_key_exists($field, $sampleAttributes)) {
                                        continue;
                                    }
                                    $hasLoadedExtraField = true;
                                    $value = $sample->getAttribute($field);
                                    if (!filled($value)) {
                                        continue;
                                    }
                                    if ($value instanceof \DateTimeInterface) {
                                        $value = $value->format('d.m.Y H:i');
                                    } elseif (is_bool($value)) {
                                        $value = $value ? 'Evet' : 'Hayır';
                                    } elseif (!is_scalar($value)) {
                                        continue;
                                    }
                                    $extraDetails[$label] = $value;
                                }
                            @endphp
                            <tr>
                                <td><span class="od-barcode od-cell-text">{{ filled($sample->barcode) ? $sample->barcode : 'Barkod yok' }}</span></td>
                                <td>
                                    <span class="od-cell-label">Analiz özeti</span><span class="od-cell-text">{{ filled($sample->analysis_summary) ? $sample->analysis_summary : 'Belirtilmemiş' }}</span>
                                    <span class="od-cell-sub"><span class="od-cell-label">Açıklama</span><span class="od-cell-text">{{ filled($sample->description) ? $sample->description : 'Belirtilmemiş' }}</span></span>
                                    <details class="od-extra">
                                        <summary>Ek kayıt bilgileri</summary>
                                        @if(count($extraDetails))
                                            <dl>
                                                @foreach($extraDetails as $label => $value)
                                                    <dt>{{ $label }}</dt><dd>{{ $value }}</dd>
                                                @endforeach
                                            </dl>
                                            <p class="od-extra-note">Yalnızca bu görünümde yüklenen ve dolu olan alanlar gösterilir.</p>
                                        @elseif($hasLoadedExtraField)
                                            <p class="od-extra-note">Kayıt yok.</p>
                                        @else
                                            <p class="od-extra-note">Ek bilgiler bu görünüm için yüklenmemiş.</p>
                                        @endif
                                    </details>
                                </td>
                                <td><span class="od-cell-label">Numune durumu</span><span class="od-status {{ $statusClass }}">{{ $sampleStatus }}</span><span class="od-cell-sub"><span class="od-cell-label">Genel durum</span><span class="od-cell-text">{{ filled($sample->global_status) ? $sample->global_status : 'Belirtilmemiş' }}</span></span></td>
                                <td><span class="od-cell-label">Kabul tarihi</span><span class="od-time">{{ $sample->accepted_at ? \Carbon\Carbon::parse($sample->accepted_at)->format('d.m.Y H:i') : 'Kaydedilmemiş' }}</span><span class="od-person"><span class="od-cell-label">Kabul eden</span>{{ $sample->acceptor->name ?? 'Belirtilmemiş' }}</span></td>
                                <td><span class="od-cell-label">Lab teslim tarihi</span><span class="od-time">{{ $sample->lab_accepted_at ? \Carbon\Carbon::parse($sample->lab_accepted_at)->format('d.m.Y H:i') : 'Kaydedilmemiş' }}</span><span class="od-person"><span class="od-cell-label">Teslim alan</span>{{ $sample->labAcceptor->name ?? 'Belirtilmemiş' }}</span></td>
                                <td><span class="od-location-code od-cell-text">{{ $sample->storageLocation->code ?? 'Kod belirtilmemiş' }}</span><span class="od-person od-cell-text">{{ $sample->storageLocation->name ?? 'Konum belirtilmemiş' }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="od-empty">
                <span class="od-empty-icon"><i class="fas fa-search" aria-hidden="true"></i></span>
                @if($samples->total() > 0)
                    <h3>Bu sayfada kayıt bulunamadı</h3>
                    <p>İlk sayfaya dönerek sonuçları görüntüleyebilirsiniz.</p>
                    <a href="{{ $samples->url(1) }}">İlk sayfaya dön</a>
                @elseif($hasFilters)
                    <h3>Filtrelerle eşleşen numune bulunamadı</h3>
                    <p>Barkodu veya durum seçimini değiştirerek tekrar deneyin.</p>
                    <a href="{{ url()->current() }}">Filtreleri temizle</a>
                @else
                    <h3>Henüz numune kaydı yok</h3>
                    <p>Bu teklife ait görüntülenecek bir numune bulunmuyor.</p>
                @endif
            </div>
        @endif

        @if($samples->lastPage() > 1)
            <div class="od-pagination">
                <span>Toplam {{ $formatCount($samples->total()) }} kayıt</span>
                <nav class="od-pagination-nav" aria-label="Numune listesi sayfaları">
                    @if($samples->onFirstPage())
                        <span class="od-page-disabled" aria-disabled="true"><i class="fas fa-chevron-left" aria-hidden="true"></i> Önceki</span>
                    @else
                        <a class="od-page-link" href="{{ $samples->previousPageUrl() }}" rel="prev"><i class="fas fa-chevron-left" aria-hidden="true"></i> Önceki</a>
                    @endif
                    <span class="od-page-current" aria-current="page">Sayfa {{ $formatCount($samples->currentPage()) }} / {{ $formatCount($samples->lastPage()) }}</span>
                    @if($samples->hasMorePages())
                        <a class="od-page-link" href="{{ $samples->nextPageUrl() }}" rel="next">Sonraki <i class="fas fa-chevron-right" aria-hidden="true"></i></a>
                    @else
                        <span class="od-page-disabled" aria-disabled="true">Sonraki <i class="fas fa-chevron-right" aria-hidden="true"></i></span>
                    @endif
                </nav>
            </div>
        @endif
    </section>
</div>
@endsection
