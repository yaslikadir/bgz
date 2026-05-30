<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $form->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .form-container { max-width: 700px; margin: 50px auto; background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-top: 5px solid #0d6efd; }
        .rating-star { cursor: pointer; color: #ddd; font-size: 1.5rem; margin-right: 5px; transition: color 0.2s; }
        .rating-star.checked { color: #ffc107; }
        .rating-wrapper input { display: none; }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        {{-- LOGO ALANI --}}
        <div class="text-center mb-4">
            <h3 class="fw-bold text-primary">{{ $form->title }}</h3>
            <p class="text-muted">{{ $form->description }}</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('public.feedback.store', $form->slug) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            {{-- DİNAMİK ALANLARI DÖNGÜYLE OLUŞTURUYORUZ --}}
            @foreach($form->fields as $field)
                <div class="mb-4">
                    <label class="form-label fw-bold">
                        {{ $field->label }}
                        @if($field->is_required) <span class="text-danger">*</span> @endif
                    </label>

                    {{-- 1. METİN KUTUSU (TEXT) --}}
                    @if($field->type == 'text' || $field->type == 'email')
                        <input type="{{ $field->type }}" name="{{ $field->name }}" class="form-control" 
                               value="{{ old($field->name) }}" {{ $field->is_required ? 'required' : '' }}>

                    {{-- 2. UZUN METİN (TEXTAREA) --}}
                    @elseif($field->type == 'textarea')
                        <textarea name="{{ $field->name }}" class="form-control" rows="4" 
                                  {{ $field->is_required ? 'required' : '' }}>{{ old($field->name) }}</textarea>

                    {{-- 3. SEÇİM KUTUSU (SELECT) --}}
                    @elseif($field->type == 'select')
                        <select name="{{ $field->name }}" class="form-control" {{ $field->is_required ? 'required' : '' }}>
                            <option value="">Seçiniz...</option>
                            @foreach($field->options as $option)
                                <option value="{{ $option }}" {{ old($field->name) == $option ? 'selected' : '' }}>{{ $option }}</option>
                            @endforeach
                        </select>

                    {{-- 4. DOSYA YÜKLEME (FILE) --}}
                    @elseif($field->type == 'file')
                        <input type="file" name="{{ $field->name }}" class="form-control">
                        <div class="form-text small">Maksimum 10MB. (Resim, PDF)</div>

                    {{-- 5. YILDIZLI PUANLAMA (RATING) --}}
                    @elseif($field->type == 'rating')
                        <div class="rating-wrapper">
                            @foreach($field->options as $val)
                                <i class="fas fa-star rating-star" data-val="{{ $val }}" data-target="{{ $field->name }}"></i>
                            @endforeach
                            <input type="hidden" name="{{ $field->name }}" id="{{ $field->name }}" value="{{ old($field->name) }}" {{ $field->is_required ? 'required' : '' }}>
                        </div>

                    {{-- 6. ÇOKLU SEÇİM (CHECKBOX) - YENİ --}}
                    @elseif($field->type == 'checkbox')
                        <div class="card p-3 border-light bg-light">
                            @foreach($field->options as $option)
                                <div class="form-check">
                                    {{-- name="field_name[]" yapıyoruz ki array olarak gitsin --}}
                                    <input class="form-check-input" type="checkbox" name="{{ $field->name }}[]" value="{{ $option }}" id="{{ $field->name }}_{{ $loop->index }}">
                                    <label class="form-check-label" for="{{ $field->name }}_{{ $loop->index }}">
                                        {{ $option }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                    {{-- 7. TEKLİ SEÇİM (RADIO) - YENİ --}}
                    @elseif($field->type == 'radio')
                        <div class="card p-3 border-light bg-light">
                            @foreach($field->options as $option)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="{{ $field->name }}" value="{{ $option }}" id="{{ $field->name }}_{{ $loop->index }}" {{ $field->is_required ? 'required' : '' }}>
                                    <label class="form-check-label" for="{{ $field->name }}_{{ $loop->index }}">
                                        {{ $option }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                    @endif {{-- IF BURADA KAPANIYOR --}}
                </div>
            @endforeach {{-- DÖNGÜ BURADA KAPANIYOR --}}

            {{-- KVKK METNİ --}}
            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="kvkk" required>
                <label class="form-check-label small text-muted" for="kvkk">
                    Kişisel verilerimin ISO 17025 Şikayet Yönetimi prosedürü kapsamında işlenmesini kabul ediyorum.
                </label>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg fw-bold">
                    <i class="fas fa-paper-plane me-2"></i> GÖNDER
                </button>
            </div>
        </form>
    </div>
</div>

{{-- YILDIZ PUANLAMA İÇİN JS --}}
<script>
    document.querySelectorAll('.rating-wrapper').forEach(wrapper => {
        const stars = wrapper.querySelectorAll('.rating-star');
        const input = wrapper.querySelector('input[type="hidden"]');
        
        stars.forEach(star => {
            star.addEventListener('click', function() {
                let val = this.dataset.val;
                input.value = val;
                updateStars(stars, val);
            });

            star.addEventListener('mouseover', function() {
                let val = this.dataset.val;
                updateStars(stars, val);
            });
            
            star.addEventListener('mouseout', function() {
                let currentVal = input.value;
                updateStars(stars, currentVal);
            });
        });
    });

    function updateStars(stars, value) {
        stars.forEach(s => {
            if(s.dataset.val <= value) {
                s.classList.remove('far'); 
                s.classList.add('fas');    
                s.style.color = '#ffc107';
            } else {
                s.classList.remove('fas');
                s.classList.add('far');    
                s.style.color = '#e4e5e9';
            }
        });
    }
</script>

</body>
</html>