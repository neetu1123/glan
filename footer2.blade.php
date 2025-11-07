<!-- Footer Section -->
@php try { $setting_data = \App\Models\BasicSetting::pluck('value', 'name')->toArray(); } catch (\Throwable $e) { $setting_data = []; } @endphp
<style>
    /* Ocean View Oahu Footer Styles */
    :root {
        --deep-blue: #0B4D83;
        --medium-blue: #1976D2;
        --light-blue: #64B5F6;
        --sunset-gold: #FFC107;
        --hibiscus-yellow: #FFD54F;
        --warm-red: #E53935;
        --text-light: #ffffff;
        --text-dark: #333333;
    }

    .footer-section {
        position: relative;
        color: var(--text-light);
        padding: 80px 0 0;
        font-family: 'Montserrat', sans-serif;
    }

    .footer {
        position: relative;
    }
    
    .footer .background__bg-picture {
        height: 100%;
        left: 0;
        position: absolute;
        width: 100%;
        bottom: 0;
    }
    
    .footer-section .background__bg-picture {
        height: 100%;
        left: 0;
        position: absolute;
        width: 100%;
        z-index: -1;
        bottom: 0;
    }
    
    .basic-picture {
        display: block;
        height: 100%;
        width: 100%;
        overflow: hidden;
    }
    
    .basic-picture img {
        object-fit: cover;
        object-position: center bottom;
        width: 100%;
        height: 100%;
    }
    
    /* Overlay to ensure text readability over the background image */
    .footer-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, 
                    rgba(0, 0, 0, 0.7) 0%, 
                    rgba(0, 0, 0, 0.8) 70%, 
                    rgba(0, 0, 0, 0.9) 100%);
        z-index: 1;
    }

    .footer-content {
        position: relative;
        z-index: 2;
    }

    .footer-logo {
        margin-bottom: 30px;
    }

    .footer-logo img {
        height: 80px;
        margin-bottom: 15px;
    }

    .footer-address {
        margin-bottom: 20px;
        font-style: normal;
        line-height: 1.8;
    }

    .footer-contact {
        margin-bottom: 30px;
        line-height: 1.8;
    }

    .footer-social {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
    }

    .social-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background-color: var(--sunset-gold);
        color: var(--deep-blue);
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    .social-icon:hover {
        background-color: var(--text-light);
        transform: translateY(-3px);
    }

    .footer-heading {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 1.5rem;
        margin-bottom: 25px;
        color: var(--text-light);
        position: relative;
        padding-bottom: 15px;
    }

    .footer-heading::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 3px;
        background-color: var(--sunset-gold);
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 12px;
    }

    .footer-links a {
        color: var(--text-light);
        text-decoration: none;
        transition: all 0.3s ease;
        position: relative;
        padding-left: 15px;
    }

    .footer-links a::before {
        content: '›';
        position: absolute;
        left: 0;
        color: var(--sunset-gold);
        font-size: 18px;
        transition: all 0.3s ease;
    }

    .footer-links a:hover {
        color: var(--sunset-gold);
        padding-left: 20px;
    }

    .footer-links a:hover::before {
        color: var(--text-light);
    }

    .footer-newsletter p {
        margin-bottom: 20px;
        line-height: 1.6;
    }

    .newsletter-form {
        display: flex;
        margin-bottom: 30px;
    }

    .newsletter-input {
        flex: 1;
        padding: 12px 15px;
        border: none;
        border-radius: 4px 0 0 4px;
        outline: none;
        font-family: 'Montserrat', sans-serif;
    }

    .newsletter-button {
        background-color: var(--sunset-gold);
        color: var(--deep-blue);
        border: none;
        padding: 0 20px;
        border-radius: 0 4px 4px 0;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .newsletter-button:hover {
        background-color: var(--hibiscus-yellow);
    }

    .footer-badges {
        display: flex;
        gap: 20px;
        margin-top: 20px;
    }

    .badge-item img {
        height: 60px;
        filter: brightness(0) invert(1);
        opacity: 0.8;
        transition: all 0.3s ease;
    }

    .badge-item img:hover {
        opacity: 1;
    }

    .footer-bottom {
        position: relative;
        z-index: 2;
        background-color: rgba(0, 0, 0, 0.6);
        padding: 20px 0;
        margin-top: 50px;
        text-align: center;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .footer-bottom p {
        margin: 0;
        font-size: 0.9rem;
    }

    .footer-bottom-links {
        margin-top: 10px;
    }

    .footer-bottom-links a {
        color: var(--text-light);
        margin: 0 10px;
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.3s ease;
    }

    .footer-bottom-links a:hover {
        color: var(--sunset-gold);
    }

    @media (max-width: 991px) {
        .footer-section {
            padding: 60px 0 0;
            min-height: 800px;
        }
        
        .footer-column {
            margin-bottom: 40px;
        }
    }

    @media (max-width: 767px) {
        .footer-logo img {
            height: 60px;
        }
        
        .newsletter-form {
            flex-direction: column;
        }
        
        .newsletter-input {
            border-radius: 4px;
            margin-bottom: 10px;
        }
        
        .newsletter-button {
            border-radius: 4px;
            padding: 12px;
        }
        
        .footer-badges {
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .footer-section {
            min-height: 900px;
        }
    }
    
    @media (min-width: 768px) {
        .footer-section .background__bg-picture {
            bottom: 0;
            top: auto;
            height: 100%;
        }
    }
    
    @media (min-width: 992px) {
        .footer-section {
            min-height: 700px;
        }
    }
    
    @media (min-width: 1200px) {
        .footer-section {
            min-height: 800px;
        }
    }
    
    /* Maintaining existing custom styles */
    .footer-about-social-list1{
        display: flex;
        justify-content: space-between;
    }
    
    .footer-brand-name {
        color: white;
    }

    .footer-brand-dot {
        color: var(--text-light);
    }

    .footer-link {
        color: var(--text-light);
        text-decoration: none;
        transition: color 0.3s;
    }

    .footer-link:hover {
        color: var(--sunset-gold);
    }
    
    #scrollTopBtn {
        width: 50px;
        height: 50px;
        font-size: 24px;
        text-align: center;
        line-height: 1.5;
        box-shadow: 0 4px 6px rgba(0,0,0,0.2);
    }
    
    .cta-divider-block {
        position: relative;
        bottom: 0;
        width: 100%;
        height: 150px;
        z-index: 2;
        overflow: hidden;
        pointer-events: none;
        transform-origin: left center;
    }
    
    .footer-section h2 {
        color: white !important;
    }
    
    @media (max-width: 1444px) {
        .cta-divider-block {
            display: none;
        }
    }
</style>



@php
$c = App\Models\Property::first(); 
@endphp
<!-- Curved Divider for CTA Section -->

<!-- Footer Section -->
<footer class="footer footer-section">
    <div class="background__bg-picture">
        <div class="basic-picture">
            <img src="https://www.timberskauai.com/wp-content/uploads/2025/04/TKAU_heli_CF107868-RGB-1-scaled-1-2048x1874.jpg" alt="Footer Background" style="opacity: 1;">
        </div>
    </div>
    <div class="footer-overlay"></div>
    <div class="container footer-content">
        <div class="row">
            <!-- Column 1: Logo and Contact -->
            <div class="col-lg-3 col-md-6 footer-column">
                <div class="footer-logo">
                    <img src="{{ asset($setting_data['footer_logo'] ?? 'attachments_2025-09-11_2019/attachments/ovo logo with info.jpg') }}" alt="Ocean View Oahu Logo" class="img-fluid">
                    <p>Established 2009 · Honolulu, Hawaii</p>
                </div>
                <div class="footer-address">
                    <p>123 Beachfront Drive<br>Honolulu, HI 96815</p>
                </div>
                <div class="footer-contact">
                    <p>Phone: {{ $setting_data['mobile'] ?? '(808) 555-1234' }}<br>
                    Email: {{ $setting_data['email'] ?? 'info@oceanviewoahu.com' }}</p>
                </div>
                <div class="footer-social">
                    <a href="https://www.facebook.com/oceanviewoahu" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/oceanviewoahu" class="social-icon"><i class="fab fa-instagram"></i></a>
                    
                </div>
            </div>
            
            <!-- Column 2: Navigation Links -->
            <div class="col-lg-3 col-md-6 footer-column">
                <h4 class="footer-heading">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('about-us') }}">About Us</a></li>
                    <li><a href="{{ url('properties') }}">Properties</a></li>
                    <li><a href="{{ url('special-offer') }}">Car Rentals</a></li>
                    @php
                    $location = App\Models\Location::first();
                    @endphp
                    <li><a href="{{url('attractions/location',$location->seo_url ?? 'attraction')}}">Attractions</a></li>
                    <li><a href="{{ url('blogs') }}">Blogs</a></li>
                    <li><a href="{{ url('faq') }}">FAQ</a></li>
                    <li><a href="{{ url('contact-us') }}">Contact Us</a></li>
                </ul>
            </div>
            
            <!-- Column 3: Our Services -->
            <div class="col-lg-3 col-md-6 footer-column">
                <h4 class="footer-heading">Our Services</h4>
                <ul class="footer-links">
                    <li><a href="{{ url('properties') }}">Vacation Rentals</a></li>
                    <li><a href="{{ url('properties') }}">Luxury Villas</a></li>
                    <li><a href="{{ url('properties') }}">Beachfront Condos</a></li>
                    <li><a href="#">Car Rentals</a></li>
                    <li><a href="#">Airport Transfers</a></li>
                    <li><a href="#">Guided Tours</a></li>
                    <li><a href="#">Activity Bookings</a></li>
                </ul>
            </div>
            
            <!-- Column 4: Newsletter -->
            <!--<div class="col-lg-3 col-md-6 footer-column">-->
            <!--    <h4 class="footer-heading">Newsletter</h4>-->
            <!--    <div class="footer-newsletter">-->
            <!--        <p>Subscribe to our newsletter for the latest updates, special offers, and travel tips.</p>-->
            <!--        <form class="newsletter-form newsletter-data" action="{{ url('newsletter-store') }}">-->
            <!--            <input type="email" class="newsletter-input" placeholder="Your Email Address" name="email">-->
            <!--            <button type="submit" class="newsletter-button">Subscribe</button>-->
            <!--        </form>-->
            <!--    </div>-->
                
                <!-- Book Now Button -->
            <!--    <div class="mt-4">-->
            <!--        <a href="{{ url('properties') }}" class="btn btn-lg px-4 py-2" style="background-color: var(--sunset-gold); color: var(--deep-blue); font-weight: 600;">-->
            <!--            Book Now-->
            <!--            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right ms-2" viewBox="0 0 16 16">-->
            <!--                <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>-->
            <!--            </svg>-->
            <!--        </a>-->
            <!--    </div>-->
            <!--</div>-->
        </div>
    </div>
    
    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <p>{{ $setting_data['copyright'] ?? '© ' . date('Y') . ' Ocean View Oahu. All Rights Reserved.' }}</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Sitemap</a>
                <a href="#">Accessibility</a>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



<!-- Custom JS -->
<script>
    // Set active link based on current page
    document.addEventListener("DOMContentLoaded", function() {
        const currentPage = window.location.pathname.split("/").pop();
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
        
        navLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (href === currentPage || 
                (currentPage === '' && href === 'index.html') || 
                (currentPage === 'index.html' && href === 'index.html')) {
                link.classList.add('active');
            }
        });
    });
</script>

@include("front.layouts.js")
@yield("js")
<script>
    $(document).on("submit", ".newsletter-data", function(e) {
        e.preventDefault();
        var data = $(this).serialize();
        var url = $(this).attr("action");
        $.post(url, data, function(response) {
            if (response.status == 200) {
                $(".newsletter-data")[0].reset();
                toastr.success(response.message);
            } else {
                toastr.error(response.message);
            }
        });
    });
</script>

<script>
  // Show/Hide Button on Scroll
  window.onscroll = function () {
    const btn = document.getElementById("scrollTopBtn");
    if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
      btn.style.display = "block";
    } else {
      btn.style.display = "none";
    }
  };

  // Scroll to Top Function
  function scrollToTop() {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  }
</script>
