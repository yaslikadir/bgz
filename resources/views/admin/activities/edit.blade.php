@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 mt-3">
    <div class="card shadow-none border">
        <div class="card-header bg-dark text-white py-2">
            <h6 class="mb-0 fs-sm"><i data-feather="edit-2" class="me-1"></i> Aktivite / Görüşme Kaydını Düzenle</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.activities.update', $activity->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 border-end">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">İlgili Müşteri</label>
                            <select name="customer_id" class="form-select form-select-sm" required id="customer_select">
                                @foreach($customers as $cust)
                                    <option value="{{ $cust->id }}" @selected($activity->customer_id == $cust->id)>{{ $cust->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Görüşülen Kontak (Yetkili)</label>
                            <select name="contact_id" id="contact_select" class="form-select form-select-sm">
                                <option value="">Yükleniyor...</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Aktivite Türü</label>
                                <select name="type" class="form-select form-select-sm" required>
                                    @foreach($activityTypes as $at)
                                        <option value="{{ $at->value }}" @selected($activity->type == $at->value)>{{ $at->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Tarih / Saat</label>
                                <input type="datetime-local" name="activity_date" class="form-control form-control-sm" 
                                       value="{{ \Carbon\Carbon::parse($activity->activity_date)->format('Y-m-d\TH:i') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Görüşme Konusu</label>
                            <input type="text" name="subject" class="form-control form-control-sm" value="{{ $activity->subject }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Görüşme Detayları</label>
                            <textarea name="description" class="form-control form-control-sm" rows="5">{{ $activity->description }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Durum</label>
                            <select name="status" class="form-select form-select-sm">
                                @foreach($activityStatuses as $as)
                                    <option value="{{ $as->value }}" @selected($activity->status == $as->value)>{{ $as->label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="text-end border-top pt-3 mt-3">
                    <button type="submit" class="btn btn-primary btn-sm px-4 shadow-sm">Güncelle</button>
                    <a href="{{ route('admin.activities.index') }}" class="btn btn-secondary btn-sm px-4 shadow-sm">Vazgeç</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Kontakları yükleme fonksiyonu
function loadContacts(customerId, selectedContactId = null) {
    const contactSelect = document.getElementById('contact_select');
    if (!customerId) return;

    fetch(`/admin/get-contacts/${customerId}`)
        .then(response => response.json())
        .then(data => {
            contactSelect.innerHTML = '<option value="">Kontak Seçiniz (Opsiyonel)</option>';
            data.forEach(contact => {
                const isSelected = contact.id == selectedContactId ? 'selected' : '';
                contactSelect.innerHTML += `<option value="${contact.id}" ${isSelected}>${contact.full_name}</option>`;
            });
        });
}

// Müşteri değişince kontakları güncelle
document.getElementById('customer_select').addEventListener('change', function() {
    loadContacts(this.value);
});

// Sayfa yüklendiğinde mevcut kontağı seçili getir
window.addEventListener('DOMContentLoaded', () => {
    loadContacts({{ $activity->customer_id }}, {{ $activity->contact_id ?? 'null' }});
});
</script>
@endsection