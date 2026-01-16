@extends('admin::layouts.admin')
<title>{{ __('admin.order_details') }}</title>
@section('style')


@endsection
@section('content')
<div class="page-header">
    <div>
        <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.orders') }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{__('admin.show')}} {{__('admin.orders')}}</li>
        </ol>
    </div>
    
</div>
<!-- Row -->
<div class="row">
    <div class="col-lg-6 col-md-6">
        <div class="card custom-card">
            <div class="card-body">
                <div>
                    <h6 class="card-title mb-1">{{__('admin.order_details')}}</h6>
                </div>
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.order_id') }}</b> : #{{ $order->id }}</label>
                                </div>
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.created_at') }}</b> : {{ date_format(date_create($order->created_at),'Y-m-d H:i:s') }}</label>
                                </div>
                                <div class="col-md-12">
                                    <label>
                                        <b>{{ __('admin.order_status') }}</b> : 
                                        {{ __('home.'.$status[$order->status]) }}
                                        @if($order->status == 2 && $order->refusing_reason != null && $order->refusing_reason != '')
                                        ( {{$order->refusing_reason}} )
                                        @endif
                                    </label>
                                </div>
                                
                                @if($order->getUser)
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.user_name') }}</b> : {{ $order->getUser->name }}</label>
                                </div>
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.mobile') }}</b> : {{ $order->getUser->mobile }}</label>
                                </div>
                                @endif
                                
                                @if($order->getAdmin)
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.created_by') }}</b> : {{ $order->getAdmin->name }}</label>
                                </div>
                                @endif
                                
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.branch') }}</b> : {{ (App::getLocale() == 'en')?$order->getBranch->title_en:$order->getBranch->title_ar }}</label>
                                </div>
                                @if($order->is_preorder == 1)
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.preorder') }}</b> : {{trans('home.Yes')}}</label>
                                </div>
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.order_time') }}</b> : {{ $order->order_time }}</label>
                                </div>
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.order_date') }}</b> : {{ $order->order_date }}</label>
                                </div>
                                @elseif($order->is_preorder == 2)
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.preorder') }}</b> : {{trans('home.Iftar')}}</label>
                                </div>

                                @else
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.preorder') }}</b> : {{trans('home.No')}}</label>
                                </div>
                                
                                @endif
                                <div class="col-md-12">
                                    <label>
                                        <b>{{ __('admin.payment_method') }}</b> : 
                                        {{ (App::getLocale() == 'en')?$order->getPaymentMethod->title_en:$order->getPaymentMethod->title_ar }}
                                        @if($order->paymentMethod != null && $order->paymentMethod != '')
                                        ( {{ $order->paymentMethod }} )
                                        @endif
                                    </label>
                                </div>
                                @if($order->referenceNumber != null && $order->referenceNumber != '')
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.referenceNumber') }}</b> : {{ $order->referenceNumber }}</label>
                                    <label><b>{{ __('admin.merchantRefNumber') }}</b> : {{ $order->merchantRefNumber }}</label>
                                    <label><b>{{ __('admin.payment_status') }}</b> : {{ $order->payment_status }}</label>
                                </div>
                                @endif
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.send_from') }}</b> : {{ $order->send_from }}</label>
                                </div>
                                
                                @if($order->comment != null && $order->comment != '')
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.comment') }}</b> : {{ $order->comment }}</label>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 col-md-6">
        <div class="card custom-card">
            <div class="card-body">
                <div>
                    <h6 class="card-title mb-1">{{__('admin.address_details')}}</h6>
                </div>
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card-body">
                            @if($order->getUserAddress)
                            <div class="row">
                                
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.area') }}</b> : {{ (App::getLocale() == 'en')?$order->getUserAddress->getArea->name_en:$order->getUserAddress->getArea->name_ar }}</label>
                                </div>
                                @if($order->getUserAddress->sub_region != null && $order->getUserAddress->sub_region != '')
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.sub_region') }}</b> : {{ $order->getUserAddress->sub_region }}</label>
                                </div>
                                @endif
                                @if($order->getUserAddress->street != null && $order->getUserAddress->street != '')
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.street') }}</b> : {{ $order->getUserAddress->street }}</label>
                                </div>
                                @endif
                                @if($order->getUserAddress->main_phone != null && $order->getUserAddress->main_phone != '')
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.main_phone') }}</b> : {{ $order->getUserAddress->main_phone }}</label>
                                </div>
                                @endif
                                @if($order->getUserAddress->phone != null && $order->getUserAddress->phone != '')
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.phone') }}</b> : {{ $order->getUserAddress->phone }}</label>
                                </div>
                                @endif
                                @if($order->getUserAddress->building_number != null && $order->getUserAddress->building_number != '')
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.building_number') }}</b> : {{ $order->getUserAddress->building_number }}</label>
                                </div>
                                @endif
                                @if($order->getUserAddress->floor_number != '' && $order->getUserAddress->floor_number != null)
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.floor_number') }}</b> : {{ $order->getUserAddress->floor_number }}</label>
                                </div>
                                @endif
                                @if($order->getUserAddress->apartment_number != null && $order->getUserAddress->apartment_number != '')
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.apartment_number') }}</b> : {{ $order->getUserAddress->apartment_number }}</label>
                                </div>
                                @endif
                                @if($order->getUserAddress->special_sign != null && $order->getUserAddress->special_sign != '')
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.special_sign') }}</b> : {{ $order->getUserAddress->special_sign }}</label>
                                </div>
                                @endif
                                @if($order->getUserAddress->extra_info != null && $order->getUserAddress->extra_info != '')
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.extra_info') }}</b> : {{ $order->getUserAddress->extra_info }}</label>
                                </div>
                                @endif
                                
                            </div>
                            @else
                            <p>No Address</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-12 col-md-12">
        <div class="card custom-card">
            <div class="card-body">
                <div>
                    <h6 class="card-title mb-1">{{__('admin.meals')}}</h6>
                </div>
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th> {{__('admin.no')}}</th>
                                            <th> {{__('admin.meal')}}</th>
                                            <th> {{__('admin.choices')}}</th>
                                            <th> {{__('admin.quantity')}}</th>
                                            <th> {{__('admin.price')}}</th>
                                            <th> {{__('admin.total_price')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->getOrderMeals as $key1=> $order_meal)
                                        <tr>
                                            <td> {{$key1+1}} </td>
                                            <td>
                                                @if($order_meal->size_id != null && $order_meal->size_id != '')
                                                    <h5>{{ (App::getLocale() == 'en')?$order_meal->getMeal->title_en:$order_meal->getMeal->title_ar }} </h5>
                                                    @if($order_meal->getMealSize && $order_meal->getMealSize->getSize)
                                                    <p>( {{ (App::getLocale() == 'en')?$order_meal->getMealSize->getSize->title_en:$order_meal->getMealSize->getSize->title_ar }} )</p>                                                    @endif
                                                @else
                                                <h5>{{ (App::getLocale() == 'en')?$order_meal->getMeal->title_en:$order_meal->getMeal->title_ar }}</h5>
                                                @endif
                                            </td>
                                            <td>
                                                @if(count($order_meal->getOrderMealChoices) > 0)
                                                    @foreach($order_meal->getOrderMealChoices as $sub_choice)
                                                        <p>{{ (App::getLocale() == 'en')?$sub_choice->getSubChoice->title_en:$sub_choice->getSubChoice->title_ar}}</p>
                                                    @endforeach
                                                @endif
                                            </td>
                                            <td>{{$order_meal->quantity}}</td>
                                            <td>{{ $order_meal->primary_price }} {{ __('home.EGP') }}</td>
                                            <td>{{ $order_meal->total_price }} {{ __('home.EGP') }}</td>
                                        </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 col-md-6">
        <div class="card custom-card">
            <div class="card-body">
                <div>
                    <h6 class="card-title mb-1">{{__('admin.price_details')}}</h6>
                </div>
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.primary_price') }}</b> : {{ $order->primary_price }} {{ __('home.EGP') }}</label>
                                </div>
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.service_charge_cost') }}</b> : +{{ $order->service_charge_cost }} {{ __('home.EGP') }}</label>
                                </div>
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.vat_cost') }}</b> : +{{ $order->vat_cost }} {{ __('home.EGP') }}</label>
                                </div>
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.delivery_cost') }}</b> : +{{ $order->delivery_cost }} {{ __('home.EGP') }}</label>
                                </div>
                                @if($order->offer_discount != null && $order->offer_discount != '' && $order->offer_discount > 0)
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.offer_discount') }}</b> : -{{ $order->offer_discount }} {{ __('home.EGP') }}</label>
                                </div>
                                @endif
                                @if($order->wallet_discount != null && $order->wallet_discount != '' && $order->wallet_discount > 0)
                                <div class="col-md-12">
                                    <label><b>{{ __('home.wallet_discount') }}</b> : -{{ $order->wallet_discount }} {{ __('home.EGP') }} ({{ $order->point_discount }} {{ trans('home.point') }})</label>
                                </div>
                                @endif
                                @if($order->coupon_cost != null && $order->coupon_cost != '' && $order->coupon_cost > 0)
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.coupon_cost') }} ( {{ $order->coupon }} )</b> : -{{ $order->coupon_cost }} {{ __('home.EGP') }}</label>
                                </div>
                                @endif
                                <div class="col-md-12">
                                    <label><b>{{ __('admin.net_price') }}</b> : {{ $order->net_price }} {{ __('home.EGP') }}</label>
                                </div>
                                @if($order->earned_points != null && $order->earned_points != '' && $order->earned_points > 0)
                                <div class="col-md-12">
                                    <label><b>{{ __('home.earned_points') }}</b> : {{$order->earned_points}} {{ __('home.point') }}</label>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 col-md-6">
        <div class="card custom-card">
            <div class="card-body">
                <div>
                    <h6 class="card-title mb-1">{{__('admin.change_status')}}</h6>
                </div>
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card-body">
                            <form action="{{ route('admin.orders.updateStatus',$order->id) }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label for="status">{{ __('admin.status') }}</label>
                                        <select class="form-control select2" name="status" id="status" required>
                                            <option></option>
                                            @if($order->status == 0)
                                            <option value="0" selected>{{ __('admin.pending') }}</option>
                                            <option value="1">{{ __('admin.accept') }}</option>
                                            <option value="2">{{ __('admin.reject') }}</option>
                                            @elseif($order->status == 1)
                                            <option value="1" selected>{{ __('admin.accept') }}</option>
                                            <option value="3">{{ __('admin.being_delivered') }}</option>
                                            @elseif($order->status == 3)
                                            <option value="3" selected>{{ __('admin.being_delivered') }}</option>
                                            <option value="7" >{{ __('admin.in_delivery') }}</option>
                                            @elseif($order->status == 7)
                                            <option value="7" selected>{{ __('admin.in_delivery') }}</option>
                                            <option value="4">{{ __('admin.was_deliverd') }}</option>
                                            @else
                                            <option value="{{ $order->status }}" selected>{{ __('admin.'.$status[$order->status]) }}</option>
                                            @endif
                                        </select>
                                    </div>
                                    <div class="form-group col-md-12" style="display:{{ ($order->status == 2)?'grid':'none' }}">
                                        <label for="refusing_reason">{{ __('admin.refusing_reason') }}</label>
                                        <textarea class="form-control" name="refusing_reason" id="refusing_reason">{{ $order->refusing_reason }}</textarea>
                                    </div>
                                    
                                    <div class="form-group col-md-12" style="display:{{ (in_array($order->status,[3,7,4]))?'grid':'none' }}">
                                        <label for="delivery_id">{{ __('admin.delivery') }}</label>
                                        <select class="form-control select2" id="delivery_id" name="delivery_id" {{ (in_array($order->status,[7,4]))?'disabled':'' }}>
                                            <option></option>
                                            @foreach($delivery as $deliver)
                                            <option value="{{ $deliver->id }}" {{ ($deliver->id == $order->delivery_id)?'selected':'' }}>{{ $deliver->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                    
                                
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">{{ __('admin.submit') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    
    <div class="col-lg-12 col-md-12">
        <div class="card custom-card">
            <div class="card-body">
                <div>
                    <h6 class="card-title mb-1">{{__('admin.order_status_changes')}}</h6>
                </div>
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>{{ __('admin.old_status') }}</th>
                                            <th>{{ __('admin.new_status') }}</th>
                                            <th>{{ __('admin.admin') }}</th>
                                            <th>{{ __('admin.created_at') }}</th>
                                        </tr>
                                    </thead>
                                    <body>
                                        @foreach($order->getOrderStatus as $order_status)
                                        <tr>
                                            <td>{{ __('admin.'.$status[$order_status->old_status]) }}</td>
                                            <td>{{ __('admin.'.$status[$order_status->new_status]) }}</td>
                                            <td>{{ (($order_status->admin_id && $order_status->getAdmin)?('Admin: '.$order_status->getAdmin->name):(($order_status->delivery_id && $order_status->getDelivery)?('Delivery: '.$order_status->getDelivery->name):''))  }}</td>
                                            <td>{{ date_format(date_create($order_status->created_at),'Y-m-d H:i:s') }}</td>
                                        </tr>
                                        @endforeach
                                    </body>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <a href="{{ route('admin.orders') }}" class="btn btn-danger">{{ __('admin.back') }}</a>
</div>
@endsection

@section('script')
<script>
    $('#status').on('change',function(){
        var value = parseInt($(this).val());
        if(value == 2){
            $('#refusing_reason').parent().attr('style','display:grid');
        }else{
            $('#refusing_reason').parent().attr('style','display:none');
        }
        
        if(value == 3 || value == 7 || value == 4){
            $('#delivery_id').parent().attr('style','display:grid');
        }else{
            $('#delivery_id').parent().attr('style','display:none');
        }
    });
</script>
@endsection