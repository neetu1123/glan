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
        $bannerImage=asset('front/images/internal-banner.webp');
        if($data->bannerImage){
            $bannerImage=asset($data->bannerImage);
        }
    @endphp
	<!-- start banner sec -->
<style>
     .navbar-light .navbar-nav .nav-link {
    color: var(--deep-blue);
}
</style>
  @php
  $list=App\Models\Attraction::where("category_id",$data->id)->orderBy("ordering","asc")->paginate(15);
  @endphp
 <section class="memory-section">
   <div class="container">
      @php $i=1; @endphp
      <div class="row">
      @foreach($list as $c)
   
         <div class="col-11">
            <div class="row rev">
               <div class="content">
                  <div class="memory-item">
                     <div class="memory-content">
                        <h2 style="text-decoration: none;"><a style="text-decoration: none;" @if($c->type=="internal") href="{{ url('attractions/detail/'.$c->seo_url) }}"  @else href="{{ $c->seo_url }}" target="_BLANK"    @endif>{{$c->name}}</a></h2>
                     @if($c->address) <p><i class="fa-solid fa-location-dot"></i> {{ $c->address ?? '' }}</p>@endif
                     @if($c->mobile)<p><i class="fa-solid fa-phone"></i> {{$c->mobile ?? '' }}</p>@endif
                     <div class="description-preview">
                         {!! \Illuminate\Support\Str::limit(strip_tags($c->description), 200) !!}
                     </div>
                     </div>
                     <div class="action-buttons">
                         <a href="#" class="read-more" onclick="showFullDescription(this); return false;">Read More</a>
                         <a @if($c->type=="internal") href="{{ url('attractions/detail/'.$c->seo_url) }}"  @else href="{{ $c->seo_url }}" target="_BLANK"    @endif class="main-btn" id="atr">View More</a>
                     </div>
                  </div>
                  <!--<div class="dot">-->
                  <!--   <img src="{{ asset('front') }}/images/dot-shape.png" alt="{{$c->name}}">-->
                  <!--</div>-->
               </div>
               <div class="img">
                  <div class="memory-image">
                     <a @if($c->type=="internal") href="{{ url('attractions/detail/'.$c->seo_url) }}"  @else href="{{ $c->seo_url }}" target="_BLANK"   @endif>
                     <img src="{{asset($c->image)}}" alt="{{$c->name}}" class="img-fluid"></a>
                  </div>
               </div>
            </div>
         </div>
     
      @php $i++; @endphp
      @endforeach
      </div>

      <div class="row align-items-center">
         {{ $list->links()}}
      </div>
   </div>
</section>
{!! $data->seo_section !!}
@stop
@section("css")
@parent
<link rel="stylesheet" href="{{ asset('front')}}/css/attraction.css" />
<link rel="stylesheet" href="{{ asset('front')}}/css/attraction-responsive.css" />
<style>
    .memory-content h2 a {
        text-decoration: none;
        color: inherit;
    }
    .description-preview {
        margin-bottom: 15px;
    }
    .action-buttons {
        display: flex;
        gap: 15px;
        align-items: center;
    }
    .read-more {
        color: #007bff;
        text-decoration: none;
        cursor: pointer;
    }
    .read-more:hover {
        text-decoration: underline;
    }
    .description-full {
        display: none;
    }
</style>
@stop 
@section("js")
@parent
<script src="{{ asset('front')}}/js/attraction.js" ></script>
<script>
function showFullDescription(element) {
    const contentDiv = element.closest('.memory-item').querySelector('.description-preview');
    const fullContent = {!! json_encode($c->description) !!};
    
    if (element.innerText === 'Read More') {
        contentDiv.innerHTML = fullContent;
        element.innerText = 'Read Less';
    } else {
        contentDiv.innerHTML = fullContent.substring(0, 200) + '...';
        element.innerText = 'Read More';
    }
}
</script>
@stop