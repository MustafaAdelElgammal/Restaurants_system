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

@section('style')
    <style>
        .product-card .main-btn.add_to_cart{
            width: 40%;
            margin-left: 60%;
        }
    </style>
@endsection
    
@section('content')

    @if($menus != null && count($menus) > 0)
    <section id="products">
        <div class="container">
            
           
            <div class="section-title mt-3">
                <h2>{{ trans('home.menu') }}</h2>
            </div>
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                @foreach($menus as $key => $home_menu)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ ($key == 0)?'active':'' }}" id="menu-tab{{ $key }}" data-bs-toggle="tab" data-bs-target="#menu-tab-pane{{ $key }}" type="button" role="tab" aria-controls="menu-tab-pane{{ $key }}" aria-selected="true">
                        {{ (App::getLocale() == 'en')?$home_menu->title_en:$home_menu->title_ar }}
                    </button>
                </li>
                @endforeach
            </ul>
            <div class="tab-content" id="myTabContent">
                @foreach($menus as $key => $home_menu)
                <div class="tab-pane fade {{ ($key == 0)?'show active':'' }}" id="menu-tab-pane{{ $key }}" role="tabpanel" aria-labelledby="menu-tab{{ $key }}" tabindex="0">
                    <div class="owl owl-carousel owl-products">
                        @foreach($home_menu->getMeals as $meal)
                        <div class="item">
                            <a role="button" class="add_to_cart" data-mealid="{{ $meal->id }}" data-branchid="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}">
                                <div class="card product-card">
                                    <img class="product-icons" src="{{ asset('Design2/images/icons/malky.png') }}">
                                    <div class="card-img">
                                        @if($meal->image)
                                            <img src="{{ url('uploads/meals/source') }}/{{$meal->image}}" alt="">
                                        @else
                                            <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                                        @endif 
                                    </div>
                                    <div class="card-body">
                                        <h5 class="product-name">
                                            {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}
                                        </h5>
                                        <p class="product-details">
                                            {{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}
                                        </p>
                                        <p class="product-price mt-2">
                                            @if($meal->has_sizes == 1 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0)
                                           <!--<h1 class="section_title text-center my-4">{{trans('home.Size :')}}</h1>-->
        
                                            <div class="row">
                                            
                        
                                                @foreach($meal->getMealSizes as $key => $meal_size)
                        
                                                    @php
                                                        $meal_size_price = $meal->getMealSizePrice($meal_size->size_id);
                                                    @endphp
                                                @if($meal_size_price['discount_price'] > 0)
                                                <div class="col-12">
                                                   <div class="mb-2">
                                                            {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                                                        
                                                            (<span> {{ $meal_size_price['meal_size_discount_price'] }} <del>{{
                                                                    $meal_size_price['meal_size_price'] }}</del> {{ trans('home.EGP') }} </span>)
                                                    </div>
                                                </div>
                                            
                                                @else
                                                 <div class="col-12">
                                                   <div class="">
                                                            {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                                                            
                                                            (<span> {{ $meal_size_price['meal_size_price'] }} {{ trans('home.EGP') }} </span>)
                                                    </div>
                                                </div>
                                                @endif
                        
                                                @endforeach
                                            </div>
                                            @else
                                            <div class="price_box mt-3">
                                                @if($meal->meal_price['discount_price'] > 0)
                                            
                                                <h2 class=" current_price"> {{ $meal->meal_price['meal_discount_price']
                                                    }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</h2>
                                                @else
                                                <h2 class=" current_price"> {{ $meal->meal_price['meal_price'] }} {{
                                                    trans('home.EGP') }}</h2>
                                                @endif
                        
                                            </div>
                                            @endif
                                        </p>
                                        @if(!empty(\Cookie::get('branch_id')) && $branch != null && $branch != ' ')

                                        <button class="btn main-btn add_to_cart mt-2" data-mealid="{{ $meal->id }}" data-branchid="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}">
                                            {{ __('home.add_to_cart') }}
                                        </button>
                                        @else
                                            <p class="mb-0 fz-16">{{ trans('home.must_choose_branch_first') }}</p>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- Modal -->
    <div class="modal fade" id="meal_modal" tabindex="-1" aria-labelledby="meal_modal_label" aria-hidden="true">
        <div class="modal-dialog" style="max-width:70%">
            <div class="modal-content">
                
                <div class="modal-header">
                    <h5 class="modal-title" id="meal_modal_label">{{ trans('home.meal_details') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body" id="meal_details">
                    
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ trans('home.cancel') }}</button>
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
    <div class="modal fade" id="msg_modal" tabindex="-1" aria-labelledby="msg_modal_label" aria-hidden="true">
        <div class="modal-dialog" >
            <div class="modal-content">
                
                <div class="modal-header">
                    <h5 class="modal-title" id="meal_modal_label">{{ trans('home.alert_msg') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body" id="msg_details">
                    
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">{{ trans('home.ok') }}</button>
                </div>
                
            </div>
        </div>
    </div>
    @endif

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