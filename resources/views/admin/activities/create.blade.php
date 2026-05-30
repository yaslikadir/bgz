@extends('layouts.admin')



@section('content')
<div class="container-fluid px-4 mt-3">
    <div class="card shadow-none border">
        <div class="card-header bg-dark text-white py-2">
            <h6 class="mb-0 fs-sm"><i data-feather="calendar" class="me-1"></i> Yeni Aktivite / Görüşme Kaydı</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.activities.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 border-end">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">İlgili Müşteri</label>
                            <select name="customer_id" class="form-select form-select-sm" required id="customer_select">
                                <option value="">Müşteri Seçiniz</option>
                                @foreach($customers as $cust)
                                    <option value="{{ $cust->id }}" @selected(request('customer_id') == $cust->id)>
                                        {{ $cust->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Görüşülen Kontak (Yetkili)</label>
                            <select name="contact_id" id="contact_select" class="form-select form-select-sm">
                                <option value="">Önce Müşteri Seçiniz</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Aktivite Türü</label>
                                <select name="type" class="form-select form-select-sm" required>
                                    @foreach($activityTypes as $at)
                                        <option value="{{ $at->value }}">{{ $at->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Tarih / Saat</label>
                                <input class="form-control" id="date" name="date" type="datetime-local" value="{{ old('date') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Görüşme Konusu</label>
                            <input type="text" name="subject" class="form-control form-control-sm" placeholder="Örn: Teklif Hakkında" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Görüşme Detayları / Notlar</label>
                            <textarea name="description" class="form-control form-control-sm" rows="5" placeholder="Görüşme içeriğini buraya giriniz..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Durum</label>
                            <select name="status" class="form-select form-select-sm">
                                @foreach($activityStatuses as $as)
                                    <option value="{{ $as->value }}">{{ $as->label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="text-end border-top pt-3 mt-3">
                    <button type="submit" class="btn btn-success btn-sm px-4 shadow-sm">Kaydet</button>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm px-4 shadow-sm">Vazgeç</a>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Kontakları Dinamik Getiren JS --}}
<script>
document.getElementById('customer_select').addEventListener('change', function() {
    const customerId = this.value;
    const contactSelect = document.getElementById('contact_select');
    
    // Temizle
    contactSelect.innerHTML = '<option value="">Yükleniyor...</option>';

    if (!customerId) {
        contactSelect.innerHTML = '<option value="">Önce Müşteri Seçiniz</option>';
        return;
    }

    // Ajax isteği (Fetch API)
    fetch(`/admin/get-contacts/${customerId}`)
        .then(response => response.json())
        .then(data => {
            contactSelect.innerHTML = '<option value="">Kontak Seçiniz (Opsiyonel)</option>';
            data.forEach(contact => {
                contactSelect.innerHTML += `<option value="${contact.id}">${contact.full_name}</option>`;
            });
        })
        .catch(error => {
            console.error('Hata:', error);
            contactSelect.innerHTML = '<option value="">Yükleme Hatası!</option>';
        });
});

// Sayfa ilk açıldığında eğer müşteri seçiliyse (URL'den geliyorsa) kontakları yükle
window.addEventListener('DOMContentLoaded', (event) => {
    if(document.getElementById('customer_select').value) {
        document.getElementById('customer_select').dispatchEvent(new Event('change'));
    }
});
</script>
@endsection