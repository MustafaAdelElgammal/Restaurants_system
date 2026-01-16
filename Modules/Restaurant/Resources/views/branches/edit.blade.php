@extends('admin::layouts.admin')
<title>{{ __('admin.branches') }} / {{ __('admin.edit_item') }}</title>

@section('style')


@endsection
@section('content')
<div class="page-header">
    <div>
        <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.branches') }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('branches.index') }}">{{ __('admin.branches') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{__('admin.edit')}} {{__('admin.branches')}}</li>
        </ol>
    </div>
</div>
<!-- Row -->
<div class="row">
    <div class="col-lg-12 col-md-12">
        <div class="card custom-card">
            <div class="card-body">
                @php
                    $limitExceeded = session()->pull('branches_limit_exceeded');
                @endphp
                
                @if($limitExceeded)
                    <div class="alert alert-danger">
                        {{ __('home.You have exceeded your branch limit') }}
                    </div>
                @endif

                
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card-body">
                            {!! Form::open(['method'=>'PATCH','url' => route('branches.update',$branch->id),'files' => true]) !!}
                                <div class="row">
                                    <div class="form-group col-6">
                                        <label for="title_ar">{{__('admin.Title_Ar')}}: <span class="tx-danger">*</span></label>
                                        <input type="text" name="title_ar" value="{{ $branch->title_ar }}" placeholder="{{__('admin.Title_Ar')}}" value="{{ old('title_ar') }}" class="form-control" required>
                                        @error('title_ar')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    <div class="form-group col-6">
                                        <label for="title_en">{{__('admin.Title_En')}}: <span class="tx-danger">*</span></label>
                                        <input type="text" name="title_en" value="{{ $branch->title_en }}" placeholder="{{__('admin.Title_En')}}" value="{{ old('title_en') }}" class="form-control" required>
                                        @error('title_en')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group  col-6">
                                        <label for="status">{{__('admin.Status')}}: <span class="tx-danger">*</span></label>
                                        <select name="status" id="status" class="form-control select2 status">
                                            <option value="1" {{ $branch->status == 1 ? 'selected' : null }}>Active</option>
                                            <option value="0" {{ $branch->status == 0 ? 'selected' : null }}>Inactive</option>
                                            <option value="2" {{ $branch->status == 2 ? 'selected' : null }}>Busy</option>
                                        </select>
                                        @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group col-md-6" id="busy_hours" style="display:flex;">
                                        <label for="busy_hours">{{ trans('admin.busy_hours') }}: <span class="tx-danger">*</span></label>
                                        <input type="number"  name="busy_hours" value="{{ $branch->busy_hours }}" placeholder="{{ trans('admin.busy_hours') }}"  class="form-control">
                                        @error('busy_hours')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="delivery_cost">{{ trans('admin.delivery_cost') }}: <span class="tx-danger">*</span></label>
                                        <input type="text" min="0" step="0.01" name="delivery_cost" value="{{ $branch->delivery_cost }}" placeholder="{{ trans('admin.delivery_cost') }}" required class="form-control">
                                        @error('delivery_cost')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    <div class="form-group  col-6">
                                        <label for="pickup_status">{{__('admin.pickup_status')}}: <span class="tx-danger">*</span></label>
                                        <select name="pickup_status" class="form-control select2" required>
                                            <option value="0" {{ $branch->pickup_status == 0 ? 'selected' : null }}>Inactive</option>
                                            <option value="1" {{ $branch->pickup_status == 1 ? 'selected' : null }}>Active</option>
                                        </select>
                                        @error('pickup_status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group  col-6">
                                        <label for="delivery_status">{{__('admin.delivery_status')}}: <span class="tx-danger">*</span></label>
                                        <select name="delivery_status" class="form-control select2" required>
                                            <option value="0" {{ $branch->delivery_status == 0 ? 'selected' : null }}>Inactive</option>
                                            <option value="1" {{ $branch->delivery_status == 1 ? 'selected' : null }}>Active</option>
                                        </select>
                                        @error('delivery_status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group  col-6">
                                        <label for="dine_in_status">{{__('admin.dine_in_status')}}: <span class="tx-danger">*</span></label>
                                        <select name="dine_in_status" class="form-control select2" required>
                                            <option value="0" {{ $branch->dine_in_status == 0 ? 'selected' : null }}>Inactive</option>
                                            <option value="1" {{ $branch->dine_in_status == 1 ? 'selected' : null }}>Active</option>
                                        </select>
                                        @error('dine_in_status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    <div class="form-group col-6">
                                        <label for="region_id">{{__('admin.open_time')}}:</label>
                                        <input type="time" class="form-control" name="open_time" value="{{$branch->open_time}}" required>
                                    </div>
                                    <div class="form-group col-6">
                                        <label for="region_id">{{__('admin.close_time')}}:</label>
                                        <input type="time" class="form-control" name="close_time" value="{{$branch->close_time}}" required>
                                    </div>
                                    
                                    {{--<div class="form-group col-6">
                                        <label for="region_id">{{__('admin.pickup_busy_hours')}}:</label>
                                        <input type="text" class="form-control" name="pickup_busy_hours" value="{{$branch->pickup_busy_hours}}" required>
                                    </div>
                                    <!--<div class="form-group col-6">-->
                                    <!--    <label for="region_id">{{__('admin.region')}}: <span class="tx-danger">*</span></label>-->
                                    <!--    <select name="region_id" id="region_id" class="form-control select2">-->
                                    <!--        <option></option>-->
                                    <!--        @foreach($regions as $region)-->
                                    <!--        <option value="{{ $region->id }}" {{ ($branch->region_id == $region->id)?'selected':'' }}>{{ (App::getLocale() == 'en')?$region->name_en:$region->name_ar }}</option>-->
                                    <!--        @endforeach-->
                                    <!--    </select>-->
                                    <!--    @error('region_id')<span class="text-danger">{{ $message }}</span>@enderror-->
                                    <!--</div>-->
                                    
                                    <!--<div class="form-group col-6">-->
                                    <!--    <label for="area_id">{{__('admin.area')}}: <span class="tx-danger">*</span></label>-->
                                    <!--    <select name="area_id" id="area_id" class="form-control select2">-->
                                    <!--        <option></option>-->
                                    <!--        @if(isset($areas[$branch->region_id]) && count($areas[$branch->region_id]) > 0)-->
                                    <!--            @foreach($areas[$branch->region_id] as $area)-->
                                    <!--            <option value="{{ $area->id }}" {{ ($area->id == $branch->area_id)?'selected':'' }}>{{ (App::getLocale() == 'en')?$area->name_en:$area->name_ar }}</option>-->
                                    <!--            @endforeach-->
                                    <!--        @endif-->
                                    <!--    </select>-->
                                    <!--    @error('area_id')<span class="text-danger">{{ $message }}</span>@enderror-->
                                    <!--</div>-->--}}
                                    <div class="form-group col-md-6">
                                        <label for="address_en">{{trans('admin.address_en')}}:</label>
                                        <textarea class="form-control" id="address_en" name="address_en" placeholder="{{trans('admin.address_en')}}">{{ $branch->address_en }}</textarea>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="address_ar">{{trans('admin.address_ar')}}:</label>
                                        <textarea class="form-control" id="address_ar" name="address_ar" placeholder="{{trans('admin.address_ar')}}">{{ $branch->address_ar }}</textarea>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="lat">{{ trans('admin.latitude') }}</label>
                                        <input type="text" name="lat" value="{{ ($branch->lat != null && $branch->lat != '')?$branch->lat:'30.044471097402944' }}" readonly placeholder="{{ trans('admin.latitude') }}" required class="form-control lat">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="lng">{{ trans('admin.longitude') }}</label>
                                        <input type="text" name="lng" value="{{ ($branch->lng != null && $branch->lng != '')?$branch->lng:'31.235786588397247' }}" readonly placeholder="{{ trans('admin.longitude') }}" required class="form-control long">
                                    </div>
    
                                    <div class="form-group col-md-12">
                                        <div id="map-canvas" style="height: 500px; margin-bottom: 15px;"></div>
                                    </div>
                                    
                                    <div class="form-group col-md-12">
                                        <hr/>
                                        <h3>{{ __('admin.delivery_places') }}</h3>
                                    </div> 
                                    
                                    <!--<div class="form-group col-md-12">-->
                                    <!--    <label for="places_areas_ids">{{__('admin.delivery_areas')}}: <span class="tx-danger">*</span></label>-->
                                    <!--    <select name="places_areas_ids[]" multiple id="places_areas_ids" required class="form-control select2">-->
                                    <!--        <option></option>-->
                                    <!--        @if(isset($areas) && count($areas) > 0)-->
                                    <!--            @foreach($areas as $area)-->
                                    <!--            <option value="{{ $area->id }}" {{ (in_array($area->id,$branch->getDeliveryPlaces->pluck('area_id')->toArray()))?'selected':'' }}>{{ (App::getLocale() == 'en')?$area->name_en:$area->name_ar }}</option>-->
                                    <!--            @endforeach-->
                                    <!--        @endif-->
                                    <!--    </select>-->
                                    <!--</div>-->
                                </div>
                                <div id="delivery_places_div" class="row">
                                    @if($branch->getDeliveryPlaces != null && count($branch->getDeliveryPlaces) > 0)
                                        @foreach($branch->getDeliveryPlaces as $delivery_place)
                                        <div class="form-group col-md-6">
                                            <label for="places_delivery_cost">{{ (App::getLocale() == 'en')?$delivery_place->getArea->name_en:$delivery_place->getArea->name_ar }} : {{ trans('admin.delivery_cost') }}: <span class="tx-danger">*</span></label>
                                            <p class="form-control">{{ $delivery_place->delivery_cost }}</p>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="places_delivery_cost">{{ (App::getLocale() == 'en')?$delivery_place->getArea->name_en:$delivery_place->getArea->name_ar }} : {{ trans('admin.delivery_time') }}: <span class="tx-danger">*</span></label>
                                            <p class="form-control">{{ $delivery_place->getArea->delivery_time}}</p>
                                        </div>
                                        @endforeach
                                    @endif
                                </div>

                                <div class="form-group pt-4">
                                    <button type="submit" class="btn btn-primary">{{__('admin.submit')}}</button>
                                    <a class="btn btn-danger" href="{{ route('branches.index') }}">{{ __('admin.back') }}</a>
                                </div>
                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Row -->


@endsection
@section('script')
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB2DM4_HwOA3s6WsWcyhRt5Q_NO9CoxZpU&callback=initMap" async defer></script>
<script type="text/javascript">
function initMap() {
      var uluru = {lat: {{ ($branch->lat != null && $branch->lat != '')?$branch->lat:'30.044471097402944' }}, lng: {{ ($branch->lng != null && $branch->lng != '')?$branch->lng:'31.235786588397247' }} };
      var myOptions = {
          zoom: 15,
          center: new google.maps.LatLng({{ ($branch->lat != null && $branch->lat != '')?$branch->lat:'30.044471097402944' }}, {{ ($branch->lng != null && $branch->lng != '')?$branch->lng:'31.235786588397247' }} )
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

    
    $('#places_areas_ids').on('change',function(){
        var options_text = $('#places_areas_ids option:selected').toArray().map(item => item.text);
        var options_values = $(this).val();
        //console.log(options_text,options_values);
        //$('#delivery_places_div').html('');
        $.each(options_values,function(index,option_value){
            console.log($('#place_'+option_value).length);
            if($('#place_'+option_value).length == 0){
                var html = '<div id="place_'+option_value+'" class="form-group col-md-3">';
                html +=          '<label>'+options_text[index]+' : {{ trans('admin.delivery_cost') }}: <span class="tx-danger">*</span></label>';
                html +=          '<input type="number" min="0" step="1" name="places_delivery_cost[]" placeholder="{{ trans('admin.delivery_cost') }}" class="form-control">';
                html +=      '</div>';
                
                $('#delivery_places_div').append(html);
            }
        });
        
        $('#delivery_places_div .form-group').each(function(index){
            
            var dev_id = $(this).attr('id');
            if(! options_values.includes(dev_id.split("_")[1]+'')){
                $(this).remove();
            }
            
        });   
    });
    
    $(document).ready(function() {

        $(document).on('input', 'input[name="delivery_cost"]', function() {
            let newValue = $(this).val();
    
            $('input[name="places_delivery_cost[]"]').val(newValue);
        });
        
        
    
    });
    $(document).ready(function () {
        function toggleBusyDiv() {
            var status = parseInt($(this).val());
    
            if (status == 2) { 
                $('#busy_hours').show();
            } else {
                $('#busy_hours').hide();
            }
        }
    
        $('#status').on('change', toggleBusyDiv);
    
        toggleBusyDiv();
    });
    
   

   

    // var areas = <?php echo json_encode($areas->toArray()); ?>;
    // $('#region_id').on('change',function(){
    //     var region_id = parseInt($(this).val());
    //     //console.log(region_id,areas,areas[region_id],(areas[region_id] ==! undefined));
    //     if(areas[region_id] !== undefined){
    //         //console.log(region_id);
    //         var html = '<option></option>';
            
    //         $.each(areas[region_id],function(index,area){
    //             @if(App::getLocale() == 'en')
    //             html += '<option value="'+area.id+'">'+area.name_en+'</option>';
    //             @else
    //             html += '<option value="'+area.id+'">'+area.name_ar+'</option>';
    //             @endif
    //         });
    //         $('#area_id').html(html);
    //         $('#places_areas_ids').html(html);
    //     }
    // });
</script>
@endsection
