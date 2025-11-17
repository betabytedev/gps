<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Forgot Password - GPS Wala</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(to top, #0E1438, #132A56, #132A56, #0C0F30);
    }
    .login-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }
    .login-card {
      color: #fff;
      border-radius: 12px;
      max-width: 560px;
      width: 100%;
    }
    .login-card h2 {
      font-size: 32px;
      font-weight: bold;
      margin-bottom: 1.5rem;
    }
    .form-control {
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
    .forgot-link { color: #fff; text-decoration: none; }
  </style>
</head>
<body>

<div class="container-fluid login-container">
  <div class="login-card">
    <div class="text-left mb-4">
      <img src="{{ asset('public/front/assets/images/plan.png') }}" alt="Top Decoration" class="img-fluid" style="max-height: 120px;">
    </div>

    <h2>Forgot Password</h2>
    <p>Enter your registered email to receive an OTP.</p>

    <form id="forgotForm">
      @csrf
      <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
      <button type="submit" class="btn login-btn">Send OTP</button>
    </form>

    <p class="text-center mt-4"><a href="{{ route('login') }}" class="forgot-link">Back to Login</a></p>

    <div class="text-left mt-5">
      <img src="{{ asset('public/front/assets/images/box.png') }}" alt="Bottom Decoration" class="img-fluid" style="max-height: 120px;">
    </div>
  </div>
</div>

<script>
$('#forgotForm').on('submit', function(e){
    e.preventDefault();
    $.ajax({
        url: "{{ route('forgot.sendOtp') }}",
        type: 'POST',
        data: $(this).serialize(),
        beforeSend: function() { toastr.info('Sending OTP...', 'Please wait'); },
        success: function() {
            toastr.success('OTP sent successfully!');
            setTimeout(() => { window.location.href = "{{ route('forgot.verifyForm') }}"; }, 1000);
        },
        error: function(xhr){
            let msg = xhr.responseJSON?.message || 'Something went wrong';
            toastr.error(msg);
        }
    });
});
</script>
</body>
</html>
