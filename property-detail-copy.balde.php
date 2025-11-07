@extends("front.layouts.master")
@section("title",$data->meta_title)
@section("keywords",$data->meta_keywords)
@section("description",$data->meta_description)
@section("header-section")
{!! $data->header_section !!}
@stop
@section("footer-section")
{!! $data->footer_section !!}
@stop


@section("container")
   @php
    $adults=1;
    if(Request::get('adults')){
      $adults=Request::get('adults');
    }
  @endphp
@php
 $currency=$setting_data['payment_currency'];
   $name=$data->name;
   $bannerImage=asset('front/images/internal-banner.webp');;
   if($data->banner_image){
      $bannerImage=asset($data->banner_image);
   }
@endphp
<style>
      .navbar-light .navbar-nav .nav-link {
    color: var(--deep-blue);
}
.property-detail {
    padding-top: 120px;
}
</style>
    <section class="page-title" style="background-image: url({{$bannerImage}});">
        <div class="auto-container">
            <h1 data-aos="zoom-in" data-aos-duration="1500" class="aos-init aos-animate">{{$name}}</h1>
            <div class="checklist">
                <p>
                    <a href="{{url('/')}}" class="text"><span>Home</span></a>
                    <a class="g-transparent-a">{{$name}}</a>
                </p>
            </div>
        </div>
    </section>
