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
@php $payment_currency=ModelHelper::getDataFromSetting('payment_currency');@endphp
@section('container')
    @php
        $name = $data->name;
        $bannerImage = asset('front/images/breadcrumb.webp');
        if ($data->bannerImage) {
            $bannerImage = asset($data->bannerImage);
        }
        $curr = $setting_data['payment_currency'];
    @endphp
    <!-- start banner sec -->
    @include('front.layouts.banner')
     <style>
       .navbar-light .navbar-nav .nav-link {
    color: var(--deep-blue);
}
.property-tab {
    padding: 120px 0px 0px ;
}
.form-control:disabled, .form-control[readonly] {
    background-color: #fff;
    opacity: 1;
}
.gst {
    border: none;
    background: transparent;
    padding-left: 0;
    width: 100%;
}
.search-icon .iconify {
    font-size: 20px;
    color: #666;
}
.search-divider {
    width: 1px;
    background-color: #e5e5e5;
    margin: 0 15px;
}
.search-button {
    background: var(--primary-color);
    color: #fff;
    border: none;
    padding: 12px 25px;
    border-radius: 5px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}
.search-button:hover {
    background: var(--secondary-color);
    transform: translateY(-2px);
}
.search-button .iconify {
    font-size: 20px;
}
@media (max-width: 992px) {
    .search-container {
        flex-direction: column;
    }
    .search-group {
        width: 100%;
        margin-bottom: 15px;
    }
    .search-divider {
        display: none;
    }
}
  </style>
    <div class=" container booking-area search-bar" id="check">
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
                                        <button class="button1" type="button" onclick="functiondec('#adults-data','#show-target-data','#child-data')" value="Decrement Value">-</button>
                                        <div class="guest-input-container">
                                            <span class="search-icon">
                                                <span class="iconify" data-icon="mdi:bed-outline"></span>
                                            </span>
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
    <a href="#check" class="sticky main-btn book1 check">
        <span class="button-text">CHECK AVAILABILITY</span>
    </a>
    @php
        $currency = $setting_data['payment_currency'];
        $list = App\Models\Property::query();
        $total_sleep = 0;
        if (Request::get('Guests')) {
            if (Request::get('adults') != '') {
                if (is_int((int) Request::get('adults'))) {
                    $total_sleep += Request::get('adults');
                }
            }
            if (Request::get('child') != '') {
                if (is_int((int) Request::get('child'))) {
                    $total_sleep += Request::get('child');
                }
            }
        }
        if (Request::get('start_date')) {
            if (Request::get('end_date')) {
                $ids = Helper::getPropertyList(Request::get('start_date'), Request::get('end_date'));
                $list->whereNotIn('id', $ids);
            }
        }
        if (Request::get('location_id')) {
            $list->where('location_id', Request::get('location_id'));
        }
        if ($total_sleep > 0) {
            $list->where('sleeps', '>=', $total_sleep);
        }
       $propertyList = $list->where('status', 'true')->orderBy('ordering','desc')->get();
    @endphp
    <section class="property-tab">
        <div class="container">
            <div class="row">
                        <section class="home-list">
                            <div class="container">
                                <div class="row">
                                    @forelse ($propertyList as $c)
                                     <div class="col-4 col-md-4 col-sm-12">
                                        <div class="pro-img">
                                            <a href="{{ url($c->seo_url).'?'.http_build_query(request()->all()) }}">
                                                <img src="{{ asset($c->feature_image)}}" class="img-fluid" alt="{{$c->name}}">
                                            </a>
                                            @if($c->price)
                                                <h5><span>{{ $payment_currency }} {{$c->price}}</span> / Night</h5>
                                                <div class="view d-none">
                                                    <a href="{{ url($c->seo_url).'?'.http_build_query(request()->all()) }}"><i class="fa-solid fa-arrow-right"></i></a>
                                                </div>
                                            @endif
                                            <div class="featured"><span>{{$c->property_status }}</span></div>
                                        </div>
                                        <div class="pro-cont">
                                            <div class="rating">
                                                <span class="rating-count">
                                                    <i class="fa-solid fa-star checked"></i>
                                                    <i class="fa-solid fa-star checked"></i>
                                                    <i class="fa-solid fa-star checked"></i>
                                                    <i class="fa-solid fa-star checked"></i>
                                                    <i class="fa-solid fa-star checked"></i>
                                                </span>
                                            </div>
                                            <h3 class="title">
                                                <a href="{{ url($c->seo_url).'?'.http_build_query(request()->all()) }}">{{$c->name}}</a>
                                            </h3>
                                            @if($c->type == 'room')
                                            @php
                                                $prop = App\Models\Property::find($c->parent_id);
                                            @endphp
                                            @if ($prop)
                                                <span>(on {{$prop->name ?? $prop->heading}})</span>
                                            @endif
                                            @endif
                                            @if($c->address)
                                                <p class="adr d-none"><i class="fa-solid fa-location-dot"></i>{{$c->address}}</p>
                                            @endif
                                            <div class="amn">
                                                <ul class="first">
                                                    @if ($c->type == 'property')
                                                        @if(count(Helper::getFloorOFProeprty($c->id))>0)<li><i class="fas fa-hotel"></i> <span> {{ count(Helper::getFloorOFProeprty($c->id)) }} Floors</span> </li>@endif
                                                    @elseif ($c->type == 'floor')
                                                        @if(count(Helper::getRoomsOfFloor($c->id))>0)<li> <i class="fas fa-person-booth"></i> <span> {{ count(Helper::getRoomsOfFloor($c->id)) }} Rooms</span> </li>@endif
                                                    @else
                                                        @if($c->sleeps)<li><i class="fa-solid fa-user-group"></i> <span> {{$c->sleeps}} Guests</span> </li>@endif
                                                        @if($c->bedroom)<li><i class="fa-solid fa-bed"></i> <span> {{$c->bedroom}} Bedrooms</span> </li>@endif
                                                        @if($c->bathroom)<li><i class="fa-solid fa-shower"></i> <span> {{$c->bedroom}} Baths</span> </li>@endif
                                                        <li class="d-none"><i class="fa-solid fa-paw"></i> <span>Pets Friendly</span> </li>
                                                    @endif
                                                </ul>
                                                <ul class="last">
                                                    <a href="{{ url($c->seo_url) }}">View More <i class="fa-solid fa-arrow-right"></i></a>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    @empty
                                       <p class="text-center">Sorry, no property is available for your selected date.</p>
                                    @endforelse
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </section>

@stop
@section('css')

    <link rel="stylesheet" href="{{ asset('front') }}/css/property-list.css" />
    <link rel="stylesheet" href="{{ asset('front') }}/css/property-list-responsive.css" />
    <link rel="stylesheet" type="text/css" href="{{ asset('datepicker') }}/dist/css/hotel-datepicker.css" />
    <link rel="stylesheet" href="{{ asset('front') }}/css/datepicker.css" />
@stop
@section('js')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('front') }}/js/properties-list.js"></script>
    <script>
        var val = 0;

        function functiondec($getter_setter, $show, $cal) {
            val = parseInt($($getter_setter).val());
            if (val > 0) {
                val = val - 1;
            }
            $($getter_setter).val(val);
            //console.log(val);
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
            //console.log(val)
            val = (val * 1) + 1;
            //  console.log(val)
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

