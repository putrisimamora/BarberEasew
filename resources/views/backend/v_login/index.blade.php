<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Login | BarberEase</title>

    <!-- Font Awesome -->
    <link href="{{ asset('vendor/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <!-- SB Admin 2 CSS -->
    <link href="{{ asset('vendor/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

</head>

<body
    style="
        min-height:100vh;
        background:
          linear-gradient(rgba(78,115,223,0.75), rgba(28,200,138,0.75)),
          url('{{ asset('wow.jpeg') }}') no-repeat center center fixed;
        background-size: cover;
    "
>

<div class="container">

    <div class="row justify-content-center align-items-center" style="min-height:100vh;">

        <div class="col-xl-4 col-lg-5 col-md-7">

            <div class="card shadow-lg border-0"
                 style="border-radius:18px; background:rgba(255,255,255,0.95);">

                <div class="card-body p-5">

                    <!-- ICON -->
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <i class="fas fa-cut fa-3x text-primary"></i>
                        </div>
                        <h1 class="h4 text-gray-900 font-weight-bold">
                            WELCOME BACK
                        </h1>
                        <p class="text-muted small mb-0">
                            BarberEase
                        </p>
                    </div>

                    @if (session('error'))
                        <div class="alert alert-danger text-center py-2">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- FORM -->
                    <form method="POST" action="{{ route('backend.loginProses') }}" class="user">
                        @csrf

                        <div class="form-group">
                            <input type="email"
                                   name="email"
                                   class="form-control form-control-user"
                                   placeholder="Email"
                                   required>
                        </div>

                        <div class="form-group">
                            <input type="password"
                                   name="password"
                                   class="form-control form-control-user"
                                   placeholder="Password"
                                   required>
                        </div>

                        <button type="submit"
                                class="btn btn-primary btn-user btn-block">
                            <i class="fas fa-sign-in-alt mr-1"></i> Login
                        </button>
                    </form>

                    <hr>

                    <div class="text-center">
                        <small class="text-muted">
                            © {{ date('Y') }} BarberEase
                        </small>
                    </div>

                </div>
            </div>

        </div>

    </div>

</div>

<!-- JS -->
<script src="{{ asset('vendor/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('vendor/js/sb-admin-2.min.js') }}"></script>

</body>
</html>
