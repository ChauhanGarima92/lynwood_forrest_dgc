@php
$configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Landing - Front Pages')

<!-- Vendor Styles -->
@section('vendor-style')
@vite(['resources/assets/vendor/libs/nouislider/nouislider.scss', 'resources/assets/vendor/libs/swiper/swiper.scss'])
@endsection

<!-- Page Styles -->
@section('page-style')
@vite(['resources/assets/vendor/scss/pages/front-page-landing.scss'])
@endsection

<!-- Vendor Scripts -->
@section('vendor-script')
@vite(['resources/assets/vendor/libs/nouislider/nouislider.js', 'resources/assets/vendor/libs/swiper/swiper.js'])
@endsection

<!-- Page Scripts -->
@section('page-script')
@vite(['resources/assets/js/front-page-landing.js'])
@endsection


@section('content')
<div data-bs-spy="scroll" class="scrollspy-example">
  <!-- Hero: Start -->
  <section id="landingHero" class="section-py landing-hero position-relative">
    <img src="{{ asset('assets/img/front-pages/backgrounds/hero-bg-' . $configData['theme'] . '.png') }}"
      alt="hero background" class="position-absolute top-0 start-0 w-100 h-100 z-n1" data-speed="1"
      data-app-light-img="front-pages/backgrounds/hero-bg-light.png"
      data-app-dark-img="front-pages/backgrounds/hero-bg-dark.png" />
    <div class="container">
      <div class="hero-text-box text-center">
        <h2 class="text-primary hero-title mb-4">Lorem Ipsum is simply dummy text</h2>
        <h2 class="h6 mb-8 lh-md">Lorem Ipsum is simply dummy text of the printing <br />and typesetting industry</h2>
        <a href="#landingPricing" class="btn btn-lg btn-primary">Conact Us</a>
      </div>
      <div class="position-relative hero-animation-img">
        <a href="{{ url('/app/ecommerce/dashboard') }}" target="_blank">
          <div class="hero-dashboard-img text-center">
            <img
              src="{{ asset('assets/img/front-pages/landing-page/hero-dashboard-' . $configData['theme'] . '.png') }}"
              alt="hero dashboard" class="animation-img" data-speed="2"
              data-app-light-img="front-pages/landing-page/hero-dashboard-light.png"
              data-app-dark-img="front-pages/landing-page/hero-dashboard-dark.png" />
          </div>
          
        </a>
      </div>
    </div>
  </section>
  <!-- Hero: End -->

  <!-- Useful features: Start -->
  <section id="landingFeatures" class="section-py landing-features">
    <div class="container">
      <h6 class="text-center d-flex justify-content-center align-items-center mb-6">
        <img src="{{ asset('assets/img/front-pages/icons/section-title-icon.png') }}" alt="section title icon"
          class="me-2" height="19" />
        <span class="text-uppercase">Useful features</span>
      </h6>
      <h5 class="text-center mb-2"><span class="h4 fw-bold">Everything you need</span> to start your next project</h5>
      <p class="text-center fw-medium mb-4 mb-md-12">Not just a set of tools, the package includes ready-to-deploy
        conceptual application.</p>
      <div class="features-icon-wrapper row gx-0 gy-12 gx-sm-6">
        <div class="col-lg-4 col-sm-6 text-center features-icon-box">
          <div class="features-icon mb-4">
            <img src="{{ asset('assets/img/front-pages/icons/laptop-charging.png') }}" alt="laptop charging" />
          </div>
          <h5 class="mb-2">Quality Code</h5>
          <p class="features-icon-description">Code structure that all developers will easily understand and fall in
            love with.</p>
        </div>
        <div class="col-lg-4 col-sm-6 text-center features-icon-box">
          <div class="features-icon mb-4">
            <img src="{{ asset('assets/img/front-pages/icons/transition-up.png') }}" alt="transition up" />
          </div>
          <h5 class="mb-2">Continuous Updates</h5>
          <p class="features-icon-description">Free updates for the next 12 months, including new demos and features.
          </p>
        </div>
        <div class="col-lg-4 col-sm-6 text-center features-icon-box">
          <div class="features-icon mb-4">
            <img src="{{ asset('assets/img/front-pages/icons/edit.png') }}" alt="edit" />
          </div>
          <h5 class="mb-2">Stater-Kit</h5>
          <p class="features-icon-description">Start your project quickly without having to remove unnecessary features.
          </p>
        </div>
        <div class="col-lg-4 col-sm-6 text-center features-icon-box">
          <div class="features-icon mb-4">
            <img src="{{ asset('assets/img/front-pages/icons/3d-select-solid.png') }}" alt="3d select solid" />
          </div>
          <h5 class="mb-2">API Ready</h5>
          <p class="features-icon-description">Just change the endpoint and see your own data loaded within seconds.</p>
        </div>
        <div class="col-lg-4 col-sm-6 text-center features-icon-box">
          <div class="features-icon mb-4">
            <img src="{{ asset('assets/img/front-pages/icons/lifebelt.png') }}" alt="lifebelt" />
          </div>
          <h5 class="mb-2">Excellent Support</h5>
          <p class="features-icon-description">An easy-to-follow doc with lots of references and code examples.</p>
        </div>
        <div class="col-lg-4 col-sm-6 text-center features-icon-box">
          <div class="features-icon mb-4">
            <img src="{{ asset('assets/img/front-pages/icons/google-docs.png') }}" alt="google docs" />
          </div>
          <h5 class="mb-2">Well Documented</h5>
          <p class="features-icon-description">An easy-to-follow doc with lots of references and code examples.</p>
        </div>
      </div>
    </div>
  </section>
  <!-- Useful features: End -->
   <!-- Real customers reviews: Start -->
  <section id="landingReviews" class="section-py bg-body landing-reviews">
    <div class="container">
      <h6 class="text-center d-flex justify-content-center align-items-center mb-6">
        <img src="{{ asset('assets/img/front-pages/icons/section-title-icon.png') }}" alt="section title icon"
          class="me-2" height="19" />
        <span class="text-uppercase">real customers reviews</span>
      </h6>
      <h5 class="text-center mb-2"><span class="h4 fw-bold">Success stories</span> from clients</h5>
      <p class="text-center fw-medium mb-4 mb-md-12">See what our customers have to say about their experience.</p>
    </div>
    <div class="swiper-reviews-carousel overflow-hidden mb-12 pt-4">
      <div class="swiper" id="swiper-reviews">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <div class="card h-100">
              <div class="card-body text-body d-flex flex-column justify-content-between text-center p-lg-8">
                <div class="mb-4">
                  <img src="{{ asset('assets/img/front-pages/branding/logo-4.png') }}" alt="client logo"
                    class="client-logo img-fluid" />
                </div>
                <p class="text-heading">“I've never used a theme as versatile and flexible as Vuexy. It's my go to for
                  building dashboard sites on almost any project.”</p>
               
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card h-100">
              <div class="card-body text-body d-flex flex-column justify-content-between text-center p-lg-8">
                <div class="mb-4">
                  <img src="{{ asset('assets/img/front-pages/branding/logo-1.png') }}" alt="client logo"
                    class="client-logo img-fluid" />
                </div>
                <p class="text-heading">Materio is awesome, and I particularly enjoy knowing that if I get stuck on
                  something.</p>
                <div class="text-warning mb-4">
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                </div>
                <div>
                  <h6 class="mb-1">Tommy haffman</h6>
                  <p class="mb-0 small">Founder of Levis</p>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card h-100">
              <div class="card-body text-body d-flex flex-column justify-content-between text-center p-lg-8">
                <div class="mb-4">
                  <img src="{{ asset('assets/img/front-pages/branding/logo-3.png') }}" alt="client logo"
                    class="client-logo img-fluid" />
                </div>
                <p class="text-heading">This template is superior in so many ways. The code, the design, the regular
                  updates, the support.. It’s the whole package. Excellent Work.</p>
                <div class="text-warning mb-4">
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                </div>
                <div>
                  <h6 class="mb-1">Eugenia Moore</h6>
                  <p class="mb-0 small">CTO of Airbnb</p>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card h-100">
              <div class="card-body text-body d-flex flex-column justify-content-between text-center p-lg-8">
                <div class="mb-4">
                  <img src="{{ asset('assets/img/front-pages/branding/logo-2.png') }}" alt="client logo"
                    class="client-logo img-fluid" />
                </div>
                <p class="text-heading">All the requirements for developers have been taken into consideration, so I’m
                  able to build any interface I want.</p>
                <div class="text-warning mb-4">
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                </div>
                <div>
                  <h6 class="mb-1">Sara Smith</h6>
                  <p class="mb-0 small">Founder of Continental</p>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card h-100">
              <div class="card-body text-body d-flex flex-column justify-content-between text-center p-lg-8">
                <div class="mb-4">
                  <img src="{{ asset('assets/img/front-pages/branding/logo-5.png') }}" alt="client logo"
                    class="client-logo img-fluid" />
                </div>
                <p class="text-heading">“I've never used a theme as versatile and flexible as Vuexy. It's my go to for
                  building dashboard sites on almost any project.”</p>
                <div class="text-warning mb-4">
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                </div>
                <div>
                  <h6 class="mb-1">Eugenia Moore</h6>
                  <p class="mb-0 small">Founder of Hubspot</p>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card h-100">
              <div class="card-body text-body d-flex flex-column justify-content-between text-center h-100">
                <div class="mb-4">
                  <img src="{{ asset('assets/img/front-pages/branding/logo-4.png') }}" alt="client logo"
                    class="client-logo img-fluid" />
                </div>
                <p class="text-heading">“I've never used a theme as versatile and flexible as Vuexy. It's my go to for
                  building dashboard sites on almost any project.”</p>
                <div class="text-warning mb-4">
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-line icon-24px"></i>
                </div>
                <div>
                  <h6 class="mb-1">Eugenia Moore</h6>
                  <p class="mb-0 small">Founder of Hubspot</p>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card h-100">
              <div class="card-body text-body d-flex flex-column justify-content-between text-center h-100">
                <div class="mb-4">
                  <img src="{{ asset('assets/img/front-pages/branding/logo-1.png') }}" alt="client logo"
                    class="client-logo img-fluid" />
                </div>
                <p class="text-heading">Materio is awesome, and I particularly enjoy knowing that if I get stuck on
                  something.</p>
                <div class="text-warning mb-4">
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                </div>
                <div>
                  <h6 class="mb-1">Tommy haffman</h6>
                  <p class="mb-0 small">Founder of Levis</p>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card h-100">
              <div class="card-body text-body d-flex flex-column justify-content-between text-center h-100">
                <div class="mb-4">
                  <img src="{{ asset('assets/img/front-pages/branding/logo-3.png') }}" alt="client logo"
                    class="client-logo img-fluid" />
                </div>
                <p class="text-heading">This template is superior in so many ways. The code, the design, the regular
                  updates, the support.. It’s the whole package. Excellent Work.</p>
                <div class="text-warning mb-4">
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                </div>
                <div>
                  <h6 class="mb-1">Eugenia Moore</h6>
                  <p class="mb-0 small">CTO of Airbnb</p>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card h-100">
              <div class="card-body text-body d-flex flex-column justify-content-between text-center h-100">
                <div class="mb-4">
                  <img src="{{ asset('assets/img/front-pages/branding/logo-2.png') }}" alt="client logo"
                    class="client-logo img-fluid" />
                </div>
                <p class="text-heading">All the requirements for developers have been taken into consideration, so I’m
                  able to build any interface I want.</p>
                <div class="text-warning mb-4">
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-line icon-24px"></i>
                </div>
                <div>
                  <h6 class="mb-1">Sara Smith</h6>
                  <p class="mb-0 small">Founder of Continental</p>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card h-100">
              <div class="card-body text-body d-flex flex-column justify-content-between text-center h-100">
                <div class="mb-4">
                  <img src="{{ asset('assets/img/front-pages/branding/logo-5.png') }}" alt="client logo"
                    class="client-logo img-fluid" />
                </div>
                <p class="text-heading">“I've never used a theme as versatile and flexible as Vuexy. It's my go to for
                  building dashboard sites on almost any project.”</p>
                <div class="text-warning mb-4">
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                </div>
                <div>
                  <h6 class="mb-1">Eugenia Moore</h6>
                  <p class="mb-0 small">Founder of Hubspot</p>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card h-100">
              <div class="card-body text-body d-flex flex-column justify-content-between text-center p-lg-8">
                <div class="mb-4">
                  <img src="{{ asset('assets/img/front-pages/branding/logo-4.png') }}" alt="client logo"
                    class="client-logo img-fluid" />
                </div>
                <p class="text-heading">“I've never used a theme as versatile and flexible as Vuexy. It's my go to for
                  building dashboard sites on almost any project.”</p>
                <div class="text-warning mb-4">
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                </div>
                <div>
                  <h6 class="mb-1">Eugenia Moore</h6>
                  <p class="mb-0 small">Founder of Hubspot</p>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card h-100">
              <div class="card-body text-body d-flex flex-column justify-content-between text-center p-lg-8">
                <div class="mb-4">
                  <img src="{{ asset('assets/img/front-pages/branding/logo-1.png') }}" alt="client logo"
                    class="client-logo img-fluid" />
                </div>
                <p class="text-heading">Materio is awesome, and I particularly enjoy knowing that if I get stuck on
                  something.</p>
                <div class="text-warning mb-4">
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                </div>
                <div>
                  <h6 class="mb-1">Tommy haffman</h6>
                  <p class="mb-0 small">Founder of Levis</p>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card h-100">
              <div class="card-body text-body d-flex flex-column justify-content-between text-center p-lg-8">
                <div class="mb-4">
                  <img src="{{ asset('assets/img/front-pages/branding/logo-3.png') }}" alt="client logo"
                    class="client-logo img-fluid" />
                </div>
                <p class="text-heading">This template is superior in so many ways. The code, the design, the regular
                  updates, the support.. It’s the whole package. Excellent Work.</p>
                <div class="text-warning mb-4">
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                </div>
                <div>
                  <h6 class="mb-1">Eugenia Moore</h6>
                  <p class="mb-0 small">CTO of Airbnb</p>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card h-100">
              <div class="card-body text-body d-flex flex-column justify-content-between text-center p-lg-8">
                <div class="mb-4">
                  <img src="{{ asset('assets/img/front-pages/branding/logo-2.png') }}" alt="client logo"
                    class="client-logo img-fluid" />
                </div>
                <p class="text-heading">All the requirements for developers have been taken into consideration, so I’m
                  able to build any interface I want.</p>
                <div class="text-warning mb-4">
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                </div>
                <div>
                  <h6 class="mb-1">Sara Smith</h6>
                  <p class="mb-0 small">Founder of Continental</p>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card h-100">
              <div class="card-body text-body d-flex flex-column justify-content-between text-center p-lg-8">
                <div class="mb-4">
                  <img src="{{ asset('assets/img/front-pages/branding/logo-5.png') }}" alt="client logo"
                    class="client-logo img-fluid" />
                </div>
                <p class="text-heading">“I've never used a theme as versatile and flexible as Vuexy. It's my go to for
                  building dashboard sites on almost any project.”</p>
                <div class="text-warning mb-4">
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                  <i class="icon-base ri ri-star-fill icon-24px"></i>
                </div>
                <div>
                  <h6 class="mb-1">Eugenia Moore</h6>
                  <p class="mb-0 small">Founder of Hubspot</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </section>
  <!-- Real customers reviews: End -->
  <!-- Our great team: Start -->
  <section id="landingTeam" class="section-py landing-team">
    <div class="container bg-icon-right position-relative">
      <img src="{{ asset('assets/img/front-pages/icons/bg-right-icon-' . $configData['theme'] . '.png') }}"
        alt="section icon" class="position-absolute top-0 end-0" data-speed="1"
        data-app-light-img="front-pages/icons/bg-right-icon-light.png"
        data-app-dark-img="front-pages/icons/bg-right-icon-dark.png" />
      <h6 class="text-center d-flex justify-content-center align-items-center mb-6">
        <img src="{{ asset('assets/img/front-pages/icons/section-title-icon.png') }}" alt="section title icon"
          class="me-2" height="19" />
        <span class="text-uppercase">our great team</span>
      </h6>
      <h5 class="text-center mb-2"><span class="h4 fw-bold">Supported</span> by Real People</h5>
      <p class="text-center fw-medium mb-4 mb-md-12 pb-7">Who is behind these great-looking interfaces?</p>
      <div class="row gy-lg-5 gy-12 mt-2">
        <div class="col-lg-3 col-sm-6">
          <div class="card card-hover-border-primary mt-4 mt-lg-0 shadow-none">
            <div class="bg-label-primary position-relative team-image-box">
              <img src="{{ asset('assets/img/front-pages/landing-page/team-member-1.png') }}"
                class="position-absolute card-img-position bottom-0 start-50 scaleX-n1-rtl" alt="human image" />
            </div>
            <!-- <div class="card-body text-center">
              <h5 class="card-title mb-0">Sophie Gilbert</h5>
              <p class="card-text mb-3">Project Manager</p>
              <div class="text-center team-media-icons">
                <a href="javascript:void(0);" class="text-heading" target="_blank">
                  <i class="icon-base ri ri-facebook-circle-line icon-22px me-2"></i>
                </a>
                <a href="javascript:void(0);" class="text-heading" target="_blank">
                  <i class="icon-base ri ri-twitter-line icon-22px me-2"></i>
                </a>
                <a href="javascript:void(0);" class="text-heading" target="_blank">
                  <i class="icon-base ri ri-linkedin-box-line icon-22px"></i>
                </a>
              </div>
            </div> -->
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="card card-hover-border-danger mt-4 mt-lg-0 shadow-none">
            <div class="bg-label-danger position-relative team-image-box">
              <img src="{{ asset('assets/img/front-pages/landing-page/team-member-2.png') }}"
                class="position-absolute card-img-position bottom-0 start-50 scaleX-n1-rtl" alt="human image" />
            </div>
            <div class="card-body text-center">
              <h5 class="card-title mb-0">Nannie Ford</h5>
              <p class="card-text mb-3">Development Lead</p>
              <div class="text-center team-media-icons">
                <a href="javascript:void(0);" class="text-heading" target="_blank">
                  <i class="icon-base ri ri-facebook-circle-line icon-22px me-2"></i>
                </a>
                <a href="javascript:void(0);" class="text-heading" target="_blank">
                  <i class="icon-base ri ri-twitter-line icon-22px me-2"></i>
                </a>
                <a href="javascript:void(0);" class="text-heading" target="_blank">
                  <i class="icon-base ri ri-linkedin-box-line icon-22px"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="card card-hover-border-success mt-4 mt-lg-0 shadow-none">
            <div class="bg-label-success position-relative team-image-box">
              <img src="{{ asset('assets/img/front-pages/landing-page/team-member-3.png') }}"
                class="position-absolute card-img-position bottom-0 start-50 scaleX-n1-rtl" alt="human image" />
            </div>
            <div class="card-body text-center">
              <h5 class="card-title mb-0">Chris Watkins</h5>
              <p class="card-text mb-3">Marketing Manager</p>
              <div class="text-center team-media-icons">
                <a href="javascript:void(0);" class="text-heading" target="_blank">
                  <i class="icon-base ri ri-facebook-circle-line icon-22px me-2"></i>
                </a>
                <a href="javascript:void(0);" class="text-heading" target="_blank">
                  <i class="icon-base ri ri-twitter-line icon-22px me-2"></i>
                </a>
                <a href="javascript:void(0);" class="text-heading" target="_blank">
                  <i class="icon-base ri ri-linkedin-box-line icon-22px"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="card card-hover-border-info mt-4 mt-lg-0 shadow-none">
            <div class="bg-label-info position-relative team-image-box">
              <img src="{{ asset('assets/img/front-pages/landing-page/team-member-4.png') }}"
                class="position-absolute card-img-position bottom-0 start-50 scaleX-n1-rtl" alt="human image" />
            </div>
            <div class="card-body text-center">
              <h5 class="card-title mb-0">Paul Miles</h5>
              <p class="card-text mb-3">UI Designer</p>
              <div class="text-center team-media-icons">
                <a href="javascript:void(0);" class="text-heading" target="_blank">
                  <i class="icon-base ri ri-facebook-circle-line icon-22px me-2"></i>
                </a>
                <a href="javascript:void(0);" class="text-heading" target="_blank">
                  <i class="icon-base ri ri-twitter-line icon-22px me-2"></i>
                </a>
                <a href="javascript:void(0);" class="text-heading" target="_blank">
                  <i class="icon-base ri ri-linkedin-box-line icon-22px"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Our great team: End -->

  <!-- CTA: Start -->
  <section id="landingCTA" class="section-py landing-cta p-lg-0 pb-0 position-relative">
    <img src="{{ asset('assets/img/front-pages/backgrounds/cta-bg.png') }}"
      class="position-absolute bottom-0 end-0 scaleX-n1-rtl h-100 w-100 z-n1" alt="cta image" />
    <div class="container">
      <div class="row align-items-center gy-5 gy-lg-0">
        <div class="col-lg-6 text-center text-lg-start">
          <h2 class="display-5 text-primary fw-bold mb-0">Ready to Get Started?</h2>
          <p class="fw-medium mb-6 mb-md-8">Start your project with a 14-day free trial</p>
          <a href="{{ url('/front-pages/payment') }}" class="btn btn-primary">Get Started<i
              class="icon-base ri ri-arrow-right-line icon-16px ms-2 scaleX-n1-rtl"></i></a>
        </div>
        <div class="col-lg-6 pt-lg-12">
          <img src="{{ asset('assets/img/front-pages/landing-page/cta-dashboard.png') }}" alt="cta dashboard"
            class="img-fluid" />
        </div>
      </div>
    </div>
  </section>
  <!-- CTA: End -->

  <!-- Contact Us: Start -->
  <section id="landingContact" class="section-py bg-body landing-contact">
    <div class="container bg-icon-left position-relative">
      <img src="{{ asset('assets/img/front-pages/icons/bg-left-icon-' . $configData['theme'] . '.png') }}"
        alt="section icon" class="position-absolute top-0 start-0" data-speed="1"
        data-app-light-img="front-pages/icons/bg-left-icon-light.png"
        data-app-dark-img="front-pages/icons/bg-left-icon-dark.png" />
      <h6 class="text-center d-flex justify-content-center align-items-center mb-6">
        <img src="{{ asset('assets/img/front-pages/icons/section-title-icon.png') }}" alt="section title icon"
          class="me-2" height="19" />
        <span class="text-uppercase">contact us</span>
      </h6>
      <h5 class="text-center mb-2"><span class="h4 fw-bold">Lets work</span> together</h5>
      <p class="text-center fw-medium mb-4 mb-md-12 pb-3">Any question or remark? just write us a message</p>
      <div class="row gy-4">
        <div class="col-lg-5">
          <img src="{{ asset('assets/img/front-pages/landing-page/let’s-contact.png') }}" alt="let’s contact"
                class="w-100 mb-4 pb-1" />
          <!-- <div class="card h-100"> -->
             
            <!-- <div class="bg-primary rounded text-white card-body p-lg-8">
               <p class="fw-medium mb-2 tagline">Let’s contact with us</p>
              <p class="display-6 mb-5 title">Share your ideas or requirement with our experts.</p> -->
             
              <!-- <p class="mb-0 description">Looking for more customisation, more features, and more anything? Don’t worry, 
                We’ve provide you with an entire team of experienced professionals.</p>
            </div> -->
          <!-- </div> -->
        </div>
        <div class="col-lg-7">
          <div class="card">
            <div class="card-body">
              <h5 class="mb-6">Share your ideas</h5>
              <form>
                <div class="row g-5">
                  <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                      <input type="text" class="form-control" id="basic-default-fullname" placeholder="John Doe" />
                      <label for="basic-default-fullname">Full name</label>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                      <input type="email" class="form-control" id="basic-default-email"
                        placeholder="johndoe99@gmail.com" />
                      <label for="basic-default-email">Email address</label>
                    </div>
                  </div>

                  <div class="col-12">
                    <div class="form-floating form-floating-outline">
                      <textarea class="form-control h-px-200" placeholder="Message" aria-label="Message"
                        id="basic-default-message"></textarea>
                      <label for="basic-default-message">Message</label>
                    </div>
                  </div>
                </div>
                <button type="submit" class="btn btn-primary mt-5">Send inquiry</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Contact Us: End -->
</div>
@endsection
