
<div class="container-fluid">
    <div class="row"> <!-- Header -->
        <div class="header d-flex justify-content-between align-items-center px-3 py-3">
            <!-- Left: Logo -->
            <div class="d-flex align-items-center">
                <!-- Mobile Sidebar Toggle Button -->
                <button class="btn btn-light d-lg-none me-2" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#mobileSidebar">
                    ☰
                </button>
                <div class="logo">
                    <img src="{{ asset('public/front/assets/images/gpslogo.png') }}" alt="Logo" class="logo"
                        height="40">
                </div>
            </div>

            <!-- Center: Empty or placeholder -->
            <div class="flex-grow-1 text-center">
                <!-- Optionally add title/search bar/etc. here -->
                <!-- <h4 class="m-0">Dashboard</h4> -->
            </div>

            <!-- Right: Notifications and Profile -->
            <div class="d-flex align-items-center">
                <span class="me-3"><i class="fa fa-bell" aria-hidden="true"></i></span>

                <div class="dropdown profile-menu">
                    <button class="btn btn-secondary dropdown-toggle d-flex align-items-center" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://i.pravatar.cc/40" alt="Profile" class="profile-avatar rounded-circle"
                            width="32" height="32">
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.index') }}"><i class="fa fa-user me-2"></i>My Profile</a>
                        </li>
                        <li><a class="dropdown-item" id="logout_button"><i class="fa fa-sign-out me-2"></i>Log Out</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
<script>
var listing = [];
$.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
function getQueryStringWithoutPage() {
  const params = new URLSearchParams(window.location.search);
  params.delete('page'); // remove only the 'page' param
  const qs = params.toString();
  return qs ? '?' + qs : '';
}
</script>
