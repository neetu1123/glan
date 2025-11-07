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
<!-- start banner sec -->
@include("front.layouts.banner")
<!-- start about section -->

<section class="faq py-16 faq_theme" style="padding: 10px 0px">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <!-- Header Section with updated styling -->
                <div class="text-center mb-5 mt-5">
                    <p class="text-uppercase fw-semibold small mb-2 text-center">FAQS</p>
                    <h1 class="display-5 textColor fw-bold mb-4 text">Have questions?</h1>
                    <p class="mx-auto mb-5  fs-16" style="max-width: 700px;">
                      Have questions? You’re not alone! We’ve gathered the most commonly asked questions to help you feel fully prepared for your stay. If you need anything else, we’re just a message away — reach out anytime at   <a href="tel:50766091724" class="fw-semibold" style="color: var(--warm-red);">
  50766091724
</a> or <a href="mailto:Info@casapacificopanama.com" class="fw-semibold" style="color: var(--warm-red);">
                       Info@casapacificopanama.com
                           </a>, and we’ll be happy to help before or during your visit.
                    </p>
                </div>
                
                <!-- FAQ Accordion -->
                <div class="accordion faq_card mx-auto" id="faqAccordion">
                    @php $i=1; @endphp
                    @foreach(App\Models\Faq::orderBy("id","desc")->get() as $c)
                    <div class="card border-0 mb-3 shadow-sm">
                        <div class="card-header border p-0" id="heading{{$i}}">
                            <h2 class="mb-0">
                                <button class="btn btn-link btn-block text-start d-flex justify-content-between align-items-center p-3 w-100 text-decoration-none" 
                                    type="button" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#collapse{{$i}}" 
                                    aria-expanded="@if($i==1)true@else false @endif" 
                                    aria-controls="collapse{{$i}}">
                                    <span class="d-flex align-items-center fw-bold fs-20">
                                        <i class="bi bi-star text-primary me-2"></i>
                                        {{$c->question}}
                                    </span>
                                    <i class="bi @if($i==1)bi-dash @else bi-plus @endif collapse-icon"></i>
                                </button>
                            </h2>
                        </div>
                        <div id="collapse{{$i}}" class="collapse @if($i==1)show @endif" aria-labelledby="heading{{$i}}" data-bs-parent="#faqAccordion">
                            <div class="card-body p-3 text-secondary">
                            <span class="fs-16">{!! $c->answer !!}   </span>
                            </div>
                        </div>
                    </div>
                    @php $i++; @endphp
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@stop
@section("css")
@parent
<link rel="stylesheet" href="{{ asset('front')}}/css/faq.css" />
<link rel="stylesheet" href="{{ asset('front')}}/css/faq-responsive.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
.fs-20{
    font-size: 20px !important;
}
.fs-16, .fs-16 p{
    font-size: 16px !important;
}
.textColor {
    color: var(--sunset-gold);
}
.faq_theme {
    background-color: var(--white) !important;
    color: var(--text-dark) !important;
}

    /* Updated FAQ styles to match the design */
    .faq .card-header {
        border-radius: 0;
    }
    .faq .btn-link {
        color: var(--medium-blue);
        text-align: left;
        background-color: var(--white);
    }
    .faq .btn-link:hover, .faq .btn-link:focus {
        text-decoration: none;
        box-shadow: none;
        background-color: var(--sunset-gold);
        color: var(--text-dark);
    }
    .faq .text-primary {
        text-decoration: underline;
        color: var(--medium-blue) !important;
    }
    .faq .collapse-icon {
        transition: transform 0.3s;
    }
    .faq .btn-link[aria-expanded="true"] .bi-plus {
        transform: rotate(45deg);
    }
    .faq .card {
        border-radius: 0.25rem;
        border: 1px solid var(--medium-blue);
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        transition: all 0.3s ease;
        background-color: var(--white);
    }
    .faq .card:hover {
        box-shadow: 0 0.25rem 0.5rem rgba(25, 118, 210, 0.2);
    }
    .faq .card-header {
        background-color: var(--white);
        border: 1px solid var(--medium-blue);
    }
    .faq .card-body {
        background-color: var(--white);
    }
    /*.faq h1.display-5 {*/
    /*    font-family: serif;*/
    /*    color: #4eade4;*/
    /*}*/
    .faq .fw-semibold.text-primary {
        color: var(--medium-blue) !important;
    }
    .text-gold {
        color: var(--sunset-gold);
    }
    .border-gold {
        border-color: var(--medium-blue);
    }
    /* Add responsive spacing */
    @media (max-width: 767px) {
        .faq h1.display-5 {
            font-size: 1.75rem;
        }
    }
    .faq_card {
        width: 100%;
    }
    @media (min-width: 1018px) {
        .faq_card {
             width: 75%;
        }
    }
</style>
@stop 
@section("js")
@parent
<script src="{{ asset('front')}}/js/faq.js" ></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get all accordion buttons
        const accordionButtons = document.querySelectorAll('.accordion .btn-link');
        
        // Add click event listeners to each button
        accordionButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Toggle plus/minus icon
                const icon = this.querySelector('.collapse-icon');
                if (this.getAttribute('aria-expanded') === 'true') {
                    icon.classList.remove('bi-plus');
                    icon.classList.add('bi-dash');
                } else {
                    icon.classList.remove('bi-dash');
                    icon.classList.add('bi-plus');
                }
                
                // Add animation class to cards
                const card = this.closest('.card');
                card.classList.add('shadow-sm');
                setTimeout(() => {
                    card.classList.remove('shadow-sm');
                }, 300);
            });
        });
        
        // Initialize the first item if it's expanded
        const firstButton = document.querySelector('.accordion .btn-link[aria-expanded="true"]');
        if (firstButton) {
            const icon = firstButton.querySelector('.collapse-icon');
            icon.classList.remove('bi-plus');
            icon.classList.add('bi-dash');
        }
    });
</script>
@stop
