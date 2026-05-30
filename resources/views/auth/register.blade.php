<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Kayıt Ol - {{ config('app.name') }}</title>
        
        <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
        <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}" />
        <script data-search-pseudo-elements defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/js/all.min.js" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.0/feather.min.js" crossorigin="anonymous"></script>

        <style>
            .bg-register-image {
                /* Giriş sayfasından farklı ama uyumlu bir doğa resmi */
                background-image: url('https://images.unsplash.com/photo-1441974231531-c6227db76b6e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
                background-repeat: no-repeat;
                background-position: center;
                background-size: cover;
                min-height: 100vh;
            }
            .register-form-bg {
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
                            <div class="col-lg-6 d-none d-lg-block bg-register-image shadow-lg"></div>

                            <div class="col-lg-6 register-form-bg">
                                <div class="d-flex align-items-center justify-content-center min-vh-100 w-100">
                                    <div class="col-md-10 col-lg-8">
                                        <div class="card shadow-lg border-0 rounded-lg my-5">
                                            <div class="card-header justify-content-center">
                                                <h3 class="fw-light my-3 text-center">Yeni Hesap Oluştur</h3>
                                            </div>
                                            <div class="card-body">
                                                <form method="POST" action="{{ route('register') }}">
                                                    @csrf

                                                    <div class="mb-3">
                                                        <label class="small mb-1" for="name">Ad Soyad</label>
                                                        <input class="form-control py-3 @error('name') is-invalid @enderror" 
                                                               id="name" type="text" name="name" 
                                                               value="{{ old('name') }}" required autofocus placeholder="Adınız ve Soyadınız" />
                                                        @error('name')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="small mb-1" for="email">Email Adresi</label>
                                                        <input class="form-control py-3 @error('email') is-invalid @enderror" 
                                                               id="email" type="email" name="email" 
                                                               value="{{ old('email') }}" required placeholder="isim@sirket.com" />
                                                        @error('email')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="row gx-3">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="small mb-1" for="password">Şifre</label>
                                                                <input class="form-control py-3 @error('password') is-invalid @enderror" 
                                                                       id="password" type="password" name="password" 
                                                                       required autocomplete="new-password" placeholder="Şifre oluşturun" />
                                                                @error('password')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="small mb-1" for="password_confirmation">Şifre Tekrar</label>
                                                                <input class="form-control py-3" 
                                                                       id="password_confirmation" type="password" 
                                                                       name="password_confirmation" required placeholder="Şifreyi onaylayın" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="d-grid mt-4">
                                                        <button type="submit" class="btn btn-primary btn-lg">Hesap Oluştur</button>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="card-footer text-center py-3">
                                                <div class="small">
                                                    <a href="{{ route('login') }}" class="text-decoration-none">Zaten bir hesabınız var mı? Giriş yapın</a>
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