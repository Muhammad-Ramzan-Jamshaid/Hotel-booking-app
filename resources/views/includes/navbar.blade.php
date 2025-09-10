<body class="index-page">

  <header id="header" class="header sticky-top">

    <div class="topbar d-flex align-items-center dark-background">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-envelope d-flex align-items-center">
            <a href="mailto:contact@example.com">contact@example.com</a>
          </i>
          <i class="bi bi-phone d-flex align-items-center ms-4">
            <span>+1 5589 55488 55</span>
          </i>
        </div>
        <div class="social-links d-none d-md-flex align-items-center">
          <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
    </div><!-- End Top Bar -->

    <div class="branding d-flex align-items-cente">

      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="{{ url('/') }}" class="logo d-flex align-items-center">
          <!-- Uncomment the line below if you also wish to use an image logo -->
          <!-- <img src="{{ asset('assets/img/logo.webp') }}" alt=""> -->
          <h1 class="sitename">Grandoria</h1>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="{{ url('/') }}" class="active">Home</a></li>
            <li><a href="{{ url('/about') }}">About</a></li>
            <li><a href="{{ url('/rooms') }}">Rooms</a></li>
            
            <li><a href="{{ url('/location') }}">Location</a></li>

            <li class="dropdown"><a href="#"><span>Pages</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a href="{{ url('/room-details') }}">Room Details</a></li>
                <li><a href="{{ url('/restaurant') }}">Restaurant</a></li>
                <li><a href="{{ url('/offers') }}">Offers</a></li>
                <li><a href="{{ url('/events') }}">Events</a></li>
                <li><a href="{{ url('/gallery') }}">Gallery</a></li>
                <li><a href="{{ url('/booking') }}">Booking</a></li>
                <li><a href="{{ url('/terms') }}">Terms Page</a></li>
                <li><a href="{{ url('/privacy') }}">Privacy Page</a></li>
                <li><a href="{{ url('/404') }}">404 Page</a></li>
                <li><a href="{{ url('/starter-page') }}">Starter Page</a></li>
              </ul>
            </li>

            <li><a href="{{ url('/contact') }}">Contact</a></li>


          <li><a href="{{ url('/login') }}">login</a></li>
          <li><a href="{{ url('/register') }}">register</a></li>
        </nav>

      </div>

    </div>

  </header>
