@extends("front.layouts.master")
@section("title",$data->meta_title)
@section("keywords",$data->meta_keywords)
@section("description",$data->meta_description)
@section("logo",$data->image)
@section("header-section")
{!! $data->header_section !!}
@stop
@section("footer-section")
{!! $data->footer_section !!}
@stop
@section("container")
@php
$name=$data->name;
$bannerImage=asset('front/images/breadcrumb.webp');
if($data->bannerImage){
$bannerImage=asset($data->bannerImage);
}
@endphp
@include("front.layouts.banner")

<style>
    .about-hero {
      background: url("{{ asset('Side-view-aerial-look-at-dock-scaled.jpg') }}");
    }
</style>
   <!-- About Hero Section -->
    <section class="about-hero">
      <div class="container">
        <h1>{{ $name }}</h1>
      </div>
    </section>

    <!-- Breadcrumb Section -->
    <div class="container mt-4 mb-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="{{ url('/') }}" class="text-link">Home</a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">{{ $name }}</li>
        </ol>
      </nav>
    </div>
    
    
      <!-- About Section -->
    <section class="about-section">
      <div class="container">
        <div class="about-us-container">
          <div class="about-us-image">
            <img
              src="{{ asset('front/images/Main-Page-1st-Image-scaled.jpg') }}"
              alt="{{ $data->title }}"
              class="img-fluid"
            />
          </div>
          <div class="about-us-content">
            <h2>{{ $data->title }}</h2>
            <p>
             {!! $data->mediumDescription !!}
            </p>

            <div class="contact-info">
              <div class="contact-item">
                <div class="contact-icon">
                  <i class="fas fa-phone"></i>
                </div>
                <div class="contact-details">
                  <h3>Phone:</h3>
                  <p>{{ $data->phone ?? '+1 (941) 444-9349' }}</p>
                </div>
              </div>
              <div class="contact-item">
                <div class="contact-icon">
                  <i class="fas fa-envelope"></i>
                </div>
                <div class="contact-details">
                  <h3>Email:</h3>
                  <p>{{ $data->email ?? 'hello@citrusandserena.com' }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

@stop
@section("css")
@parent
<link rel="stylesheet" href="{{ asset('front')}}/css/about.css" />
<link rel="stylesheet" href="{{ asset('front')}}/css/about-responsive.css" />
<link rel="stylesheet" href="{{ asset('front')}}/css/theme.css" />
<link rel="stylesheet" href="{{ asset('front')}}/css/about-styles.css" />
@stop 
@section("js")
@parent
<script src="{{ asset('front')}}/js/about.js" ></script>
@stop