<style>
  :root {
    /* Base Colors */
    --white: #FFFFFF;
    --off-white: #F5F5F0;

    /* Primary Accent Colors (Wave) */
    --deep-blue: #0B4D83;
    --medium-blue: #1976D2;
    --light-blue: #64B5F6;

    /* Secondary Accent Colors */
    --sunset-gold: #FFC107;
    --warm-red: #E53935;
    --hibiscus-yellow: #FFD54F;
    --mountain-brown: #795548;
    --palm-green: #2E7D32;

    /* Text Colors */
    --text-dark: #424242;
    --text-medium: #757575;
    --text-light: #FFFFFF;

    /* Legacy variables for compatibility */
    --dpDayOfTheWeekTextColor: var(--text-dark);
    --light-color: var(--light-blue);
    --text-color: var(--text-dark);
    --light-text: var(--medium-blue);
    --dpDaySelectedBGColor: var(--light-blue);
    --gold: var(--sunset-gold);
    --primary-dark: var(--text-dark);
  }

  body {
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue",
      Arial, sans-serif;
  }

  /* Main header styles */
  .main-header {
    background-color: transparent;
    position: fixed;
    width: 100%;
    top: 0;
    z-index: 40;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
  }

  .main-header.scrolled {
    background-color: var(--white);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  }

  .navbar-brand {
    padding: 0.5rem 0;
  }

  .navbar-brand img {
    height: 78px;
    transition: all 0.3s ease;
  }

  .navbar-brand img:hover {
    transform: scale(1.05);
  }

  .navbar-nav .nav-link {
    color: var(--text-light); /* Default to white text for transparent header */
    font-family: 'Playfair Display', serif;
    /*font-weight: 700;*/
    padding: 1rem 1.2rem;
    margin: 0 0.1rem;
    transition: all 0.3s ease;
    position: relative;
    letter-spacing: 0.5px;
    text-transform: uppercase;
  }

  /* Change nav link color to dark when header has background */
  .main-header.scrolled .navbar-nav .nav-link {
    color: var(--text-dark);
  }

  .navbar-nav .nav-link:after {
    content: '';
    position: absolute;
    width: 0;
    height: 3px;
    background-color: var(--sunset-gold); /* Default underline color for transparent header */
    bottom: 0.5rem;
    left: 50%;
    transform: translateX(-50%);
    transition: width 0.3s ease, background-color 0.3s ease;
  }

  /* Change underline color when header has background */
  .main-header.scrolled .navbar-nav .nav-link:after {
    background-color: var(--medium-blue);
  }
  .navbar-light .navbar-nav .nav-link {
      color: white;
  }

  .navbar-nav .nav-link:hover:after,
  .navbar-nav .nav-link.active:after,
  .navbar-nav .nav-link[data-path="{{ url()->current() }}"]:after {
    width: 70%;
  }

  /* Default hover/active state for transparent header */
  .navbar-nav .nav-link:hover,
  .navbar-nav .nav-link.active,
  .navbar-nav .nav-link[data-path="{{ url()->current() }}"] {
    color: var(--sunset-gold);
  }

  /* Hover/active state when header has background */
  .main-header.scrolled .navbar-nav .nav-link:hover,
  .main-header.scrolled .navbar-nav .nav-link.active,
  .main-header.scrolled .navbar-nav .nav-link[data-path="{{ url()->current() }}"] {
    color: var(--medium-blue);
  }

  .dropdown-menu {
    border: none;
    border-radius: 8px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    padding: 0.8rem 0;
    margin-top: 0.5rem;
    border-top: 3px solid var(--sunset-gold);
  }

  .dropdown-item {
    color: var(--text-dark);
    font-weight: 600;
    padding: 0.7rem 1.5rem;
    transition: all 0.2s ease;
  }

  .dropdown-item:hover {
    background-color: rgba(255, 193, 7, 0.1);
    color: var(--sunset-gold);
    padding-left: 1.8rem;
  }

  .btn-availability {
    background-color: var(--sunset-gold);
    color: var(--text-dark);
    font-weight: 700;
    border-radius: 700px;
    padding: 10px 25px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(255, 193, 7, 0.3);
    border: 2px solid var(--sunset-gold);
    display: inline-block;
    text-decoration: none;
    font-family: 'Montserrat', sans-serif;
  }

  .btn-availability:hover {
    background-color: var(--deep-blue);
    color: var(--white);
    border-color: var(--deep-blue);
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(11, 77, 131, 0.4);
    text-decoration: none;
  }

  .navbar-toggler {
    border-color: var(--gold);
    padding: 0.4rem 0.7rem;
    background-color: #9b9b9a;
  }

  .navbar-toggler:focus {
    box-shadow: 0 0 0 3px rgba(239, 173, 41, 0.25);
  }

  @media (max-width: 991px) {
    .navbar-nav .nav-link {
      padding: 0.8rem 1rem;
    }

    .navbar-nav .nav-link:after {
      bottom: 0.3rem;
       background-color: #e5e3dc;
    }

    .nav-item.ms-lg-3 {
      margin-top: 1rem !important;
      margin-bottom: 1rem;
    }

    .btn-availability {
      display: block;
      text-align: center;
    }
  }

  /* Mobile menu styles */
  .mobile-menu {
    display: none;
    animation: fadeIn 0.3s ease-in-out;
    position: fixed;
    top: 78px;
    left: 0;
    width: 100%;
    background: var(--white);
    z-index: 50;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    border-top: 2px solid var(--medium-blue);
  }

  .mobile-menu.show {
    display: block;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(-10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .mobile-nav-link {
    color: var(--text-dark);
    font-family: 'Playfair Display', serif;
    font-weight: 500;
    padding: 0.75rem 1rem;
    display: block;
    transition: all 0.3s ease;
  }

  .mobile-nav-link:hover {
    color: var(--medium-blue);
    background-color: rgba(25, 118, 210, 0.05);
    padding-left: 1.25rem;
  }

  .mobile-nav-link.active {
    color: var(--medium-blue);
    font-weight: 700;
  }

  .mobile-nav-link.active i {
    color: var(--sunset-gold);
    font-weight: bold;
  }

  .mobile-social-icon {
    color: var(--medium-blue);
    font-size: 1.25rem;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background-color: rgba(25, 118, 210, 0.1);
    transition: all 0.3s ease;
  }

  .mobile-social-icon:hover {
    color: white;
    background-color: var(--sunset-gold);
    transform: translateY(-2px);
  }

  /* Responsive styles */
  @media (min-width: 768px) {
    .navbar-brand img {
      max-height: 70px;
    }
  }

  @media (min-width: 992px) {
    .navbar-brand img {
      max-height: 95px;
    }
  }

  @media (max-width: 767px) {
    body {
      /* padding-top: 60px; */ /* Remove padding-top to account for transparent header */
    }

    /* Theme color additions for mobile */
    :root {
      --mobile-theme-color: var(--deep-blue);
      --mobile-theme-light: rgba(0, 67, 105, 0.1);
      --mobile-theme-medium: rgba(0, 67, 105, 0.3);
    }



    .navbar-brand img {
      height: 50px;
    }

    /* Ensure all text and icons in mobile view use the theme color */
    .mobile-menu i,
    .mobile-menu p,
    .mobile-menu span {
      color: var(--deep-blue);
    }

    /* Enhance active items with theme color */
    .navbar-nav .nav-item.active a {
      color: var(--gold) !important;
    }

    /* Add subtle ripple effect to mobile menu items */
    .mobile-nav-link {
      position: relative;
      overflow: hidden;
    }

    .mobile-nav-link i {
      color: var(--gold);
    }

    .mobile-nav-link::after {
      content: "";
      position: absolute;
      top: 50%;
      left: 50%;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 67, 105, 0.1);
      opacity: 0;
      transform: translate(-50%, -50%) scale(0);
      border-radius: 50%;
      transition: transform 0.5s, opacity 0.3s;
    }

    .mobile-nav-link:active::after {
      transform: translate(-50%, -50%) scale(2);
      opacity: 1;
      transition: transform 0s;
    }

    .btn-availability {
      width: 90%;
      font-size: 0.9rem;
      box-shadow: 0 2px 4px rgba(239, 173, 41, 0.3);
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .btn-availability:hover {
      box-shadow: 0 4px 8px rgba(239, 173, 41, 0.4);
      transform: translateY(-2px);
    }
  }

  @media (min-width: 768px) and (max-width: 991px) {
    body {
      /* padding-top: 70px; */ /* Remove padding-top to account for transparent header */
    }

    .navbar-brand img {
      height: 60px;
    }

    .navbar-nav .nav-link {
      padding: 0.8rem 0.8rem;
      font-size: 0.9rem;
    }
  }

  @media (min-width: 992px) {
    body {
      /* padding-top: 95px; */ /* Remove padding-top to account for transparent header */
    }

    .navbar-brand img {
      height: 78px;
    }
  }
</style>

<div class="loader-head" id="sygnius-loader">
  <div class="loader">
    <img
      src="{{ asset($setting_data['header_logo'] ?? 'front/images/logo.png') }}"
      alt="Logo"
      class="img-fluid logo-loader"
    />
    <img src="{{ asset('front')}}/images/scroll-loader1.gif" alt="" />
    <p>Please wait..</p>
  </div>
</div>



<!-- Header/Navbar -->
<div class="main-header">
  <div class="container">
    <nav class="navbar navbar-expand-lg navbar-light px-0">
      <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
       <img src="{{ asset($setting_data['header_logo'] ?? 'front/images/logo.png') }}"
     alt="Ocean View Oahu Logo"
     class="">
      </a>
      <button class="navbar-toggler" type="button" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <!-- Navigation links on the left -->
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link" href="{{ url('/') }}" data-path="{{ url('/') }}">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ url('properties') }}" data-path="{{ url('properties') }}">
              Properties
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ url('car-rental') }}" data-path="{{ url('car-rental') }}">Car Rentals</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ url('attractions') }}" data-path="{{ url('attractions') }}">Attractions</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ url('contact-us') }}" data-path="{{ url('contact-us') }}">Contact Us</a>
          </li>
        </ul>

        <!-- Book Now button on the right -->
        <div class="d-flex">
          <!--<a href="{{ url('properties') }}" class="btn btn-availability">Book Now</a>-->
             <a href="{{ url('properties') }}" class="btn btn-availability">Book Now</a>
        </div>
      </div>
    </nav>
  </div>
