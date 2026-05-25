<!doctype html>
<html lang="id"
      data-layout="twocolumn"
      data-sidebar="light"
      data-sidebar-size="lg"
      data-sidebar-image="none"
      data-preloader="disable">

<head>
    <meta charset="utf-8" />
    <title>Login | Sistem Kasir</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    {{-- Layout config JS --}}
    <script src="{{ asset('assets/js/layout.js') }}"></script>

    {{-- Bootstrap CSS --}}
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />

    {{-- Icons CSS --}}
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

    {{-- App CSS --}}
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />

    {{-- Custom CSS --}}
    <link href="{{ asset('assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />
</head>

<body>

<div class="auth-page-wrapper pt-5">

    {{-- Background --}}
    <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
        <div class="bg-overlay"></div>

        <div class="shape">
            <svg xmlns="http://www.w3.org/2000/svg"
                 version="1.1"
                 xmlns:xlink="http://www.w3.org/1999/xlink"
                 viewBox="0 0 1440 120">
                <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
            </svg>
        </div>
    </div>

    {{-- Content --}}
    <div class="auth-page-content">
        <div class="container">

            {{-- Logo / Judul --}}
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center mt-sm-5 mb-4 text-white-50">
                        <div>
                            <h3 class="text-white fw-bold mb-1">Sistem Kasir</h3>
                        </div>
                        <p class="mt-3 fs-15 fw-semibold">
                            Aplikasi Manajemen Kasir dan Penjualan
                        </p>
                    </div>
                </div>
            </div>

            {{-- Form Login --}}
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card mt-4 shadow-lg border-0">

                        <div class="card-body p-4">
                            <div class="text-center mt-2">
                                <h5 class="text-primary">Selamat Datang</h5>
                                <p class="text-muted">
                                    Silakan login untuk masuk ke Sistem Kasir.
                                </p>
                            </div>

                            <div class="p-2 mt-4">

                                {{-- Error --}}
                                @if ($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        {{ $errors->first() }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                <form action="{{ route('login.process') }}" method="POST">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email"
                                               name="email"
                                               id="email"
                                               class="form-control"
                                               value="{{ old('email') }}"
                                               placeholder="Masukkan email"
                                               required
                                               autofocus>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="password-input">Password</label>

                                        <div class="position-relative auth-pass-inputgroup mb-3">
                                            <input type="password"
                                                   name="password"
                                                   id="password-input"
                                                   class="form-control pe-5 password-input"
                                                   placeholder="Masukkan password"
                                                   required>

                                            <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                    type="button"
                                                    id="password-addon">
                                                <i class="ri-eye-fill align-middle"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="remember"
                                               id="auth-remember-check">
                                        <label class="form-check-label" for="auth-remember-check">
                                            Ingat saya
                                        </label>
                                    </div>

                                    <div class="mt-4">
                                        <button class="btn btn-success w-100" type="submit">
                                            Login
                                        </button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>

                    <div class="mt-4 text-center">
                        <p class="mb-0 text-white-50">
                            © {{ date('Y') }} Sistem Kasir
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

{{-- JAVASCRIPT --}}
<script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
<script src="{{ asset('assets/libs/feather-icons/feather.min.js') }}"></script>
<script src="{{ asset('assets/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
<script src="{{ asset('assets/js/plugins.js') }}"></script>

{{-- Particles JS --}}
<script src="{{ asset('assets/libs/particles.js/particles.js') }}"></script>
<script src="{{ asset('assets/js/pages/particles.app.js') }}"></script>

{{-- Password show/hide --}}
<script src="{{ asset('assets/js/pages/password-addon.init.js') }}"></script>

</body>
</html>
