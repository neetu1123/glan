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
        /* Main styles aligned with Ocean View Oahu theme */
        .lead {
            color: var(--text-dark);
            margin-top: 1rem;
            font-size: 1.2rem;
            font-family: var(--body-font);
        }
        
        .content-wrapper {
            display: flex;
        }
        
        .section-b-space {
            padding: 4rem 0;
            margin-top: 2rem;
        }
        
        @media (max-width: 768px) {
            .hero-section {
                height: 400px;
            }
            
            .display-4 {
                font-size: 2.5rem;
            }
            
            .lead {
                font-size: 1rem;
                padding: 0 15px;
            }
        }
        
        .text-center {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 2rem;
        }
        
        .blog_theme {
            background-color: var(--white);
            color: var(--text-dark);
        }
        
        .blog-wrapper p {
            color: var(--text-dark) !important;
            font-family: var(--body-font);
        }
        
        .heading {
            color: var(--warm-red);
            font-family: var(--heading-font);
        }
        
        .margin_atr {
            margin-top: 80px;
        }
        
        @media (min-width: 992px) {
            .margin_atr {
                margin-top: 100px;
            }
            
            .img-hover-zoom img {
                height: 500px !important;
            }
            
            .img-hover-zoom {
                height: 500px;
            }
        }
        
        .fs-50 {
            font-size: 30px;
            text-decoration: underline;
        }
        
        .fs-20 {
            font-size: 20px;
            text-decoration: none;
        }
        
        .img-hover-zoom img {
            height: 350px;
        }
        
        .navbar-light .navbar-nav .nav-link {
            color: var(--deep-blue);
        }
</style>
<!--<section class="hero-section">-->
<!--        <div class="container hero-content">-->
<!--            <div class="display-4 fw-bold">The Latest News and Blog</div>-->
<!--            <p class="lead content-wrapper text-center">-->
<!--                Your Ultimate Inlet Beach Escape — Thoughtfully Curated for Relaxation, <br/> Comfort, and Unforgettable Moments by the Sea-->


<!--            </p>-->
<!--        </div>-->
<!--    </section>-->
<section class="blog-wrapper section-b-space blog_theme section">
    <div class="container max-width-1200">
        <h2 class="section-title">Latest Blog Posts</h2>
        <p class="section-subtitle">Explore our latest articles and updates about Ocean View Oahu</p>
        
        <div class="row row-cols-1 row-cols-md-2 g-4">
            
            @forelse($blogs as $b)
            <div class="col">
                <article class="h-100 overflow-hidden blog-article card shadow-sm">
                    @php $date=$b->publish_date; if($date){}else{$date=$b->created_at;} @endphp
                    @if($b->featureImage)
                    <div class="position-relative img-hover-zoom" >
                        <img src="{{ asset($b->featureImage) }}" alt="{{ $b->title }}" 
                             class="card-img-top blog-img" style="object-fit: cover; ">
                    </div>
                    @endif
                    <div class="py-4 px-4 blog_theme">
                        <h6 class="blog-feat mb-3">
                            <span class="blog-date"><i class="far fa-calendar-alt heading"></i>&nbsp; {{date('d-F-Y',strtotime($date))}}</span>
                            @php $category=App\Models\Blogs\BlogCategory::where("id",$b->blog_category_id)->first(); @endphp
                            @if($category)
                            <span class="blog-date ms-3"><i class="fas fa-list heading"></i>&nbsp;<a href="{{ url('blogs/category/'.$category->seo_url) }}/" class="text-decoration-none text-deep-blue">{{$category->title}}</a></span>
                            @endif
                        </h6>
                        
                        <h2 class="card-title h4 fw-bold mb-3">
                            <a href="{{ url('blog/'.$b->seo_url) }}/" class="heading text-decoration-none hover-title">{{ Str::limit($b->title, 40) }}</a>
                        </h2>
                        
                        <p class="card-text mb-4">{{ Str::limit($b->shortDescription, 100)}}</p>
                        
                        <a href="{{ url('blog/'.$b->seo_url) }}/" class="text-link d-inline-flex align-items-center text-decoration-none fw-semibold">
                            <span class="text-uppercase position-relative">READ MORE</span>
                            <i class="fas fa-chevron-right ms-2 transition-icon"></i>
                        </a>
                    </div>
                </article>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-danger">No any Blogs Found.</div>
            </div>
            @endforelse
        </div>
        <div class="row mt-4">
            <div class="col-12 d-flex justify-content-center">
                {{$blogs->links() }}
            </div>
        </div>
        
        <!-- Wave divider from theme -->
        <div class="wave-divider mt-5"></div>
    </div>
</section>
{!! $data->seo_section !!}
@stop
@section("css")
@parent
<link rel="stylesheet" href="{{ asset('front')}}/css/blog.css" />
<link rel="stylesheet" href="{{ asset('front')}}/css/blog-responsive.css" />
<style>
    /* Blog styling aligned with Ocean View Oahu theme */
    .blog-article {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background-color: var(--white);
    }
    
    .blog-article:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }
    
    .blog-img {
        transition: transform 0.5s ease;
    }
    
    .blog-img:hover {
        transform: scale(1.1);
    }
    
    .img-hover-zoom {
        height: 350px;
        overflow: hidden;
    }
    
    .hover-title:hover {
        color: var(--medium-blue) !important;
    }
    
    .text-link .text-uppercase::after {
        content: '';
        display: block;
        width: 0;
        height: 2px;
        background-color: var(--warm-red);
        transition: width 0.3s ease;
    }
    
    .text-link:hover .text-uppercase::after {
        width: 100%;
    }
    
    .transition-icon {
        transition: transform 0.3s ease;
    }
    
    .text-link:hover .transition-icon {
        transform: translateX(5px);
    }
    
    .blog-date {
        color: var(--text-medium);
        font-size: 0.9rem;
    }
    
    .blog-feat i {
        color: var(--warm-red);
    }
    
    /* Button styling from theme */
    .pagination .page-item .page-link {
        color: var(--deep-blue);
        border-color: var(--light-blue);
        font-family: var(--body-font);
    }
    
    .pagination .page-item.active .page-link {
        background-color: var(--deep-blue);
        border-color: var(--deep-blue);
        color: var(--white);
    }
    
    .pagination .page-item .page-link:hover {
        background-color: var(--light-blue);
        color: var(--white);
    }
    
    /* Alert styling */
    .alert-danger {
        background-color: rgba(229, 57, 53, 0.1);
        border-color: var(--warm-red);
        color: var(--warm-red);
    }
</style>
@stop 
@section("js")
@parent
<script src="{{ asset('front')}}/js/blog.js" ></script>
<script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.js"></script>
<script src="https://unpkg.com/imagesloaded@4/imagesloaded.pkgd.js"></script>
<script>
    // Initialize Masonry grid for blog layout
    document.addEventListener('DOMContentLoaded', function() {
        // init Masonry
        var $grid = $('.grid').masonry({
            itemSelector: '.grid-item',
            percentPosition: true,
            columnWidth: '.grid-sizer'
        });
        
        // layout Masonry after each image loads
        $grid.imagesLoaded().progress(function() {
            $grid.masonry();
        });
        
        // Add smooth animations for blog cards
        const blogCards = document.querySelectorAll('.blog-article');
        blogCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
                this.style.boxShadow = '0 10px 20px rgba(0, 0, 0, 0.15)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = '0 3px 10px rgba(0, 0, 0, 0.1)';
            });
        });
    });
</script>
@stop