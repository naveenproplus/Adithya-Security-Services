<!DOCTYPE html>
<html lang="en" dir="ltr" data-theme-mode="light"
      data-bootstrap-ltr="{{ asset('admin_assets/assets/libs/bootstrap/css/bootstrap.min.css') }}"
      data-bootstrap-rtl="{{ asset('admin_assets/assets/libs/bootstrap/css/bootstrap.rtl.min.css') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login — {{ config('app.name', 'Adithya Security Services') }}</title>
    <link rel="icon" href="{{ asset('admin_assets/assets/images/brand-logos/favicon.png') }}" type="image/png">
    <script src="{{ asset('admin_assets/assets/js/main.js') }}"></script>
    <link id="style" href="{{ asset('admin_assets/assets/libs/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin_assets/assets/css/styles.css') }}" rel="stylesheet">
    <link href="{{ asset('admin_assets/assets/css/icons.css') }}" rel="stylesheet">
    <link href="{{ asset('admin_assets/assets/libs/node-waves/waves.min.css') }}" rel="stylesheet">
    <style>
        :root { --primary-rgb: 255, 204, 0; }
        .btn-primary,
        .btn-primary:hover,
        .btn-primary:focus,
        .btn-primary:active { color: #0a0a0a !important; }
        .authentication .brand-full-logo { max-height: 5.5rem; width: auto; }
    </style>
</head>
<body class="authentication-background">
    <div class="container">
        <div class="row justify-content-center align-items-center authentication authentication-basic h-100">
            <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-6 col-sm-8 col-12">
                <div class="card custom-card my-4">
                    <div class="card-body p-5">
                        <div class="mb-4 text-center">
                            <a href="{{ route('admin.login') }}">
                                <img src="{{ asset('admin_assets/assets/images/brand-logos/full-logo.png') }}" alt="{{ config('app.name', 'Adithya Security Services') }}" class="brand-full-logo">
                            </a>
                        </div>
                        <p class="h5 fw-semibold mb-2 text-center">Sign In</p>
                        <p class="mb-4 text-muted op-7 fw-normal text-center">Welcome back. Sign in to continue.</p>

                        <form class="login-form" method="POST" action="{{ route('admin.login.post') }}">
                            @csrf
                            <div class="row gy-3">
                                <div class="col-xl-12">
                                    <label for="email" class="form-label text-default">Email Address</label>
                                    <div class="input-group">
                                        <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" placeholder="admin@example.com" value="{{ old('email') }}" required autofocus>
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-xl-12 mb-2">
                                    <label for="password" class="form-label text-default d-block">Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" id="password" name="password" placeholder="password" required>
                                        <button class="btn btn-light" type="button" id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <div class="mt-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                            <label class="form-check-label text-muted fw-normal" for="remember">Remember password</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid mt-3">
                                <button type="submit" class="btn btn-lg btn-primary btn-wave">Sign In</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('admin_assets/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/libs/node-waves/waves.min.js') }}"></script>
    <script>
    $(function() {
        if (typeof Waves !== 'undefined') {
            Waves.init();
        }
        $('#button-addon2').on('click', function() {
            const $input = $('#password');
            const $icon = $(this).find('i');
            if ($input.attr('type') === 'password') {
                $input.attr('type', 'text');
                $icon.removeClass('ri-eye-off-line').addClass('ri-eye-line');
            } else {
                $input.attr('type', 'password');
                $icon.removeClass('ri-eye-line').addClass('ri-eye-off-line');
            }
        });

        refreshCsrfToken();
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) refreshCsrfToken();
        });
        $(window).on('focus', refreshCsrfToken);

        $('.login-form').on('submit', function(e) {
            e.preventDefault();
            const $form = $(this);
            refreshCsrfToken(function() {
                const csrfToken = $('meta[name="csrf-token"]').attr('content');
                $form.find('input[name="_token"]').val(csrfToken);
                $form[0].submit();
            });
        });

        function refreshCsrfToken(callback) {
            $.ajax({
                url: '{{ route("admin.refresh-csrf") }}',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.csrf_token) {
                        $('meta[name="csrf-token"]').attr('content', response.csrf_token);
                        $('input[name="_token"]').val(response.csrf_token);
                        if (typeof callback === 'function') callback();
                    }
                },
                error: function() {
                    if (typeof callback === 'function') callback();
                }
            });
        }
    });
    </script>
</body>
</html>
