@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('menu') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{ route('menu') }}"/>
@endsection

@section('title')
    {{ trans('home.menu') }}
@endsection

@section('content')
  
    <div class="breadcrumb-area ">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <ul class="breadcrumb w-100 d-flex">
                        <li><a href="{{url('/')}}">{{trans('home.Home')}}</a></li>
                        <li class="active">{{trans('home.Menu')}}
                        </li>
                    </ul>
                </div>
                <div class="col-lg-6">
                      
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Meals ============================================= -->
    <section class="meals_section tb-space">
        <div class="container">
            <div class="row">
                @if(isset($menus) && count($menus) > 0)
                
                <div class="container mt-4">
                
                    <!-- Nav Tabs -->
                    <ul class="nav nav-tabs menu_list" id="menuTabs" role="tablist">
                        @foreach($menus as $menuKey => $menu)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $menuKey == 0 ? 'active' : '' }}" id="tab-{{$menuKey}}-tab" data-bs-toggle="tab" data-bs-target="#tab-{{$menuKey}}" type="button" role="tab" aria-controls="tab-{{$menuKey}}" aria-selected="{{ $menuKey == 0 ? 'true' : 'false' }}">
                                    {{ App::getLocale() == 'en' ? $menu->title_en : $menu->title_ar }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                
                    <!-- Tab Content -->
                    <div class="tab-content mt-3" id="menuTabsContent">
                        
                        @foreach($menus as $menuKey => $menu)
                        <div class="tab-pane fade {{ $menuKey == 0 ? 'show active' : '' }}" id="tab-{{$menuKey}}" role="tabpanel" aria-labelledby="tab-{{$menuKey}}-tab">
                            @if(isset($meals[$menu->id]))
                            <div class="row">
                                @foreach($meals[$menu->id] as $meal)
                                <div class="col-md-4">
                                    <div class="item">
                                        <div class="card product_card">
                                            <a href="{{ route('show_meal',$meal->id) }}">
                                                <div class="card-img">
                                                    @if($meal->image)
                                                        <img src="{{ url('uploads/meals/source') }}/{{ $meal->image }}" alt="">
                                                    @else
                                                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                                                    @endif
                                                </div>
                                            </a>
                                            <div class="card-body ">
                                                <h5 class="product_name"> {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }} </h5>
                                                <p class="product_desc">
                                                    {{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}
                                                </p>
                                                <div class=" d-flex justify-content-between align-items-center">
                                                    <div class="product_price">
                                                        @php
                                                            $meal_price = $meal->meal_price;
                                                        @endphp
                                                        
                                                        <div class="price_box mt-3">
                                                            @if($meal_price['discount_price'] > 0)
                                                            <h2 class=" current_price"> {{ $meal_price['meal_discount_price'] }} <del>{{ $meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</h2>
                                                            @else
                                                            <h2 class=" current_price">{{ $meal_price['meal_price'] }} {{ trans('home.EGP') }}</h2>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="">
                                                        @if(!empty(\Cookie::get('branch_id')) && $branch != null && $branch != ' ')
                                                
                                                        <button class="quantityBtn add_to_cart" data-mealid="{{ $meal->id }}" data-branchid="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}">
                                                            <i class="fa fa-plus" aria-hidden="true"></i>
                                                        </button>
                                                        @else
                                                        <p class="mb-0 fz-16">{{ trans('home.must_choose_branch_first') }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                
                                            </div>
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
                                    <button type="button" class="btn main_btn" id="add_to_cart_btn">{{ trans('home.add_to_cart') }}</button>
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
                                <button type="button" class="btn main_btn" data-bs-dismiss="modal">{{ trans('home.ok') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                @endif
                
            </div>
        </div>
    </section>
    <!-- End Meals -->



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
            success:function(data)
            {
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
    
    $('.add_to_cart').on('click',function(){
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