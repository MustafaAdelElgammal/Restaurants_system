@extends('website::layouts.'.$layout_view_name)

@section('meta')
<meta name="robots" content="noindex">
<meta name="description" content="{{ $configration->meta_desc }}" />
<meta name="keywords" content="{{ $configration->meta_key }}">
<meta property="og:url" content="{{ route('checkout') }}" />
<meta property="og:type" content="article" />
<meta property="og:title" content="{{ $configration->name }}" />
<meta property="og:description" content="{{$configration->meta_desc}}" />
<meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" />
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $configration->name }}">
<meta name="twitter:description" content="{{$configration->meta_desc}}">
<meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
<link rel="canonical" href="{{route('checkout')}}" />
@endsection

@section('style')
<style>
    .select2.select2-container {
        width: 100% !important;
    }

    .choose-branches {
        margin-top: 25px;
    }
    .choose-branches h4 {
        margin-top: 15px;
    }
    
    .btn-outline-dark {
        background-color: transparent;
        color: black;
        border: 2px solid black;
    }
</style>
@endsection

@section('title')
{{ trans('home.checkout') }}
@endsection

@section('content')

    <!-- Start Breadcrumb ============================================= -->
    <div class="breadcrumb-area shadow text-center dark bg-fixed text-light"
        style="background-image: url({{ asset('uploads/configuration/source') }}/{{ $configration->home_image }});">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{ trans('home.checkout') }}</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{route('home')}}"><i class="fas fa-home"></i> {{ trans('home.Home') }}</a></li>
                        <li class="active">{{ trans('home.checkout') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->
    
    <!-- Start cart============================================= -->
    <div class="cart">
        <div class="container-fluid">
            <form action="{{ route('finishOrder') }}" method="POST">
                @csrf
                <input type="hidden" value="{{ $cart->id }}" name="cart_id"  />
                    
                <div class="row">
                    <div class="col-md-12 choose-branches text-center">
                        @include(('website::'.$layout_view_name.'.components.change_branches'))
                    </div>
                    @if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0)
                    
                        @if(session()->has('error_msg'))
                        <div class="col-md-12">
                            <div class="alert alert-danger" id="alert_msg" role="alert">
                                <i class="fa fa-exclamation-triangle" aria-hidden="true"></i> {{ session()->pull('error_msg') }}
                            </div>
                        </div>
                        @endif
                        
                        @if($errors->any())
                        <div class="col-md-12">
                            <div class="alert alert-danger" id="alert_msg" role="alert">
                                <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                                @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    <div class="col-lg-8 col-md-12">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                @foreach($cart->getCartMeals as $cart_meal)
                                <tr>
                                    <td>
                                        <div class="meal-img">
                                            <img src="{{ url('uploads/meals/source') }}/{{ $cart_meal->getMeal->image }}" alt="{{ (App::getLocale() == 'en')?$cart_meal->meal_title_en:$cart_meal->meal_title_ar }}">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="meal-name">
                                            <h5>{{ (App::getLocale() == 'en')?$cart_meal->meal_title_en:$cart_meal->meal_title_ar }}</h5>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="Quantity">
                                            <div class="qty-input">
                                                <input class="product-qty" type="number" disabled min="1" step="1" value="{{ $cart_meal->quantity }}">
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td>
                                        <div class="meal-price">
                                            <h5>{{ $cart_meal->total_price}} {{ trans('home.EGP') }}</h5>
                                        </div>
                                    </td>
                                    
                                  </tr>
                                @endforeach
    
                            </table>
                        </div>
                        <hr/>
                        
                        @if($addresses != null && count($addresses) > 0)
                        
                        <div class="row" style="margin-top: 15px">
                            <div class="col-md-12 form-group">
                                <h3>{{ __('home.addresses') }}</h3>
                            </div>
                            <div class="col-md-12 form-group" id="addresses_div">
                                <p>{{ __('home.select_from_your_addresses') }}</p>
                                <select class="form-control select2" name="user_address_id" id="user_address_id">
                                    <option></option>
                                    @foreach($addresses as $address)
                                    <option value="{{ $address->id }}">
                                        {{ (App::getLocale() == 'en')?$address->getArea->name_en:$address->getArea->name_ar }} - 
                                        @if($address->sub_region != null && $address->sub_region != '')
                                        {{ $address->sub_region }}  
                                        @endif
                                        @if($address->street != null && $address->street != '')
                                        {{ $address->street }}  
                                        @endif
                                        @if($address->special_sign != null && $address->special_sign != '')
                                        {{ $address->special_sign }}  
                                        @endif
                                        @if($address->building_number != null && $address->building_number != '')
                                        {{ $address->building_number }}  
                                        @endif
                                        @if($address->floor_number != null && $address->floor_number != '')
                                        {{ $address->floor_number }}  
                                        @endif
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12 form-group">
                                <button class="btn btn-theme effect btn-md" type="button" id="add_address_btn">{{ __('home.add_new_address') }}</button>
                            </div>
                        </div>
                        @endif
                        <div class="row" id="add_address_div" style="display:{{ ($addresses != null && count($addresses) > 0)?'none':'block' }}">
                                <div class="form-group col-md-12">
                                    <h3>{{ __('home.add_new_address') }}</h3>
                                </div>
                                <div class="col-md-12">
                                    <h4>
                                        {{trans('home.Select Delivery Location')}}
                                
                                        <!-- Button to open modal -->
                                        <a class="btn btn-theme effect btn-md" data-toggle="modal" href="#deliveryBranchModal">
                                            {{trans('home.Select on Map')}}
                                        </a>
                                    </h4>
                                    <!-- Show result or selected branch -->
                                    <div class="mt-3">
                                        <h6 id="selectedBranch">
                                            @if(\Cookie::get('branch_id'))
                                                {{ trans('home.branch') }} : {{ (App::getLocale() == 'en') ? $branch->title_en : $branch->title_ar }}
                                            @else
                                                {{trans('home.No branch selected')}}
                                            @endif
                                        </h6>
                                        
                                        @if(\Cookie::get('area_id'))
                                            <input type="hidden" name="area_id" id="area_id" value="{{ $area->id }}">
                                            <h6>{{ trans('home.area') }} : {{ (App::getLocale() == 'en') ? $area->name_en : $area->name_ar}}</h6>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="form-group col-md-4">
                                    <label for="street">{{ __('home.street') }} <span style="color:red;font-size: 20px;">*</span></label>
                                    <input type="text" name="street" id="street" class="form-control address_input" placeholder="{{ __('home.street') }}" />
                                </div>
                                
                                <div class="form-group col-md-4">
                                    <label for="main_phone">{{ __('home.phone') }} 1 <span style="color:red;font-size: 20px;">*</span></label>
                                    <input type="text" name="main_phone" value="{{ Auth::user()->mobile }}" id="main_phone" class="form-control address_input" placeholder="{{ __('home.phone') }} 1" />
                                </div>
                                
                                <div class="form-group col-md-4">
                                    <label for="phone">{{ __('home.phone') }} 2 <span style="color:red;font-size: 20px;">*</span></label>
                                    <input type="text" name="phone" id="phone" class="form-control address_input" placeholder="{{ __('home.phone') }} 2" />
                                </div>
                                
                                <div class="form-group col-md-4">
                                    <label for="building_number">{{ __('home.building_number') }}</label>
                                    <input type="text" name="building_number" id="building_number" class="form-control address_input" placeholder="{{ __('home.building_number') }}" />
                                </div>
                                
                                <div class="form-group col-md-4">
                                    <label for="floor_number">{{ __('home.floor_number') }}</label>
                                    <input type="text" name="floor_number" id="floor_number" class="form-control address_input" placeholder="{{ __('home.floor_number') }}" />
                                </div>
                                
                                <div class="form-group col-md-4">
                                    <label for="apartment_number">{{ __('home.apartment_number') }}</label>
                                    <input type="text" name="apartment_number" id="apartment_number" class="form-control address_input" placeholder="{{ __('home.apartment_number') }}" />
                                </div>
                                
                                <div class="form-group col-md-6">
                                    <label for="special_sign">{{ __('home.special_sign') }}</label>
                                    <textarea class="form-control address_input" name="special_sign" id="special_sign"></textarea>
                                </div>
                                
                                <div class="form-group col-md-6">
                                    <label for="extra_info">{{ __('home.extra_info') }}</label>
                                    <textarea class="form-control address_input" name="extra_info" id="extra_info"></textarea>
                                </div>
                                
                            </div>
                        
                        <hr/>
                        
                        <div class="row" style="margin-top: 15px">
                            <div class="col-md-12 form-group">
                                <h3>{{ __('home.payment_methods') }}</h3>
                            </div>
                            <div class="col-md-12" id="addresses_div">
                                <div class="form-group">
                                    <p>{{ __('home.select_payment_mthod') }}</p>
                                    @foreach($payment_methods as $payment_method)
                                    <div class="form-control" style="height: 50px;">
                                        <input type="radio" value="{{ $payment_method->id }}" required name="payment_method_id" id="payment_method{{ $payment_method->id }}">
                                        <label for="payment_method{{ $payment_method->id }}">
                                            @if($payment_method->image != null && $payment_method->image != '')
                                            <img src="{{ url('uploads/payment_methods/source') }}/{{ $payment_method->image }}" width="50"/>
                                            @endif
                                            {{ (App::getlocale() == 'en')?$payment_method->title_en:$payment_method->title_ar }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <hr/>
                        <div class="row" style="margin-top: 15px">
                            <div class="col-md-12 form-group">
                                <h3>{{ __('home.special_requests') }}</h3>
                                
                                <textarea class="form-control" name="special_requests" placeholder="{{ __('home.special_requests') }}" cols="30" rows="10"></textarea>
                            </div>
                            
                            @php
                                if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) || ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0) || ($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount > 0)){
                                    $order_total = $cart->net_price;
                                }else{
                                    $order_total = $cart->total_price;
                                }
                            @endphp
                            
                            @if($user->total_balance > 0 && !($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount > 0))
                            <div class="col-md-12 form-group" style="display: block ruby;font-size: larger;">
                                <input type="checkbox" name="wallet_discount" value="{{ $user->total_balance }}" id="use_wallet_discount">
                                <label for="use_wallet_discount">
                                    @if($user->total_balance > $order_total)
                                    {{ trans('home.use_your_points') }} ({{ (int)($order_total / $setting->point_value) }} {{ trans('home.point') }}) {{ trans('home.get_discount') }} ({{ number_format($order_total,2) }} {{ __('home.EGP') }})
                                    @else
                                    {{ trans('home.use_your_points') }} ({{ (int)$user->total_points }} {{ trans('home.point') }}) {{ trans('home.get_discount') }} ({{ number_format($user->total_balance,2) }} {{ __('home.EGP') }})
                                    @endif
                                </label>
                            </div>
                            @endif
                            
                            @php
                                $open = \Carbon\Carbon::parse($branch->open_time);
                                $close = \Carbon\Carbon::parse($branch->close_time);
                                $selectedDate = \Carbon\Carbon::today();
                                $now = \Carbon\Carbon::now();
                            
                                if ($selectedDate->isToday()) {
                                    $start = $now->greaterThan($open) ? $now->copy()->ceilMinute(30) : $open;
                                } else {
                                    $start = $open->copy();
                                }
                            
                                $end = $close->copy();
                            @endphp
                            
                            <div class="col-md-12 form-group">
                                <button type="button" id="normalOrderBtn" class="btn btn-dark">
                                    {{ trans('home.Order Now') }}
                                </button>
                                @if($package->pre_order_status == 1)
                                    @if($setting-> pre_order == 1)
                                        <button type="button" id="preOrderBtn" class="btn btn-outline-dark">
                                            {{ trans('home.Pre Order') }}
                                        </button>
                                        @if($setting->pre_order_text_status == 1 && $setting->pre_order_text != null)
                                        <button type="button" id="preOrderBtn1" class="btn btn-outline-dark">
                                            {{ trans('home.Pre Order text') }}
                                        </button>
                                        @endif
                                    @endif
                                @endif
                            </div>
                            
                            <div class="col-md-12 form-group" id="preorderDateWrapper" style="display: none;">
                                @if($setting->date_time_order == 1)
    
                                <label for="preorder_date" class="form-label">{{ trans('home.select date') }}</label>
                                <input type="date" id="preorder_date" name="order_date" class="form-control">
                                <label for="order_time" class="form-label">{{trans('home.select time')}}</label>
                                <select name="order_time" id="order_time" class="form-select">
                                    @for ($time = $start->copy(); $time <= $end; $time->addMinutes(30))
                                        <option value="{{ $time->format('H:i') }}">
                                            {{ $time->format('h:i A') }}
                                        </option>
                                    @endfor
                                </select>
                            
                                <small class="text-muted d-block mt-1">
                                    {{trans('home.avaliable between')}} 
                                    <strong>{{ $open->format('h:i A') }}</strong>
                                    {{trans('home.and')}} 
                                    
                                    <strong>{{ $close->format('h:i A') }}</strong>
                                </small>
                                    
                                @endif
                            </div>
                            <div id="preorderDateWrapper1" class="col-md-12 form-group" style="display: none;">
                                @if($setting->pre_order_text_status == 1 &&  $setting->pre_order_text != null)
                                <input type="checkbox" name="check_status" id="check_status" value="1" class="form-check-input">
                                <label for="preorder_date" class="form-label">{{ (App::getLocale() == 'en')?$setting->pre_order_text:$setting->pre_order_text_ar }}</label>
                                @endif
                            </div>
                            
                            <div class="col-md-12">
                                <div class="form-group">
                                    @if($cart->total_price >= $setting->minimum_charge)
                                    <button type="submit" class="btn btn-theme effect btn-sm">{{ trans('home.Finish Order') }}</button>
                                    @else    
                                    <h3>{{ trans('home.you must selec item more than or equal ') }} {{ $setting->minimum_charge }}</h3>
                                    @endif
                                </div>
                            </div>
                        </div>    
                    </div>
                    <div class="col-lg-4 col-md-12 total">
                        <h4>{{trans('home.Cart Totals')}}</h4>
                        <div class="card">
                            
                            <div class="d-flex">
                                <div class="title">{{ __('home.primary_price') }}:</div>
                                <div class="price">{{ $cart->primary_price }} {{ __('home.EGP') }}</div>
                            </div>
                            @if($cart->order_type == "delivery")
    
                            <div class="d-flex">
                                <div class="title">{{ __('home.delivery_cost') }}:</div>
                                <div class="price">+{{ $cart->delivery_cost }} {{ __('home.EGP') }}</div>
                            </div>
                            @else
                            <div class="d-flex">
                                <div class="title">{{ __('home.pickup') }}:</div>
                                <div class="price">{{ __('home.pickup from branch') }}</div>
                            </div>
                            
                            @endif
                            <div class="d-flex">
                                <div class="title">{{ __('home.vat_cost') }}:</div>
                                <div class="price">+{{ $cart->vat_cost }} {{ __('home.EGP') }}</div>
                            </div>
                            <div class="d-flex">
                                <div class="title">{{ __('home.service_charge_cost') }}:</div>
                                <div class="price">+{{ $cart->service_charge_cost }} {{ __('home.EGP') }}</div>
                            </div>
                            @if($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount > 0)
                            <div class="d-flex">
                                <div class="title">{{ __('home.wallet_discount') }}:</div>
                                <div class="price">-{{ $cart->wallet_discount }} {{ __('home.EGP') }}</div>
                            </div>
                            @endif
                            @if($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0)
                            <div class="d-flex">
                                <div class="title">{{ __('home.coupon_cost') }}:</div>
                                <div class="price">-{{ $cart->coupon_cost }} {{ __('home.EGP') }}</div>
                            </div>
                            @endif
                            @if($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0)
                            <div class="d-flex">
                                <div class="title">{{ __('home.offer_discount') }}:</div>
                                <div class="price">-{{ $cart->offer_discount }} {{ __('home.EGP') }}</div>
                            </div>
                            @endif
                            
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <h5>{{ __('home.total_price') }}</h5>
                                    <p>{{ __('home.including_vat') }}</p>
                                </div>
                                @if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) || ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0) || ($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount > 0))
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
                    </div>
                    @else
                    <div class="col-md-4">
                        <img src="{{ url('Design1/images/empty_cart.png') }}" width="100%"/>    
                    </div>
                    
                    @endif
                </div>
            </form> 
        </div>
    </div>
    <!-- End cart -->

