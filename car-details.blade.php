@php try { $setting_data = \App\Models\BasicSetting::pluck('value', 'name')->toArray(); } catch (\Throwable $e) { $setting_data = []; } @endphp
@extends("front.layouts.master")
@section("title", $data->meta_title)
@section("keywords", $data->meta_keywords)
@section("description", $data->meta_description)
@section("logo", $data->image)
@section("header-section")
{!! $data->header_section !!}
@stop
@section("footer-section")
{!! $data->footer_section !!}
@stop
@section("container")
@php
$name = $data->name;
$bannerImage = asset('front/images/breadcrumb.webp');
if ($data->bannerImage) {
$bannerImage = asset($data->bannerImage);
}
@endphp
@include("front.layouts.banner")
<style>
    /* Rules Section */
    .rules-section {
        padding: 2rem 0;
        margin-bottom: 2rem;
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .rules-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        padding: 1.5rem;
    }

    .rule-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }

    .rule-icon {
        background-color: #f5f5f5;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .rule-icon i {
        font-size: 1.5rem;
        color: #333;
    }

    .rule-content h3 {
        margin: 0 0 0.5rem 0;
        font-size: 1rem;
        font-weight: 600;
    }

    .rule-content p {
        margin: 0;
        font-size: 0.9rem;
        color: #666;
        line-height: 1.4;
    }

    /* Extras Section */
    .extras-section {
        padding: 2rem;
        margin: 2rem 0;
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .extras-content {
        position: relative;
        overflow: hidden;
    }

    .extras-content.collapsed {
        max-height: 80px;
    }

    .read-more-btn {
        background: none;
        border: none;
        color: #007bff;
        padding: 0.5rem 0;
        cursor: pointer;
        font-weight: 500;
        text-decoration: underline;
        margin-top: 0.5rem;
    }

    .read-more-btn:hover {
        color: #0056b3;
    }

    .extras-fade-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 50px;
        background: linear-gradient(transparent, #fff);
        pointer-events: none;
        display: none;
    }

    .extras-content.collapsed .extras-fade-overlay {
        display: block;
    }

    @media (max-width: 768px) {
        .rules-container {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .rule-item {
            padding: 0.5rem;
        }

        .extras-section {
            padding: 1.5rem;
        }
    }

    /* Pickup Location Section */
    .pickup-location-section {
        padding: 2rem;
        margin: 2rem 0;
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .location-address {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 1rem 0;
        font-size: 1.1rem;
    }

    .location-address i {
        color: #333;
        font-size: 1.2rem;
    }

    .pickup-subtitle {
        font-size: 1.1rem;
        font-weight: 600;
        margin: 1.5rem 0 1rem;
        color: #333;
    }

    .pickup-options {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .pickup-option, .pickup-range {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0.5rem 0;
    }

    .pickup-option i, .pickup-range i {
        width: 24px;
        color: #666;
    }

    @media (max-width: 768px) {
        .pickup-location-section {
            padding: 1.5rem;
        }
    }

    /* Main car detail section */
    .car-section{
        margin-top: 9rem;
    }
    
    .car-detail-section {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        margin-bottom: 10px;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    /* Car image and details container */
    .car-image-container {
        flex: 1;
        min-width: 300px;
    }

    /* Car Gallery */
    .car-gallery {
        margin-bottom: 30px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .car-gallery-main {
        position: relative;
        height: 400px;
        width: calc(66% - 5px);
        border-radius: 12px;
        overflow: hidden;
    }

    .car-gallery-side {
        width: calc(34% - 5px);
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .car-gallery-side-item {
        position: relative;
        height: 195px;
        border-radius: 12px;
        overflow: hidden;
        cursor: pointer;
    }

    .main-carousel-item {
        position: relative;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .main-carousel-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .car-gallery-side-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .carousel-controls {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 20px;
    }

    .carousel-control {
        background-color: white;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .view-photos-btn {
        position: absolute;
        bottom: 15px;
        right: 15px;
        background-color: white;
        border: none;
        border-radius: 4px;
        padding: 5px 10px;
        display: flex;
        align-items: center;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
    }

    .view-photos-btn i {
        margin-right: 5px;
    }

    .favorite-btn {
        position: absolute;
        top: 15px;
        right: 15px;
        background-color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        font-size: 20px;
    }

    .car-gallery-thumbs {
        display: flex;
        gap: 10px;
    }

    .thumbnail {
        flex: 1;
        height: 70px;
        border-radius: 8px;
        overflow: hidden;
        cursor: pointer;
        opacity: 0.6;
        transition: opacity 0.3s;
    }

    .thumbnail.active {
        opacity: 1;
        border: 2px solid #007bff;
    }

    .thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Car Details Header */
   .car-details-header {
       padding-bottom: 1rem;
   }

    .car-title {
        font-size: 32px;
        font-weight: 600;
        margin: 0 0 5px;
        color: #111;
    }

    .car-subtitle {
        font-size: 16px;
        color: #444;
        margin-bottom: 10px;
    }

    .rating-container {
        display: flex;
        align-items: center;
    }

    .rating {
        display: flex;
        align-items: center;
    }

    .rating-score {
        font-weight: 600;
        margin-right: 3px;
    }

    .rating-star {
        color: #ff5a5f;
        margin-right: 5px;
    }

    .rating-count {
        color: #444;
    }

    /* Vehicle Features */
    .vehicle-features {
        background-color: #fff;
        /*border-radius: 12px;*/
        border-top: 1px solid #f1f1f1;
        padding: 1.5rem 0px;
        /*padding: 24px;*/
        /*margin-bottom: 25px;*/
        box-shadow: 0 1px 5px rgba(0, 0, 0, 0.05);
    }

    .feature-group-title {
        font-size: 22px;
        font-weight: 600;
        margin-top: 0;
        margin-bottom: 20px;
    }

    .feature-columns {
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
        margin-bottom: 20px;
    }

    .feature-column {
        flex: 1;
        min-width: 200px;
    }

    .feature-column-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .feature-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .feature-list li {
        display: flex;
        align-items: center;
        margin-bottom: 12px;
        color: #333;
    }

    .feature-list i {
        color: #00a982;
        margin-right: 10px;
        font-size: 14px;
    }

    .see-all-btn {
        background-color: transparent;
        color: #111;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 8px 16px;
        cursor: pointer;
        font-weight: 500;
    }

    /* Car Key Features */
    .car-key-features {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        /*margin-bottom: 25px;*/
    }

    .key-feature {
        display: flex;
        align-items: center;
        background-color: #f8f9fa;
        padding: 8px 20px;
        border-radius: 20px;
        margin-right: 10px;
    }

    .key-feature-icon {
        margin-right: 8px;
        color: #666;
    }

    .key-feature-text {
        font-size: 14px;
        font-weight: 500;
    }

    /* Hosted By Section */
    .hosted-by-section {
        background-color: #fff;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 25px;
        box-shadow: 0 1px 5px rgba(0, 0, 0, 0.05);
    }

    .section-title {
        font-size: 22px;
        font-weight: 600;
        margin-top: 0;
        margin-bottom: 20px;
        text-align: start;
    }

    .host-info {
        display: flex;
        align-items: center;
    }

    .host-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        overflow: hidden;
        margin-right: 15px;
    }

    .host-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .host-details {
        flex: 1;
    }

    .host-name {
        font-size: 18px;
        font-weight: 600;
        margin: 0 0 5px;
    }

    .host-stats {
        color: #666;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .host-rating {
        display: flex;
        align-items: center;
    }

    .host-rating .rating-score {
        font-weight: 600;
    }

    .host-rating .rating-star {
        color: #ff5a5f;
    }

    /* Included Section */
    .included-section {
        background-color: #fff;
        border-radius: 12px;
        padding: 1.5rem 1rem 0;
        margin-bottom: 25px;
        box-shadow: 0 1px 5px rgba(0, 0, 0, 0.05);
    }

    .included-category {
        margin-bottom: 30px;
    }

    .included-category-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .included-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .included-item {
        display: flex;
        margin-bottom: 20px;
    }

    .included-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: #444;
        flex-shrink: 0;
    }

    .included-text {
        flex: 1;
    }

    .included-title {
        font-weight: 500;
        margin-bottom: 3px;
    }

    .included-subtitle {
        color: #666;
        font-size: 14px;
    }

    /* Extras Section */
    .extras-section {
        background-color: #fff;
        border-radius: 12px;
        padding: 1px 1rem 0;
        margin-bottom: 25px;
        box-shadow: 0 1px 5px rgba(0, 0, 0, 0.05);
    }

    .extras-description {
        color: #666;
        margin-bottom: 20px;
    }

    .extras-item {
        border-top: 1px solid #eee;
        padding-top: 20px;
    }

    .extras-item-title {
        font-size: 16px;
        font-weight: 500;
        margin: 0 0 10px;
    }

    .extras-item-description {
        color: #666;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .extras-more-btn {
        background-color: transparent;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 6px 12px;
        font-size: 14px;
        cursor: pointer;
    }

    /* Ratings and Reviews Section */
    .ratings-reviews-section {
        background-color: #fff;
        border-radius: 12px;
        /*padding: 24px;*/
        margin-bottom: 25px;
        box-shadow: 0 1px 5px rgba(0, 0, 0, 0.05);
    }

    .overall-rating {
        margin-bottom: 25px;
    }

    .rating-score {
        font-size: 24px;
        font-weight: 600;
        display: flex;
        align-items: center;
    }

    .ratings-count {
        color: #666;
        font-size: 14px;
        margin-top: 5px;
    }

    .rating-categories {
        margin-bottom: 30px;
    }

    .rating-category {
        display: flex;
        align-items: center;
        margin-bottom: 12px;
    }

    .rating-label {
        width: 120px;
        color: #333;
    }

    .rating-bar-container {
        flex: 1;
        height: 8px;
        background-color: #eee;
        border-radius: 4px;
        margin: 0 15px;
        overflow: hidden;
    }

    .rating-bar {
        height: 100%;
        background-color: #ff5a5f;
        border-radius: 4px;
    }

    .rating-value {
        width: 30px;
        text-align: right;
        font-weight: 500;
    }

    .ratings-note {
        color: #666;
        font-size: 14px;
        margin-top: 15px;
    }

    .reviews-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .review-item {
        display: flex;
        margin-bottom: 30px;
        padding-bottom: 30px;
        border-bottom: 1px solid #eee;
    }

    .reviewer-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        overflow: hidden;
        margin-right: 15px;
        flex-shrink: 0;
    }

    .reviewer-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .review-content {
        flex: 1;
    }

    .review-header {
        margin-bottom: 10px;
    }

    .reviewer-name {
        font-weight: 500;
        margin-bottom: 5px;
    }

    .review-date {
        color: #666;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .review-rating {
        color: #ff5a5f;
        margin-bottom: 10px;
    }

    .review-text p {
        margin-bottom: 10px;
    }

    .host-response {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-top: 15px;
    }

    .response-title {
        font-weight: 600;
        margin-top: 0;
        margin-bottom: 10px;
    }

    .show-more-btn {
        width: 100%;
        background-color: transparent;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 10px;
        margin-top: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 500;
        cursor: pointer;
    }

    .show-more-btn i {
        margin-left: 5px;
    }

    /* Distance Section */
    .distance-section {
        background-color: #fff;
        border-radius: 12px;
        
        margin-bottom: 25px;
        box-shadow: 0 1px 5px rgba(0, 0, 0, 0.05);
    }

    .distance-info {
        display: flex;
        align-items: center;
    }

    .distance-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }

    .distance-text {
        font-weight: 500;
    }

    /* Insurance Section */
    .insurance-section {
        background-color: #fff;
        border-radius: 12px;
        /*padding: 24px;*/
        margin-bottom: 25px;
        box-shadow: 0 1px 5px rgba(0, 0, 0, 0.05);
    }

    .insurance-info {
        display: flex;
        align-items: center;
    }

    .insurance-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }

    .insurance-text {
        display: flex;
        align-items: center;
        font-weight: 500;
    }

    .insurance-provider {
        margin-right: 5px;
    }

    /* Booking Section */
    .booking-section {
        flex: 0 0 350px;
        background-color: #fff;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        align-self: flex-start;
        position: sticky;
        top: 20px;
    }

    .booking-price-container {
        margin-bottom: 25px;
    }

    .booking-price {
        font-size: 24px;
        font-weight: 600;
        color: #111;
        margin-bottom: 5px;
    }

    .price-note {
        color: #666;
        font-size: 14px;
    }

    .form-section-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .trip-section {
        margin-bottom: 25px;
    }

    .trip-date {
        margin-bottom: 15px;
    }

    .date-time-selector {
        display: flex;
        gap: 10px;
    }

    .date-selector {
        flex: 1;
        position: relative;
    }

    .time-selector {
        flex: 0 0 110px;
        position: relative;
    }

    .date-selector i,
    .time-selector i {
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        pointer-events: none;
        color: #666;
    }

    .date-selector select,
    .time-selector select {
        width: 100%;
        padding: 10px;
        appearance: none;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .location-section {
        margin-bottom: 25px;
    }

    .location-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        margin-bottom: 15px;
    }

    .edit-location-btn {
        background: transparent;
        border: none;
        color: #333;
        cursor: pointer;
    }

    .availability-warning {
        display: flex;
        align-items: flex-start;
        background-color: #fff8e1;
        padding: 12px;
        border-radius: 4px;
        margin-bottom: 15px;
    }

    .availability-warning i {
        color: #ff9800;
        margin-right: 10px;
        margin-top: 3px;
    }

    .continue-btn {
        width: 100%;
        background-color: #eee;
        color: #999;
        border: none;
        border-radius: 4px;
        padding: 15px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        margin-bottom: 25px;
    }

    .cancellation-section {
        margin-bottom: 25px;
    }

    .cancellation-info {
        display: flex;
        align-items: flex-start;
    }

    .cancellation-icon {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: #444;
    }

    .cancellation-details {
        flex: 1;
    }

    .cancellation-type {
        font-weight: 500;
        margin-bottom: 5px;
    }

    .cancellation-deadline {
        color: #666;
        font-size: 14px;
    }

    .action-buttons {
        margin-bottom: 25px;
    }

    .add-favorite-btn {
        width: 100%;
        background-color: transparent;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 12px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 500;
        cursor: pointer;
        margin-bottom: 15px;
    }

    .add-favorite-btn i {
        margin-right: 8px;
    }

    .share-buttons {
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .share-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: transparent;
        border: 1px solid #ddd;
        cursor: pointer;
    }

    .report-link,
    .cancellation-link {
        text-align: center;
    }

    .report-link a,
    .cancellation-link a {
        color: #666;
        text-decoration: underline;
        font-size: 14px;
    }

    /* Similar Cars Section */
    .similar-cars-section {
        /*margin-top: 40px;*/
        margin-bottom: 2rem;
    }

    .similar-cars-title {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 25px;
    }

    .similar-cars-container {
        position: relative;
    }

    .similar-car-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: white;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        z-index: 5;
    }

    .similar-car-prev {
        left: -15px;
    }

    .similar-car-next {
        right: -15px;
    }

    .similar-cars-slider {
        display: flex;
        gap: 20px;
        overflow-x: auto;
        padding: 10px 0;
        scrollbar-width: none;
        /* Firefox */
    }

    .similar-cars-slider::-webkit-scrollbar {
        display: none;
        /* Chrome, Safari */
    }

    .similar-car-item {
        flex: 0 0 300px;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s;
    }

    .similar-car-item:hover {
        transform: translateY(-5px);
    }

    .similar-car-image {
        height: 200px;
        overflow: hidden;
    }

    .similar-car-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .similar-car-details {
        padding: 15px;
    }

    .similar-car-name {
        font-size: 18px;
        font-weight: 600;
        margin: 0 0 10px;
    }

    .similar-car-rating {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }

    .similar-car-rating .rating-score {
        font-size: 16px;
        margin-right: 3px;
    }

    .similar-car-rating .rating-star {
        color: #ff5a5f;
        margin-right: 5px;
    }

    .similar-car-rating .rating-count {
        color: #666;
        font-size: 14px;
    }

    .similar-car-price {
        position: relative;
    }

    .save-badge {
        display: inline-flex;
        align-items: center;
        background-color: #e6f7ee;
        color: #00a982;
        border-radius: 4px;
        padding: 4px 8px;
        font-size: 12px;
        font-weight: 500;
        margin-bottom: 5px;
    }

    .save-badge i {
        margin-right: 3px;
        font-size: 10px;
    }

    .price-amount {
        font-weight: 600;
        display: block;
    }

    .price-note {
        color: #666;
        font-size: 12px;
    }

    /* Media Queries */
    @media (max-width: 992px) {
        .car-detail-section {
            flex-direction: column;
        }

        .booking-section {
            width: 100%;
            position: static;
        }

        .feature-columns {
            flex-direction: column;
            gap: 20px;
        }

        .similar-car-item {
            flex: 0 0 280px;
        }
    }

    @media (max-width: 768px) {
        .car-gallery-main {
            height: 300px;
        }

        .car-gallery-thumbs {
            display: none;
        }

        .car-key-features {
            flex-wrap: wrap;
        }

        .key-feature {
            flex: 0 0 calc(50% - 10px);
        }

        .host-info {
            flex-direction: column;
            align-items: flex-start;
        }

        .host-avatar {
            margin-bottom: 15px;
        }

        .review-item {
            flex-direction: column;
        }

        .reviewer-avatar {
            margin-bottom: 15px;
        }
    }

    @media (max-width: 480px) {
        .car-gallery-main {
            height: 250px;
        }

        .key-feature {
            flex: 0 0 100%;
        }

        .date-time-selector {
            flex-direction: column;
        }

        .similar-car-item {
            flex: 0 0 250px;
        }
    }

    .navbar-light .navbar-nav .nav-link {
        color: var(--deep-blue);
    }

    /* Gallery Modal */
    .gallery-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        z-index: 9999;
        display: none;
        justify-content: center;
        align-items: center;
    }

    .gallery-modal.active {
        display: flex;
    }

    .gallery-modal-content {
        position: relative;
        width: 80%;
        max-width: 1000px;
    }

    .gallery-modal-slide {
        width: 100%;
        display: none;
    }

    .gallery-modal-slide.active {
        display: block;
    }

    .gallery-modal-slide img {
        width: 100%;
        max-height: 80vh;
        object-fit: contain;
    }

    .gallery-modal-close {
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 30px;
        color: white;
        cursor: pointer;
        z-index: 10000;
        background: transparent;
        border: none;
    }

    .gallery-modal-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 50px;
        height: 50px;
        background-color: rgba(255, 255, 255, 0.5);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: none;
        color: #000;
    }

    .gallery-modal-prev {
        left: 20px;
    }

    .gallery-modal-next {
        right: 20px;
    }

    .gallery-modal-counter {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        color: white;
        font-size: 14px;
        background-color: rgba(0, 0, 0, 0.5);
        padding: 5px 10px;
        border-radius: 20px;
    }

    @media (max-width: 768px) {
        .car-gallery {
            flex-direction: column;
        }

        .car-gallery-main {
            width: 100%;
            height: 300px;
        }

        .car-gallery-side {
            width: 100%;
            flex-direction: row;
        }

        .car-gallery-side-item {
            height: 150px;
        }
        .car-section {
            margin-top: 6rem;
        }
    }

    .feature-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        display: none;
        /* hidden by default */
        justify-content: center;
        align-items: center;
        z-index: 9999;
        padding: 20px;
    }

    .feature-modal-content {
        background: #fff;
        border-radius: 12px;
        padding: 30px;
        width: 90%;
        max-width: 900px;
        max-height: 85vh;
        overflow-y: auto;
        position: relative;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    .feature-modal-close {
        position: absolute;
        top: 12px;
        right: 12px;
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
        color: #333;
    }

    .feature-modal-title {
        margin-bottom: 20px;
        font-size: 22px;
        text-align: center;
        font-weight: 600;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 10px;
    }

    .feature-columns {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 25px;
    }

    .feature-column-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #444;
    }

    .feature-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .feature-list li {
        margin-bottom: 8px;
        font-size: 15px;
        color: #333;
        display: flex;
        align-items: center;
    }

    .feature-list i {
        color: #28a745;
        margin-right: 8px;
    }