</div>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
  <div class="container py-2">
    <ul class="list-unstyled mb-0">
      <li><a class="mobile-nav-link" href="{{url('/')}}" data-path="/"><i class="fas fa-home me-2"></i> Home</a></li>
      <li><a class="mobile-nav-link" href="{{url('properties')}}" data-path="/properties"><i class="fas fa-building me-2"></i> Properties</a></li>
      <li><a class="mobile-nav-link" href="{{url('car-rental')}}" data-path="/car-rental"><i class="fas fa-car me-2"></i> Car Rentals</a></li>
      <li><a class="mobile-nav-link" href="{{url('attractions')}}" data-path="/attractions"><i class="fas fa-map-marker-alt me-2"></i> Attractions</a></li>
      <li><a class="mobile-nav-link" href="{{url('contact-us')}}" data-path="/contact-us"><i class="fas fa-envelope me-2"></i> Contact Us</a></li>
      <li class="mt-3"><a class="btn btn-availability w-100" href="{{url('properties')}}">Book Now</a></li>
    </ul>
  </div>
</div>



<script>
  document.addEventListener("DOMContentLoaded", function () {
    // Mobile menu functionality
    const navbarToggler = document.querySelector(".navbar-toggler");
    const mobileMenu = document.getElementById("mobileMenu");
    let mobileMenuOpen = false;

    // Header scroll effect functionality
    const header = document.querySelector(".main-header");

    function handleScroll() {
      if (window.scrollY > 50) {
        header.classList.add("scrolled");
      } else {
        header.classList.remove("scrolled");
      }
    }

    // Initial check in case page is loaded already scrolled
    handleScroll();

    // Add scroll event listener
    window.addEventListener("scroll", handleScroll);

    function toggleMobileMenu() {
      if (!mobileMenu) return; // Safety check

      mobileMenuOpen = !mobileMenuOpen;
      if (mobileMenuOpen) {
        mobileMenu.classList.add("show");
      } else {
        mobileMenu.classList.remove("show");
      }
    }

    if (navbarToggler) {
      navbarToggler.addEventListener("click", toggleMobileMenu);
    }

    // Close mobile menu when screen size increases to desktop
    window.addEventListener("resize", function () {
      if (window.innerWidth >= 992 && mobileMenuOpen && mobileMenu) {
        mobileMenuOpen = false;
        mobileMenu.classList.remove("show");
      }
    });

    // Highlight current page in navigation
    const currentPath = window.location.pathname;

    // Desktop navigation
    document.querySelectorAll(".navbar-nav .nav-link").forEach((link) => {
      const linkPath = link.getAttribute("data-path");
      if (linkPath && (linkPath === currentPath || currentPath.startsWith(linkPath + '/'))) {
        link.classList.add("active");
      }
    });

    // Mobile navigation
    document.querySelectorAll(".mobile-nav-link").forEach((link) => {
      const linkPath = link.getAttribute("data-path");
      if (linkPath && (linkPath === currentPath || currentPath.startsWith(linkPath + '/'))) {
        link.classList.add("active");
      }
    });

    // Add smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href === '#') return; // Skip empty anchors

        e.preventDefault();
        const target = document.querySelector(href);
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth'
          });

          // Close mobile menu if open
          if (mobileMenuOpen && mobileMenu) {
            mobileMenuOpen = false;
            mobileMenu.classList.remove("show");
          }
        }
      });
    });

    // Add click event listener to mobile nav links to close menu when clicked
    document.querySelectorAll(".mobile-nav-link").forEach((link) => {
      link.addEventListener("click", function() {
        if (mobileMenu && mobileMenuOpen) {
          mobileMenuOpen = false;
          mobileMenu.classList.remove("show");
        }
      });
    });
  });
</script>