<a href="#book" class="sticky main-btn book1 book-now"><span class="button-text">BOOK NOW</span></a>
<section class="property-detail">
        <div class="container">
            <div class="upper-area">
                <h3>{{$data->name}}</h3>
                <div class="adr-area">
                    @if($data->address)
                      <h6><i class="fa-solid fa-location-dot"></i> {{$data->address}}</h6>
                    @endif
                    <div class="share-area">
                        <button class="main-btn share"><i class="fa-regular fa-share-from-square"></i> Share</button>
                        <div class="icon-area">
                            <a  onclick="window.open(this.href, 'pop-up', 'left=20,top=20,width=500,height=500,toolbar=1,resizable=0'); return false;" href="https://www.facebook.com/sharer/sharer.php?u={{ url($data->seo_url) }}" target="_BLANK"><i class="fab fa-facebook-f"></i></a>
                            <a  onclick="window.open(this.href, 'pop-up', 'left=20,top=20,width=500,height=500,toolbar=1,resizable=0'); return false;" href="https://twitter.com/share?text={{ $data->title }}&amp;url={{ url($data->seo_url) }}" target="_BLANK"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"/></svg></a>
                            <a  onclick="window.open(this.href, 'pop-up', 'left=20,top=20,width=500,height=500,toolbar=1,resizable=0'); return false;" href="https://www.linkedin.com/shareArticle?mini=true&amp;url={{ url($data->seo_url) }}"><i class="fa-brands fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
                <div class="row gallery">
                    <div class="col-6 left">

                        <a href="{{ asset($data->feature_image) }}" data-fancybox="gallery"><img src="{{ asset($data->feature_image) }}" class="img-fluid" alt=""></a>

                    </div>

                    <div class="col-6 right" >
                        <div class="row">
                            @php  $i=1; @endphp
                            @foreach(App\Models\PropertyGallery::where("property_id",$data->id)->orderBy("sorting","asc")->limit(4)->skip(0)->get() as $c)
                                <div class="col-6">
                                <a href="{{asset($c->image)}}" data-fancybox="gallery">
                                   <img src="{{asset($c->image)}}" class="img-fluid"  alt="{{$c->caption}}"  title="{{$c->caption}}">
                                   @if($i==4)
                                    <button type="button" class="main-btn">Show All</button>
                                   @endif
                               </a>
                               </div>
                               @php $i++; @endphp
                            @endforeach
                         </div>
                    </div>
                    <div class="hidden-gallery">
                        @foreach(App\Models\PropertyGallery::where("property_id",$data->id)->orderBy("sorting","asc")->limit(300)->skip(4)->get() as $c)
                        <div class="img-active">
                            <a href="{{asset($c->image)}}" data-fancybox="gallery">
                               <img src="{{asset($c->image)}}" class="img-fluid"  alt="{{$c->caption}}"  title="{{$c->caption}}">
                           </a>
                        </div>
                        @endforeach

                    </div>
                </div>
            </div>
            <div class="row bottom">
                <div class="col-8">
                    <div class="row hosted">
                        <div class="col-12">
                            <h4>{{$data->name}}</h4>
                            <div class="ammenity-home">
                                 @if($data->bedroom)
                                    <span><i class="fa-solid fa-bed"></i> {{$data->beds}} Beds</span>
                             @endif
                             @if($data->bathroom)
                                    <span><i class="fa-solid fa-bath"></i> {{$data->bathroom}} Baths</span>
                             @endif
                             @if($data->sleeps)
                                    <span><i class="fa fa-users"></i> {{$data->sleeps}} Guests</span>
                             @endif
                            </div>
                        </div>
                    </div>
                  <hr>
                  <div class="overview">
                        <h4>Overview</h4>
                        <div class="overcontent">
                           <div>{!! $data->long_description !!} </div>
                        </div>
                        <a class="more" id="more">Show More <svg viewBox="0 0 18 18" role="presentation" aria-hidden="true" focusable="false" style="height: 12px; width: 12px; display: block; "><path d="m4.29 1.71a1 1 0 1 1 1.42-1.41l8 8a1 1 0 0 1 0 1.41l-8 8a1 1 0 1 1 -1.42-1.41l7.29-7.29z" fill-rule="evenodd"></path></svg></a>
                        <a class="less" id="less">Show Less <svg viewBox="0 0 18 18" role="presentation" aria-hidden="true" focusable="false" style="height: 12px; width: 12px; display: block; "><path d="m4.29 1.71a1 1 0 1 1 1.42-1.41l8 8a1 1 0 0 1 0 1.41l-8 8a1 1 0 1 1 -1.42-1.41l7.29-7.29z" fill-rule="evenodd"></path></svg></a>
                    </div>
                    <hr>

                        @if(App\Models\PropertyAmenityGroup::where("property_id",$data->id)->where("status","true")->orderBy("sorting","asc")->limit(8)->count()>0)
                        <div class="amenities">
                          <h4>Amenities</h4>
                          <ul class="amenities-detail">
                            @foreach(App\Models\PropertyAmenityGroup::where("property_id",$data->id)->where("status","true")->orderBy("sorting","asc")->limit(8)->get() as $c)
                                <li>{{ $c->name}}</li>
                            @endforeach
                        </ul>
                        <button class="main-btn amn-btn" data-bs-toggle="modal" data-bs-target="#amn">Show all amenities</button>
                        <div class="modal" id="amn">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <!-- Modal Header -->
                              <div class="modal-header">
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>

                              <!-- Modal body -->
                              <div class="modal-body">
                                <h4>What this place offers</h4>
                                <div class="amn-area">
                                    @foreach(App\Models\PropertyAmenityGroup::where(["property_id"=>$data->id,"status"=>"true"])->orderBy("sorting","asc")->get() as $c)
                                    <div class="single-amenity">
                                        <h5>{{$c->name}}</h5>
                                        <ul>
                                            @foreach(App\Models\PropertyAmenity::where(["property_amenity_id"=>$c->id,"status"=>"true"])->orderBy("sorting","asc")->get() as $c1)
                                                <li>{{ $c1->name}}<hr></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endforeach

                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        </div>
                        <hr>
                    @endif
                        @if($data->matterport_url)
                    <div class="overview">
                        <h4>Matterport</h4>
                        <div class="matterport">
                          <iframe src="{{$data->matterport_url}}" style="border:0px #ffffff none;" name="matterport" scrolling="no" frameborder="1" marginheight="0px" marginwidth="0px" height="400px" width="100%" allowfullscreen=""></iframe>
                        </div>
                    </div>
                      <hr>
                    @endif
                    <div class="availability">
                         <h4>Availability</h4>
                          <div class="container">
        <div class="card">
            <div class="card-body">
                {!! $data->calendar_widget_script !!}
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                if (typeof window.ownerrezWidget !== 'undefined') {
                    window.ownerrezWidget.init();
                }
            });
        </script>
    </div>
                    </div>
                     @if($data->virtual_tour)
                        {!! $data->virtual_tour !!}
                      @endif
                    </div>
                    <div class="col-lg-4 sidebar" id="book">

                        <div class='side-area'>
                            <div class="upper-area">
                            <div class="price" id="price-data-div">


                            </div>
                        </div>
                        <div class="error-box d-none" id="webdesignstr-error-show-parent">
                            <p id="webdesignstr-error-show-p"></p>
                        </div>
                        <div class="get-quote">
                        <div class="contact-box">
                                 <div class="container">
        <h1>Booking Widget</h1>

        <div class="card">
            <div class="card-body">
                {!! $data->booking_widget_script !!}
            </div>
        </div>
    </div>
                        </div>
                    </div>
                         </div>
                    </div>
            </div>
            <!--@if(App\Models\Testimonial::where("property_id",$data->id)->where("status","true")->orderBy("id","desc")->count()>0)-->
            <hr>
            <div class="reviews">
                <div class="reviews-head">
                <h4>Reviews</h4>
                <!--<p class="reviews-total">{{App\Models\Testimonial::where("property_id",$data->id)->where("status","true")->orderBy("id","desc")->count()}} <span>Reviews</span></p>-->

                </div>
                <!--<div class="row rev">-->
                <!--    @php //dd($data->host_away_id);@endphp-->
                <!--     @foreach(App\Models\Testimonial::where("property_id",$data->id)->where("status","true")->limit(4)->orderBy("id","desc")->get() as $c)-->
                <!--    <div class="col-lg-6 col-6">-->
                <!--        <div class="guest-profile">-->
                <!--            <div class="prof">-->
                <!--                <p>{{$c->name }}</p>-->
                <!--                <span>{{date('F Y',strtotime($c->stay_date))}}</span>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--        <div class="guest-content">-->
                <!--            <p>{{$c->message ?? '' }}</p>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--    @endforeach-->
                <!--</div>-->
                <!--        <button class="main-btn rvws" id="rvws" data-bs-toggle="modal" data-bs-target="#rvw">Show all reviews</button>-->
                <!--        <div class="modal" id="rvw">-->
                <!--          <div class="modal-dialog">-->
                <!--            <div class="modal-content">-->
                              <!-- Modal Header -->
                <!--              <div class="modal-header">-->
                <!--                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>-->
                <!--              </div>-->

                              <!-- Modal body -->
                <!--              <div class="modal-body">-->
                <!--                <h4>What people think about us</h4>-->
                <!--                <div class="rvw-area">-->
                <!--                  @foreach(App\Models\Testimonial::where("property_id",$data->id)->where("status","true")->orderBy("id","desc")->get() as $c)-->
                <!--        <div class="review-box">-->
                <!--        <div class="guest-profile">-->

                <!--            <div class="prof">-->
                <!--                  <p>{{$c->name }}</p>-->

                <!--                    <span>{{date('F Y',strtotime($c->stay_date))}}</span>-->

                <!--            </div>-->
                <!--        </div>-->
                <!--        <div class="guest-content">-->
                <!--        <p>{{$c->message ?? '' }}</p>-->
                <!--        </div>-->
                <!--        </div>-->
                <!--        <hr>-->
                <!--    @endforeach-->
                <!--                </div>-->
                <!--              </div>-->
                <!--            </div>-->
                <!--          </div>-->
                <!--        </div>-->

                <div class="row">

        <div class="card">
            <div class="card-body">
                {!! $data->reviews_widget_script !!}
            </div>
        </div>
    </div>
            </div>
            @endif
            <hr>
            @if($data->map)
            <div class="map">
                <h4>Where you'll be</h4>
                <iframe src="{!! $data->map !!}" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <hr>
            </div>
            @endif
            @if($data->booking_policy!="" || $data->short_description!="" || $data->cancellation_policy!="")
            <div class="policy">
                <h4>Things to know</h4>
                <div class="row">
                    @if($data->booking_policy)
                    <div class="col-lg-4 rule">
                        <div class="area">
                            <h3 class="main">House Rules</h3>
                        </div>
                        <div class="area">
                         {!! Str::words($data->booking_policy, ) !!}
                        </div>
                        <a class="rul rull" id="rul" data-bs-toggle="modal" data-bs-target="#house">
                        Show More
                        <svg viewBox="0 0 18 18" role="presentation" aria-hidden="true" focusable="false" style="height: 12px; width: 12px; display: block; ">
                        <path d="m4.29 1.71a1 1 0 1 1 1.42-1.41l8 8a1 1 0 0 1 0 1.41l-8 8a1 1 0 1 1 -1.42-1.41l7.29-7.29z" fill-rule="evenodd"></path>
                        </svg>
                        </a>
                        <div class="modal" id="house">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <!-- Modal Header -->
                              <div class="modal-header">
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>

                              <!-- Modal body -->
                              <div class="modal-body">
                                <h4>House Rules</h4>
                                <div class="house-area">
                                {!! $data->booking_policy !!}
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                    </div>
                    @endif
                    @if($data->short_description)
                    <div class="col-lg-4 safety">
                        <div class="area">
                            <p class="main">Safety & Property</p>
                            {!! $data->short_description !!}
                        </div>
                        <a class="rul safee" id="safe" data-bs-toggle="modal" data-bs-target="#safety">
                        Show More
                        <svg viewBox="0 0 18 18" role="presentation" aria-hidden="true" focusable="false" style="height: 12px; width: 12px; display: block; ">
                        <path d="m4.29 1.71a1 1 0 1 1 1.42-1.41l8 8a1 1 0 0 1 0 1.41l-8 8a1 1 0 1 1 -1.42-1.41l7.29-7.29z" fill-rule="evenodd"></path>
                        </svg>
                        </a>
                        <div class="modal" id="safety">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <!-- Modal Header -->
                              <div class="modal-header">
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>

                              <!-- Modal body -->
                              <div class="modal-body">
                                <h4>Safety & Property</h4>
                                <div class="house-area">
                                {!! $data->short_description !!}
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                    </div>
                    @endif
                    @if($data->cancellation_policy)
                    <div class="col-lg-4 cancel">
                        <div class="area">
                            <p class="main">Cancellation policy</p>
                            {!! $data->cancellation_policy !!}
                            </div>
                            <a class="rul cancl" id="canc" data-bs-toggle="modal" data-bs-target="#cancel">
                            Show More
                            <svg viewBox="0 0 18 18" role="presentation" aria-hidden="true" focusable="false" style="height: 12px; width: 12px; display: block; ">
                            <path d="m4.29 1.71a1 1 0 1 1 1.42-1.41l8 8a1 1 0 0 1 0 1.41l-8 8a1 1 0 1 1 -1.42-1.41l7.29-7.29z" fill-rule="evenodd"></path>
                            </svg>
                            </a>
                            <div class="modal" id="cancel">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <!-- Modal Header -->
                              <div class="modal-header">
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>

                              <!-- Modal body -->
                              <div class="modal-body">
                                <h4>Cancellation policy</h4>
                                <div class="house-area">
                                {!! $data->cancellation_policy !!}
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        </div>
                        @endif
                </div>
            </div>
            @endif
            <section>
              <div class="more-properties">
                     <h4>More properties from Virginia</h4>
                     <div class="row">
             	@php 	$list=App\Models\Property::where("id","!=",$data->id)->where("status","true")->orderBy("id","desc")->get(); 	@endphp
        			@foreach($list as $c)
                        <div class="col-lg-4 col-md-6 col-sm-12 prop-card aos-init aos-animate" data-aos="fade-up" data-aos-duration="1500">
                        	<div class="pro-img">
                        		@php  $i=1; @endphp
            					@if($c->feature_image)
            					    @php $image=$c->feature_image;@endphp

            					@endif
            					@if($image)
            					    <a href="{{ url($c->seo_url) }}" data-href="{{ url($c->seo_url) }}"><img src="{{ asset($image)}}" class="img-fluid" alt="{{$c->name}}"></a>
            					@endif
                        	</div>
                        	<div class="pro-cont">
                        		<h3 class="title"><a href="{{ url($c->seo_url) }}">{{$c->name}}</a></h3>

                        		<div class="amn">
                        			<ul class="first">
                    					@if($c->sleeps)
            							    <li><i class="fa-solid fa-user"></i>{{$c->sleeps}} Guests </li>
            							@endif
            							@if($c->bedroom)
            							    <li><i class="fa-solid fa-bed"></i>{{$c->bedroom}} Beds </li>
            							@endif
            							@if($c->bathroom)
            							    <li><i class="fa-solid fa-bath"></i>{{$c->bathroom}} Baths </li>
            							@endif
                        			</ul>
                        		</div>

                        	</div>
                        </div>
                      @endforeach
                    </div>

                </div>
