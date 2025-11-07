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
@php
$list=App\Models\AttractionCategory::orderBy("id","desc")->paginate(100);
@endphp
<style>
     .navbar-light .navbar-nav .nav-link {
    color: var(--deep-blue);
}
.how-we-value-wrapp {
    padding-top: 150px !important;
}
</style>
<section class="how-we-value-wrapp"s>
   <div class="container">
       <div class="text-center my-5">
           
        <h1>Amenities & Experiences</h1>
          <p class="text-center">HAND-PICKED SELECTION OF QUALITY PLACES</p>
       </div>
      <div class="row">
         
         @foreach($list as $c)
         <div class="col-3 col-md-6 col-sm-12 atrr">
            <a  href="{{ url('attractions/category/'.$c->seo_url) }}" >
               <div class="img-card">
                  @if($c->image)
            <a  href="{{ url('attractions/category/'.$c->seo_url) }}" ><img src="{{ asset($c->image)}}" class="img-fluid rounded-4" alt=""></a>
            @endif                  <div class="overlay"></div>
            </div>
            <div class="atr-cont">
            <a  href="{{ url('attractions/category/'.$c->seo_url) }}" style="text-decoration:none;"><h4>{{$c->name}}</h4></a>
            </div>
            </a>
         </div>
         @endforeach
      </div>
      {{ $list->links() }}
   </div>
</section>

{!! $data->seo_section !!}
@stop
@section("css")
@parent
<link rel="stylesheet" href="{{ asset('front')}}/css/attraction.css" />
<link rel="stylesheet" href="{{ asset('front')}}/css/attraction-responsive.css" />
@stop
@section("js")
@parent
<script src="{{ asset('front')}}/js/attraction.js" ></script>
@stop
