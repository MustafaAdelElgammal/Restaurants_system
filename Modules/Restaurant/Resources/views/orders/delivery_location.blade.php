@extends('admin::layouts.admin')
<title>{{ __('admin.delivery_location') }}</title>
@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.delivery_location') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.delivery_location') }}</li>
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
                    <form action="{{ route('admin.deliveryLocation') }}" method="GET">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <lable for="branch_id">{{ __('admin.branches') }}</lable>
                                <select class="form-control select2" name="branch_id" id="branch_id">
                                    <option></option>
                                    @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ (request()->has('branch_id') && request()->get('branch_id') == $branch->id)?'selected':'' }}>{{ (App::getLocale() == 'en')?$branch->title_en:$branch->title_ar }}</option>
                                    @endforeach
                                </select>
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
                    <div>
                        <h6 class="card-title mb-1">{{__('admin.delivery_location')}}</h6>
                    </div>
                    @if($deliverys != null && count($deliverys) > 0)
                    <div class="row">
                        <div class="col-md-12">
                            <div id="map-canvas" style="height: 600px;width: 100%; margin-bottom: 15px;"></div>
                        </div>
                    </div>
                    @endif
                    
                    @if(count($in_delivery_orders) > 0)
                    <div class="row">
                        <div class="col-md-12">
                            <h3>{{ __('admin.current_orders') }}</h3>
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($in_delivery_orders as $order)
                                        <tr>
                                            <td>{{ $order->id }}</td>
                                            <td>{{ $order->getDelivery->name }}</td>
                                            <td>{{ (App::getLocale() == 'en')?$order->getBranch->title_en:$order->getBranch->title_ar }}</td>
                                            <td>{{ $order->getUser->name }}</td>
                                            <td>{{ $order->getUser->mobile }}</td>
                                            <td>{{ $order->net_price }}</td>
                                            <td>{{ \Modules\Restaurant\Entities\Order::$status[$order->status] }}</td>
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
@if($deliverys != null && count($deliverys) > 0)
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB2DM4_HwOA3s6WsWcyhRt5Q_NO9CoxZpU&callback=initMap" async defer></script>
<script type="text/javascript">

    var deliverys = <?php echo json_encode($deliverys->toArray()); ?>;
    //console.log(deliverys);
        function initMap() {
            var ulurus = [];
            var markers = [];
            var infowindows = [];
          var myOptions = {
              zoom: 13,
              center: new google.maps.LatLng({{ ($selected_branch->lat != null && $selected_branch->lat != '')?$selected_branch->lat:'30.044471097402944' }}, {{ ($selected_branch->lng != null && $selected_branch->lng != '')?$selected_branch->lng:'31.235786588397247' }} )
          },
          map = new google.maps.Map(document.getElementById('map-canvas'), myOptions);
          
          if(deliverys != null && deliverys != '' && deliverys.length > 0){
              for(var i=0; i < deliverys.length; i++){
                  if(deliverys[i].latitude != null && deliverys[i].latitude != '' && deliverys[i].longitude != null && deliverys[i].longitude != ''){
                    ulurus[i] = {lat: parseFloat(deliverys[i].latitude), lng: parseFloat(deliverys[i].longitude) };
              
                    markers[i] = new google.maps.Marker({
                          position: ulurus[i],
                          map: map,
                      });
                    infowindows[i] = new google.maps.InfoWindow;
                    var inDeliveryOrders = '';
                    if(deliverys[i].InDeliveryOrders != null && deliverys[i].InDeliveryOrders.length > 0){
                        $.each(deliverys[i].InDeliveryOrders,function(index,order){
                            inDeliveryOrders += 'Order '+order.id+' ';
                        });
                    }
                    infowindows[i].setContent("name: " + deliverys[i].name +"<br>"+"phone: "+deliverys[i].phone+
                      "<br>" + "alive: " + ((deliverys[i].alive == 1)?'Yes':'No')+"<br>"+inDeliveryOrders);
                    infowindows[i].open(map, markers[i]);
                  }
              }
              //console.log(ulurus);
          }
        
      }
</script>

@endif
 <script>
    $('#toggleForm').on('click', function() {
        $('#filterForm').slideToggle(); 
    });
</script>
@endsection