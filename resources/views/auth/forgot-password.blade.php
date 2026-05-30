<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Şifremi Unuttum - {{ config('app.name') }}</title>
        
        <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
        <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}" />
        <script data-search-pseudo-elements defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/js/all.min.js" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.0/feather.min.js" crossorigin="anonymous"></script>

        <style>
            .bg-forgot-image {
                /* Şifre kurtarma için daha sakin, dingin bir manzara */
                background-image: url('https://images.unsplash.com/photo-1490730141103-6cac27aaab94?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
                background-repeat: no-repeat;
                background-position: center;
                background-size: cover;
                min-height: 100vh;
            }
            .forgot-form-bg {
                background-color: #f2f6fc;
            }
        </style>
    </head>
    <body class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container-fluid ps-0 pe-0">
                        <div class="row g-0">
                            <div class="col-lg-6 d-none d-lg-block bg-forgot-image shadow-lg"></div>

                            <div class="col-lg-6 forgot-form-bg">
                                <div class="d-flex align-items-center justify-content-center min-vh-100 w-100">
                                    <div class="col-md-8 col-lg-7">
                                        <div class="card shadow-lg border-0 rounded-lg">
                                            <div class="card-header justify-content-center">
                                                <h3 class="fw-light my-4 text-center">Şifre Kurtarma</h3>
                                            </div>
                                            <div class="card-body">
                                                <div class="small mb-4 text-muted">
                                                    Parolanızı mı unuttunuz? Hiç sorun değil. Sadece bize e-posta adresinizi bildirin; size yeni bir şifre seçmenizi sağlayacak bir şifre sıfırlama bağlantısı gönderelim.
                                                </div>

                                                @if (session('status'))
                                                    <div class="alert alert-success border-0 shadow-sm mb-4" role="alert">
                                                        {{ session('status') }}
                                                    </div>
                                                @endif

                                                <form method="POST" action="{{ route('password.email') }}">
                                                    @csrf

                                                    <div class="mb-3">
                                                        <label class="small mb-1" for="email">E-posta Adresiniz</label>
                                                        <input class="form-control py-3 @error('email') is-invalid @enderror" 
                                                               id="email" type="email" name="email" 
                                                               value="{{ old('email') }}" required autofocus 
                                                               placeholder="isim@sirket.com" />
                                                        @error('email')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                        <a class="small text-decoration-none" href="{{ route('login') }}">
                                                            <i class="fas fa-arrow-left me-1"></i> Girişe Dön
                                                        </a>
                                                        <button type="submit" class="btn btn-primary btn-lg">Bağlantı Gönder</button>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="card-footer text-center py-3">
                                                <div class="small">
                                                    <a href="{{ route('register') }}" class="text-decoration-none">Hesabınız yok mu? Hemen kaydolun!</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
            <div id="layoutAuthentication_footer">
                <footer class="footer-admin mt-auto footer-dark">
                    <div class="container-xl px-4">
                        <div class="row">
                            <div class="col-md-6 small">Copyright &copy; {{ config('app.name') }} 2025</div>
                            <div class="col-md-6 text-md-end small">
                                <a href="#!">Gizlilik</a> &middot; <a href="#!">Şartlar</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="{{ asset('js/scripts.js') }}"></script>
    </body>
</html>