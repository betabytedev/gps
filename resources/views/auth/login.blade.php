<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>GPS Wala Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- Head: Toastr CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>

<!-- Body End: jQuery + Toastr JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
  <style>
    body {
          margin: 0;
          font-family: Arial, sans-serif;
          /* background: linear-gradient(#0a1030, #10234b, #0c1232); */
          background: linear-gradient(
        to top,
        #0E1438 ,    /* Blue start */
        #132A56 ,    /* Blue end */
        #132A56,    /* Purple start */
        #0C0F30    /* Purple end */
      );
    }

    .login-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
      padding-left: 0;
    }

    .login-card {
        /* background: #1c2a4b; */
        color: #fff;
        border-radius: 12px;
        /* padding: 2rem; */
        /* box-shadow: 0 0 20px rgba(0, 0, 0, 0.3); */
    }

    .login-card h2 {
      font-size: 36px;
      font-weight: bold;
      margin-bottom: 2rem;
    }

    .login-card .form-control {
      border-radius: 8px;
      padding: 16px;
      margin-top: 17px;
    }

    .login-btn {
      background-image: linear-gradient(#274D98, #0D2B5E);
      color: #fff;
      border: none;
      width: 100%;
      border-radius: 8px;
      padding: 16px;
      margin-top: 24px;
    }

    .info-side {
      text-align: center;
    }

    .dashboard-img {
      max-width: 100%;
      height: auto;
    }

    .text-link {
      color: #9ec5fe;
      font-weight: 600;
      text-decoration: none;
    }
    .forgot-link {
      color: #fff;
      text-decoration: none;
    }

    /* Responsive Tweaks */
    @media (max-width: 992px) {
      .login-card h2 {
        font-size: 28px;
        text-align: center;
      }
      .login-card {
        padding: 1.5rem;
      }
    }

    @media (max-width: 576px) {
      .login-card {
        padding: 1rem;
        border-radius: 0;
      }

      .login-card .form-control {
        padding: 12px;
      }

      .login-btn {
        padding: 12px;
      }
    }
  </style>
</head>
<body>

<div class="container-fluid login-container">
  <div class="row w-100 align-items-center">
    <!-- Left Info Side -->
    <div class="col-lg-6 d-none d-lg-flex justify-content-center info-side">
      <img src="{{ asset('public/front/assets/images/login-img.png') }}" alt="Dashboard Mockup" class="dashboard-img"/>
    </div>

    <!-- Right Login Form -->
    <div class="col-lg-6 col-md-12">
      <div class="login-card mx-auto" style="max-width: 560px;">
        <!-- Top image -->
        <div class="text-left mb-4">
          <img src="{{ asset('public/front/assets/images/plan.png') }}" alt="Top Decoration" class="img-fluid" style="max-height: 120px;">
        </div>

        <h2>Log in to<br>your account</h2>

        <form id="loginForm">
            @csrf
            <input type="text" class="form-control" id="email" name="email" placeholder="Email">
            <input type="password" class="form-control" id="password" name="password" placeholder="Password">
            <div class="d-flex justify-content-end mt-3">
                <a href="{{ route('forgot.form') }}" class="forgot-link">Forgot Password?</a>
            </div>

            <button type="submit" class="btn login-btn mt-3">Log In</button>
        </form>

        <!-- Bottom image -->

        <p class="text-center mt-4 mb-5">Don’t have an account? <a href="{{ route('SignUp') }}" class="text-link">Sign Up</a></p>

        <div class="text-left mt-5">
          <img src="{{ asset('public/front/assets/images/box.png') }}" alt="Bottom Decoration" class="img-fluid" style="max-height: 120px;">
        </div>
      </div>

    </div>
  </div>
</div>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.1/js/dataTables.min.js"></script>

    <script>
        function scrollToTarget() {
        const target = document.getElementById('dashboard');
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        } else {
            console.error("Target element not found");
        }
        }


    </script>
<script>
$(document).ready(function () {
    $('#loginForm').on('submit', function (e) {
        e.preventDefault();

        let formData = {
            email: $('#email').val(),
            password: $('#password').val(),
            _token: $('input[name="_token"]').val()
        };

        $.ajax({
            url: "{{ route('login.post') }}",
            method: "POST",
            data: formData,
            beforeSend: function() {
                toastr.info('Processing login...', 'Please wait');
            },
            success: function(response) {
                if (response.status) {
                    toastr.success(response.message, 'Success');
                    setTimeout(() => {
                        window.location.href = response.redirect_url;
                    }, 1000);
                } else {
                    toastr.error(response.message, 'Login Failed');
                }
            },
            error: function(xhr) {
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    $.each(errors, function (key, value) {
                        toastr.error(value[0]);
                    });
                } else {
                    toastr.error('Something went wrong. Please try again.');
                }
            }
        });
    });
});
</script>



</body>




</html>
