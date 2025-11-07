@extends('front.layouts.master')
@section('title', $data->meta_title)
@section('keywords', $data->meta_keywords)
@section('description', $data->meta_description)
@section('logo', $data->image)
@section('header-section')
    {!! $data->header_section !!}
@stop
@section('footer-section')
    {!! $data->footer_section !!}
@stop
@section('container')
    @php
        $payment_currency = $setting_data['payment_currency'] ?? 'USD';
    @endphp
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <link
        href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&family=Dynalight&family=Sansita:ital,wght@0,400;0,700;0,800;0,900;1,400;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <style>
        .readMore a {
            color: white;
        }

        /* hero */
        .hero-section {
            background: url('{{ asset($data->owner_image) }}') no-repeat center center;
            /* For creating a darker overlay to match the image */
            background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.5)), url('{{ asset($data->owner_image) }}');

            background-size: cover;
            background-position: center;
            height: 100vh;
            position: relative;
            display: flex;
            align-items: flex-end;
            /* This positions content at the bottom */
            justify-content: center;
            text-align: center;
            color: var(--text-light);
            z-index: 1;
            padding: 0 0 80px;
            /* Reduced bottom padding to position content closer to bottom */
           
            min-height: 70%;
        }

        .hero-section h1 {
            font-family: "Dancing Script", cursive !important;
        }

        @media (max-width: 767px) {
            .hero-section {

                background: url('{{ asset($data->owner_image) }}') no-repeat center center;
                background-size: cover;
                background-repeat: no-repeat;
                background-position: center;
                height: 50vh !important;
                min-height: 50%;
            }
        }

        .banner-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom,
                    rgba(0, 0, 0, 0.8) 0%,
                    rgba(0, 0, 0, 0.6) 50%,
                    rgba(0, 0, 0, 0.7) 100%);
            z-index: 1;
        }

        .banner-content {
            position: relative;
            text-align: center;
            width: 100%;
            color: var(--text-light);
            z-index: 1;
            padding: 0 20px;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .banner-content h1 {
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
            margin-bottom: 1.5rem;
            text-align: center;
            font-family: var(--heading-font);
        }

        .banner-content p {
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
            margin-bottom: 2rem;
        }

        @media (max-width: 767px) {
            .banner-content h1 {
                font-size: 2.5rem;
                    padding-top: 12rem;
            }

            .banner-content p {
                font-size: 1rem;
            }

            .scroll-indicator {
                bottom: 15px;
            }

            .scroll-arrow {
                width: 15px;
                height: 15px;
                border-width: 2px;
            }
        }

        /* Enhanced Search Bar Styles */
        .search-container {
            width: 100%;
            max-width: 1000px;
            margin: 1rem auto 0;
            position: relative;
            z-index: 10;
        }

        .search-bar {
            background: var(--white);
            border-radius: 100px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
           
            position: relative;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(171, 138, 98, 0.3);
            transition: all 0.3s ease;
        }

        .search-bar:hover {
            /* transform: translateY(-3px); */
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .search-group {
            flex: 1;
            position: relative;
            padding: 20px 5px;
        }

        .search-group:last-child {
            flex: 0 0 auto;
            padding: 10px 15px 10px 20px;
        }

        .search-input-wrap {
            display: flex;
            align-items: center;
            padding: 0 15px;
        }

        .guest-input-wrap {
            padding: 0;
        }

        .adult-btn-group {
            display: flex;
            align-items: center;
            gap: 2px;
            padding: 5px 15px;
        }

        .guest-input-container {
            display: flex;
            align-items: center;
            flex: 1;
            position: relative;
        }

        .button1 {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid rgba(171, 138, 98, 0.3);
            background: transparent;
            color: var(--deep-blue);
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-left: 0;
        }

        .button1:hover {
            background: var(--sunset-gold);
            color: white;
            border-color: var(--sunset-gold);
        }

        .search-icon {
            margin-right: 12px;
            display: flex;
            align-items: center;
        }
.form-control:disabled, .form-control[readonly] {
    background-color: #fff;
    opacity: 1;
}
        .gst {
            border: none !important;
            background: transparent !important;
            /*padding: 8px 12px !important;*/
           /*width: 150px;*/
            font-size: 14px;
        }

        .gst:focus {
            outline: none;
            box-shadow: none;
        }

        .search-icon .iconify {
            color: var(--accent-color);
            font-size: 24px;
        }

        .search-select {
            border: none;
            background: var(--dark-bg);
            font-weight: 600;
            font-size: 14px;
            color: var(--text-light-bg);
            width: 100%;
            padding: 5px 0;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            outline: none;
            cursor: pointer;
            font-family: var(--body-font);
        }

        .search-select:focus {
            box-shadow: none;
        }

        .search-divider {
            height: 40px;
            width: 1px;
            background-color: rgba(171, 138, 98, 0.3);
        }

        .search-button {
            background: var(--accent-color);
            color: var(--text-white);
            border: none;
            border-radius: 100px;
            font-weight: 600;
            font-size: 15px;
            padding: 15px 50px;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
            box-shadow: 0 4px 15px rgba(34, 34, 34, 0.25);
            font-family: var(--body-font);
        }

        .search-button:hover {
            background: var(--dark-bg);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(34, 34, 34, 0.35);
        }

        .search-button .iconify {
            font-size: 20px;
        }

        @media (max-width: 992px) {
            .search-bar {
                flex-wrap: wrap;
            }

            .search-group {
                flex: 1 0 40%;
            }

            .search-group:last-child {
                flex: 1 0 100%;
                justify-content: center;
                display: flex;
                padding: 15px;
            }

            .search-divider {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .search-group {
                flex: 1 0 100%;
                padding: 15px 20px;
                border-bottom: 1px solid #f0f0f0;
            }

            .search-button {
                width: 100%;
                justify-content: center;
            }

            .search-container {
                padding: 0 10px;
                bottom: -12rem;
            }

            .search-bar {
                border-radius: 8px;
            }
        }

        .scroll-indicator {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;
        }

        .scroll-down {
            display: inline-block;
            width: 40px;
            height: 40px;
            position: relative;
        }

        .scroll-arrow {
            display: block;
            width: 20px;
            height: 20px;
            border-right: 3px solid var(--text-light);
            border-bottom: 3px solid var(--text-light);
            transform: rotate(45deg);
            margin: 0 auto;
            animation: scroll-down 2s infinite;
        }

        @keyframes scroll-down {
            0% {
                transform: rotate(45deg) translate(0, 0);
                opacity: 0.4;
            }

            50% {
                transform: rotate(45deg) translate(10px, 10px);
                opacity: 1;
            }

            100% {
                transform: rotate(45deg) translate(0, 0);
                opacity: 0.4;
            }
        }

        .main-btn {
            background-color: var(--sunset-gold);
            color: var(--text-dark);
            border: none;
            border-radius: 800px;
            font-family: var(--body-font);
            font-weight: 600;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            text-transform: uppercase;

        }

        .main-btn:hover {
            background-color: var(--deep-blue);
            color: var(--text-light);
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            text-decoration: none;
        }

        /* Enhanced Transitions and Animations */
        .transition {
            transition: all 0.3s ease-in-out;
        }

        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
        }

        .feature-icon-wrapper {
            height: 100px;
            width: 100px;
            background-color: rgba(57, 193, 44, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            transition: all 0.3s ease;
        }

        .card:hover .feature-icon-wrapper {
            background-color: rgba(57, 193, 44, 0.2);
            transform: scale(1.1);
        }


        .scroll-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            width: 40px;
            height: 40px;
            opacity: 0.9;
            transition: all 0.3s;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .scroll-btn:hover {
            opacity: 1;
            transform: translateY(-50%) scale(1.1);
        }

        .scroll-left {
            left: 0;
        }

        .scroll-right {
            right: 0;
        }

        .atrr {
            transition: transform 0.3s;
        }

        .atrr:hover {
            transform: translateY(-5px);
        }

        .custom-btn {
            background-color: #1B7895;
            transition: all 0.3s ease;
        }

        .custom-btn:hover {
            background-color: #5790a1;
            transform: scale(1.1);
        }

        .custom-btn:focus {
            outline: none;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.5);
            /* Bootstrap ring-style */
        }

        @media (min-width: 992px) {
            .scroll-btn {
                width: 50px;
                height: 50px;
            }
        }




        @keyframes float-reverse {
            0% {
                transform: translateY(0px) rotate(180deg);
            }

            50% {
                transform: translateY(-3px) rotate(180deg);
            }

            100% {
                transform: translateY(0px) rotate(180deg);
            }
        }

        .banner-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.3));
        }

        .banner-content {
            position: relative;
            text-align: center;
            width: 100%;
            color: var(--text-light);
            z-index: 1;
            /*padding: 0 130px;*/
            max-width: 1200px;
            margin: 0 auto;
        }

        .banner-content h1 {
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
            margin-bottom: 1.5rem;
            font-family: "Dancing Script", cursive !important;
        }

        .banner-content p {
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
            margin-bottom: 2rem;
        }

        @media (max-width: 767px) {
            .banner-content h1 {
                font-size: 2.5rem;
            }

            .banner-content p {
                font-size: 1rem;
            }

            .scroll-indicator {
                bottom: 15px;
            }

            .scroll-arrow {
                width: 15px;
                height: 15px;
                border-width: 2px;
            }
            .about-section {
                margin-top: 20rem;
            }
        }

        /* about Section */
        .about-section {

            /*display: flex;*/
            align-items: center;
            position: relative;
            overflow: hidden;

        }

        .about-section::before {

            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1;
        }

        .about-content {
            position: relative;


        }

        .about-title {
            font-size: 2.5rem;
            font-weight: 300;
            line-height: 1.2;
            /*margin-bottom: 2rem;*/
            /*letter-spacing: 1px;*/
            text-transform: uppercase;
            color: var(--deep-blue);
        }

        .about-underline {
            width: 80px;
            height: 2px;
            background: #d4af37;
            margin: 1rem 0;
        }

        .about-text {
            font-size: 1.1rem;
            /*line-height: 1.8;*/
            /*margin-bottom: 2rem;*/
            text-indent: 50px;
        }

        .about-text p {
            text-align: center;
            word-spacing: -1px;
        }

        .mountain-image {
            border-radius: 10px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
            width: 100%;
            height: auto;
        }

        .mountain-image:hover {
            transform: translateY(-5px);
        }

        /* Property Section */

        .featured-properties-section {
            padding: 60px 0;
            background-color: #fff;
            position: relative;
        }

        .featured-title-line {
            margin: 0 auto;
            width: 600px;
            max-width: 90%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 15px;
        }

        .featured-title-text {
            color: var(--deep-blue);
            font-family: var(--heading-font);
            font-size: 36px;
            /*font-weight: 700;*/
            text-align: center;
            text-transform: uppercase;
        }

        /* Property Card Styles */
        .property-card {
            position: relative;
            /*height: 100%;*/
            overflow: hidden;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            /*border-radius: 5px;*/
        }

        /* Add overlay gradient to images to make text more readable */
        .property-card:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 30%;
            background: linear-gradient(to bottom, transparent, rgba(0, 0, 0, 0.2));
            z-index: 1;
        }

        .property-detail-list {
            display: flex;
            justify-content: space-around;
        }

        .property-img {
            width: 100%;
            height: 600px;
            object-fit: cover;
        }

        /* Slide width variations */
        .swiper-slide-half {
            width: 35% !important;
             /*Half-width slides */
        }

        .swiper-slide-full {
            width: 100% !important;
            /* Full-width slides */
        }

        /* Compact property details */
        .property-details-compact {
            width: 300px;
            height: auto;
            padding: 10px;
            background-color: var(--white);
            border-radius: 4px;
            position: absolute;
            bottom: 20px;
            right: 20px;
            z-index: 10;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
      /*.swiper-slide .swiper-slide-half .swiper-slide-prev {*/
      /*    width: 25% !important;*/
      /*}*/
      /*  .swiper-slide .swiper-slide-half .swiper-slide-next {*/
      /*    width: 25% !important;*/
      /*}*/
      /* .swiper-slide .swiper-slide-half .swiper-slide-active {*/
      /*    width: 50% !important;*/
      /*}*/
        /* Custom slide transitions */
        .featured-properties-slider .swiper-slide {
            opacity: 0.7;
            transition: all 0.3s ease;
        }
        .featured-properties-slider .swiper-slide {
            
        }
        .featured-properties-slider .swiper-slide-active {
            opacity: 1;
            z-index: 2;
        }

        .elite-service-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 10;
            width: 80px;
            height: auto;
        }

        .staff-included-banner {
            position: absolute;
            top: 220px;
            right: 0;
            background-color: rgba(255, 255, 255, 0.85);
            padding: 10px 20px;
            color: #333;
            font-weight: 600;
            z-index: 10;
        }

        . {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background-color: rgba(255, 255, 255, 0.85);
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        .property-pricing {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
            font-size: 1rem;
            font-weight: 800;
        }

        .location-icon {
            color: #1976d2;
            margin-right: 8px;
        }

        .property-name {
            font-family: var(--heading-font);
            font-weight: 700;
            font-size: 24px;
            color: var(--deep-blue);
            /*margin: 5px 0 15px;*/
            text-transform: uppercase;
        }

        .property-details {
            /*display: flex;*/
            align-items: center;
            margin-top: auto;
        }

        /* Property details compact style */
        .property-details-compact {
            width: 300px;
            /* Fixed width as requested */
            height: auto;
            /*display: flex;*/
            flex-direction: column;
            /* Stack elements vertically */
            background-color: rgba(255, 255, 255, 0.9);
            /*border-radius: 4px;*/
            padding: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
            position: absolute;
            /* Position inside the image */
            bottom: 20px;
            /* Distance from bottom */
            left: 20px;
            /* Distance from right */
            z-index: 10;
            /* Ensure it appears above the image */
        }

        .property-details-compact .property-name {
            /*font-size: 14px;*/
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--deep-blue);
        }

        .property-details-compact .property-pricing {

            margin-bottom: 5px;
        }

        .property-details-compact .detail-item {
            margin-bottom: 6px;
            font-size: 12px;
            padding: 2px 0;
            /*display: flex;*/
            align-items: center;
            font-weight: 800;
        }

        .property-details-compact .detail-link {
            /*align-self: flex-end;*/
            margin-top: 8px;
            /*width: 22px;*/
            /*height: 22px;*/
        }

        /* Property card relative positioning container */
        .property-card {
            position: relative;
            /* Ensure absolute positioned children work correctly */
        }

        .detail-item {
            /*display: flex;*/
            align-items: center;
            margin-right: 20px;
            color: #666;
        }

        .detail-icon {
            margin-right: 8px;
        }

        .detail-link {
            width: 25px;
            height: 25px;
            text-decoration: none;
            border-radius: 100%;
            /*background-color: #ffc107;*/
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: auto;
        }

        /* Navigation Controls */
        .carousel-controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        .carousel-button {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #fff;
            border: 1px solid #ddd;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .carousel-button:hover {
            background-color: #ffc107;
            color: #fff;
            border-color: #ffc107;
        }



        /* Additional responsive styles */
        @media (max-width: 768px) {
            .property-img {
                height: 400px;
            }

            .featured-title-text {
                font-size: 28px;
            }

            .staff-included-banner {
                top: 180px;
                padding: 8px 15px;
                font-size: 14px;
            }
        }


        /* Responsive Design */
        @media (max-width: 768px) {
            .about-title {
                font-size: 2.5rem;
            }


            .about-text {
                font-size: 1rem;
                 text-indent: 0px;
            }


            .reviews-slide .row .col-md-6:nth-child(n+2) {
                display: none !important;
            }
        }

        @media (max-width: 576px) {
            .about-title {
                font-size: 2rem;
            }


            /* Show only one review card per slide on mobile */
            .reviews-slide .row .col-md-6:nth-child(n+2) {
                display: none !important;
            }

            /* Adjust review card height for better mobile display */
            .reviews-slide {
                min-height: 100px !important;
            }

            .review-card {
                padding: 25px 15px;
            }
        }

        /* Reviews Section Styles */
        .reviews-section {
            background-color: var(--deep-blue);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
            /* Prevent horizontal scrollbar */
        }

        .reviews-section .section-title {
            color: var(--text-light);
            font-family: var(--heading-font);
            font-size: 2.5rem;
            /*font-weight: 700;*/
            text-transform: uppercase;
        }

        .reviews-section .section-subtitle {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .reviews-section-swiper {
            padding: 20px 10px 60px 10px;
            margin: 0 auto;
            width: 100%;
            /*max-width: 1200px;*/
        }

        .review-card {
            background-color: rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            padding: 25px;
            height: 100%;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            min-height: 350px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .review-card:hover {
            border-color: var(--sunset-gold);
        }

        .review-header {
            margin-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 10px;
        }

        .review-header h3 {
            font-size: 1.3rem;
            margin-bottom: 5px;
            color: var(--text-light);
            font-weight: 600;
        }

        .guest-title {
            color: var(--sunset-gold);
            font-size: 0.9rem;
            margin-bottom: 0;
            text-transform: uppercase;
        }

        .review-content {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .review-quote {
            position: relative;
            padding-left: 20px;
            margin-bottom: 20px;
        }

        .quote-icon {
            color: var(--sunset-gold);
            position: absolute;
            left: -5px;
            top: -5px;
            font-size: 1.5rem;
            opacity: 0.7;
        }

        .review-quote p {
            font-style: italic;
            line-height: 1.5;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
            height: 140px;
            /* Fixed height for text content */
            overflow: hidden;
        }

        .review-rating {
            color: var(--sunset-gold);
            font-size: 1rem;
            margin-top: auto;
            padding-top: 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Reviews Section Navigation Styles - with unique classes */
        .reviews-button-next,
        .reviews-button-prev {
            color: #fff;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--sunset-gold);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            cursor: pointer;
            opacity: 0.8;
        }

        .reviews-button-next {
            right: 10px;
        }

        .reviews-button-prev {
            left: 10px;
        }

        .reviews-button-next:hover,
        .reviews-button-prev:hover {
            opacity: 1;
            color: #fff;
        }

        .reviews-button-next:after,
        .reviews-button-prev:after {
            font-size: 18px;
            font-weight: bold;
            font-family: "swiper-icons";
        }

        .reviews-button-prev:after {
            content: 'prev';
        }

        .reviews-button-next:after {
            content: 'next';
        }

        /* Ensure swiper container has proper positioning for pagination */
        .reviews-slider-container {
            position: relative;
            padding-bottom: 60px;
            /* More space below slider for pagination */
            overflow: hidden;
        }

        .reviews-section-swiper {
            position: relative;
            overflow: visible;
        }

        /* Reviews pagination styles with unique selectors */
        .reviews-pagination {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            padding-bottom: 15px;
            z-index: 20;
        }

        .reviews-pagination .swiper-pagination-bullet {
            background: #fff;
            opacity: 0.6;
            width: 12px;
            height: 12px;
            margin: 0 6px;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .reviews-pagination .swiper-pagination-bullet-active {
            opacity: 1;
            background: var(--sunset-gold);
            transform: scale(1.2);
            border-color: var(--sunset-gold);
        }
        
        .reviews-pagination .swiper-pagination-bullet:hover {
            opacity: 0.8;
            transform: scale(1.1);
        }

        /* Force exactly 3 cards in desktop view */
        @media (min-width: 992px) {
            .reviews-section-swiper .swiper-slide {
                width: calc(33.333% - 20px) !important;
                /* Force exactly 3 cards */
            }
        }

        /* Simple media queries for responsive design */
        @media (max-width: 992px) {
            .reviews-section-swiper {
                padding: 20px 40px 60px;
            }
        }

        @media (max-width: 768px) {
            .reviews-section .section-title {
                font-size: 2rem;
            }

            .reviews-section-swiper {
                padding: 15px 30px 60px;
            }

            .review-card {
                padding: 20px;
                min-height: 280px;
            }

            .review-quote p {
                height: 120px;
            }
        }

        @media (max-width: 576px) {
            .reviews-section {
                padding: 50px 0;
            }

            .reviews-section .section-title {
                font-size: 1.8rem;
            }

            .reviews-section-swiper {
                padding: 10px 15px 50px;
            }

            .review-card {
                min-height: 250px;
                padding: 15px;
            }

            .review-quote p {
                height: 100px;
                font-size: 0.9rem;
            }
        }

        .swiper-button-next,
        .swiper-button-prev {
            width: 36px;
            height: 36px;
        }

        .swiper-button-next:after,
        .swiper-button-prev:after {
            font-size: 14px;
        }
        }

        @media (max-width: 576px) {
            .review-card {
                min-height: 300px;
            }
        }

        /* Blog-specific styles */

        .blog-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .blog-header h2 {
            color: var(--deep-blue);
            margin-bottom: 0.2rem;
            text-transform: uppercase;
        }

        .blog-header p {
            color: var(--text-medium);
            max-width: 700px;
            margin: 0 auto;
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
        }

        .blog-item {
            display: flex;
            flex-direction: column;
            height: 100%;
            /*border-radius: 8px;*/
            overflow: hidden;
            /*box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);*/
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .blog-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .blog-image {
            height: 650px;
            overflow: hidden;
        }

        .blog-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .blog-item:hover .blog-image img {
            transform: scale(1.05);
        }

        .blog-item .section-title {
            margin-bottom: 0.2rem;
            text-transform: uppercase;
        }

        .blog-content {
            /*background-color: var(--white);*/
            padding: 1.5rem;
            flex-grow: 1;
        }

        .blog-date {
            font-size: 0.875rem;
            /*color: var(--white-color);*/
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .blog-title {
            font-family: var(--heading-font);
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            line-height: 1.3;
            color: var(--text-dark);
        }

        .blog-excerpt {
            color: var(--text-medium);
            margin-bottom: 1.5rem;
        }

        .blog-link {
            display: inline-block;
            color: var(--medium-blue);
            font-weight: 600;
            position: relative;
            padding-bottom: 2px;
            text-decoration: none;
        }

        .blog-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background-color: var(--medium-blue);
            transition: width 0.3s ease;
        }

        .blog-link:hover::after {
            width: 100%;
        }

        /* Responsive styles */
        @media (max-width: 1200px) {
            .blog-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 992px) {
            .blog-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .blog-grid {
                grid-template-columns: 1fr;
            }

            .blog-image {
                height: 400px;
            }
        }



        /*attraction section */
        .main-content {
            padding: 2rem 0;
            background-color: var(--off-white);
        }

        .card-slider {
            position: relative;
            overflow: hidden;
        }

        .card-slider__background--none {
            background-color: transparent;
        }

        .card-slider--content-left .card-slider__inner {
            display: flex;
            flex-wrap: wrap;
        }

        .side-spacing {
            padding-left: 5%;
            /* padding-right: 5%; */
        }

        .bottom-spacing {
            padding-bottom: 5rem;
        }

        .card-slider__intro {
            width: 100%;
            max-width: 450px;
            margin-right: 2rem;
        }

        .card-slider__intro--centered {
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 100%;
        }

        .icon-subtitle {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .icon-subtitle__icon {
            margin-right: 0.75rem;
        }

        .icon-subtitle__text {
            font-size: 0.875rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            color: var(--medium-blue);
        }

        .card-slider__intro-title {
            margin-bottom: 1.5rem;
            color: var(--deep-blue);
            text-transform: uppercase;
        }

        .card-slider__intro-content {
            margin-bottom: 1.5srem;
        }

        .card-slider__intro-link .link__btn {
            display: inline-flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            background-color: var(--deep-blue);
            color: var(--text-light);
            border-radius: 4px;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .card-slider__intro-link .link__btn--white {
            background-color: var(--white);
            color: var(--deep-blue);
            border: 1px solid var(--deep-blue);
        }

        .card-slider__intro-link .link__btn:hover {
            background-color: var(--medium-blue);
            text-decoration: none;
        }

        .card-slider__intro-link .link__btn--white:hover {
            background-color: var(--off-white);
        }

        .card-slider__intro-link i {
            margin-left: 0.5rem;
            transition: transform 0.3s ease;
        }

        .card-slider__intro-link .link__btn:hover i {
            transform: translateX(4px);
        }

        .swiper-wrapper-container {
            flex: 1;
            min-width: 0;
            position: relative;
        }

        .swiper {
            width: 100%;
            overflow: visible;
        }

        .swiper-wrapper {
            box-sizing: border-box;
            height: auto;
        }

        .swiper-slide {
            height: auto;
        }

        .card-slider__card-img {
            position: relative;
            /*border-radius: 8px;*/
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .card-slider__image img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .card-slider__card-img:hover img {
            transform: scale(1.05);
        }

        .card-slider__card-content {
            padding: 1rem 0;
        }

        .card-slider__card-title {
            margin-bottom: 0.5rem;
        }

        .card-slider__card-title a {
            color: var(--deep-blue);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .card-slider__card-title a:hover {
            color: var(--medium-blue);
        }

        .card-slider__card-link .link__text {
            display: inline-flex;
            align-items: center;
            color: var(--medium-blue);
            font-weight: 500;
            transition: color 0.3s ease;
            text-decoration: none;
        }

        .card-slider__card-link .link__text--tertiary {
            color: var(--warm-red);
        }

        .card-slider__card-link .link__text:hover {
            color: var(--deep-blue);
            text-decoration: none;
        }

        .card-slider__card-link i {
            margin-left: 0.25rem;
            transition: transform 0.3s ease;
        }

        .card-slider__card-link .link__text:hover i {
            transform: translateX(4px);
        }

        /* Custom navigation arrows */
        .custom-arrows {
            position: absolute;
            right: 2rem;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            gap: 1rem;
            z-index: 10;
        }

        .custom-arrow {
            width: 3rem;
            height: 3rem;
            border-radius: 50%;
            background: var(--white);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .custom-arrow:hover {
            background-color: var(--off-white);
            transform: scale(1.1);
        }

        .custom-arrow svg {
            width: 1.5rem;
            height: 1.5rem;
        }

        .custom-arrow-prev svg {
            transform: rotate(0deg);
        }

        .custom-arrow-next svg {
            transform: rotate(0deg);
        }

        /* Swiper specific styles */
        .swiper-button-prev,
        .swiper-button-next {
            display: none;
            /* Hide default arrows */
        }

        /* Additional styles for smooth sliding */
        .swiper-container {
            overflow: hidden;
            position: relative;
        }

        .swiper-slide {
            transition-property: transform, opacity;
        }

        /* Ensure proper layout on card slides */
        .swiper-slide {
            height: auto;
            /* Allow slides to size based on content */
            display: flex;
            flex-direction: column;
        }

        /* Media query for mobile */
        @media (max-width: 768px) {
            .custom-arrows {
                right: 1rem;
                gap: 0.5rem;
            }

            .custom-arrow {
                width: 2.5rem;
                height: 2.5rem;
            }
        }

        /* Icon from css.gg */
        .gg-arrow-right {
            box-sizing: border-box;
            position: relative;
            display: block;
            width: 18px;
            height: 18px;
        }

        .gg-arrow-right::after,
        .gg-arrow-right::before {
            content: "";
            display: block;
            box-sizing: border-box;
            position: absolute;
            right: 4px;
        }

        .gg-arrow-right::after {
            width: 8px;
            height: 8px;
            border-top: 2px solid;
            border-right: 2px solid;
            transform: rotate(45deg);
            top: 5px;
        }

        .gg-arrow-right::before {
            width: 16px;
            height: 2px;
            bottom: 8px;
            background: currentColor;
        }

        /* Responsive Styles for Card Slider */
        @media (max-width: 1024px) {
            .card-slider--content-left .card-slider__inner {
                flex-direction: column;
            }

            .card-slider__intro {
                width: 100%;
                max-width: 100%;
                margin-right: 0;
                margin-bottom: 2rem;
            }
        }

        @media (max-width: 768px) {
            .side-spacing {
                padding-left: 1rem;
                /* padding-right: 1rem; */
            }

            .card-slider__image img {
                height: 250px;
            }

            .bottom-spacing {
                padding-bottom: 3rem;
            }
        }

        @media (max-width: 480px) {
            .card-slider__image img {
                height: 200px;
            }

            .custom-arrow {
                width: 2.5rem;
                height: 2.5rem;
            }

            .custom-arrow svg {
                width: 1.2rem;
                height: 1.2rem;
            }
        }

        /* Additional Swiper-specific styles */
        .swiper-wrapper-container {
            width: 100%;
            position: relative;
            overflow: hidden;
            /* Prevent items from showing outside container */
        }

        .swiper-slide {
            height: auto;
            transition: opacity 0.3s ease;
            visibility: visible !important;
            /* Ensure slides are visible */
            opacity: 1 !important;
            /* Ensure slides are not transparent */
        }

        /* Ensure Swiper slides maintain consistent height */
        .swiper-container {
            height: auto;
            overflow: hidden;
            /* Contain slides within container */
        }

        /* Ensure proper spacing between slides */
        .swiper-slide {
            padding-right: 0;
            /* Let Swiper handle the spacing */
        }

        /* For better performance */
        .swiper-wrapper {
            will-change: transform;
        }

        /* FAQ section */
        .faq-question {
            color: var(--primary-text) !important;
        }

        .faq-question:hover,
        .faq-question.active {
            color: var(--primary-accent) !important;
        }

        .faq-answer {
            color: var(--secondary-text) !important;
        }

        .border-dark {
            border-color: var(--neutral-color) !important;
        }

        /* FAQ Section Enhancements */
        #faq-section {
            background-color: var(--primary-background) !important;
        }

        #faq-section .faq-item {
            border-color: var(--neutral-color) !important;
            transition: background-color 0.3s ease;
            border-radius: 4px;
        }

        #faq-section .faq-item:hover {
            background-color: rgba(76, 117, 230, 0.05);
        }

        #faq-section .faq-question.active {
            color: var(--primary-accent) !important;
            font-weight: 500;
        }

        #faq-section .faq-answer {
            color: var(--secondary-text) !important;
            line-height: 1.7;
            padding-left: 10px;
            border-left: 3px solid var(--primary-accent);
        }

        #faq-section .bg-success {
            background-color: var(--secondary-accent) !important;
            color: var(--primary-text) !important;
            font-weight: bold;
        }

        /* Success badge */
        .bg-success {
            background-color: var(--secondary-accent) !important;
            color: var(--primary-text) !important;
        }

        /* Quote icons */
        .fa-quote-left,
        .fa-quote-right {
            color: var(--primary-accent) !important;
            opacity: 0.5;
        }

        /* How It Works Section */
        .how-it-works {
            padding: 70px 0;
            background-color: var(--light-bg);
        }

        .how-it-works h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: var(--deep-blue);
            font-family: var(--heading-font);
            /*font-weight: 700;*/
            text-transform: uppercase;
        }

        .step-card {
            text-align: center;
            padding: 30px 20px;
            border-radius: 12px;
            transition: all 0.3s ease;
            height: 100%;
            background-color: var(--white);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .step-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            border-color: var(--sunset-gold);
        }

        .step-icon {
            width: 80px;
            height: 80px;
            background-color: rgba(11, 77, 131, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            color: var(--sunset-gold);
            transition: all 0.3s ease;
        }

        .step-card:hover .step-icon {
            background-color: var(--sunset-gold);
            color: var(--white);
        }

        .step-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: var(--text-color);
        }

        .step-card p {
            color: var(--text-color);
            font-size: 1rem;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    @if (App\Models\Modernfacility::get()->count() > 0)
        @php
            $modernfacility = App\Models\Modernfacility::latest()->take(4)->orderBy('ordering', 'asc')->get();
        @endphp
        <!--Banner Section -->

        <section class="hero-section d-flex align-items-center"
            style="background-image:url('{{ asset($data->bannerImage) }}');">
            <div class="banner-overlay"></div>
            <div class="container h-100 d-flex flex-column justify-content-center">
                <div class="banner-content" style="padding-top: 190px">
                    <h1 class="display-3 fw-bold">{{$setting_data['home-video-text']}}</h1>
                    <!--      	<p class="lead text-center pb-3 text-white" style="max-width: 800px; margin: 0 auto;">-->
                    <!--             Discover the beauty of Oahu with our premium vacation properties, car rentals, and curated island attractions-->
                    <!--</p>-->
                    <!--<a href="{{ url('properties') }} " class="btn main-btn btn-lg px-5 py-3 mt-3">Explore Properties</a>-->

                </div>
                <div class="search-container mx-auto">
                    <form class="search-bar" method="get" action="{{ url('properties') }}">
                        <div class="search-group">
                            <div class="search-input-wrap datepicker-main">
                                <span class="search-icon">
                                    <span class="iconify" data-icon="mdi:calendar-month-outline"></span>
                                </span>
                                {!! Form::text('start_date', null, [
                                    'required',
                                    'autocomplete' => 'off',
                                    'inputmode' => 'none',
                                    'id' => 'start_date',
                                    'placeholder' => 'Check in',
                                    'class' => 'form-control',
                                    'readonly',
                                ]) !!}
                            </div>
                        </div>
                        <div class="search-divider"></div>
                        <div class="search-group">
                            <div class="search-input-wrap datepicker-main">
                                <span class="search-icon">
                                    <span class="iconify" data-icon="mdi:calendar-month-outline"></span>
                                </span>
                                {!! Form::text('end_date', null, [
                                    'required',
                                    'autocomplete' => 'off',
                                    'inputmode' => 'none',
                                    'id' => 'end_date',
                                    'placeholder' => 'Check out',
                                    'class' => 'form-control lst',
                                    'readonly',
                                ]) !!}
                            </div>
                        </div>
                        <div class="search-divider"></div>
                         <input type="text" id="demo17" value="" aria-label="Check-in and check-out dates" aria-describedby="demo17-input-description" readonly class="" />
                        <div class="search-group">
                            <div class="search-input-wrap guest-input-wrap">
                                <div class="adult-box">
                                    <div class="adult-btn-group">
                                          <span class="search-icon">
                                                <span class="iconify" data-icon="mdi:bed-outline"></span>
                                            </span>
                                        <button class="button1" type="button" onclick="functiondec('#adults-data','#show-target-data','#child-data')" value="Decrement Value">-</button>
                                        <div class="guest-input-container">
                                          
                                            <input type="text" name="Guests" readonly class="form-control gst" id="show-target-data" placeholder="0 Guests" title="Select Guests">
                                            <input type="hidden" value="0" name="adults" id="adults-data" />
                                            <input type="hidden" value="0" name="child" id="child-data" />
                                        </div>
                                        <button class="button11 button1" type="button" onclick="functioninc('#adults-data','#show-target-data','#child-data')" value="Increment Value">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="search-group">
                            <button type="submit" class="search-button">
                                <span class="iconify" data-icon="mdi:magnify"></span> SEARCH
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- modern facility end -->
    @endif

    <!-- Curved Divider for CTA Section -->
    <main class="section-bg">



        <!-- Main Content -->

        <section class="about-section py-5 i-content" role="main" aria-label="Main">
            <!-- About Section / Elite Services -->
            <div class="i-welcome">
                <div class="container">
                    <div class="row welcome-row position-relative">
                        <div class="welcome-col col-12 col-lg-6 order-lg-2 d-flex align-items-center" data-aos="fade-left"
                            data-aos-duration="1000" data-aos-delay="200">
                            <div class="welcome-content text-center">
                                <h1 class=" about-title">About Ocean View Oahu
                                    <!--<span style="display: inline-block; background-color: var(--sunset-gold); padding: 0 15px; font-weight: 700;">LUXURIOUS</span> TAMARINDO VACATION<br>RENTALS LIKE NO OTHER-->
                                </h1>
                                <div class="about-underline mx-auto"
                                    style="margin: 20px auto; background: var(--sunset-gold);"></div>
                                <div class="content-builder-wrap">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="about-text">
                                                {!! $data->mediumDescription !!}

                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="" style="text-align: center;">
                                                <!--<a href="{{ url('about-us') }}" class="btn main-btn btn-lg px-5 py-3 mt-3">View Our Elite Villas</a>-->
                                                <a href="{{url('properties')}}" class="btn main-btn btn-lg px-md-5 py-md-3 mt-3">View Our Elite
                                                    Villas</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--<div class="about-separator" style="  width: 1px; background-color: #808080; transform: translateX(-50%); z-index: 10;"></div>-->
                        </div>
                        <div class="d-md-flex d-none" style="height: 400px;position: absolute; left: 45%; top: 1%; bottom: 10%;">
                            <div class="vr"></div>
                        </div>
                        <div class="welcome-col col-12 col-lg-6 order-lg-1 d-flex align-items-center" data-aos="fade-right"
                            data-aos-duration="1000">
                            <div class="welcome-img-wrap my-2">
                                <img src="{{ asset($data->about_image1) }}" class="welcome-img"
                                    alt="Elite Services Image"
                                    style="width: 100%; height: auto; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                            </div>
                        </div>
                        <!-- Vertical separator -->
                        <!--<div class="about-separator" style=" width: 1px; background-color: #808080; transform: translateX(-50%); z-index: 10;"></div>-->
                    </div>
                </div>
            </div>
        </section>

        @php
        $property = App\Models\Property::where(['is_home'=>'true','status'=>'true'])->orderBy('ordering','asc')->get();
        @endphp
        <!-- Property Section -->
        <section class="featured-properties-section">
            <div class="">
                <div class="section-title">
                    <h2 class="featured-title-text">FEATURED HOMES FOR</h2>
                    <h2 class="featured-title-text">UNFORGETTABLE VACATIONS</h2>
                </div>

                <div class="swiper-container featured-properties-slider overflow-hidden">
                    <div class="swiper-wrapper">
                        <!-- Property 1 (Half-width) -->
                        @foreach ($property as $c)
                        <div class="swiper-slide swiper-slide-half">
                            <div class="property-card">
                                <img src="{{ asset($c->feature_image) }}" class="property-img"
                                    alt="{{$c->name ?? $c->heading }}" />
                                <div class="property-details property-details-compact">
                                    <div class="property-name">{{$c->name ?? $c->heading }}</div>
                                    <div class="d-flex justify-content-between">
                                        @if($c->standard_rate)
                                        <div class="property-pricing">
                                            Starting from {{$c->standard_rate}}
                                        </div>
                                        @endif
                                        <span> <i class="fas fa-star"
                                                style="color: var(--sunset-gold); font-weight: 800;"></i>5.0</span>
                                    </div>
                                    <div class="property-detail-list">
                                        @if($c->bedroom)
                                        <div class="detail-item">
                                            <i class="fas fa-bed detail-icon"></i>
                                            {{$c->bedroom}} BEDROOMS
                                        </div>
                                        @endif
                                        @if($c->sleeps)
                                        <div class="detail-item">
                                            <i class="fas fa-users detail-icon"></i>
                                            {{$c->sleeps}} GUESTS
                                        </div>
                                        @endif
                                        @if($c->bathroom)
                                        <div class="detail-item">
                                            <i class="fas fa-bath detail-icon"></i>
                                            {{$c->bathroom}} Bath
                                        </div>
                                        @endif
                                        <a href="{{ url($c->seo_url).'?'.http_build_query(request()->all()) }}" class="detail-link">
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <!-- Navigation buttons -->
                    <div class="carousel-controls">
                        <div class="carousel-button prev-btn">
                            <i class="fas fa-chevron-left"></i>
                        </div>
                        <div class="carousel-button next-btn">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        @php
         $testimonial =  App\Models\Testimonial::orderBy('id','desc')->get();
        @endphp
        @if(count($testimonial)>0)
        <!-- Reviews Section -->
        <section class="reviews-section py-5" style="background-color: var(--deep-blue);">
            <div class="container">
                <div class="section-header text-center mb-5">
                    <h2 class="section-title text-white mb-3">What Our Guests Say</h2>
                    <p class="section-subtitle text-white-50 mx-auto" style="max-width: 700px;">
                        Read testimonials from guests who've experienced our properties
                    </p>
                </div>

                <!-- Reviews slider container -->
                <div class="reviews-slider-container position-relative">
                    <!-- Swiper container with unique class -->
                    <div class="swiper reviews-section-swiper mt-4">
                        <div class="swiper-wrapper">
                            @foreach ($testimonial as $c)
                            <div class="swiper-slide">
                                <div class="review-card">
                                    <div class="review-header">
                                        <h3>{{$c->name}}</h3>
                                        <p class="guest-title">Guest</p>
                                    </div>
                                    <div class="review-content">
                                        <div class="review-quote">
                                            <i class="fas fa-quote-left quote-icon"></i>
                                            <p>{{$c->message}}</p>
                                        </div>
                                        <div class="review-rating">
                                            <i class="fas fa-star" style="color: var(--sunset-gold);"></i>
                                            <i class="fas fa-star" style="color: var(--sunset-gold);"></i>
                                            <i class="fas fa-star" style="color: var(--sunset-gold);"></i>
                                            <i class="fas fa-star" style="color: var(--sunset-gold);"></i>
                                            <i class="fas fa-star" style="color: var(--sunset-gold);"></i>
                                            <!--<span class="ms-2 text-white">{{$c->score}}</span>-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- Add pagination dots -->
                        <div class="reviews-pagination swiper-pagination"></div>
                        
                        <!-- Navigation buttons -->
                        <div class="reviews-button-next swiper-button-next"></div>
                        <div class="reviews-button-prev swiper-button-prev"></div>
                    </div>
                </div>
            </div>
        </section>
        @endif

        @php
         $attractionCategory = App\Models\AttractionCategory::orderBy('id','asc')->take(4)->get();
        @endphp
        @if(count($attractionCategory)>0)
        <!--Attraction section -->
        <section class="card-slider card-slider__background--none card-slider--content-left section"
            data-card-type="custom" data-num-cards="5">
            <div class="card-slider__inner side-spacing bottom-spacing"
                style="justify-content: center; align-items: center">
                <div class="card-slider__intro card-slider__intro--centered">
                    <div class="icon-subtitle">
                        <div class="icon-subtitle__icon">
                            <img role="presentation" alt="Ocean View Oahu icon"
                                src="{{ asset($setting_data['header_logo'] ?? 'front/images/logo.png') }}"
                                class="icons-shortcode" width="32" height="32" />
                        </div>
                        <div class="icon-subtitle__text">HAWAII AT YOUR FINGERTIPS</div>
                    </div>
                    <h2 class="card-slider__intro-title">
                        Amenities &amp; Experiences
                    </h2>
                    <div class="card-slider__intro-content">
                        {!!$data->longDescription!!}
                    </div>

                    <div class="card-slider__intro-link links">
                        <a href="{{url('attractions')}}" class="btn main-btn px-5 py-2">
                            Explore
                            <!--<i class="gg-arrow-right"></i>-->
                        </a>
                    </div>
                </div>

                <div class="swiper-wrapper-container">
                    <!-- Custom Navigation Arrows -->
                    <div class="custom-arrows">
                        <button class="custom-arrow custom-arrow-prev">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M19 12H5" stroke="#0B4D83" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                <path d="M12 19L5 12L12 5" stroke="#0B4D83" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </button>
                        <button class="custom-arrow custom-arrow-next">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M5 12H19" stroke="#0B4D83" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                <path d="M12 5L19 12L12 19" stroke="#0B4D83" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>

                    <!-- Swiper -->
                    <div id="card-slider" class="swiper">
                        <div class="swiper-wrapper">
                            @foreach ($attractionCategory as $c)
                            <!-- Slide 1 -->
                            <div class="swiper-slide">
                                <div class="card-slider__card-img">
                                    <a href="{{url('attractions/category/'.$c->seo_url)}}" target="_self" aria-label="{{$c->name}}">
                                        @if($c->image)
                                        <picture class="card-slider__image">
                                            <img src="{{ asset($c->image) }}"
                                                alt="{{$c->name}}" class="lazyloaded" />
                                        </picture>
                                        @endif
                                    </a>
                                </div>
                                <div class="card-slider__card-content">
                                    <h3 class="card-slider__card-title heading-3">
                                        <a href="{{url('attractions/category/'.$c->seo_url)}}" target="_self">{{$c->name}}</a>
                                    </h3>
                                    <div class="card-slider__card-link">
                                        <a href="{{url('attractions/category/'.$c->seo_url)}}" class="link link__text link__text--tertiary">
                                            Learn More
                                            <i class="gg-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
        <!-- How It Works Section -->
        <section class="how-it-works py-5">
            <div class="container">
                <div class="text-center mb-4">
                    <h2>How It Works</h2>
                    <p class="text-muted mb-5" style="max-width: 700px; margin: 0 auto;">Booking your dream vacation home
                        is simple with our easy three-step process</p>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="step-card">
                            <div class="step-icon"><i class="fas fa-file-alt"></i></div>
                            <h3 style="color: var(--deep-blue); font-family: var(--heading-font);">Step 1</h3>
                            <p class="text-center text-muted">Find the perfect home</p>
                        </div>
                    </div>
                    <div class="col-md-4 mt-4 mt-md-0">
                        <div class="step-card">
                            <div class="step-icon"><i class="fas fa-wallet"></i></div>
                            <h3 style="color: var(--deep-blue); font-family: var(--heading-font);">Step 2</h3>
                            <p class="text-center text-muted">Select your dates.</p>
                        </div>
                    </div>
                    <div class="col-md-4 mt-4 mt-md-0">
                        <div class="step-card">
                            <div class="step-icon"><i class="fas fa-check-circle"></i></div>
                            <h3 style="color: var(--deep-blue); font-family: var(--heading-font);">Step 3</h3>
                            <p class="text-center text-muted">Get ready for paradise!</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @php
        $faqList = App\Models\Faq::orderBy('id')->get();
        @endphp
         <!-- FAQ Section -->
        @if(count($faqList)>0)
        <section id="faq-section" class="py-5" style="background-color: #f8f9fa;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="text-center mb-5">
                            <h2 class="display-6" style="color: var(--deep-blue); font-family: var(--heading-font);">
                                FREQUENTLY<br />
                                ASKED QUESTIONS
                            </h2>
                        </div>
                        <div class="faq-container">
                         @foreach(App\Models\Faq::orderBy('id', 'desc')->take(5)->get() as $c)
    <div class="faq-item border-bottom mb-4 pb-2">
        <button
            class="faq-question w-100 d-flex justify-content-between align-items-center py-3 border-0 bg-transparent"
            type="button" data-index="0">
            <span class="fw-medium fs-5" style="color: var(--deep-blue);">
                {{ $c->question }}
            </span>
            <i class="fas fa-plus faq-icon" style="color: var(--sunset-gold);"></i>
        </button>
        <div class="faq-answer py-3 ps-3 d-none"
            style="border-left: 3px solid var(--sunset-gold);">
            {!! $c->answer !!}
        </div>
    </div>
@endforeach
                    <a href="/faq" class="text-center">
                        
                        <button class="btn main-btn px-5 py-2">
                            Show All
                        </button>
                    </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif

        @php
        $blogList = App\Models\Blogs\Blog::orderBy('id')->get();
        @endphp
        <!--Blog section   -->
        @if(count($blogList)>0)
        <section class="section" style="background-color: #e9ecef;">
            <div class="blog-container container-fluid">
                <div class="blog-header">
                    <h2 class="section-title">Our Latest Updates</h2>
                    <p class="section-subtitle">Stay informed with the latest news, events, and stories from Ocean View
                        Oahu</p>
                </div>

                <div class="blog-grid">
                    @foreach ($blogList as $c)
                    <!-- Blog Item 1 -->
                    <article class="blog-item">
                        @if($c->featureImage)
                        <div class="blog-image">
                            <img src="{{ asset($c->featureImage) }}" alt="{{$c->title}}">
                        </div>
                        @endif
                        <div class="blog-content">
                            <div class="blog-date">{{date('F j, Y', strtotime($c->created_at))}}</div>
                            <h3 class="blog-title">
                                {{$c->title}}
                            </h3>
                            <a href="{{url('blog/'.$c->seo_url)}}" class="blog-link text-link">Read More</a>
                        </div>
                    </article>
                    @endforeach
                </div>
            </div>
        </section>
        @endif
        <!--end-->
    @stop
    @section('css')
        <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
        <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.css">

        <link rel="stylesheet" type="text/css" href="{{ asset('datepicker') }}/dist/css/hotel-datepicker.css" />
        <link rel="stylesheet" href="{{ asset('front') }}/css/datepicker.css" />
        <link rel="stylesheet" href="{{ asset('front') }}/assets/fancybox/jquery.fancybox.min.css" />
        <link rel="stylesheet" href="{{ asset('front') }}/css/home.css" />
        <link rel="stylesheet" href="{{ asset('front') }}/css/home-responsive.css" />

    @stop
    @section('js')
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
        <script src="{{ asset('front') }}/assets/fancybox/jquery.fancybox.min.js"></script>
        <!-- Lucide Icons (using CDN) -->
        <script src="https://unpkg.com/lucide@latest"></script>
        <!-- Include Swiper JS -->
        <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

        <script>
            $(document).ready(function() {
                $(".gst1").click(function() {
                    $("#guestsss1").css("display", "block");
                });
                $(".close12").click(function() {
                    $("#guestsss1").css("display", "none");
                });
                $(".close1112").click(function() {
                    $("#guestsss1").css("display", "none");
                });
            });

            function functiondec($getter_setter, $show, $cal) {
                val = parseInt($($getter_setter).val());
                if (val > 0) {
                    val = val - 1;
                }
                $($getter_setter).val(val);
                person1 = val;
                person2 = parseInt($($cal).val());
                $show_data = person1 + person2;
                $show_actual_data = $show_data + " Guests";
                if ($getter_setter == "#adults-data") {
                    $($getter_setter + '-show').html(val + " Adults");
                    if (val <= 1) {
                        $($getter_setter + '-show').html(val + " Adult");
                    }
                } else {
                    $($getter_setter + '-show').html(val + " Children");
                    if (val <= 1) {
                        $($getter_setter + '-show').html(val + " Child");
                    }
                }
                $($show).val($show_actual_data);
            }

            function functioninc($getter_setter, $show, $cal) {
                val = parseInt($($getter_setter).val());
                val = val + 1;
                $($getter_setter).val(val);
                person1 = val;
                person2 = parseInt($($cal).val());
                $show_data = person1 + person2;
                $show_actual_data = $show_data + " Guests";
                $($show).val($show_actual_data);
                if ($getter_setter == "#adults-data") {
                    $($getter_setter + '-show').html(val + " Adults");
                    if (val <= 1) {
                        $($getter_setter + '-show').html(val + " Adult");
                    }
                } else {
                    $($getter_setter + '-show').html(val + " Children");
                    if (val <= 1) {
                        $($getter_setter + '-show').html(val + " Child");
                    }
                }
            }

            function functiondec1($getter_setter, $show, $cal) {
                val = parseInt($($getter_setter).val());
                if ($getter_setter == "#adults-data") {
                    if (val > 1) {
                        val = val - 1;
                    }
                } else {
                    if (val > 0) {
                        val = val - 1;
                    }
                }
                $($getter_setter).val(val);
                person1 = val;
                person2 = parseInt($($cal).val());
                $show_data = person1 + person2;
                $show_actual_data = $show_data + " Guests";
                if ($getter_setter == "#adults-data1") {
                    $($getter_setter + '-show').html(val + " Adults");
                    if (val <= 1) {
                        $($getter_setter + '-show').html(val + " Adult");
                    }
                } else {
                    $($getter_setter + '-show').html(val + " Children");
                    if (val <= 1) {
                        $($getter_setter + '-show').html(val + " Child");
                    }
                }
                $($show).val($show_actual_data);
            }

            function functioninc1($getter_setter, $show, $cal) {
                val = parseInt($($getter_setter).val());
                val = val + 1;
                $($getter_setter).val(val);
                person1 = val;
                person2 = parseInt($($cal).val());
                $show_data = person1 + person2;
                $show_actual_data = $show_data + " Guests";
                $($show).val($show_actual_data);
                if ($getter_setter == "#adults-data1") {
                    $($getter_setter + '-show').html(val + " Adults");
                    if (val <= 1) {
                        $($getter_setter + '-show').html(val + " Adult");
                    }
                } else {
                    $($getter_setter + '-show').html(val + " Children");
                    if (val <= 1) {
                        $($getter_setter + '-show').html(val + " Child");
                    }
                }
            }
            $(document).on("click", ".view-more", function() {
                that = $(this);
                that.parents(".parent-class").find(".view-more").css({
                    "display": "none"
                });
                that.parents(".parent-class").find(".view-less").css({
                    "display": "block"
                });
                that.parents(".parent-class").find(".readMore_review").css({
                    "height": "auto"
                });
            });
            $(document).on("click", ".view-less", function() {
                that = $(this);
                that.parents(".parent-class").find(".view-more").css({
                    "display": "block"
                });
                that.parents(".parent-class").find(".view-less").css({
                    "display": "none"
                });
                that.parents(".parent-class").find(".readMore_review").css({
                    "height": "78px"
                });
            });
            $(document).ready(function() {
                $(".readMore_review").each(function() {
                    var a = $(this).height();
                    if (a < 78) {
                        $(this).parents(".parent-class").find(".view-more").css("display", "none");
                    } else {
                        $(this).parents(".parent-class").find(".view-more").css("display", "block");
                        $(this).css("height", "78px");
                    }
                });
                var a = $(".readMore_review").height();
            });
        </script>

        <script>
            // Wait for DOM to load
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize Lucide icons
                lucide.createIcons();
            });
        </script>


        <!-- Swiper JS -->
        <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Initialize Swiper for featured properties
                var propertiesSwiper = new Swiper(".featured-properties-slider", {
                    slidesPerView: 'auto', // Auto will respect the width set on swiper-slide classes
                    spaceBetween: 20,
                    loop: true,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                    },
                    navigation: {
                        nextEl: ".next-btn",
                        prevEl: ".prev-btn",
                    },
                    breakpoints: {
                        // when window width is < 768px
                        0: {
                            slidesPerView: 1, // Force 1 slide on mobile
                            spaceBetween: 10
                        },
                        // when window width is >= 768px
                        768: {
                            slidesPerView: 'auto',
                            spaceBetween: 15
                        },
                        // when window width is >= 992px
                        992: {
                            slidesPerView: 'auto',
                            spaceBetween: 30
                        }
                    },
                    on: {
                        init: function() {
                            // Adjust slide classes on initialization
                            this.slides.forEach(function(slide) {
                                if (slide.classList.contains('swiper-slide-half')) {
                                    slide.style.width =
                                    '35%'; // Adjust as needed for half-width slides
                                } else if (slide.classList.contains('swiper-slide-full')) {
                                    slide.style.width = '100%'; // Full-width slides
                                }
                            });
                        },
                        resize: function() {
                            // Re-adjust on window resize
                            this.update();
                        }
                    }
                });

                // Add event listeners for the carousel control buttons
                document.querySelector('.next-btn').addEventListener('click', function() {
                    propertiesSwiper.slideNext();
                });

                document.querySelector('.prev-btn').addEventListener('click', function() {
                    propertiesSwiper.slidePrev();
                });
            });
        </script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const swiper = new Swiper("#card-slider", {
                    slidesPerView: 2.5,
                    spaceBetween: 16, // Equivalent to 1rem
                    slidesOffsetAfter: window.innerWidth * 0.15, // Right padding equivalent
                    loop: true,
                    speed: 700,
                    observer: true,
                    observeParents: true,
                    watchOverflow: true, // Prevents slider from initializing when not enough slides
                    preventInteractionOnTransition: true, // Prevents accidental slide change during transitions
                    navigation: {
                        enabled: false, // Disable default navigation arrows
                    },
                    pagination: {
                        enabled: false, // Disable pagination
                    },
                    breakpoints: {
                        // when window width is >= 1024px
                        1024: {
                            slidesPerView: 2.5,
                            slidesOffsetAfter: window.innerWidth * 0.1, // 10% padding
                        },
                        // when window width is >= 768px
                        768: {
                            slidesPerView: 1.5,
                            slidesOffsetAfter: window.innerWidth * 0.1, // 10% padding
                        },
                        // when window width is >= 640px
                        640: {
                            slidesPerView: 1,
                            slidesOffsetAfter: window.innerWidth * 0.05, // 5% padding
                        },
                    },
                });

                // Add custom arrow functionality
                document
                    .querySelector(".custom-arrow-prev")
                    .addEventListener("click", function() {
                        swiper.slidePrev();
                    });

                document
                    .querySelector(".custom-arrow-next")
                    .addEventListener("click", function() {
                        swiper.slideNext();
                    });
            });
        </script>
        <script>
            // Initialize Swiper for reviews with unique class names to avoid conflicts
            document.addEventListener("DOMContentLoaded", function() {
                const reviewsSwiper = new Swiper(".reviews-section-swiper", {
                    slidesPerView: 1, // Default for mobile
                    spaceBetween: 20,
                    loop: true,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                    },
                    navigation: {
                        nextEl: ".reviews-button-next", // Unique class for reviews next button
                        prevEl: ".reviews-button-prev", // Unique class for reviews prev button
                    },
                    pagination: {
                        el: ".reviews-pagination", // Unique class for reviews pagination
                        clickable: true,
                        dynamicBullets: false,
                        renderBullet: function (index, className) {
                            return '<span class="' + className + '"></span>';
                        },
                    },
                    // Simple breakpoints for responsive design
                    breakpoints: {
                        // Mobile view
                        576: {
                            slidesPerView: 1,
                            spaceBetween: 20,
                        },
                        // Tablet view
                        768: {
                            slidesPerView: 2,
                            spaceBetween: 20,
                        },
                        // Desktop view - exactly 3 cards
                        992: {
                            slidesPerView: 3,
                            spaceBetween: 20,
                            slidesPerGroup: 3, // Move in groups of 3 on desktop
                        },
                        // Large Desktop view
                        1200: {
                            slidesPerView: 3,
                            spaceBetween: 30,
                            slidesPerGroup: 3 // Move in groups of 3 on large desktop
                        }
                    }
                });
            });
        </script>
        <script>
            // FAQ functionality
            document.addEventListener("DOMContentLoaded", function() {
                // Track active FAQ item (starts at 0, first item is active by default)
                let activeFaqIndex = 0;

                // Get all FAQ question buttons
                const faqQuestions = document.querySelectorAll(".faq-question");
                const faqAnswers = document.querySelectorAll(".faq-answer");

                // Function to update the active FAQ state
                const updateActiveFaq = (index) => {
                    // Close all answers and reset all icons
                    faqAnswers.forEach((answer, i) => {
                        const icon = faqQuestions[i].querySelector(".faq-icon");

                        if (i === index) {
                            // If clicking the same item that's already open, close it
                            if (!answer.classList.contains("d-none")) {
                                answer.classList.add("d-none");
                                icon.classList.remove("fa-minus");
                                icon.classList.add("fa-plus");
                                faqQuestions[i].classList.remove("active");
                                activeFaqIndex = -1; // No active item
                                return;
                            }

                            // Open the clicked item
                            answer.classList.remove("d-none");
                            icon.classList.remove("fa-plus");
                            icon.classList.add("fa-minus");
                            faqQuestions[i].classList.add("active");
                            activeFaqIndex = index;
                        } else {
                            // Close all other items
                            answer.classList.add("d-none");
                            icon.classList.remove("fa-minus");
                            icon.classList.add("fa-plus");
                            faqQuestions[i].classList.remove("active");
                        }
                    });
                };

                // Add click event listener to each FAQ question
                faqQuestions.forEach((question, index) => {
                    question.addEventListener("click", function() {
                        updateActiveFaq(index);
                    });
                });

                // Initialize the first FAQ item as open
                updateActiveFaq(0);

                // Debugging: Check if FAQ elements exist
                console.log('FAQ Questions found:', faqQuestions.length);
                console.log('FAQ Answers found:', faqAnswers.length);
            });
        </script>



