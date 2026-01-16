@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('addresses.edit', $address->id) }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('addresses.edit', $address->id)}}"/>
@endsection

@section('title')
    {{ trans('home.edit_address') }}
@endsection

@section('content')
    <!-- Start head page -->
    <section id="head-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('home.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('addresses.index') }}">{{ __('home.addresses') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ trans('home.edit_address') }}</li>
                </ol>
            </nav>
            <div class="section-title">
                <h2>{{ trans('home.edit_address') }}</h2>
            </div>
        </div>
    </section>
    <!-- End head page -->
    
    <!-- Start categories -->
     <section id="profile" class="address">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="card">
                        <h3>{{ __('home.my_profile') }}</h3>
                        <ul>
                            <li><a  class=" hvr-forward" href="{{ route('profile') }}"><i class="fa-solid fa-user"></i> {{ trans('home.profile') }}</a></li>
                            <li><a class=" hvr-forward" href="{{ route('edit_profile') }}"><i class="fa-solid fa-user-pen"></i>{{ trans('home.edit_profile') }}</a></li>
                            <li><a class="active hvr-forward" href="{{ route('addresses.index') }}"><i class="fa-solid fa-location-dot"></i>{{ trans('home.addresses') }}</a></li>
                        </ul>
                        <hr>
                        <h3>{{ trans('home.orders') }}</h3>
                        <ul>
                            <li><a class="hvr-forward" href="{{ route('current_orders') }}"><i class="fa-solid fa-spinner fa-spin"></i> {{ trans('home.current_orders') }}</a></li>
                            <li><a class="hvr-forward" href="{{ route('previous_orders') }}"><i class="fa-solid fa-check-double"></i> {{ trans('home.previous_orders') }}</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-8">
                    <form class="row" action="{{ route('addresses.update',$address->id) }}" method="POST">
                        @csrf
                        {{ method_field('PATCH') }}
                        <div class="form-group col-md-6">
                            <label for="region_id">{{ __('home.regions') }} <span style="color:red;font-size: 20px;">*</span></label>
                            <select class="js-example-basic-single form-control address_input" required name="region_id" id="region_id">
                                <option></option>
                                @foreach($regions as $region)
                                <option value="{{ $region->id }}" {{ ($address->region_id == $region->id)?'selected':'' }}>{{ (App::getLocale() == 'en')?$region->name_en:$region->name_ar }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="region_id">{{ __('home.areas') }} <span style="color:red;font-size: 20px;">*</span></label>
                            <select class="js-example-basic-single form-control address_input" required name="area_id" id="area_id">
                                <option></option>
                                @if($address->region_id != null && isset($areas[$address->region_id]))
                                    @foreach($areas[$address->region_id] as $area)
                                    <option value="{{ $area->id }}" {{ ($area->id == $address->area_id)?'selected':'' }}>{{ (App::getLocale() == 'en')?$area->name_en:$area->name_ar }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="sub_region">{{ __('home.sub_region') }} <span style="color:red;font-size: 20px;">*</span></label>
                            <input type="text" name="sub_region" value="{{ $address->sub_region }}" id="sub_region" required class="form-control address_input" placeholder="{{ __('home.sub_region') }}" />
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="street">{{ __('home.street') }} <span style="color:red;font-size: 20px;">*</span></label>
                            <input type="text" name="street" value="{{ $address->street }}" id="street" required class="form-control address_input" placeholder="{{ __('home.street') }}" />
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="main_phone">{{ __('home.phone') }} 1 <span style="color:red;font-size: 20px;">*</span></label>
                            <input type="text" name="main_phone" value="{{ $address->main_phone }}" required value="{{ Auth::user()->mobile }}" id="main_phone" class="form-control address_input" placeholder="{{ __('home.phone') }} 1" />
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="phone">{{ __('home.phone') }} 2 <span style="color:red;font-size: 20px;">*</span></label>
                            <input type="text" name="phone" value="{{ $address->phone }}" id="phone" required class="form-control address_input" placeholder="{{ __('home.phone') }} 2" />
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="building_number">{{ __('home.building_number') }}</label>
                            <input type="text" name="building_number" value="{{ $address->building_number }}" id="building_number" class="form-control address_input" placeholder="{{ __('home.building_number') }}" />
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="floor_number">{{ __('home.floor_number') }}</label>
                            <input type="text" name="floor_number" value="{{ $address->floor_number }}" id="floor_number" class="form-control address_input" placeholder="{{ __('home.floor_number') }}" />
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="apartment_number">{{ __('home.apartment_number') }}</label>
                            <input type="text" name="apartment_number" value="{{ $address->apartment_number }}" id="apartment_number" class="form-control address_input" placeholder="{{ __('home.apartment_number') }}" />
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="special_sign">{{ __('home.special_sign') }}</label>
                            <textarea class="form-control address_input" value="{{ $address->special_sign }}" name="special_sign" id="special_sign"></textarea>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="extra_info">{{ __('home.extra_info') }}</label>
                            <textarea class="form-control address_input" value="{{ $address->extra_info }}" name="extra_info" id="extra_info"></textarea>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="latitude">{{ trans('admin.latitude') }}</label>
                            <input type="text" name="latitude" value="{{ ($address->latitude != null && $address->latitude != '')?$address->latitude:'30.044471097402944' }}" readonly placeholder="{{ trans('admin.latitude') }}" required class="form-control lat">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="longitude">{{ trans('admin.longitude') }}</label>
                            <input type="text" name="longitude" value="{{ ($address->longitude != null && $address->longitude != '')?$address->longitude:'31.235786588397247' }}" readonly placeholder="{{ trans('admin.longitude') }}" required class="form-control long">
                        </div>

                        <div class="form-group col-md-12">
                            <div id="map-canvas" style="height: 500px; margin-bottom: 15px;"></div>
                        </div>
                        <div class="form-group col-12 mb-3 text-center">
                            <button type="submit" class="btn main-btn">{{ __('home.save') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection


@section('script')
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB2DM4_HwOA3s6WsWcyhRt5Q_NO9CoxZpU&callback=initMap" async defer></script>
<script type="text/javascript">
function initMap() {
      var uluru = {lat: {{ ($address->latitude != null && $address->latitude != '')?$address->latitude:'30.044471097402944' }}, lng: {{ ($address->longitude != null && $address->longitude != '')?$address->longitude:'31.235786588397247' }} };
      var myOptions = {
          zoom: 15,
          center: new google.maps.LatLng({{ ($address->latitude != null && $address->latitude != '')?$address->latitude:'30.044471097402944' }}, {{ ($address->longitude != null && $address->longitude != '')?$address->longitude:'31.235786588397247' }} )
      },
      map = new google.maps.Map(document.getElementById('map-canvas'), myOptions),
      marker = new google.maps.Marker({
          position: uluru,
          map: map,
      }),
      infowindow = new google.maps.InfoWindow;
      map.addListener('click', function(e) {
          map.setCenter(e.latLng);
          marker.setPosition(e.latLng);
          infowindow.setContent("Latitude: " + e.latLng.lat() +
          "<br>" + "Longitude: " + e.latLng.lng());
          infowindow.open(map, marker);
          var s = $('.lat').val(e.latLng.lat());
          var ss = $('.long').val(e.latLng.lng());
      });
      var geocoder = new google.maps.Geocoder();

      google.maps.event.addListener(map, 'click', function(event) {
      geocoder.geocode({
          'latLng': event.latLng
      }, function(results, status) {
          if (status == google.maps.GeocoderStatus.OK) {
          if (results[0]) {
              var s = $('.address').val(results[0].formatted_address);
          }
          }
      });
      });
  }
</script>
<script>
    var areas = <?php echo json_encode($areas->toArray()); ?>;
    $('#region_id').on('change',function(){
        var region_id = $(this).val();
        //console.log(region_id,areas,areas[region_id]);
        if(areas[region_id] !== undefined){
            //console.log(region_id);
            var html = '<option></option>';
            $.each(areas[region_id],function(index,area){
                @if(App::getLocale() == 'en')
                html += '<option value="'+area.id+'">'+area.name_en+'</option>';
                @else
                html += '<option value="'+area.id+'">'+area.name_ar+'</option>';
                @endif
            });
            $('#area_id').html(html);
        }
    });
</script>
@endsection