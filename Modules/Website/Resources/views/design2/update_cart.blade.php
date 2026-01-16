@if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0)
<div class="col-md-8">
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th class="cart-th" scope="col">{{ __('home.items') }} <span>{{ $cart_item_count }}</span></th>
                    <th class="text-center" scope="col">{{ __('home.quantity') }}</th>
                    <th class="text-center" scope="col">{{ __('home.total') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart->getCartMeals as $cart_meal)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <img src="{{ url('uploads/meals/source') }}/{{ $cart_meal->getMeal->image }}" alt="...">
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5>{{ (App::getLocale() == 'en')?$cart_meal->meal_title_en:$cart_meal->meal_title_ar }}</h5>
                                @if($cart_meal->getCartMealChoices != null && count($cart_meal->getCartMealChoices) > 0)
                                    @foreach($cart_meal->getCartMealChoices as $cart_meal_choice)
                                    <p>{{ (App::getLocale() == 'en')?$cart_meal_choice->sub_choice_title_en:$cart_meal_choice->sub_choice_title_ar }}</p>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="qty mt-5">
                            <span class="minus" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">-</span>
                            <input type="number" class="count item_quantity" name="qty" value="{{ $cart_meal->quantity }}">
                            <span class="plus" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">+</span>
                        </div>
                    </td>
                    <td><p class="mt-5 price">{{ $cart_meal->total_price }}</p></td>
                    <td>
                        <button class="btn btn-danger mt-5 delete-item" data-itemid="{{ $cart_meal->id }}" type="button" ><i class="fa fa-trash" aria-hidden="true"></i></button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card">
        <h3>{{ __('home.special_requests') }}</h3>
        <textarea class="form-control" name="special_requests" placeholder="{{ __('home.special_requests') }}" cols="30" rows="10"></textarea>
    </div>
</div>
<div class="col-md-4">
    <div class="card total-card">
        <div class="d-flex align-items-center justify-content-between">
            <div class="flex-shrink-0">
              <h5>{{ __('home.primary_price') }}: </h5>
            </div>
            <div class="flex-grow-1 ms-3">
                <p>{{ $cart->primary_price }} {{ __('home.EGP') }}</p>
            </div>
        </div>
        
        <div class="d-flex align-items-center border-bottom-dash">
            <div class="flex-shrink-0">
              <h5>{{ __('home.delivery_cost') }}: </h5>
            </div>
            <div class="flex-grow-1 ms-3">
                <p>{{ $cart->delivery_cost }} {{ __('home.EGP') }}</p>
            </div>
        </div>
        
        <div class="d-flex align-items-center border-bottom-dash">
            <div class="flex-shrink-0">
              <h5>{{ __('home.vat_cost') }}: </h5>
            </div>
            <div class="flex-grow-1 ms-3">
                <p>{{ $cart->vat_cost }} {{ __('home.EGP') }}</p>
            </div>
        </div>
        
        <div class="d-flex align-items-center border-bottom-dash">
            <div class="flex-shrink-0">
              <h5>{{ __('home.service_charge_cost') }}: </h5>
            </div>
            <div class="flex-grow-1 ms-3">
                <p>{{ $cart->service_charge_cost }} {{ __('home.EGP') }}</p>
            </div>
        </div>
        
        @if($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0)
        <div class="d-flex align-items-center border-bottom-dash">
            <div class="flex-shrink-0">
              <h5>{{ __('home.coupon_cost') }}: </h5>
            </div>
            <div class="flex-grow-1 ms-3">
                <p>- {{ $cart->coupon_cost }} {{ __('home.EGP') }}</p>
            </div>
        </div>
        @endif
        @if($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0)
        <div class="d-flex align-items-center border-bottom-dash">
            <div class="flex-shrink-0">
              <h5>{{ __('home.offer_discount') }}: </h5>
            </div>
            <div class="flex-grow-1 ms-3">
                <p>- {{ $cart->offer_discount }} {{ __('home.EGP') }}</p>
            </div>
        </div>
        @endif
        <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <h5>{{ __('home.admin') }}</h5>
              <p>{{ __('home.including_vat') }}</p>
            </div>
            @if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) || ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0))
            <div class="flex-grow-1 ms-3">
                <p class="total-price">{{ $cart->net_price }} {{ __('home.EGP') }}</p>
            </div>
            @else
            <div class="flex-grow-1 ms-3">
                <p class="total-price">{{ $cart->total_price }} {{ __('home.EGP') }}</p>
            </div>
            @endif
        </div>
        
    </div>
    <div class="btns">
        <a class="btn sec-btn" href="{{ route('menu') }}">{{ __('home.add_more_items') }} +</a>
        <a class="btn main-btn" href="#">{{ __('home.checkout') }}</a>
    </div>
    
</div>
@else
<div class="col-md-12">
    <img src="{{ url('Design2/images/backgrounds/empty_cart.jpg') }}" width="100%"/>    
</div>
@endif