<script src="{{ asset('datepicker') }}/node_modules/fecha/dist/fecha.min.js"></script>
<script src="{{ asset('datepicker') }}/dist/js/hotel-datepicker.js"></script>
<script>
@php
$new_data_blocked=LiveCart::iCalDataCheckInCheckOutCheckinCheckout(0);
$checkin=json_encode($new_data_blocked['checkin']);
$checkout=json_encode($new_data_blocked['checkout']);
$blocked=json_encode($new_data_blocked['blocked']);
@endphp
var checkin = <?php echo $checkin;  ?>;
var checkout = <?php echo ($checkout);  ?>;
var blocked= <?php echo ($blocked);  ?>;
function clearDataForm(){
$("#start_date").val('');
$("#end_date").val('');

}
(function () {
    @if(Request::get("start_date"))
        @if(Request::get("end_date"))
            $("#demo17").val("{{ request()->start_date }} - {{ request()->end_date }}");
        @endif
    @endif
    abc=document.getElementById("demo17");
    var demo17 = new HotelDatepicker(
        abc,
        {
            @if($checkin)
            noCheckInDates: checkin,
            @endif
            @if($checkout)
            noCheckOutDates: checkout,
            @endif
            @if($blocked)
                disabledDates: blocked,
            @endif
            onDayClick: function() {
                    d = new Date();
                    d.setTime(demo17.start);
                    document.getElementById("start_date").value = getDateData(d);
                    d = new Date();
                    console.log(demo17.end)
                    if(Number.isNaN(demo17.end)){
                        document.getElementById("end_date").value = '';
                    }else{
                            d.setTime(demo17.end);
                        document.getElementById("end_date").value = getDateData(d);
                        // ajaxCallingData();
                    }
            },
            clearButton:function(){
                return true;
            }
        }
    );
    @if(Request::get("start_date"))
        @if(Request::get("end_date"))
            setTimeout(function(){
                    $("#demo17").val("{{ request()->start_date }} - {{ request()->end_date }}")
                    document.getElementById("start_date").value ="{{ request()->start_date }}";
                    document.getElementById("end_date").value ="{{ request()->end_date }}";

                },1000);
        @endif
    @endif

})();

$(document).on("click","#clear",function(){
    $("#clear-demo17").click();
})
x=document.getElementById("month-2-demo17");
x.querySelector(".datepicker__month-button--next").addEventListener("click", function(){
    y=document.getElementById("month-1-demo17");
    y.querySelector(".datepicker__month-button--next").click();
})  ;


x=document.getElementById("month-1-demo17");
x.querySelector(".datepicker__month-button--prev").addEventListener("click", function(){
    y=document.getElementById("month-2-demo17");
    y.querySelector(".datepicker__month-button--prev").click();
})  ;


function getDateData(objectDate){

let day = objectDate.getDate();
//console.log(day); // 23

let month = objectDate.getMonth()+1;
//console.log(month + 1); // 8

let year = objectDate.getFullYear();
// console.log(year); // 2022


if (day < 10) {
    day = '0' + day;
}

if (month < 10) {
    month = `0${month}`;
}
format1 = `${year}-${month}-${day}`;
return  format1 ;
console.log(format1); // 07/23/2022
}
</script>
