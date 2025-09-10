<main class="main">

<!-- Hotel Hero Section -->
<section id="hotel-hero" class="hotel-hero section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4 align-items-center">

      <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
        <div class="hero-content">
          <h1>Luxury Redefined in Every Stay</h1>
          <p class="lead">Experience unparalleled comfort and sophistication at our premium hotel. From elegant suites to world-class amenities, every moment of your stay is crafted to perfection.</p>
          <div class="hero-features">
            <div class="feature-item">
              <i class="bi bi-wifi"></i>
              <span>Complimentary WiFi</span>
            </div>
            <div class="feature-item">
              <i class="bi bi-car-front"></i>
              <span>Valet Parking</span>
            </div>
            <div class="feature-item">
              <i class="bi bi-cup-hot"></i>
              <span>24/7 Room Service</span>
            </div>
          </div>
          <div class="hero-buttons">
            <a href="{{ url('booking') }}" class="btn btn-primary">Book Now</a>
            <a href="{{ url('rooms') }}" class="btn btn-outline">View Rooms</a>
          </div>
        </div>
      </div>

      <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
        <div class="hero-images">
          <div class="main-image">
            <img src="{{ asset('assets/img/hotel/showcase-3.webp') }}" alt="Luxury Hotel" class="img-fluid">
          </div>
          <div class="floating-card" data-aos="zoom-in" data-aos-delay="400">
            <div class="card-content">
              <div class="rating">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
              </div>
              <h6>Exceptional Experience</h6>
              <p>"Absolutely stunning hotel! The service was impeccable and the views breathtaking."</p>
              <div class="guest-info">
                <img src="{{ asset('assets/img/person/person-f-3.webp') }}" alt="Guest" class="guest-avatar">
                <span>Sarah Johnson</span>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <div class="hero-stats" data-aos="fade-up">
      <div class="row text-center">
        <div class="col-md-3 col-6">
          <div class="stat-item">
            <span class="stat-number purecounter" data-purecounter-start="0" data-purecounter-end="150" data-purecounter-duration="1">150</span>
            <span class="stat-label">Luxury Rooms</span>
          </div>
        </div>
        <div class="col-md-3 col-6">
          <div class="stat-item">
            <span class="stat-number purecounter" data-purecounter-start="0" data-purecounter-end="5" data-purecounter-duration="1">5</span>
            <span class="stat-label">Star Rating</span>
          </div>
        </div>
        <div class="col-md-3 col-6">
          <div class="stat-item">
            <span class="stat-number purecounter" data-purecounter-start="0" data-purecounter-end="24" data-purecounter-duration="1">24</span>
            <span class="stat-label">Hour Service</span>
          </div>
        </div>
        <div class="col-md-3 col-6">
          <div class="stat-item">
            <span class="stat-number purecounter" data-purecounter-start="0" data-purecounter-end="98" data-purecounter-duration="1">98</span>
            <span class="stat-label">Guest Satisfaction</span>
          </div>
        </div>
      </div>
    </div>

  </div>

</section><!-- /Hotel Hero Section -->
<!-- About Home Section -->
<section id="about-home" class="about-home section light-background">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4 align-items-center">

      <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
        <div class="about-content">
          <h2>Welcome to Grandoria Resort</h2>
          <p class="lead">Where luxury meets tranquility in the heart of nature's paradise.</p>
          <p>Nestled among rolling hills and pristine landscapes, Grandview Resort has been offering exceptional hospitality for over three decades. Our commitment to excellence and attention to detail creates an unforgettable experience for discerning travelers seeking both comfort and adventure.</p>
          <p>From our elegantly appointed suites to our world-class amenities, every aspect of your stay is designed to exceed expectations. Discover breathtaking views, exquisite dining, and personalized service that makes every moment special.</p>

          <div class="stats-row">
            <div class="stat-item">
              <div class="stat-number">185</div>
              <div class="stat-label">Luxury Rooms</div>
            </div>
            <div class="stat-item">
              <div class="stat-number">98%</div>
              <div class="stat-label">Guest Satisfaction</div>
            </div>
            <div class="stat-item">
              <div class="stat-number">30</div>
              <div class="stat-label">Years of Excellence</div>
            </div>
          </div><!-- End Stats Row -->

          <div class="about-actions">
            <a href="{{ url('about') }}" class="btn-primary">Our Story</a>
            <a href="{{ url('rooms') }}" class="btn-secondary">View Rooms</a>
          </div>
        </div>
      </div><!-- End About Content -->

      <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
        <div class="about-images">
          <div class="main-image">
            <img src="{{ asset('assets/img/hotel/showcase-8.webp') }}" alt="Grandview Resort Main View" class="img-fluid">
          </div>
          <div class="secondary-image">
            <img src="{{ asset('assets/img/hotel/room-12.webp') }}" alt="Luxury Suite Interior" class="img-fluid">
          </div>
          <div class="experience-badge">
            <div class="badge-content">
              <span class="badge-number">30+</span>
              <span class="badge-text">Years<br>Experience</span>
            </div>
          </div>
        </div>
      </div><!-- End About Images -->

    </div>

  </div>

</section><!-- /About Home Section -->
<!-- Rooms Showcase Section -->
<section id="rooms-showcase" class="rooms-showcase section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <span class="description-title">Rooms</span>
    <h2>Rooms</h2>
    <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-5">
      <div class="col-xl-8" data-aos="zoom-in" data-aos-delay="200">
        <div class="hero-room-showcase">
          <div class="showcase-image-container">
            <img src="{{ asset('assets/img/hotel/room-14.webp') }}" alt="Grand Presidential Suite" class="img-fluid">
            <div class="room-category-badge">
              <span>Presidential</span>
            </div>
            <div class="room-details-overlay">
              <div class="room-specs">
                <span class="spec-item">
                  <i class="bi bi-people"></i>
                  <span>6 Guests</span>
                </span>
                <span class="spec-item">
                  <i class="bi bi-house"></i>
                  <span>180m²</span>
                </span>
                <span class="spec-item">
                  <i class="bi bi-geo-alt"></i>
                  <span>Top Floor</span>
                </span>
              </div>
            </div>
          </div>
          <div class="showcase-content">
            <div class="room-title-section">
              <h2>Grand Presidential Suite</h2>
              <div class="room-rating">
                <div class="stars">
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                </div>
                <span class="rating-text">5.0 Excellence</span>
              </div>
            </div>
            <p class="room-description">
              Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, 
              totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.
            </p>
            <div class="amenities-grid">
              <div class="amenity-item">
                <i class="bi bi-wifi"></i>
                <span>Premium WiFi</span>
              </div>
              <div class="amenity-item">
                <i class="bi bi-tv"></i>
                <span>Smart TV</span>
              </div>
              <div class="amenity-item">
                <i class="bi bi-cup-hot"></i>
                <span>Coffee Bar</span>
              </div>
              <div class="amenity-item">
                <i class="bi bi-snow"></i>
                <span>Climate Control</span>
              </div>
            </div> 
                <span class="period">per night</span>
              </div>
              <a href="{{ url('room-details') }}" class="primary-booking-btn">Reserve Suite</a>
            </div>
          </div>
        </div>
      </div><!-- End Hero Room -->
    </div>

  </div>

</section><!-- /Rooms Showcase Section -->
