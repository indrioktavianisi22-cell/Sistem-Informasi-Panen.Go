<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Pages / Login - Panen.Go</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ asset('img/favicon.png') }}" rel="icon">
  <link href="{{ asset('img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/quill/quill.snow.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/quill/quill.bubble.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/remixicon/remixicon.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/simple-datatables/style.css') }}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">

 <style>
  body {
    background: url('/img/bg_admin.png') no-repeat center center fixed;
    background-size: cover;
    backdrop-filter: brightness(0.6);
  }

  .login-card {
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    padding: 30px 25px;
    text-align: center;
    max-width: 350px;
    margin: auto;
  }

  .login-header {
    background-color: #4CAF50;
    color: white;
    padding: 15px;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    font-weight: bold;
    font-size: 20px;
  }

  .login-subtitle {
    font-size: 12px;
    margin-top: 10px;
    color: #e0e0e0;
  }

  .form-control {
    border: 1px solid #4CAF50;
    border-radius: 4px;
  }

  .btn-login {
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 10px;
    width: 100%;
    margin-top: 15px;
  }

  .form-label {
    float: left;
    margin-bottom: 5px;
    font-weight: 500;
  }
</style>

</head>

<body>

  <main>
    <div class="container">

                @if (session('success'))
                  <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>
                @endif

                @if (session('loginError'))
                  <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    {{ session('loginError') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>
                @endif

            <section class="min-vh-100 d-flex align-items-center justify-content-center">
              <div class="login-card">
                <div class="login-header">
                  PANEN.GO
                  <div class="login-subtitle">Masuk ke akun Anda</div>
                </div>

            <form method="POST" action="/login">
              @csrf
              <div class="text-start mt-4 mb-2">
                <label for="email" class="form-label ">Email</label>
                <input type="email" name="email" class="form-control mb-3 @error('email') is-invalid @enderror" id="email" required>
                  @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                  @enderror
              </div>
              <div class="text-start mb-3">
                <label for="password" class="form-label">Kata Sandi</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" required>
                  @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                  @enderror
              </div>
              <button type="submit" class="btn-login">Masuk</button>
            </form>
          </div>
        </section>


    </div>
  </main>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <script src="{{ asset('vendor/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('vendor/chart.js/chart.umd.js') }}"></script>
  <script src="{{ asset('vendor/echarts/echarts.min.js') }}"></script>
  <script src="{{ asset('vendor/quill/quill.js') }}"></script>
  <script src="{{ asset('vendor/simple-datatables/simple-datatables.js') }}"></script>
  <script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
  <script src="{{ asset('vendor/php-email-form/validate.js') }}"></script>

  <script src="{{ asset('js/main.js') }}"></script>

</body>

</html>