@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $meal->description_en }} {{ $meal->description_ar }}"/>
    <meta name="keywords" content="{{ $meal->title_en }} {{ $meal->title_ar }}">
    <meta property="og:url" content="{{ route('show_meal',$meal->id) }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}"/>
    <meta property="og:description" content="{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}"/>
    <meta property="og:image" content="{{ url('uploads/meals/source') }}/{{$meal->image}}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}">
    <meta name="twitter:description" content="{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}">
    <meta name="twitter:image" content="{{ url('uploads/meals/source') }}/{{$meal->image}}">
    <link rel="canonical" href="{{ route('show_meal',$meal->id) }}"/>
@endsection

@section('title')
    {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}
@endsection

@section('content')
    <!-- START Category -->
    <section id="product" class="inside-page">
        <div class="container">
            
            <div class="row mt-3">
                <div class="col-md-6 text-center">
                    <div id="carouselExampleIndicators" class="carousel slide">
                        
                        <div class="carousel-inner">
                            
                            <div class="carousel-item product-img active">
                                @if($meal->image)
                                    <img src="{{ url('uploads/meals/source') }}/{{$meal->image}}" class="d-block w-100" alt="...">
                                @else
                                    <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                                @endif 
                            </div>
                          
                        </div>
                        {{--
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                          <span class="visually-hidden">{{ __('home.previous') }}</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                          <span class="carousel-control-next-icon" aria-hidden="true"></span>
                          <span class="visually-hidden">{{ __('home.next') }}</span>
                        </button>
                        
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1">
                                <img src="{{ url('uploads/meals/source') }}/{{$meal->image}}" alt="...">
                            </button>
                        </div>
                        --}}
                    </div>
                </div>
                <div class="col-md-6">
                    <form action="{{ route('addToCart') }}" id="add_to_cart_from" method="POST">
                    @csrf
                    <input type="hidden" value="{{ $meal->id }}" name="meal_id" />
                    <input type="hidden" value="1" name="quantity" />
                    <input type="hidden" value="{{ (\Cookie::get('order_type') !== null)?\Cookie::get('order_type'):'delivery' }}" name="order_type" id="order_type"  />
                    <input type="hidden" value="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}" name="branch_id" /> 
            
                        <h5 class="mb-30">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</h5>
                        
                        <p>{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}</p>
                        
                        <div class="row mt-3">
                            <div class="col-4 mb-30 nopadding">
                                <p>{{ __('home.quantity') }}</p>
                            </div>
                            <div class="col-4 mb-30">
                                <div class="quantity">
                                    <button class="btn qty-minus" type="button">-</button>
                                    <input class="qty" style="max-width: 100px;" type="text" name="quantity" id="quantity" value="1">
                                    <button class="btn qty-plus" type="button">+</button>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            @if($meal->has_sizes == 1 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0)
                            <div class="col-md-12 section-title text-center">
                                <h5>{{ trans('home.choose_from_sizes') }}</h5>
                            </div>
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="row">
                                        @foreach($meal->getMealSizes as $key => $meal_size)
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                @php
                                                $meal_size_price = $meal->getMealSizePrice($meal_size->size_id);
                                                @endphp
                                                @if($meal_size_price['discount_price'] > 0)
                                                    <input class="form-check-input meal_size" data-sizeprice="{{ $meal_size_price['meal_size_discount_price'] }}" type="radio" id="meal_size_{{ $meal_size->id }}" {{ ($key == 0)?'checked':'' }} name="size_id" value="{{ $meal_size->id }}" >
                                                    <label class="form-check-label" for="meal_size_{{ $meal_size->id }}">
                                                        {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }} <br/>
                                                        (<span> {{ $meal_size_price['meal_size_discount_price'] }} <del>{{ $meal_size_price['meal_size_price'] }}</del> {{ trans('home.EGP') }} </span>)
                                                    </label>
                                                @else
                                                    <input class="form-check-input meal_size" data-sizeprice="{{ $meal_size_price['meal_size_price'] }}" type="radio" id="meal_size_{{ $meal_size->id }}" {{ ($key == 0)?'checked':'' }} name="size_id" value="{{ $meal_size->id }}" >
                                                    <label class="form-check-label" for="meal_size_{{ $meal_size->id }}">
                                                        {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }} <br/>
                                                        (<span> {{ $meal_size_price['meal_size_price'] }} {{ trans('home.EGP') }} </span>)
                                                    </label>
                                                @endif
                                                
                                            </div>                                  
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="section-title">
                                @if($meal->meal_price['discount_price'] > 0)
                                <h5>{{ __('home.price') }} : {{ $meal->meal_price['meal_discount_price'] }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</h5>
                                @else
                                <h5>{{ __('home.price') }} : {{ $meal->meal_price['meal_price'] }} {{ trans('home.EGP') }}</h5>
                                @endif
                            </div>
                            @endif
                        </div>
                        
                        @if($meal->getMealChoices != null && count($meal->getMealChoices) > 0)
                            @foreach($meal->getMealChoices as $key => $meal_choice)
                            <div class="row">
                                <div class="col-md-12 section-title text-center">
                                    <h5>
                                        {{ (App::getLocale() == 'en')?$meal_choice->title_en:$meal_choice->title_ar }}
                                        ( <span>
                                            @if($meal_choice->pivot->min >= 1)
                                            {{trans('home.maximum_select').' '.$meal_choice->pivot->max . ' '.trans('home.item')}}
                                            @else
                                            {{trans('home.optional')}}
                                            @endif
                                        </span> )
                                    </h5>
                                </div>
                                
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="row">
                                            @foreach($meal_choice->getMealSubChoices() as $meal_subChoice)
                                            
                                                @if($meal_choice->pivot->max == 1)
                                                <div class="col-md-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input meal_subchoice" data-choiceprice="{{ $meal_subChoice->price }}" type="radio" id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]" class="choices{{$meal_choice->id}}">
                                                        <label class="form-check-label" for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}">{{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}
                                                            @if($meal_subChoice->price > 0)
                                                            <br/>
                                                            <span>{{$meal_subChoice->price.' '.trans('home.EGP')}}</span>
                                                            @endif
                                                        </label>
                                                    </div>                                  
                                                </div>
                                                @else
                                                <div class="col-md-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input meal_subchoice" data-choiceprice="{{ $meal_subChoice->price }}" type="checkbox" id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]" class="choices{{$meal_choice->id}}">
                                                        <label class="form-check-label" for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}">
                                                            {{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}
                                                            @if($meal_subChoice->price > 0)
                                                            <br/>
                                                            <span>{{$meal_subChoice->price.' '.trans('home.EGP')}}</span>
                                                            @endif
                                                        </label>
                                                    </div>                                  
                                                </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @endif
                        
                        <div class="row">
                            <div class="col-6 mb-30 nopadding">
                                
                                
                                
                                @if(!empty(\Cookie::get('branch_id')) && $branch != null && $branch != ' ')
                                        <button class="btn total_price d-flex justify-content-center align-items-center" type="submit">
                                            <img src="{{ asset('Design1/images/icons/cart.png') }}" class="pr-2">
                                            @if($meal->meal_price['discount_price'] > 0)
                                                {{ __('home.price') }} : {{ $meal->meal_price['meal_discount_price']}} 
                                                            <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}
                                            @else
                                                {{ __('home.price') }} : {{ $meal->meal_price['meal_price'] }} {{trans('home.EGP') }}
                                            @endif
        
                                        </button>
                                @else
                                <a class="btn total_price d-flex justify-content-center align-items-center" href="#change_branch_form">
                                    {{ trans('home.select_branch') }}
                                    <img src="{{ asset('Design1/images/icons/cart.png') }}"  class="pr-2">
                                                    @if($meal->meal_price['discount_price'] > 0)
                                                    {{ __('home.price') }} : {{ $meal->meal_price['meal_discount_price']
                                                        }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}
                                                    @else
                                                    {{ __('home.price') }} : {{ $meal->meal_price['meal_price'] }} {{
                                                        trans('home.EGP') }}
                                                    @endif
        
                                </a>
                                @endif
                            </div>
                            {{--
                            <div class="col-4 mb-30">
                                <div class="wishlist-btn">
                                    <a><i class="fa-solid fa-heart fa-shake"></i></a>
                                </div>
                            </div>
                            --}}
                        </div>
                    </form>
                </div>
                
            </div>
        </div>
    </section>
    <!-- End Category -->
