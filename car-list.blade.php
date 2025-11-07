     @extends("front.layouts.master")
@section("title",$data->meta_title)
@section("keywords",$data->meta_keywords)
@section("description",$data->meta_description)
@section("logo",$data->image)
@section("header-section")
{!! $data->header_section !!}
<!-- Add Swiper.js CSS -->
<!--<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />-->
@stop
@section("footer-section")
{!! $data->footer_section !!}
@stop
@section("container")
@php
$currency=$setting_data['payment_currency'];
@endphp
       <style>
      
    .navbar-light .navbar-nav .nav-link {
    color: var(--deep-blue);
}
      .page-title {
        text-align: center;
        font-size: 42px;
        margin-bottom: 50px;
        font-weight: 300;
        color: var(--text-color);
      }

      .car-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
        margin-bottom: 60px;
      }

      .car-card {
        background-color: var(--card-bg);
        border-radius: 12px;
        overflow: hidden;
        position: relative;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      }

      .car-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
      }

      .car-carousel {
        position: relative;
        height:400px;
        overflow: hidden;
      }

      .carousel-item {
        position: absolute;
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: opacity 0.5s ease;
        object-fit: cover;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .carousel-item.active {
        opacity: 1;
      }

      .carousel-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
      }

      .carousel-control {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        color: #000;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        border: none;
        /* transition: background-color 0.3s ease; */
      }

      .carousel-prev {
        left: 15px;
      }

      .carousel-next {
        right: 15px;
      }
     .car-details {
         display: flex;
         justify-content: space-between;
         align-items: center;
         margin: 2px;
     }
      .car-info {
        display: flex ;
        flex-direction: column;
       
          padding:0px 10px;
      }

      .car-name {
        font-size: 24px;
        margin: 0 0 10px;
        color: var(--text-color);
        font-weight: 400;
      }

      .price-container {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        margin-top: 15px;
      }

      .price {
        color: var(--accent-color);
        font-size: 28px;
        font-weight: 600;
      }

      .original-price {
        color: var(--secondary-text);
        text-decoration: line-through;
        font-size: 16px;
        margin-left: 10px;
      }

      .features {
        display: flex;
        flex-wrap: wrap;
        margin-top: 15px;
        gap: 10px;
      }

      .feature {
        display: flex;
        align-items: center;
        background-color: rgba(255, 255, 255, 0.1);
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 14px;
      }

      .feature i {
        margin-right: 5px;
        color: var(--accent-color);
      }

      .book-btn {
        
       background-color: transparent;
        color: var(--primary-color);
        border: none;
       
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
      }

   

      @media (max-width: 768px) {
        .car-grid {
          grid-template-columns: 1fr;
        }

        .car-carousel {
          height: 250px;
        }

        .page-title {
          font-size: 32px;
          margin-bottom: 30px;
        }
      }
    </style>
    <section class="container" style="margin-top: 7rem">
      <h1 class="page-title">Miami Car Rental</h1>

      <div class="car-grid">
        <!-- Car Card 1 - Rolls Royce Cullinan -->
        <div class="car-card">
          <div class="car-carousel" data-car-id="1">
            <div class="carousel-item active">
              <img
                src="{{asset('asset/images/car.jpg')}}"
                alt="Rolls Royce Cullinan Gray Exterior"
              />
            </div>
            <div class="carousel-item">
              <img
              src="{{asset('front/images/car2.avifg')}}"
                alt="Rolls Royce Cullinan Interior Dashboard"
              />
            </div>
            <div class="carousel-item">
              <img
              src="{{asset('front/images/car3.avif')}}"
                alt="Rolls Royce Cullinan Interior Rear Seats"
              />
            </div>
            <button
              class="carousel-control carousel-prev"
              onclick="prevSlide(1)"
            >
              <i class="fas fa-chevron-left"></i>
            </button>
            <button
              class="carousel-control carousel-next"
              onclick="nextSlide(1)"
            >
              <i class="fas fa-chevron-right"></i>
            </button>
          </div>
          <div class="car-details">
              <div class="car-info">
            <h2 class="car-name">Rolls Royce Cullinan (Gray)</h2>
            <p>4.87<i class="fas fa-star"></i>  (44 trips)</p>
           
             </div>
             <button class="book-btn">View details</button> 
          </div>
        </div>

        <!-- Car Card 2 - Mercedes S-Class -->
        <div class="car-card">
          <div class="car-carousel" data-car-id="2">
            <div class="carousel-item active">
              <img
               src="{{asset('asset/images/car.jpg')}}"
                alt="Mercedes S-Class Exterior"
              />
            </div>
            <div class="carousel-item">
              <img
              src="{{asset('front/images/car3.avif')}}"
                alt="Mercedes S-Class Interior"
              />
            </div>
            <button
              class="carousel-control carousel-prev"
              onclick="prevSlide(2)"
            >
              <i class="fas fa-chevron-left"></i>
            </button>
            <button
              class="carousel-control carousel-next"
              onclick="nextSlide(2)"
            >
              <i class="fas fa-chevron-right"></i>
            </button>
          </div>
          <div class="car-details">
              <div class="car-info">
            <h2 class="car-name">Rolls Royce Cullinan (Gray)</h2>
            <p>4.87<i class="fas fa-star"></i>  (44 trips)</p>
           
             </div>
             <button class="book-btn">View details</button> 
          </div>
        </div>

        <!-- Car Card 3 - Rolls Royce Cullinan Black -->
        <div class="car-card">
          <div class="car-carousel" data-car-id="3">
            <div class="carousel-item active">
              <img
                src="{{asset('asset/images/car.jpg')}}"
                alt="Rolls Royce Cullinan Black"
              />
            </div>
            <div class="carousel-item">
              <img
               src="{{asset('front/images/car3.avif')}}"
                alt="Rolls Royce Cullinan Interior"
              />
            </div>
            <div class="carousel-item">
              <img
                 src="{{asset('front/images/car3.avif')}}"
                alt="Rolls Royce Cullinan Seats"
              />
            </div>
            <button
              class="carousel-control carousel-prev"
              onclick="prevSlide(3)"
            >
              <i class="fas fa-chevron-left"></i>
            </button>
            <button
              class="carousel-control carousel-next"
              onclick="nextSlide(3)"
            >
              <i class="fas fa-chevron-right"></i>
            </button>
          </div>
         <div class="car-details">
              <div class="car-info">
            <h2 class="car-name">Rolls Royce Cullinan (Gray)</h2>
            <p>4.87<i class="fas fa-star"></i>  (44 trips)</p>
           
             </div>
             <button class="book-btn">View details</button> 
          </div>
        </div>

        <!-- Car Card 4 - Rolls Royce Dawn -->
        <div class="car-card">
          <div class="car-carousel" data-car-id="4">
            <div class="carousel-item active">
              <img
               src="{{asset('asset/images/car.jpg')}}"
                alt="Rolls Royce Dawn Convertible"
              />
            </div>
            <div class="carousel-item">
              <img
               src="{{asset('front/images/car3.avif')}}"
                alt="Rolls Royce Dawn Interior"
              />
            </div>
            <button
              class="carousel-control carousel-prev"
              onclick="prevSlide(4)"
            >
              <i class="fas fa-chevron-left"></i>
            </button>
            <button
              class="carousel-control carousel-next"
              onclick="nextSlide(4)"
            >
              <i class="fas fa-chevron-right"></i>
            </button>
          </div>
            <div class="car-details">
              <div class="car-info">
            <h2 class="car-name">Rolls Royce Cullinan (Gray)</h2>
            <p>4.87<i class="fas fa-star"></i>  (44 trips)</p>
           
             </div>
             <button class="book-btn">View details</button> 
          </div>
        </div>
      </div>
    </section>
    
    <script>
      // Carousel functionality
      document.addEventListener('DOMContentLoaded', function() {
        const carousels = document.querySelectorAll(".car-carousel");

        // Store current slide index for each carousel
        const currentSlides = {};

        // Initialize current slide indexes
        carousels.forEach((carousel) => {
          const carId = carousel.getAttribute("data-car-id");
          currentSlides[carId] = 0;
        });

        // Make functions globally available
        window.showSlide = function(carId, index) {
          const carousel = document.querySelector(
            `.car-carousel[data-car-id="${carId}"]`
          );
          const slides = carousel.querySelectorAll(".carousel-item");

          // If index is out of bounds, loop around
          if (index >= slides.length) {
            index = 0;
          }
          if (index < 0) {
            index = slides.length - 1;
          }

          // Hide all slides
          slides.forEach((slide) => {
            slide.classList.remove("active");
          });

          // Show the selected slide
          slides[index].classList.add("active");

          // Update current slide index
          currentSlides[carId] = index;
        }

        // Function to navigate to the next slide
        window.nextSlide = function(carId) {
          showSlide(carId, currentSlides[carId] + 1);
        }

        // Function to navigate to the previous slide
        window.prevSlide = function(carId) {
          showSlide(carId, currentSlides[carId] - 1);
        }
      });
    </script>
        {!! $data->seo_section !!}
@stop