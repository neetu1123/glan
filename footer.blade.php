<style>
    /* Ocean View Oahu Footer Styles */
    .footer-section {
        position: relative;
        background: linear-gradient(rgba(11, 77, 131, 0.9), rgba(11, 77, 131, 0.9)), 
                    url('attachments_2025-09-11_2019/attachments/TKAU_heli_CF107868-RGB-1-scaled-1-2048x1874.webp');
        background-size: cover;
        background-position: center;
        color: var(--text-light);
        padding: 80px 0 0;
        font-family: 'Montserrat', sans-serif;
    }

    /* Overlay to ensure text readability over the background image */
    .footer-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(rgba(11, 77, 131, 0.85), rgba(25, 118, 210, 0.9));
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
        background-color: rgba(0, 0, 0, 0.2);
        padding: 20px 0;
        margin-top: 50px;
        text-align: center;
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
    }
</style>

<!-- Footer Section -->
<footer class="footer-section">
    <div class="footer-overlay"></div>
    <div class="container footer-content">
        <div class="row">
            <!-- Column 1: Logo and Contact -->
            <div class="col-lg-3 col-md-6 footer-column">
                <div class="footer-logo">
                    <img src="{{ asset($setting_data['header_logo'] ?? 'attachments_2025-09-11_2019/attachments/ovo logo with info.jpg') }}" alt="Ocean View Oahu Logo" class="img-fluid">
                    <p>Established 2009 · Honolulu, Hawaii</p>
                </div>
                <div class="footer-address">
                    <p>123 Beachfront Drive<br>Honolulu, HI 96815</p>
                </div>
                <div class="footer-contact">
                    <p>Phone: (808) 555-1234<br>Email: info@oceanviewoahu.com</p>
                </div>
                <div class="footer-social">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-pinterest-p"></i></a>
                </div>
            </div>
            
            <!-- Column 2: Navigation Links -->
            <div class="col-lg-3 col-md-6 footer-column">
                <h4 class="footer-heading">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Properties</a></li>
                    <li><a href="#">Car Rentals</a></li>
                    <li><a href="#">Attractions</a></li>
                    <li><a href="#">Blogs</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </div>
            
            <!-- Column 3: Our Services -->
            <div class="col-lg-3 col-md-6 footer-column">
                <h4 class="footer-heading">Our Services</h4>
                <ul class="footer-links">
                    <li><a href="#">Vacation Rentals</a></li>
                    <li><a href="#">Luxury Villas</a></li>
                    <li><a href="#">Beachfront Condos</a></li>
                    <li><a href="#">Car Rentals</a></li>
                    <li><a href="#">Airport Transfers</a></li>
                    <li><a href="#">Guided Tours</a></li>
                    <li><a href="#">Activity Bookings</a></li>
                </ul>
            </div>
            
            <!-- Column 4: Newsletter -->
            <div class="col-lg-3 col-md-6 footer-column">
                <h4 class="footer-heading">Newsletter</h4>
                <div class="footer-newsletter">
                    <p>Subscribe to our newsletter for the latest updates, special offers, and travel tips.</p>
                    <form class="newsletter-form">
                        <input type="email" class="newsletter-input" placeholder="Your Email Address">
                        <button type="submit" class="newsletter-button">Subscribe</button>
                    </form>
                </div>
                
                <!-- Badges/Certifications -->
                <div class="footer-badges">
                    <div class="badge-item">
                        <img src="https://via.placeholder.com/80x60" alt="Certification">
                    </div>
                    <div class="badge-item">
                        <img src="https://via.placeholder.com/80x60" alt="Certification">
                    </div>
                    <div class="badge-item">
                        <img src="https://via.placeholder.com/80x60" alt="Certification">
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; 2025 Ocean View Oahu. All Rights Reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Sitemap</a>
                <a href="#">Accessibility</a>
            </div>
        </div>
    </div>
</footer>

<!-- Font Awesome for Icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>