@extends('admin::layouts.admin')
<title>{{ __('admin.delivery_routes') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.delivery_routes') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.delivery_routes') }}</li>
            </ol>
        </div>
        
       
        <div class="btn btn-list">
            <button type="button" id="toggleForm" class="btn ripple btn-info">{{ __('admin.filter') }}</button>
            
        </div>
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body" id="filterForm" style="display:none">
                    <form action="{{ route('admin.deliveryRoutes') }}" method="GET">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <lable for="branch_id">{{ __('admin.branches') }}</lable>
                                <select class="form-control select2" name="branch_id" id="branch_id" required>
                                    <option></option>
                                    @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ (request()->has('branch_id') && request()->get('branch_id') == $branch->id)?'selected':'' }}>{{ (App::getLocale() == 'en')?$branch->title_en:$branch->title_ar }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="form-group col-md-4">
                                <lable for="delivery_id">{{ __('admin.delivery') }}</lable>
                                <select class="form-control select2" name="delivery_id" id="delivery_id" required>
                                    <option></option>
                                    
                                    {{--<!--@if(request()->has('branch_id') && isset($deliverys[request()->get('branch_id')]))-->
                                    <!--    @foreach($deliverys[request()->get('branch_id')] as $delivery)-->
                                    <!--    <option value="{{ $delivery->id }}" {{ (request()->has('delivery_id') && request()->get('delivery_id') == $delivery->id)?'selected':'' }}>{{ $delivery->name }} - {{ $delivery->phone }}</option>-->
                                    <!--    @endforeach-->
                                    <!--@endif-->
                                    --}}
                                        @foreach($deliverys as $delivery)
                                        <option value="{{ $delivery->id }}" {{ (request()->has('delivery_id') && request()->get('delivery_id') == $delivery->id)?'selected':'' }}>{{ $delivery->name }} - {{ $delivery->phone }}</option>
                                        @endforeach
                                </select>
                            </div>
                            
                            <div class="form-group col-md-4">
                                <lable for="date">{{ __('admin.date') }}</lable>
                                <input type="date" class="form-control" required value="{{ (request()->has('date'))?request()->get('date'):date('Y-m-d') }}" placeholder="{{ __('admin.date') }}" name="date" id="date" required/>
                            </div>
                            
                            <div class="form-group col-md-12">
                                <button type="submit" class="btn btn-primary">{{ __('admin.search') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body">
                    
                    <div class="row">
                        <div class="col-md-12" id="map" style="height: 600px;width: 100%; margin-bottom: 15px;">
                            <!--<div id="map" style="height:600px;width:100%"></div>-->

                            {{--
                            @if($delivery_track != null && count($delivery_track) > 0)
                            <div id="map-canvas" style="height: 600px;width: 100%; margin-bottom: 15px;"></div>
                            @else
                            
                            @endif
                            --}}
                        </div>
                    </div>
                    
                    @if(count($orders) > 0)
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>{{ __('admin.order_id') }}</th>
                                            <th>{{__('admin.delivery')}}</th>
                                            <th>{{ __('admin.branch') }}</th>
                                            <th>{{ __('admin.user_name') }}</th>
                                            <th>{{ __('admin.mobile') }}</th>
                                            <th>{{ __('admin.net_price') }}</th>
                                            <th>{{ __('admin.order_status') }}</th>
                                            <th>{{ __('admin.deliverd_to_delivery_time') }}</th>
                                            <th>{{ __('admin.was_deliverd_time') }}</th>
                                            <th>{{ __('admin.delivery_period') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($orders as $order)
                                        <tr>
                                            <td>{{ $order->id }}</td>
                                            <td>{{ $order->getDelivery->name }}</td>
                                            <td>{{ (App::getLocale() == 'en')?$order->getBranch->title_en:$order->getBranch->title_ar }}</td>
                                            <td>{{ $order->getUser->name }}</td>
                                            <td>{{ $order->getUser->mobile }}</td>
                                            <td>{{ $order->net_price }}</td>
                                            <td>{{ \Modules\Restaurant\Entities\Order::$status[$order->status] }}</td>
                                            <td>{{ $order->deliverd_to_delivery_time }}</td>
                                            <td>{{ $order->was_deliverd_time }}</td>
                                            <td>{{ $order->delivery_period }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
@endsection

@section('script')
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBFLqQUznj_kWkgs7NEPgbmS_OhhMXJQAQ&libraries=places"></script>

{{--
<script type="text/javascript">
    var delivery_track = <?php echo json_encode($delivery_track->toArray()); ?>;
    
        var map;
        
        var option ={
            zoom: 14,
            center: new google.maps.LatLng({{ ($selected_branch->lat != null && $selected_branch->lat != '')?$selected_branch->lat:'30.044471097402944' }}, {{ ($selected_branch->lng != null && $selected_branch->lng != '')?$selected_branch->lng:'31.235786588397247' }} )
        };
        map = new google.maps.Map(document.getElementById('map'),option);
        
        if(delivery_track != null && delivery_track != '' && delivery_track.length > 0){
            var flightPlanCoordinates = [];
            for(var i=0; i < delivery_track.length; i++){
                if(delivery_track[i].latitude != null && delivery_track[i].latitude != '' && delivery_track[i].longitude != null && delivery_track[i].longitude != ''){
                    flightPlanCoordinates.push({lat: parseFloat(delivery_track[i].latitude), lng: parseFloat(delivery_track[i].longitude) });
                }
            }
            console.log(flightPlanCoordinates);
            const flightPath = new google.maps.Polyline({
                path: flightPlanCoordinates,
                geodesic: true,
                strokeColor: "#FF0000",
                strokeOpacity: 1.0,
                strokeWeight: 2,
            });
        
            flightPath.setMap(map);
        }
    
</script>
--}}

@if($delivery_track != null && count($delivery_track) > 0)
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB2DM4_HwOA3s6WsWcyhRt5Q_NO9CoxZpU&callback=initMap" async defer></script>
@endif
<script type="text/javascript">

    var deliverys = <?php echo json_encode($deliveryss->toArray()); ?>;
    $('#branch_id').on('change',function(){
        var branch_id = parseInt($(this).val());
        //console.log(branch_id,deliverys[branch_id]);
        if(deliverys[branch_id] !== undefined){
            //console.log(branch_id,deliverys[branch_id]);
            var html = '<option></option>';
            $.each(deliverys[branch_id],function(index,delivery){
                html += '<option value="'+delivery.id+'">'+delivery.name+'</option>';
            });
            $('#delivery_id').html(html);
        }
    });
    
    @if($delivery_track != null && count($delivery_track) > 0)
    var delivery_track = <?php echo json_encode($delivery_track->toArray()); ?>;
        function initMap() {
            var ulurus = [];
            var markers = [];
            var infowindows = [];
          var myOptions = {
              zoom: 14,
              center: new google.maps.LatLng({{ ($selected_branch->lat != null && $selected_branch->lat != '')?$selected_branch->lat:'30.044471097402944' }}, {{ ($selected_branch->lng != null && $selected_branch->lng != '')?$selected_branch->lng:'31.235786588397247' }} )
          },
          map = new google.maps.Map(document.getElementById('map-canvas'), myOptions);
          
          if(delivery_track != null && delivery_track != '' && delivery_track.length > 0){
              for(var i=0; i < delivery_track.length; i++){
                  if(delivery_track[i].latitude != null && delivery_track[i].latitude != '' && delivery_track[i].longitude != null && delivery_track[i].longitude != ''){
                    ulurus[i] = {lat: parseFloat(delivery_track[i].latitude), lng: parseFloat(delivery_track[i].longitude) };
                    var time = new Date(delivery_track[i].created_at);
                    //console.log(time,time.getHours(),time.getMinutes(),time.getSeconds());
                    markers[i] = new google.maps.Marker({
                          position: ulurus[i],
                          map: map,
                      });
                    infowindows[i] = new google.maps.InfoWindow;
                      
                    infowindows[i].setContent("time: " + time.getHours()+':'+time.getMinutes()+':'+time.getSeconds());
                    infowindows[i].open(map, markers[i]);
                  }
              }
              console.log(ulurus);
          }
        
      }
    @endif
</script>

  
<script>
    $('#toggleForm').on('click', function() {
        $('#filterForm').slideToggle(); 
    });
</script>

@endsection