</section>
            </div>
        </div>
</section>

@stop
@section("css")
    @parent
    <link rel="stylesheet" href="{{ asset('front')}}/assets/fancybox/jquery.fancybox.min.css" />
    <link rel="stylesheet" href="{{ asset('front')}}/css/property-detail.css" />
    <link rel="stylesheet" href="{{ asset('front')}}/css/property-detail-responsive.css" />
    <link rel="stylesheet" type="text/css" href="{{ asset('datepicker') }}/dist/css/hotel-datepicker.css"/>
    <link rel="stylesheet" href="{{ asset('front')}}/css/datepicker.css" />
     <style>


     </style>
@stop
@section("js")
    @parent
    <script src="{{ asset('front')}}/assets/fancybox/jquery.fancybox.min.js" ></script>
    <script src="{{ asset('front')}}/js/property-detail.js" ></script>

    <script>
    function functiondec($getter_setter,$show,$cal){
      $("#submit-button-webdesignstr-data").hide();
        val=parseInt($($getter_setter).val());
        if($getter_setter=="#adults-data"){
            if(val>1){
                val=val-1;
            }
        }else{
              if(val>0){
                val=val-1;
            }
        }
        $($getter_setter).val(val);
        person1=val;
        person2=parseInt($($cal).val());
        $show_data=person1+person2;
        $show_actual_data=$show_data+" Guests";
        if($getter_setter=="#adults-data"){
            $($getter_setter+'-show').html(val +" Adults");
            if(val<=1){
               $($getter_setter+'-show').html(val +" Adult");
            }
        }else{
             $($getter_setter+'-show').html(val +" Children");
            if(val<=1){
               $($getter_setter+'-show').html(val +" Child");
            }
        }
        $($show).val($show_actual_data);
        ajaxCallingData();
    }
    function functioninc($getter_setter,$show,$cal){
      $("#submit-button-webdesignstr-data").hide();
        val=parseInt($($getter_setter).val());

        person1=val;
        person2=parseInt($($cal).val());
        $show_data=person1+person2;

                val=val+1;


             person1=val;
        person2=parseInt($($cal).val());
        $show_data=person1+person2;


        $($getter_setter).val(val);
        $show_actual_data=$show_data+" Guests";
        $($show).val($show_actual_data);
        if($getter_setter=="#adults-data"){
            $($getter_setter+'-show').html(val +" Adults");
            if(val<=1){
               $($getter_setter+'-show').html(val +" Adult");
            }
        }else{
             $($getter_setter+'-show').html(val +" Children");
            if(val<=1){
               $($getter_setter+'-show').html(val +" Child");
            }
        }
        ajaxCallingData();
    }
