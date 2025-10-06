@php
    use Illuminate\Support\Facades\Route;
    $currentRouteName = Route::currentRouteName();
    $activeRoutes = ['front-pages-pricing', 'front-pages-payment', 'front-pages-checkout', 'front-pages-help-center'];
    $activeClass = in_array($currentRouteName, $activeRoutes) ? 'active' : '';
@endphp
<style>
  .landing-nav-menu .navbar-nav {
    display: flex;
    justify-content: center; /* Center the menu */
    width: 100%;             /* Take full width inside navbar-collapse */
    position: absolute;      /* Position in the center */
    left: 50%;
    transform: translateX(-50%);
}
</style>
<!-- Navbar: Start -->
<nav class="layout-navbar shadow-none py-0">
    <div class="container">
        <div class="navbar navbar-expand-lg landing-navbar px-3 px-md-8">
            <!-- Menu logo wrapper: Start -->
            <div class="navbar-brand app-brand demo d-flex py-0 me-4 me-xl-6">
                <!-- Mobile menu toggle: Start-->
                <button class="navbar-toggler border-0 px-0 me-4" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <i class="icon-base ri ri-menu-fill icon-lg align-middle text-heading fw-medium"></i>
                </button>
                <!-- Mobile menu toggle: End-->
                <a href="javascript:;" class="app-brand-link">
                   <img src="{{ asset('assets/img/front-pages/logo/monster_logo.png') }}" alt="section title icon" height="90" />
                </a>
            </div>
            <!-- Menu logo wrapper: End -->
            <!-- Menu wrapper: Start -->
            <div class="collapse navbar-collapse landing-nav-menu" id="navbarSupportedContent">
              <button class="navbar-toggler border-0 text-heading position-absolute end-0 top-0 p-2" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
                <i class="icon-base ri ri-close-fill"></i>
              </button>
              <ul class="navbar-nav me-auto">
                <li class="nav-item">
                  <a class="nav-link fw-medium" aria-current="page"
                    href="{{ url('front-pages/landing') }}#landingHero">Home</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link fw-medium" href="{{ url('front-pages/landing') }}#landingContact">Contact us</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link fw-medium" href="{{ url('/') }}" target="_blank">Admin</a>
                </li>
              </ul>
            </div>
            <div class="landing-menu-overlay d-lg-none"></div>
            <!-- Menu wrapper: End -->
            <!-- Toolbar: Start -->
            <ul class="navbar-nav flex-row align-items-center ms-auto">
                @if ($configData['hasCustomizer'] == true)
                    <!-- Style Switcher -->
                    <li class="nav-item dropdown-style-switcher dropdown me-2 me-xl-0">
                        <a class="nav-link dropdown-toggle hide-arrow me-sm-2" id="nav-theme" href="javascript:void(0);"
                            data-bs-toggle="dropdown">
                            <i class="icon-base ri ri-sun-line icon-24px theme-icon-active"></i>
                            <span class="d-none ms-2" id="nav-theme-text">Toggle theme</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="nav-theme-text">
                            <li>
                                <button type="button" class="dropdown-item align-items-center active"
                                    data-bs-theme-value="light" aria-pressed="false">
                                    <span> <i class="icon-base ri ri-sun-line icon-24px me-3"
                                            data-icon="sun-line"></i>Light</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item align-items-center"
                                    data-bs-theme-value="dark" aria-pressed="true">
                                    <span> <i class="icon-base ri ri-moon-clear-line icon-24px me-3"
                                            data-icon="moon-clear-line"></i>Dark</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item align-items-center"
                                    data-bs-theme-value="system" aria-pressed="false">
                                    <span> <i class="icon-base ri ri-computer-line icon-24px me-3"
                                            data-icon="computer-line"></i>System</span>
                                </button>
                            </li>
                        </ul>
                    </li>
                    <!-- / Style Switcher-->
                @endif

                <!-- navbar button: Start -->
                <li>
                    <a href="{{ url('/auth/login-cover') }}" class="btn btn-primary px-2 px-sm-4 px-lg-2 px-xl-4" target="_blank">
                        <span class="icon-base ri ri-user-line me-md-1 icon-18px"></span><span
                            class="d-none d-md-block">Login/Register</span></a>
                </li>
                <!-- navbar button: End -->
            </ul>
            <!-- Toolbar: End -->
        </div>
    </div>
</nav>
<!-- Navbar: End -->
