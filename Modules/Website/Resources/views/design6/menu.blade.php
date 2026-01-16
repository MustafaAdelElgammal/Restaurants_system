@extends('website::layouts.'.$layout_view_name)

@section('meta')
<meta name="robots" content="noindex">
<meta name="description" content="{{ $configration->meta_desc }}" />
<meta name="keywords" content="{{ $configration->meta_key }}">
<meta property="og:url" content="{{ route('menu') }}" />
<meta property="og:type" content="article" />
<meta property="og:title" content="{{ $configration->name }}" />
<meta property="og:description" content="{{$configration->meta_desc}}" />
<meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" />
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $configration->name }}">
<meta name="twitter:description" content="{{$configration->meta_desc}}">
<meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
<link rel="canonical" href="{{ route('menu') }}" />
@endsection

@section('title')
{{ trans('home.menu') }}
@endsection

@section('content')

<main>
    <section>
        <div class="container py-5">
            <div class="row">
                @if($setting->add_to_cart_status == 1)
                <div class="col-lg-12">
                    @include(('website::'.$layout_view_name.'.components.change_branches'))
                </div>
                <!-- PRODUCTS -->
                @endif
                <div class="col-lg-12">
                    <!-- Tabs -->
                    <ul class="nav menu-tabs mb-4 w-100" role="tablist" style="max-height: 95px;overflow-x: scroll;display: block ruby;">

                        @foreach($menus as $menuKey => $menu)
                        <li class="nav-item ms-1 me-1" style="width: unset;">
                            <button class="nav-link {{ $menuKey == 0 ? 'active' : '' }}" id="tab-{{$menuKey}}-tab" data-bs-toggle="tab" data-bs-target="#tab-{{$menuKey}}" type="button" role="tab" aria-controls="tab-{{$menuKey}}" aria-selected="{{ $menuKey == 0 ? 'true' : 'false' }}">
                                {{ App::getLocale() == 'en' ? $menu->title_en : $menu->title_ar }}
                            </button>
                        </li>
                        @endforeach
                    </ul>


                    <div class="tab-content">

                        @foreach($menus as $menuKey => $menu)
                        <div class="tab-pane fade {{ $menuKey == 0 ? 'show active' : '' }}" id="tab-{{$menuKey}}" role="tabpanel" aria-labelledby="tab-{{$menuKey}}-tab">
                            @if(isset($meals[$menu->id]))

                            <div class="row g-4 justify-content-center">
                                @foreach($meals[$menu->id] as $meal)
                                <div class="col-lg-3 col-md-4 mt-10">
                                    <div class="food-card">
                                        <a href="{{ route('show_meal',$meal->id) }}">
                                             @if($meal->image)
                                                <img src="{{ url('uploads/meals/source') }}/{{ $meal->image }}" alt="meal image" class="food-img">
                                            @else
                                                <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="" >
                                            @endif 
                                        </a>
                                        <h6 class="food-title">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</h6>
                                        <p class="food-desc">{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}</p>
                                        <div class="food-footer">
                                            @php
                                            $meal_price = $meal->meal_price;
                                            @endphp
                                            @if($meal_price['discount_price'] > 0)
                                            <span class="price"> {{ $meal_price['meal_discount_price'] }} <del>{{ $meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</span>
                                            @else
                                            <span class="price">{{ $meal_price['meal_price'] }} {{ trans('home.EGP') }}</span>
                                            @endif

                                            {{--<a href="#" class="btn main-btn btn-cart">Add to cart</a>--}}
                                            @if($setting->add_to_cart_status == 1)
                                                @if(!empty(\Cookie::get('branch_id')) && $branch != null && $branch != ' ')
                                                
                                                    <button class="btn main-btn btn-cart quantityBtn addToCart" data-mealid="{{ $meal->id }}" data-branchid="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}">
                                                         {{ trans('home.add to cart') }}
                                                    </button>
                                                @else
                                                    <p class="mb-0 fz-16">{{ trans('home.must_choose_branch_first') }}</p>
                                                @endif
                                            @else
                                            <a href="{{ route('show_meal',$meal->id) }}" class="btn main-btn btn-cart">
                                                {{ trans('home.more_details') }}
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>

                        @endforeach

                    </div>
                </div>
                  <!-- Modal -->
                <div class="modal fade restorant_modal" id="meal_modal" tabindex="-1" aria-labelledby="meal_modal_label" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content shadow">
                            <div class="meal-data" id="meal_details">
                                
                            </div>
                            
                            <div class="modal-footer">
                                @if($branch != null && $branch != '')
                                    @if($branch->availability)
                                    <button type="button" class="btn main-btn" id="add_to_cart_btn">{{ trans('home.add_to_cart') }}</button>
                                    @else
                                    <p class="w-100 text-center">({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} : {{ $branch->availability_msg }})</p>
                                    @endif
                                @else
                                <p class="w-100 text-center">{{ trans('home.must choose branch First') }}</p>
                                @endif
                            </div>
                            
                        </div>
                    </div>
                </div>
                
                <!-- Modal -->
                <div class="modal fade restorant_modal" id="msg_modal" tabindex="-1" aria-labelledby="msg_modal_label" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content shadow">
                            <div class="meal-data" id="msg_details">
                                
                            </div>
                            
                            <div class="modal-footer">
                                <button type="button" class="btn main-btn" data-bs-dismiss="modal">{{ trans('home.ok') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{--
                <div class="col-lg-3">

                    <div class="side-card">
                        <h6>Your address</h6>
                        <div class="address-box">
                            <img src="./images/mdi_location.png" alt="">
                            <input type="text" placeholder="Enter delivery address">
                        </div>
                    </div>

                    <div class="side-card">
                        <h6>Your Order</h6>
                        <hr>
                        <div class="small mb-1">1× Appetizer 3 (450g) <span class="float-end">400EGP</span></div>
                        <hr>
                        <div class="mb-2"><span class="bold">Delivery</span> <span class="float-end bold">FREE</span>
                        </div>
                        <div class="mb-2"><span class="bold">Total</span><span class="float-end bold">400EGP</span>
                        </div>
                        <a href="#" class="btn main-btn mt-4 w-100">Go to checkout
                            <i class="fas fa-chevron-right px-3"></i>
                        </a>
                        <small class="d-block text-center mt-2 t_coupon">I have a coupon</small>
                    </div>

                </div>--}}
            </div>
        </div>
    </section>


</main>



@endsection

@section('script')

<script>
   
    
    $('#add_to_cart_btn').on('click',function(){
        var form = $('#add_to_cart_from');
        var form_action = form.attr('action');
        var form_data = form.serialize();
        
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            }
        });
        $.ajax({
            url:form_action,
            type:'POST',
            data:form_data,
            success:function(data){
                if(data.type == 'error'){
                    $('#meal_details #alert_msg').attr('style','display:block');
                    $('#meal_details #alert_msg .message').html(data.message);
                }else{
                    $('#meal_details #alert_msg').attr('style','display:none');
                    $('#meal_modal').modal('hide');
                    $('#msg_details').html('<h5>'+data.message+'</h5>');
                    $('#msg_modal').modal('show');
                        
                    $('#cart_total_price_show').html(data.cart_total_price+' {{ trans('home.EGP') }}');
                    $('.cart_items_count_show').html(data.cart_item_count);
                }
                console.log(data);
            }
        });
    });
    
    $('.addToCart').on('click',function(){
        var meal_id = $(this).data('mealid');
        var branch_id = $(this).data('branchid');
        if(branch_id != null && branch_id != ''){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                }
            });
            $.ajax({
                url:"{{ route('getMealDetails') }}",
                type:'post',
                data:{meal_id:meal_id,branch_id:branch_id},
                success:function(data)
                {
                    $('#meal_details').html(data.html);
                    $('#meal_modal').modal('show');
                }
            });
        }else{
            $('#branch_id').select2('focus');
            $('#branch_id').select2('open');
        }
    });
    
</script>
@endsection