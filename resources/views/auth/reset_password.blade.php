<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Reset Password - GPS Wala</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
  <style>
    body { background: linear-gradient(to top, #0E1438, #132A56, #132A56, #0C0F30); color: #fff; font-family: Arial, sans-serif; }
    .login-container { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1rem; }
    .login-card { border-radius: 12px; max-width: 560px; width: 100%; }
    .form-control { border-radius: 8px; padding: 16px; margin-top: 17px; }
    .login-btn { background-image: linear-gradient(#274D98, #0D2B5E); color: #fff; border: none; width: 100%; border-radius: 8px; padding: 16px; margin-top: 24px; }
    .forgot-link { color: #fff; text-decoration: none; }
  </style>
</head>
<body>
<div class="container-fluid login-container">
  <div class="login-card">
    <div class="text-left mb-4">
      <img src="{{ asset('public/front/assets/images/plan.png') }}" class="img-fluid" style="max-height: 120px;">
    </div>
    <h2>Reset Password</h2>
    <form id="resetForm">
      @csrf
      <input type="hidden" name="email" value="{{ $email }}">
      <input type="password" name="password" class="form-control" placeholder="New Password" required>
      <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
      <button type="submit" class="btn login-btn">Reset Password</button>
    </form>
    <p class="text-center mt-4"><a href="{{ route('login') }}" class="forgot-link">Back to Login</a></p>
    <div class="text-left mt-5">
      <img src="{{ asset('public/front/assets/images/box.png') }}" class="img-fluid" style="max-height: 120px;">
    </div>
  </div>
</div>

<script>
$('#resetForm').on('submit', function(e){
    e.preventDefault();
    $.ajax({
        url: "{{ route('forgot.reset') }}",
        type: 'POST',
        data: $(this).serialize(),
        beforeSend: () => toastr.info('Resetting password...'),
        success: () => {
            toastr.success('Password reset successfully!');
            setTimeout(() => window.location.href = "{{ route('login') }}", 1000);
        },
        error: xhr => toastr.error(xhr.responseJSON?.message || 'Failed to reset password')
    });
});
</script>
</body>
</html>