@endsection

@section('script')
<script>
$(document).ready(function () {
    $('#balance').on('change', function () {
        let form = $('#WalletForm');
        let message = $('#wallet-message');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function (data) {
                if (data.success) {
                    message.text(data.message).removeClass().addClass('text-success mt-2');
                } else {
                    message.text(data.message || 'Something went wrong')
                           .removeClass().addClass('text-danger mt-2');
                }
            },
            error: function (xhr, status, error) {
                message.text('Error: ' + error).removeClass().addClass('text-danger mt-2');
            }
        });
    });
});
</script>

<script>
    $('#use_wallet_discount').on('change',function(){
        if(confirm('{{ trans('home.are_you_sure?') }}')){
            var cart_id = {{ $cart->id }};

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                }
            });
            $.ajax({
                url: "{{ route('addwalletdiscount') }}",
                type: 'POST',
                data: {
                    cart_id:cart_id
                },
                success: function(data) {
                    location.reload();
                }
            });
        }
    });
    $('#branch_id').on('change',function(){
        $('#change_branch_form').submit();
    });
    
    @if($addresses != null && count($addresses) > 0)
    $('#add_address_btn').on('click',function(){
        if($('#add_address_div').css('display') == 'block'){
            $('#add_address_div').attr('style','display:none');
            //$('#user_address_id').attr('disabled',false);
            
            //$('.address_input').attr('disabled',true);
            
            $('.address_input').val('');
            
            $('#region_id').trigger('change');
            $('#area_id').trigger('change');
        }else{
            $('#add_address_div').attr('style','display:block');
            //$('#user_address_id').attr('disabled',true);
            
            $('#user_address_id').val('');
            $('#user_address_id').trigger('change');
            //$('.address_input').attr('disabled',false);
        }
    });
    
    $('#user_address_id').select2({
        'placeholder':'{{ __('home.select_address') }}',
    });
    @endif
    
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const preBtn = document.getElementById('preOrderBtn');
        const preBtn1 = document.getElementById('preOrderBtn1');
        const normalBtn = document.getElementById('normalOrderBtn');
        const preorderDateWrapper = document.getElementById('preorderDateWrapper');
        const preorderDateWrapper1 = document.getElementById('preorderDateWrapper1');
        const preorderDateInput = document.getElementById('preorder_date');
        const finishWrapper = document.getElementById('finishWrapper');

        const today = new Date();
        const tomorrow = new Date(today);
        tomorrow.setDate(today.getDate());
        preorderDateInput.min = tomorrow.toISOString().split('T')[0];

        preBtn.addEventListener('click', function () {
            preorderDateWrapper.style.display = 'block';
            preorderDateWrapper1.style.display = 'none';
            
            // finishWrapper.style.display = 'block';

            preBtn.classList.add('btn-dark');
            preBtn.classList.remove('btn-outline-dark');
            preBtn1.classList.add('btn-outline-dark');
            preBtn1.classList.remove('btn-dark');
            normalBtn.classList.remove('btn-dark');
            normalBtn.classList.add('btn-outline-dark');
        });

        normalBtn.addEventListener('click', function () {
            preorderDateWrapper.style.display = 'none';
            preorderDateWrapper1.style.display = 'none';
            // finishWrapper.style.display = 'block';

            normalBtn.classList.add('btn-dark');
            normalBtn.classList.remove('btn-outline-dark');
            preBtn.classList.remove('btn-dark');
            preBtn.classList.add('btn-outline-dark');
            preBtn1.classList.remove('btn-dark');
            preBtn1.classList.add('btn-outline-dark');
        });
        preBtn1.addEventListener('click', function () {
            preorderDateWrapper.style.display = 'none';
            preorderDateWrapper1.style.display = 'block';
            // finishWrapper.style.display = 'block';

            normalBtn.classList.add('btn-outline-dark');
            normalBtn.classList.remove('btn-dark');
            preBtn.classList.remove('btn-dark');
            preBtn.classList.add('btn-outline-dark');
            preBtn1.classList.remove('btn-outline-dark');
            preBtn1.classList.add('btn-dark');
        });
    });
</script>

@endsection