</style>
<div class="container car-section">
    <h1 class="car-title">{{$data->name}}</h1>
    @php
    $images = [];
    if ($data->feature_image) {
    $images[] = $data->feature_image;
    }
    foreach (ModelHelper::getImageByCars($data->id) as $img) {
    $images[] = $img->image;
    }
    $totalImages = count($images);
    @endphp

    @if($totalImages > 0)
    <div class="car-gallery">
        <div class="car-gallery-main" onclick="openGalleryModal(0)">
            <div class="main-carousel-item active">
                <img src="{{ asset($images[0]) }}" alt="{{ $data->name }} Main View" />
            </div>
        </div>
        <div class="car-gallery-side">
            @foreach ($images as $index => $image)
            @if ($index > 0 && $index <= 2)
                <div class="car-gallery-side-item" onclick="openGalleryModal({{ $index }})">
                <img src="{{ asset($image) }}" alt="{{ $data->name }} View {{ $index }}" />

                @if ($index == 2 && $totalImages > 3)
                <button class="view-photos-btn">
                    <i class="fas fa-th"></i> View {{ $totalImages }} photos
                </button>
                @endif
        </div>
        @endif
        @endforeach
    </div>
</div>
@endif

<div class="car-detail-section">
    <!-- Car Details Header -->
    <div class="car-image-container">
        <div class="car-details-header">
            <h1 class="car-title">{{$data->heading}}</h1>
            <div class="car-subtitle">EX-L</div>
            @if($data->review)
            <div class="rating-container">
                <div class="rating">
                    @if($data->review)<span class="rating-score">{{$data->review}}</span>
                    <span class="rating-star"><i class="fas fa-star"></i></span>@endif
                    @if($data->mobile)<span class="rating-count">({{$data->mobile}} trips)</span>@endif
                </div>
            </div>
            @endif
        </div>
        <!-- Pickup Location Section -->
        <div class="pickup-location-section">
            <h2 class="section-title">Pickup at car location</h2>
            <div class="location-address">
                <i class="fas fa-map-marker-alt"></i>
                <span>{{ $data->address ?? 'Honolulu, HI 96816' }}</span>
            </div>
            
            <h3 class="pickup-subtitle">Pickup locations</h3>
            <div class="pickup-options">
                <div class="pickup-option">
                    <i class="fas fa-plane"></i>
                    <span>Daniel K. Inouye International Airport</span>
                </div>
                <div class="pickup-option">
                    <i class="fas fa-car"></i>
                    <span>Bring the car to me</span>
                </div>
                <div class="pickup-range">
                    <i class="fas fa-road"></i>
                    <span>Up to 10 miles</span>
                </div>
            </div>
        </div>

        <!-- Car Key Features -->
        <div class="car-key-features">
            @if($data->sleeps)
            <div class="key-feature">
                <div class="key-feature-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="key-feature-text">{{$data->sleeps}} seats</div>
            </div>
            @endif
            @if($data->is_top == 'true')
            <div class="key-feature">
                <div class="key-feature-icon">
                    <i class="fas fa-gas-pump"></i>
                </div>
                <div class="key-feature-text">Gas</div>
            </div>
            @endif
            @if($data->bedroom)
            <div class="key-feature">
                <div class="key-feature-icon">
                    <i class="fas fa-tachometer-alt"></i>
                </div>
                <div class="key-feature-text">{{ $data->bedroom }} MPG</div>
            </div>
            @endif
            @if($data->is_hot == 'true')
            <div class="key-feature">
                <div class="key-feature-icon">
                    <i class="fas fa-cog"></i>
                </div>
                <div class="key-feature-text">Automatic transmission</div>
            </div>
            @endif
        </div>

        @php
        $AmentiyGrouplist = App\Models\Cars\CarAmenityGroup::where(['property_id'=>$data->id,'status'=>'true','Type'=>'Vehicle features'])->orderBy('sorting')->limit(2)->get();
        @endphp
        @if(count($AmentiyGrouplist)>0)
        <!-- Vehicle Features -->
        <div class="vehicle-features">
            <div class="feature-group">
                <h3 class="feature-group-title">Vehicle features</h3>
                <div class="feature-columns">
                    @foreach($AmentiyGrouplist as $c12)
                    <div class="feature-column">
                        <h4 class="feature-column-title">{{$c12->name}}</h4>
                        <ul class="feature-list">
                            @foreach(App\Models\Cars\CarAmenity::where(['property_amenity_id'=>$c12->id,'status'=>'true'])->orderBy('sorting')->limit(6)->get() as $c13)
                            <li><i class="fas fa-check-circle"></i> {{$c13->name}}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endforeach
                </div>
                <button class="see-all-btn" onclick="openFeatureModal()">See all features</button>
            </div>
        </div>
        @endif



        @if($AmentiyGrouplist->count() > 0)
        <div class="feature-modal" id="see-all-features-modal" style="display:none;">
            <div class="feature-modal-content">
                {{-- Close Button --}}
                <button type="button" class="feature-modal-close" onclick="closeFeatureModal()">
                    <i class="fas fa-times"></i>
                </button>

                {{-- Modal Title --}}
                <h3 class="feature-modal-title">All Vehicle Features</h3>

                {{-- Feature Groups --}}
                <div class="feature-columns">
                    @foreach(App\Models\Cars\CarAmenityGroup::where([
                    'property_id' => $data->id,
                    'status' => 'true'
                    ])->orderBy('sorting')->get() as $group)
                    @php
                    $amenities = App\Models\Cars\CarAmenity::where([
                    'property_amenity_id' => $group->id,
                    'status' => 'true'
                    ])->orderBy('sorting')->get();
                    @endphp

                    @if($amenities->count() > 0)
                    <div class="feature-column">
                        <h4 class="feature-column-title">{{ $group->name }}</h4>
                        <ul class="feature-list">
                            @foreach($amenities as $amenity)
                            <li><i class="fas fa-check-circle"></i> {{ $amenity->name }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>
        @endif


        <!-- Included in the price section -->
        <div class="included-section">
            <h2 class="section-title">Included in the price</h2>

            <div class="included-category">
                <h3 class="included-category-title">Convenience</h3>
                <ul class="included-list">
                    <li class="included-item">
                        <div class="included-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <div class="included-text">
                            <div class="included-title">Skip the rental counter</div>
                            <div class="included-subtitle">Use the app for pickup and return instructions</div>
                        </div>
                    </li>
                    <li class="included-item">
                        <div class="included-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="included-text">
                            <div class="included-title">Add additional drivers for free</div>
                        </div>
                    </li>
                    <li class="included-item">
                        <div class="included-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="included-text">
                            <div class="included-title">30-minute return grace period</div>
                            <div class="included-subtitle">No need to extend your trip unless you're running more than 30 minutes late</div>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="included-category">
                <h3 class="included-category-title">Peace of mind</h3>
                <ul class="included-list">
                    <li class="included-item">
                        <div class="included-icon">
                            <i class="fas fa-soap"></i>
                        </div>
                        <div class="included-text">
                            <div class="included-title">No need to wash the car before returning it, but please keep the vehicle tidy.</div>
                        </div>
                    </li>
                    <li class="included-item">
                        <div class="included-icon">
                            <i class="fas fa-ambulance"></i>
                        </div>
                        <div class="included-text">
                            <div class="included-title">Access to basic roadside assistance</div>
                        </div>
                    </li>
                    <li class="included-item">
                        <div class="included-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <div class="included-text">
                            <div class="included-title">24/7 customer support</div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Extras Section -->
        <div class="extras-section">
            <h2 class="section-title">Extras</h2>
            <div class="extras-content collapsed">
                {!! $data->extras_notes !!}
                <div class="extras-fade-overlay"></div>
            </div>
            <button class="read-more-btn">Read More</button>
        </div>

        <!-- Ratings and Reviews Section -->
        <div class="ratings-reviews-section">
            <h2 class="section-title">Ratings and reviews</h2>

            <div class="overall-rating">
                <div class="rating-score">{{ $data->review ?? '0.0' }} <i class="fas fa-star"></i></div>
                <div class="ratings-count">({{App\Models\CarTestimonial::where(['property_id'=>$data->id,'status'=>'true'])->count()}} ratings)</div>
            </div>

            @php
            $Cleanliness = $data->Cleanliness ?? 0;
            $Cleanliness_per = ($Cleanliness/5)*100;
            @endphp
            <div class="rating-categories">
                <div class="rating-category">
                    <div class="rating-label">Cleanliness</div>
                    <div class="rating-bar-container">
                        <div class="rating-bar" style="width: {{$Cleanliness_per}}%"></div>
                    </div>
                    <div class="rating-value">{{$Cleanliness}}</div>
                </div>
                @php
                $Maintenance = $data->Maintenance ?? 0;
                $Maintenance_per = ($Maintenance/5)*100;
                @endphp
                <div class="rating-category">
                    <div class="rating-label">Maintenance</div>
                    <div class="rating-bar-container">
                        <div class="rating-bar" style="width: {{$Maintenance_per}}%"></div>
                    </div>
                    <div class="rating-value">{{$Maintenance}}</div>
                </div>
                @php
                $Communication = $data->Communication ?? 0;
                $Communication_per = ($Communication/5)*100;
                @endphp
                <div class="rating-category">
                    <div class="rating-label">Communication</div>
                    <div class="rating-bar-container">
                        <div class="rating-bar" style="width: {{$Communication_per}}%"></div>
                    </div>
                    <div class="rating-value">{{$Communication}}</div>
                </div>
                @php
                $Convenience = $data->Convenience ?? 0;
                $Convenience_per = ($Convenience/5)*100;
                @endphp
                <div class="rating-category">
                    <div class="rating-label">Convenience</div>
                    <div class="rating-bar-container">
                        <div class="rating-bar" style="width: {{$Convenience_per}}%"></div>
                    </div>
                    <div class="rating-value">{{$Convenience}}</div>
                </div>
                @php
                $Accuracy = $data->Accuracy ?? 0;
                $Accuracy_per = ($Convenience/5)*100;
                @endphp
                <div class="rating-category">
                    <div class="rating-label">Accuracy</div>
                    <div class="rating-bar-container">
                        <div class="rating-bar" style="width: {{$Accuracy_per}}%"></div>
                    </div>
                    <div class="rating-value">{{$Accuracy}}</div>
                </div>
                <div class="ratings-note">Based on {{App\Models\CarTestimonial::where(['property_id'=>$data->id,'status'=>'true'])->count()}} guest ratings</div>
            </div>

            @php
            $reviewList = App\Models\CarTestimonial::where(['property_id'=>$data->id,'status'=>'true'])->get();
            @endphp
            @if(count($reviewList)>0)
                @if($reviewList->count() > 0)
                <div class="reviews-list">
                    <h3 class="reviews-title">REVIEWS</h3>

                    @foreach($reviewList as $index => $c23)
                    <div class="review-item" style="{{ $index >= 2 ? 'display:none;' : '' }}">
                        @if($c23->image)
                        <div class="reviewer-avatar">
                            <img src="{{ asset($c23->image) }}" alt="{{ $c23->name }}" />
                        </div>
                        @endif

                        <div class="review-content">
                            <div class="review-header">
                                <div class="reviewer-name">{{ $c23->name }}</div>
                                <div class="review-date">{{ date("F j, Y", strtotime($c23->created_at)) }}</div>
                                <div class="review-rating">
                                    @for ($i = 0; $i < 5; $i++)
                                        <i class="fas fa-star"></i>
                                        @endfor
                                </div>
                            </div>
                            <div class="review-text">
                                {{ $c23->Message }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                @if($reviewList->count() > 2)
                <button id="show-more-reviews" class="show-more-btn">
                    SHOW MORE <i class="fas fa-chevron-down"></i>
                </button>
                @endif
            @endif

        </div>
        <!-- Cancellation Policy -->
        <div class="cancellation-section">
            <h3 class="section-title">Cancellation policy</h3>
            <div class="cancellation-info">
                <div class="cancellation-icon">
                    <i class="fas fa-thumbs-up"></i>
                </div>
                <div class="cancellation-details">
                    <div class="cancellation-type">Free cancellation</div>
                    <div class="cancellation-deadline">{!! $data->cancellation_policy !!}</div>
                </div>
            </div>
        </div>
        <!-- Distance Included Section -->
        <div class="distance-section">
            <h2 class="section-title">Distance included</h2>
            <div class="distance-info">
                <div class="distance-icon">
                    <i class="fas fa-infinity"></i>
                </div>
                <div class="distance-text">{!! $data->booking_policy !!}</div>
            </div>
        </div>

        <!-- Insurance & Protection Section -->
        <div class="insurance-section">
            <h2 class="section-title">Insurance & Protection</h2>
            <div class="insurance-info">
                <div class="insurance-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="insurance-text">
                    <span class="insurance-provider">Insurance via Travelers</span>
                    <i class="fas fa-info-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <!-- Right side: Booking Form -->
    <div class="booking-section">
       {!! $data->booking_widget_script !!}
    </div>



</div>
<!--Location map -->
<!-- Rules of the Road Section -->
<div class="rules-section">
    <h2 class="section-title">Rules of the road</h2>
    <div class="rules-container">
        <div class="rule-item">
            <div class="rule-icon">
                <i class="fas fa-smoking-ban"></i>
            </div>
            <div class="rule-content">
                <h3>No smoking allowed</h3>
                <p>Smoking in any Turo vehicle will result in a $150 fine</p>
            </div>
        </div>
        
        <div class="rule-item">
            <div class="rule-icon">
                <i class="fas fa-broom"></i>
            </div>
            <div class="rule-content">
                <h3>Keep the vehicle tidy</h3>
                <p>Unreasonably dirty vehicles may result in a $150 fine</p>
            </div>
        </div>
        
        <div class="rule-item">
            <div class="rule-icon">
                <i class="fas fa-gas-pump"></i>
            </div>
            <div class="rule-content">
                <h3>Refuel the vehicle</h3>
                <p>Missing fuel may result in an additional fee</p>
            </div>
        </div>
        
        <div class="rule-item">
            <div class="rule-icon">
                <i class="fas fa-truck-monster"></i>
            </div>
            <div class="rule-content">
                <h3>No off-roading</h3>
                <p>Vehicle must remain on paved roads at all times</p>
            </div>
        </div>
    </div>
</div>

@if($data->map)
<div class="map-section">
    <iframe src="{{$data->map}}" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
@endif


@php
 $simialCarList = App\Models\Cars\Car::where(['status'=>'true'])->whereNotIn('id',[$data->id])->get();
@endphp
@if(count($simialCarList)>0)
<!-- Similar cars for your dates Section -->
<div class="similar-cars-section mt-3">
    <h2 class="similar-cars-title">Similar cars for your dates</h2>

    <div class="similar-cars-container">
        <!-- Navigation Controls -->
        <button class="similar-car-nav similar-car-prev">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="similar-car-nav similar-car-next">
            <i class="fas fa-chevron-right"></i>
        </button>

        <div class="similar-cars-slider">
            <!-- Car 1 - Honda Odyssey 2022 -->
             @foreach($simialCarList as $cr)
            <div class="similar-car-item">
                <a href="{{url($cr->seo_url)}}">
                @if($cr->feature_image)
                <div class="similar-car-image">
                    <img src="{{asset($cr->feature_image)}}" alt="{{$cr->name}}">
                </div>
                @endif
                <div class="similar-car-details">
                    <h3 class="similar-car-name">{{$cr->name}}</h3>
                    <div class="similar-car-rating">
                       @if($cr->review) <span class="rating-score">{{$cr->review}}</span>
                        <span class="rating-star"><i class="fas fa-star"></i></span> @endif
                        @if($cr->mobile)<span class="rating-count">({{ $cr->mobile }} trips)</span>@endif
                    </div>
                    <div class="similar-car-price">
                        <span class="price-amount">${{ $data->price }} total</span>
                        <span class="price-note">Before taxes</span>
                    </div>
                </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
</div>

@php
$images = [];
if ($data->feature_image) {
$images[] = $data->feature_image;
}
foreach (ModelHelper::getImageByCars($data->id) as $img) {
$images[] = $img->image;
}
$totalImages = count($images);
@endphp

@if($totalImages > 0)
<div class="gallery-modal" id="gallery-modal">
    <button class="gallery-modal-close" onclick="closeGalleryModal()">
        <i class="fas fa-times"></i>
    </button>
    <div class="gallery-modal-content">
        @foreach ($images as $index => $image)
        <div class="gallery-modal-slide {{ $index == 0 ? 'active' : '' }}">
            <img src="{{ asset($image) }}" alt="{{ $data->name }} Image {{ $index + 1 }}" />
        </div>
        @endforeach
    </div>

    <button class="gallery-modal-nav gallery-modal-prev" onclick="changeModalSlide(-1)">
        <i class="fas fa-chevron-left"></i>
    </button>

    <button class="gallery-modal-nav gallery-modal-next" onclick="changeModalSlide(1)">
        <i class="fas fa-chevron-right"></i>
    </button>

    <div class="gallery-modal-counter">
        <span id="current-slide">1</span>/<span id="total-slides">{{ $totalImages }}</span>
    </div>
</div>
@endif

@stop
@section("js")
@parent
<script>
    // Read More/Less functionality for extras
    function initializeExtrasReadMore() {
        const extrasContents = document.querySelectorAll('.extras-content');
        
        extrasContents.forEach(content => {
            const text = content.innerHTML;
            if (text.length > 200) {
                content.classList.add('collapsed');
                
                const overlay = document.createElement('div');
                overlay.className = 'extras-fade-overlay';
                content.appendChild(overlay);
                
                const button = document.createElement('button');
                button.className = 'read-more-btn';
                button.textContent = 'Read More';
                content.parentNode.insertBefore(button, content.nextSibling);
                
                button.addEventListener('click', () => {
                    if (content.classList.contains('collapsed')) {
                        content.classList.remove('collapsed');
                        button.textContent = 'Read Less';
                    } else {
                        content.classList.add('collapsed');
                        button.textContent = 'Read More';
                        content.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                });
            }
        });
    }

    // Initialize read more functionality when page loads
    document.addEventListener('DOMContentLoaded', function() {
        const extrasContent = document.querySelector('.extras-content');
        const readMoreBtn = document.querySelector('.extras-section .read-more-btn');
        
        if (extrasContent && readMoreBtn) {
            readMoreBtn.addEventListener('click', function() {
                const isCollapsed = extrasContent.classList.contains('collapsed');
                
                if (isCollapsed) {
                    extrasContent.classList.remove('collapsed');
                    readMoreBtn.textContent = 'Read Less';
                } else {
                    extrasContent.classList.add('collapsed');
                    readMoreBtn.textContent = 'Read More';
                    extrasContent.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });
        }
    });
    // Gallery Modal Functionality
    const galleryModal = document.getElementById('gallery-modal');
    const modalSlides = document.querySelectorAll('.gallery-modal-slide');
    const currentSlideText = document.getElementById('current-slide');
    const totalSlidesText = document.getElementById('total-slides');
    let currentModalSlide = 0;

    function openGalleryModal(index) {
        // Set the active slide
        showModalSlide(index);

        // Show the modal
        galleryModal.classList.add('active');

        // Prevent body scroll
        document.body.style.overflow = 'hidden';

        // Update counter
        totalSlidesText.textContent = modalSlides.length;
    }

    function closeGalleryModal() {
        // Hide the modal
        galleryModal.classList.remove('active');

        // Enable body scroll
        document.body.style.overflow = '';
    }

    function showModalSlide(index) {
        // If index is out of bounds, loop around
        if (index >= modalSlides.length) {
            index = 0;
        }
        if (index < 0) {
            index = modalSlides.length - 1;
        }

        // Hide all slides
        modalSlides.forEach(slide => {
            slide.classList.remove('active');
        });

        // Show the selected slide
        modalSlides[index].classList.add('active');

        // Update current slide index
        currentModalSlide = index;

        // Update counter
        currentSlideText.textContent = currentModalSlide + 1;
    }

    function changeModalSlide(direction) {
        showModalSlide(currentModalSlide + direction);
    }

    // Close modal when clicking on the background
    galleryModal.addEventListener('click', function(e) {
        if (e.target === galleryModal) {
            closeGalleryModal();
        }
    });

    // Close modal on escape key press
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && galleryModal.classList.contains('active')) {
            closeGalleryModal();
        } else if (e.key === 'ArrowLeft' && galleryModal.classList.contains('active')) {
            changeModalSlide(-1);
        } else if (e.key === 'ArrowRight' && galleryModal.classList.contains('active')) {
            changeModalSlide(1);
        }
    });

    // See all features button
    const seeAllFeaturesBtn = document.getElementById("see-all-features");
    if (seeAllFeaturesBtn) {
        seeAllFeaturesBtn.addEventListener('click', function() {
            // Functionality for showing all features
            alert("All 17 features would be displayed in a modal");
        });
    }

    // Show More Reviews functionality
    const showMoreReviewsBtn = document.getElementById("show-more-reviews");
    if (showMoreReviewsBtn) {
        showMoreReviewsBtn.addEventListener("click", function() {
            // This would typically load more reviews from an API or show hidden reviews
            alert("More reviews would be loaded here");

            // Example to change the button text after clicking
            this.innerHTML = 'SHOW LESS <i class="fas fa-chevron-up"></i>';
        });
    }

    // Favorite button functionality
    const favoriteBtn = document.querySelector(".favorite-btn");
    if (favoriteBtn) {
        favoriteBtn.addEventListener("click", function() {
            const icon = this.querySelector('i');
            if (icon.classList.contains('far')) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                icon.style.color = '#ff5a5f';
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                icon.style.color = '';
            }
        });
    }

    // Add to favorites button in booking section
    const addFavoriteBtn = document.querySelector(".add-favorite-btn");
    if (addFavoriteBtn) {
        addFavoriteBtn.addEventListener("click", function() {
            const icon = this.querySelector('i');
            if (icon.classList.contains('far')) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                icon.style.color = '#ff5a5f';
                this.innerHTML = '<i class="fas fa-heart"></i> Added to favorites';
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                icon.style.color = '';
                this.innerHTML = '<i class="far fa-heart"></i> Add to favorites';
            }
        });
    }

    // Similar cars navigation
    const similarCarSlider = document.querySelector('.similar-cars-slider');
    const similarCarItems = document.querySelectorAll('.similar-car-item');
    const prevBtn = document.querySelector('.similar-car-prev');
    const nextBtn = document.querySelector('.similar-car-next');

    let scrollAmount = 0;
    const itemWidth = similarCarItems[0]?.offsetWidth + 20; // width + gap

    if (prevBtn && nextBtn) {
        prevBtn.addEventListener('click', function() {
            similarCarSlider.scrollBy({
                left: -itemWidth,
                behavior: 'smooth'
            });
        });

        nextBtn.addEventListener('click', function() {
            similarCarSlider.scrollBy({
                left: itemWidth,
                behavior: 'smooth'
            });
        });
    }

    // View photos button functionality
    const viewPhotosBtn = document.querySelector(".view-photos-btn");
    if (viewPhotosBtn) {
        viewPhotosBtn.addEventListener("click", function(e) {
            e.stopPropagation(); // Prevent triggering the parent's click event
            openGalleryModal(0);
        });
    }

    // Continue button functionality
    const continueBtn = document.querySelector(".continue-btn");
    if (continueBtn) {
        continueBtn.addEventListener("click", function(e) {
            e.preventDefault();
            alert("Booking process would continue to the next step");
        });
    }

    // Initialize on load
    window.addEventListener("load", function() {
        // Set initial slide
        showMainSlide(0);
    });
</script>
<script>
    function openFeatureModal() {
        const modal = document.getElementById('see-all-features-modal');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeFeatureModal() {
        const modal = document.getElementById('see-all-features-modal');
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
</script>


@stop