@if($package->cross_selling_status == 1)    
    @if($best_sales_meals != null && count($best_sales_meals) > 0)
    <section id="products">
        <div class="container">
            <div class="section-title">
                <h2>{{ trans('home.Best Seller') }}</h2>
            </div>
            
            <div class="tab-content" id="myTabContent">
                        @foreach($best_sales_meals as $meal)
                        <div class="item">
                            <a href="{{ route('show_meal',$meal->id) }}">
                                <div class="card product-card">
                                    <img class="product-icons" src="{{ asset('Design2/images/icons/malky.png') }}">
                                    <div class="card-img">
                                        @if($meal->image)
                                            <img src="{{ url('uploads/meals/source') }}/{{ (App::getLocale() == 'en')?$meal->best_sales_image_en:$meal->best_sales_image_ar }}" alt="">
                                        @else
                                            <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                                        @endif
                                    </div>
                                    <div class="card-body">
                                        <h5 class="product-name">
                                            {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}
                                        </h5>
                                        <p class="product-details">
                                            {{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}
                                        </p>
                                        <p class="product-price">
                                            @if($meal->has_sizes == 1 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0)
                                           <!--<h1 class="section_title text-center my-4">{{trans('home.Size :')}}</h1>-->
        
                                            <div class="row">
                                            
                        
                                                @foreach($meal->getMealSizes as $key => $meal_size)
                        
                                                    @php
                                                        $meal_size_price = $meal->getMealSizePrice($meal_size->size_id);
                                                    @endphp
                                                @if($meal_size_price['discount_price'] > 0)
                                                <div class="col-12">
                                                   <div class="mb-2">
                                                            {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                                                        
                                                            (<span> {{ $meal_size_price['meal_size_discount_price'] }} <del>{{
                                                                    $meal_size_price['meal_size_price'] }}</del> {{ trans('home.EGP') }} </span>)
                                                    </div>
                                                </div>
                                            
                                                @else
                                                 <div class="col-12">
                                                   <div class="">
                                                            {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                                                            
                                                            (<span> {{ $meal_size_price['meal_size_price'] }} {{ trans('home.EGP') }} </span>)
                                                    </div>
                                                </div>
                                                @endif
                        
                                                @endforeach
                                            </div>
                                            @else
                                            <div class="price_box mt-3">
                                                @if($meal->meal_price['discount_price'] > 0)
                                            
                                                <h2 class=" current_price"> {{ $meal->meal_price['meal_discount_price']
                                                    }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</h2>
                                                @else
                                                <h2 class=" current_price"> {{ $meal->meal_price['meal_price'] }} {{
                                                    trans('home.EGP') }}</h2>
                                                @endif
                        
                                            </div>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    
            </div>
        </div>
    </section>
    @endif
@endif
    

@endsection

@section('script')
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB2DM4_HwOA3s6WsWcyhRt5Q_NO9CoxZpU&callback=initMap" async defer></script>


<script>
let map, marker;
let mapInitialized = false;

// 🗺️ Initialize Google Map
function initMap() {
    if (mapInitialized) return;
    mapInitialized = true;

    let defaultLocation = { lat: 30.033333, lng: 31.233334 }; // Cairo default

    map = new google.maps.Map(document.getElementById("map"), {
        zoom: 8,
        center: defaultLocation,
    });

    marker = new google.maps.Marker({
        position: defaultLocation,
        map: map,
        draggable: true,
    });

    // Update inputs on drag or click
    google.maps.event.addListener(marker, 'dragend', function () {
        let pos = marker.getPosition();
        $('#lat').val(pos.lat());
        $('#lng').val(pos.lng());
    });

    google.maps.event.addListener(map, 'click', function (e) {
        marker.setPosition(e.latLng);
        $('#lat').val(e.latLng.lat());
        $('#lng').val(e.latLng.lng());
    });

    // Try user’s geolocation
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function (position) {
            let userLoc = { lat: position.coords.latitude, lng: position.coords.longitude };
            map.setCenter(userLoc);
            marker.setPosition(userLoc);
            $('#lat').val(userLoc.lat);
            $('#lng').val(userLoc.lng());
        });
    }
}

document.addEventListener('DOMContentLoaded', function () {
    let branchId = "{{ \Cookie::get('branch_id') ?? '' }}";
    if (!branchId) {
        setTimeout(function () {
            let mapModal = new bootstrap.Modal(document.getElementById('mapModal'));
            mapModal.show();
        }, 800);
    }
});

$(document).on('click', '#confirmLocation', function () {
    let lat = $('#lat').val();
    let lng = $('#lng').val();

    if (!lat || !lng) {
        alert('Please select a location on the map.');
        return;
    }

    $('#result')
        .removeClass('d-none alert-success alert-danger')
        .addClass('alert alert-info')
        .text('Checking location...');

    $.ajax({
        url: "{{ route('checkLocation') }}",
        type: "POST",
        data: {
            lat: lat,
            lng: lng,
            _token: "{{ csrf_token() }}"
        },
        success: function (response) {
            if (response.status && response.data) {
                $('#result')
                    .removeClass('alert-info alert-danger')
                    .addClass('alert-success')
                    .text('✅ Found Branch: ' + (response.data.title_ar ?? response.data.name_ar));

                $('#selectedBranch').text(response.data.title_ar ?? response.data.name_ar);

                document.cookie = "branch_id=" + response.data.id + ";path=/;max-age=86400";
                location.reload();

            
            } else {
                $('#result')
                    .removeClass('alert-info alert-success')
                    .addClass('alert-danger')
                    .text('❌ ' + (response.message ?? 'Area not found.'));
            }
        },
        error: function () {
            $('#result')
                .removeClass('alert-info alert-success')
                .addClass('alert-danger')
                .text('⚠️ Error checking location.');
        }
    });
});
</script>

<script>
    $('#branch_id').on('change',function(){
        $('#change_branch_form').submit();
    });
    
    $('#quantity').on('change',function(){
        var quan = parseInt($(this).val());
        var price = {{ ($meal->meal_price['discount_price'] > 0)?$meal->meal_price['meal_discount_price']:$meal->meal_price['meal_price'] }};
        var new_price = quan * price;
        //console.log(quan,price,new_price);
        $('#show_price').html(new_price);
    });

    $('.qty-minus').on('click',function(){
        var qty = parseInt($('#quantity').val());
        //console.log(qty);
        if(qty > 1){
            $('#quantity').val((qty - 1));
            $('#quantity').trigger('change');
        }
    });
    $('.qty-plus').on('click',function(){
        var qty = parseInt($('#quantity').val());
        if(qty <= 9){
            $('#quantity').val((qty + 1));
            $('#quantity').trigger('change');
        }
    });
                
    @if($meal->getMealChoices != null && count($meal->getMealChoices) > 0)
        @foreach($meal->getMealChoices as $key => $meal_choice)
            @if($meal_choice->pivot->min >= 1)
                
                $('input.choices{{$meal_choice->id}}').on('change',function(){
                    
                    var limit{{$meal_choice->id}} = {{$meal_choice->pivot->max}};
                    console.log($('input.choices{{$meal_choice->id}}:checked').length);
                    var main_div = $(this).parent().parent().parent().parent();
                    
                    if($('input.choices{{$meal_choice->id}}:checked').length >= limit{{$meal_choice->id}}) {
                        main_div.removeClass('show');
                        main_div.next().find('.collapse').addClass('show');
                    }
    
                    if($('input.choices{{$meal_choice->id}}:checked').length > limit{{$meal_choice->id}}) {
                        this.checked = false;
                        main_div.removeClass('show');
                        main_div.next().find('.collapse').addClass('show');
                    }
    
                    var html = '';
                    $('input.choices{{$meal_choice->id}}:checked').each(function(){
                        html += ' - '+$(this).next().html();
                    });
                    console.log(html);
                    $('#choices_text{{$meal_choice->id}}').html(html);
    
                });
            @endif
        @endforeach
    @endif
</script>
@endsection