</script>
<!-- The Modal -->
<!--<div class="modal" id="myModal">-->
<!--  <div class="modal-dialog">-->
<!--    <div class="modal-content">-->

      <!-- Modal Header -->
<!--      <div class="modal-header">-->
<!--        <h4 class="modal-title">Days</h4>-->
<!--        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>-->
<!--      </div>-->

      <!-- Modal body -->
<!--      <div class="modal-body" id="webdesignstr-new-modal-days-area">-->
<!--        Modal body..-->
<!--      </div>-->

<!--    </div>-->
<!--  </div>-->
<!--</div>-->



<!-- The Modal -->
<!--<div class="modal" id="myModal1">-->
<!--  <div class="modal-dialog">-->
<!--    <div class="modal-content">-->

      <!-- Modal Header -->
<!--      <div class="modal-header">-->
<!--        <h4 class="modal-title">Additional Fee</h4>-->
<!--        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>-->
<!--      </div>-->

      <!-- Modal body -->
<!--      <div class="modal-body" id="webdesignstr-new-modal-service-area">-->
<!--        Modal body..-->
<!--      </div>-->

      <!-- Modal footer -->
<!--      <div class="modal-footer">-->
<!--        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>-->
<!--      </div>-->

<!--    </div>-->
<!--  </div>-->
<!--</div>-->
<script>
  function clearDataForm(){
        $("#start_date").val('');
        $("#end_date").val('');

        $("#submit-button-webdesignstr-data").hide();
        $("#webdesignstr-new-modal-days-area").html('');
        $("#webdesignstr-new-modal-service-area").html('');
        $("#webdesignstr-new-data-area").html('');

  }





    $(document).on("change","#pet_fee_data_webdesignstr",function(){
        ajaxCallingData();
    });
    $(document).on("change","#heating_pool_fee_data_webdesignstr",function(){
        ajaxCallingData();
    });



    function ajaxCallingData(){
        $("#sygnius-loader").removeClass("d-none");
        pet_fee_data_webdesignstr=$("#pet_fee_data_webdesignstr").val();
        heating_pool_fee_data_webdesignstr=$("#heating_pool_fee_data_webdesignstr").val();
        adults=$("#adults-data").val();
        childs=$("#child-data").val();

        total_guests=parseInt(adults)+parseInt(childs);
        if(total_guests>0){
             if($("#start_date").val()!=""){
                 if($("#end_date").val()!=""){
                      $.post("{{route('checkajax-get-quote')}}",{start_date:$("#start_date").val(),end_date:$("#end_date").val(),heating_pool_fee_data_webdesignstr:heating_pool_fee_data_webdesignstr,pet_fee_data_webdesignstr:pet_fee_data_webdesignstr,adults:adults,childs:childs,book_sub:true,property_id:{{ $data->id }}},function(data){
                         if(data.status==400){

                             $("#webdesignstr-new-modal-days-area").html(null);
                             $("#webdesignstr-new-modal-service-area").html(null);
                             $("#webdesignstr-new-data-area").html(null);
                             $("#submit-button-webdesignstr-data").hide();
                             toastr.error(data.message);
                             $("#sygnius-loader").addClass("d-none");

                         }else{
                            $("#submit-button-webdesignstr-data").show();
                             $("#webdesignstr-new-modal-days-area").html(data.modal_day_view);
                             $("#webdesignstr-new-modal-service-area").html(data.modal_service_view);
                             $("#webdesignstr-new-data-area").html(data.data_view);
                             $("#sygnius-loader").addClass("d-none");
                             $("#price-data-div").html(data.price);
                         }
                     });
                 }
             }
        }else{
             $("#webdesignstr-new-modal-days-area").html(null);
             $("#sygnius-loader").addClass("d-none");
                            $("#webdesignstr-new-modal-service-area").html(null);
                            $("#webdesignstr-new-data-area").html(null);
                            $("#submit-button-webdesignstr-data").hide();

        }

    }
    </script>
            <script src="{{ asset('datepicker') }}/node_modules/fecha/dist/fecha.min.js"></script>
        <script src="{{ asset('datepicker') }}/dist/js/hotel-datepicker.js"></script>
    <script>

    @php
    $new_data_blocked=LiveCart::iCalDataCheckInCheckOutCheckinCheckout($data->id);
    $checkin=json_encode($new_data_blocked['checkin']);
    $checkout=json_encode($new_data_blocked['checkout']);
    $blocked=json_encode($new_data_blocked['blocked']);

