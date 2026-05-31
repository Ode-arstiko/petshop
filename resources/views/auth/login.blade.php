<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Petshop | Login</title>
    <link rel="shortcut icon" type="image/png" href="/vendor/template/src/assets/images/logos/logo3.png" />
    <link rel="stylesheet" href="vendor/template/src/assets/css/styles.min.css" />
    <style>
        body {
            background-image: url('https://lh3.googleusercontent.com/p/AF1QipMIMEi_XZJBdlOcVEAmr0mbELa22uz5KNdf6E2Y=s1360-w1360-h1020-rw');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            backdrop-filter: blur(5px) brightness(80%);
        }

        .bg-gradient-custom {
          background: linear-gradient(to right, rgb(70, 70, 255), rgb(170, 170, 255));
          color: white;
          border: none;
          border-radius: 10px;
        }

        .bg-gradient-custom:hover {
          color: rgb(221, 221, 221);
          background: linear-gradient(to right, rgb(70, 70, 255), rgb(170, 170, 255));
        }
    </style>
</head>

<body>
    <!-- Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">

        <div
            class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
            <div class="d-flex align-items-center justify-content-center w-100">
                <div class="row justify-content-center w-100">
                    <div class="col-md-8 col-lg-4 col-xxl-3">
                        <div class="card shadow-lg rounded-3 mb-0">
                            <div class="card-body p-4">
                                <h1 class="text-center mb-1 fw-bold text-primary">{{ $configuration->nama_toko }}</h1>
                                <p class="text-center mb-4 text-muted">Login to start ur session</p>

                                @if (session()->has('loginError'))
                                    <div class="alert alert-danger">{{ session('loginError') }}</div>
                                @endif

                                <form action="/login/do" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" id="email"
                                            required>
                                    </div>

                                    <div class="mb-4">
                                        <label for="password" class="form-label">Password</label>
                                        <div class="position-relative">
                                            <input type="password" name="password" class="form-control pe-5"
                                                id="password" required>
                                            <button type="button" onclick="togglePassword()"
                                                class="btn btn-sm bg-transparent border-0 position-absolute end-0 top-50 translate-middle-y me-2">
                                                <i id="toggleIcon" class="ti ti-eye-off text-muted"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between mb-4">
                                        <div class="form-check">
                                            <!-- Kosongkan jika tidak pakai "Remember me" -->
                                        </div>
                                    </div>

                                    <button type="submit" class="bg-gradient-custom w-100 py-2">Sign In</button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<footer>
    <!-- Script -->
    <script src="vendor/template/src/assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="vendor/template/src/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('ti-eye-off');
                icon.classList.add('ti-eye');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('ti-eye');
                icon.classList.add('ti-eye-off');
            }
        }
    </script>
</footer>

</html>
