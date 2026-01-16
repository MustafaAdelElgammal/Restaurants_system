
	
@if($cart != null && $cart != '')
<div class="card custom-card">
	<div class="card-header custom-card-header">
		<h6 class="card-title mb-0">{{ trans('home.cart') }} {{ $cart->id }}</h6>
	</div>
	<div class="card-body h-100" >
        <input type="hidden" value="{{ $cart->id }}" name="cart_id" />
        
        <div class="row">
            
            @foreach($cart->getCartMeals as $cart_meal)
            <div class="col-md-12">
                <table class="table mt-3 cart-table">
                    <tbody>
                        <tr>
                            <td class="text-right"><b>{{(App::getLocale() == 'en')?$cart_meal->meal_title_en:$cart_meal->meal_title_ar}}</b></td>
                            <td class="text-left">{{ $cart_meal->quantity }}</td>
                        </tr>
                        <tr>
                            <td class="text-right">
                                @if($cart_meal->size_id != null && $cart_meal->size_id != ' ' )
                                <b>{{ (App::getLocale() == 'en')?$cart_meal->getMealSize->getSize->title_en :$cart_meal->getMealSize->getSize->title_ar }}</b>
                                @endif
                            </td>
                            <td class="text-left">
                                {{ $cart_meal->price }} {{ trans('home.EGP') }}
                            </td>
                        </tr>
                        @if($cart_meal->getCartMealChoices != null && count($cart_meal->getCartMealChoices) > 0)
                            @foreach($cart_meal->getCartMealChoices as $cart_meal_choice)
                            <tr>
                                <td class="text-right"><b>{{ (App::getLocale() == 'en')?$cart_meal_choice->sub_choice_title_en:$cart_meal_choice->sub_choice_title_ar }}</b></td>
                                <td class="text-left">{{ $cart_meal_choice->price }}  {{ trans('home.EGP') }}</td>
                            </tr>
                            @endforeach
                        @endif
                        <tr>
                            <td class="text-right"><b>{{ trans('admin.total_price') }}</b></td>
                            <td class="text-left">{{ $cart_meal->total_price }}  {{ trans('home.EGP') }}</td>
                        </tr>
                    </tbody>
                </table>
                    
                <div class="w-100 text-center">
                    <button type="button" class="btn btn-danger delete-item" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">{{ trans('admin.delete') }}</button>
                </div>
            </div>
            @endforeach
            <table class="table mt-3 cart-table">
                <tbody>
                    <tr>
                        <td class="text-right">{{ trans('admin.primary_price') }}</td>
                        <td class="text-left">{{ $cart->primary_price }}</td>
                    </tr>
                    @if($cart->delivery_cost != null && $cart->delivery_cost > 0)
                    <tr>
                        <td class="text-right">{{ trans('admin.delivery_cost') }}</td>
                        <td class="text-left">+{{ $cart->delivery_cost }}</td>
                    </tr>
                    @endif
                    @if($cart->vat_cost != null && $cart->vat_cost > 0)
                    <tr>
                        <td class="text-right">{{ trans('admin.vat_cost') }}</td>
                        <td class="text-left">+{{ $cart->vat_cost }}</td>
                    </tr>
                    @endif
                    @if($cart->service_charge_cost != null && $cart->service_charge_cost > 0)
                    <tr>
                        <td class="text-right">{{ trans('admin.service_charge_cost') }}</td>
                        <td class="text-left">+{{ $cart->service_charge_cost }}</td>
                    </tr>
                    @endif
                    @if($cart->offer_discount != null && $cart->offer_discount > 0)
                    <tr>
                        <td class="text-right">{{ trans('admin.offer_discount') }}</td>
                        <td class="text-left">-{{ $cart->offer_discount }}</td>
                    </tr>
                    @endif
                    @if($cart->wallet_discount != null && $cart->wallet_discount > 0)
                    <tr>
                        <td class="text-right">{{ trans('home.wallet_discount') }}</td>
                        <td class="text-left">-{{ $cart->wallet_discount }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="text-right">{{ trans('admin.total_price') }}</td>
                        <td class="text-left">{{ $cart->net_price }}</td>
                    </tr>
                    
                </tbody>
            </table>
            
            <div class="col-md-12"><hr/></div>
            <input type="hidden" value="1" name="payment_method_id" id="payment_method_id" />
            <div class="form-group col-md-12">
                <label for="special_requests">{{ trans('admin.special_requests') }}</label>
                <textarea class="form-control" name="special_requests" rows="5"></textarea>
            </div>
            
            <div class="d-flex col-md-12">
                <button class="btn ripple btn-primary w-50 m-auto" type="button" id="new-order-btn">إنهاء الطلب</button>
                @if($cart->order_type == 'dine_in')
                <button class="btn ripple btn-info w-50" type="button" id="save_finish_later" data-cartid="{{ $cart->id }}">حفظ وإنهاء لاحقا</button>
                @endif
            </div>
        </div>
	</div>
</div>
@endif