@endphp

      var checkin = <?php echo $checkin;  ?>;
    var checkout = <?php echo ($checkout);  ?>;
    var blocked= <?php echo ($blocked);  ?>;
            (function () {


                // ------------------- DEMO 17 ------------------- //


                        @if(Request::get("start_date"))
                            @if(Request::get("end_date"))

                                        $("#demo17").val("{{ request()->start_date }} - {{ request()->end_date }}")


                            @endif
                        @endif

                abc=document.getElementById("demo17");

                var demo17 = new HotelDatepicker(
                    abc,
                    {


                         endDate: '{{ date('Y-m-d', strtotime('+33 months')) }}',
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
                                    ajaxCallingData();
                                }

                        },
                        clearButton:function(){

                            return true;
                        },





                    }
                );




                        @if(Request::get("start_date"))
                            @if(Request::get("end_date"))
                                setTimeout(function(){
                                        $("#demo17").val("{{ request()->start_date }} - {{ request()->end_date }}")
                                        document.getElementById("start_date").value ="{{ request()->start_date }}";
                                        document.getElementById("end_date").value ="{{ request()->end_date }}";
                                           ajaxCallingData();
                                    },1000);

                            @endif
                        @endif

                // abc.addEventListener(
                //     "afterClose",
                //     function () {
                //         console.log("hi")
                //     },
                //     false
                // );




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
@stop
