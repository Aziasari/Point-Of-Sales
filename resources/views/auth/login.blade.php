<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Login</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('template/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('template/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <style>
        body {
            background-color: #f1f1f1;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-image {
            background: url("{{ asset('image/bg1.png') }}") no-repeat center center;
            background-size: cover;
            position: relative;
            border-radius: 20px 0 0 20px;
        }

        .overlay {
            background-color: rgba(68, 51, 255, 0.5);
            width: 100%;
            height: 100%;
            border-radius: 20px 0 0 20px;
        }

        .overlay h1 {
            color: white;
            font-weight: bold;
            font-size: 2rem;
        }

        .form-control {
            border-radius: 8px;
            font-size: 1.1rem;
            padding: 0.75rem 1rem;
        }

        .btn-login {
            background-color: #563bff;
            color: white;
            border-radius: 8px;
            font-size: 1.1rem;
            padding: 0.75rem;
        }

        @media (max-width: 767.98px) {
            .login-image {
                border-radius: 20px 20px 0 0;
            }

            .overlay {
                border-radius: 20px 20px 0 0;
            }

            .overlay h1 {
                font-size: 1.5rem;
            }
        }
    </style>

</head>

<body>

    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">
        <div class="row w-100 mx-2 mx-md-5 shadow rounded overflow-hidden" style="max-width: 1200px;">
            <!-- Left Side (Image) -->
            <div class="col-12 col-md-6 p-0 d-flex align-items-center justify-content-center login-image">
                <div class="overlay d-flex align-items-center justify-content-center text-center px-3">
                    <h1>PALAKOTO AGRO INDUSTRI</h1>
                </div>
            </div>

            <!-- Right Side (Form) -->
            <div
                class="col-12 col-md-6 bg-white py-5 px-5 d-flex flex-column align-items-center justify-content-center">
                <img src="{{ asset('image/logo.png') }}" alt="Logo" class="mb-4" style="width: 180px;">
                <h3 class="mb-4 font-weight-bold">LOGIN</h3>
                <form action="{{ route('login.authenticate') }}" method="POST" class="w-100"
                    style="max-width: 450px;">
                    @csrf
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username"
                            class="form-control @error('username') is-invalid @enderror" required />
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password"
                            class="form-control @error('password') is-invalid @enderror" required />
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <button type="submit" class="btn btn-login btn-block mt-3">LOGIN</button>
                </form>
            </div>

        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('template/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('template/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('template/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('template/js/sb-admin-2.min.js') }}"></script>

</body>

</html>
