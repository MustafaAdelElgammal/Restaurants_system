<table style="width: 100%;">
    <tr style="font-size: 16px;">
        <td style="padding: 6px;"><b>{{ __('admin.order_id') }}</b> : #{{ $order->id }}</td>
        <td style="padding: 6px;"><b>{{ __('admin.created_at') }}</b> : {{ date_format(date_create($order->created_at),'Y-m-d H:i:s') }}</td>
    </tr>
    @if($order->getUser)
    <tr style="padding: 6px;font-size: 16px;">
        <td style="padding: 6px;"><b>{{ __('admin.user_name') }}</b> : {{ $order->getUser->name }}</td>
        <td style="padding: 6px;"><b>{{ __('admin.mobile') }}</b> : {{ $order->getUser->mobile }}</td>
    </tr>
    @endif
    <tr style="padding: 6px;font-size: 16px;">
        <td style="padding: 6px;"><b>{{ __('admin.branch') }}</b> : {{ (App::getLocale() == 'en')?$order->getBranch->title_en:$order->getBranch->title_ar }}</td>
        <td style="padding: 6px;"><b>{{ __('admin.payment_method') }}</b> : {{ (App::getLocale() == 'en')?$order->getPaymentMethod->title_en:$order->getPaymentMethod->title_ar }}</td>
    </tr>
    @if($order->comment != null && $order->comment != '')
    <tr style="padding: 6px;font-size: 16px;">
        <td style="padding: 6px;" colspan="2">
            <b>{{ __('admin.comment') }}</b> : {{ $order->comment }}
        </td>
    </tr>
    @endif
    
    @if($order->getUserAddress)
    <tr style="padding: 6px;font-size: 16px;">
        <td style="padding: 6px;" colspan="2">
            <b>{{__('admin.address_details')}}</b> : 
            {{ $order->getUserAddress->getArea->name_ar ?? '' }}
	        @if($order->getUserAddress->street != null && $order->getUserAddress->street != '')
	         - {{ $order->getUserAddress->street }}
	        @endif
	        
	        @if($order->getUserAddress->special_sign != null && $order->getUserAddress->special_sign != '')
	         - {{ $order->getUserAddress->special_sign }}
	        @endif
	        
	        @if($order->getUserAddress->extra_info != null && $order->getUserAddress->extra_info != '')
	         - {{ $order->getUserAddress->extra_info }}
	        @endif
	        
	        @if($order->getUserAddress->building_number != null && $order->getUserAddress->building_number != '')
	         - {{ $order->getUserAddress->building_number }}
	        @endif
	        
	        @if($order->getUserAddress->floor_number != null && $order->getUserAddress->floor_number != '')
	         - {{ $order->getUserAddress->floor_number }}
	        @endif
	        
	        @if($order->getUserAddress->apartment_number != null && $order->getUserAddress->apartment_number != '')
	         - {{ $order->getUserAddress->apartment_number }}
	        @endif
        </td>
    </tr>
    @endif
    
</table>
<hr style="margin-top: 1rem;margin-bottom: 1rem;"/>
<h4>{{__('admin.meals')}}</h4>
<table style="width: 100%;">
    <thead>
        <tr style="padding: 6px;font-size: 16px;background-color: #eef0f1;">
            <th style="padding: 6px;"> {{__('admin.quantity')}}</th>
            <th style="padding: 6px;"> {{__('admin.meal')}}</th>
            <th style="padding: 6px;"> {{__('admin.price')}}</th>
            <th style="padding: 6px;"> {{__('admin.total_price')}}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->getOrderMeals as $key1=> $order_meal)
        <tr style="border-bottom: 1px solid black;">
            <td>{{$order_meal->quantity}}</td>
            <td>
                @if($order_meal->size_id != null && $order_meal->size_id != '')
                    <h5>{{ (App::getLocale() == 'en')?$order_meal->getMeal->title_en:$order_meal->getMeal->title_ar }} </h5>
                    @if($order_meal->getMealSize && $order_meal->getMealSize->getSize)
                    <p>( {{ (App::getLocale() == 'en')?$order_meal->getMealSize->getSize->title_en:$order_meal->getMealSize->getSize->title_ar }} )</p>                                                    @endif
                @else
                <h5>{{ (App::getLocale() == 'en')?$order_meal->getMeal->title_en:$order_meal->getMeal->title_ar }}</h5>
                @endif
            
                @if(count($order_meal->getOrderMealChoices) > 0)
                    @foreach($order_meal->getOrderMealChoices as $sub_choice)
                        <p>{{ (App::getLocale() == 'en')?$sub_choice->getSubChoice->title_en:$sub_choice->getSubChoice->title_ar}}</p>
                    @endforeach
                @endif
            </td>
            <td>{{ $order_meal->primary_price }} {{ __('home.EGP') }}</td>
            <td>{{ $order_meal->total_price }} {{ __('home.EGP') }}</td>
        </tr>
        @endforeach

    </tbody>
</table>
<h4 style="margin-top: 1rem;margin-bottom: 1rem;">{{__('admin.price_details')}}</h4>
<table>
    <tr>
        <td><b>{{ __('admin.primary_price') }}</b> : {{ $order->primary_price }} {{ __('home.EGP') }}</td>
    </tr>
    @if($order->service_charge_cost != null && $order->service_charge_cost != '' && $order->service_charge_cost > 0)
    <tr>
        <td><b>{{ __('admin.service_charge_cost') }}</b> : +{{ $order->service_charge_cost }} {{ __('home.EGP') }}</td>
    </tr>
    @endif
    
    @if($order->vat_cost != null && $order->vat_cost != '' && $order->vat_cost > 0)
    <tr>
        <td><b>{{ __('admin.vat_cost') }}</b> : +{{ $order->vat_cost }} {{ __('home.EGP') }}</td>
    </tr>
    @endif
    
    @if($order->delivery_cost != null && $order->delivery_cost != '' && $order->delivery_cost > 0)
    <tr>
        <td><b>{{ __('admin.delivery_cost') }}</b> : +{{ $order->delivery_cost }} {{ __('home.EGP') }}</td>
    </tr>
    @endif
    
    @if($order->offer_discount != null && $order->offer_discount != '' && $order->offer_discount > 0)
    <tr>
        <td><b>{{ __('admin.offer_discount') }}</b> : -{{ $order->offer_discount }} {{ __('home.EGP') }}</td>
    </tr>
    @endif
    @if($order->wallet_discount != null && $order->wallet_discount != '' && $order->wallet_discount > 0)
    <tr>
        <td><b>{{ __('admin.wallet_discount') }}</b> : -{{ $order->wallet_discount }} {{ __('home.EGP') }} ({{ $order->point_discount }} {{ trans('home.point') }})</td>
    </tr>
    @endif
    <tr>
        <td><b>{{ __('admin.net_price') }}</b> : {{ $order->net_price }} {{ __('home.EGP') }}</td>
    </tr>
    
</table>