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


    <!-- Start head page -->
    <section id="head-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}">{{ trans('home.home') }}</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ trans('home.menu') }}</li>
                </ol>
            </nav>
            <div class="text-center">
                @include(('website::'.$layout_view_name.'.components.change_branch'))
            </div>
        </div>
    </section>
    <!-- End head page -->
    @if($menus != null && count($menus) > 0)
    <!-- Start Menu Nav -->
    <section id="menu-nav">
        <div class="container">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 d-flex" id="myTab" role="tablist">
                @foreach($menus as $key => $menu)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ ($key == 0)?'active':'' }}" id="menu{{$menu->id}}-tab" data-bs-toggle="tab" data-bs-target="#menu{{$menu->id}}" type="button" role="tab" aria-controls="menu{{$menu->id}}" aria-selected="{{ ($key == 0)?'true':'false' }}">{{ (App::getLocale() == 'en')?$menu->title_en:$menu->title_ar }}</button>
                </li>
                @endforeach
            </ul>
        </div>
    </section>
    <!-- End Menu Nav -->
    
    <!-- Start categories -->
    <section id="categories">
        <div class="container nopadding">
            <div class="tab-content" id="myTabContent">
                @foreach($menus as $key => $menu)
                <div class="tab-pane fade {{ ($key == 0)?'show active':'' }}" id="menu{{$menu->id}}" role="tabpanel" aria-labelledby="menu{{$menu->id}}-tab">
                    <div class="row">
                        @foreach($menu->getMeals as $meal)
                        <div class="col-sm-6 col-lg-4">
                            <a role="button" class="add_to_cart" data-mealid="{{ $meal->id }}" data-branchid="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}">
                                <div class="card">
                                    <div class="card-img">
                                        <img src="{{ url('uploads/meals/source') }}/{{$meal->image}}" alt="">
                                    </div>
                                    <div class="card-body">
                                        <h5>{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</h5>
                                        <p>{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}</p>
                                        <div class="price">
                                            @if($meal->meal_price['discount_price'] > 0)
                                            <p>{{ $meal->meal_price['meal_discount_price'] }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</p>
                                            @else
                                            <p>{{ $meal->meal_price['meal_price'] }} {{ trans('home.EGP') }}</p>
                                            @endif
                                        </div>
                                        <div class="add-card">
                                            <a role="button" class="add_to_cart" data-mealid="{{ $meal->id }}" data-branchid="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}">
                                                <img src="{{ asset('Design1/images/icons/add.png') }}" alt="">
                                            </a>
                                        </div>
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
    
    <!-- End categories -->
    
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
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">{{ trans('home.cancel') }}</button>
                    <button type="button" class="btn main-btn" id="add_to_cart_btn">{{ trans('home.add_to_cart') }}</button>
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
                    <button type="button" class="btn main-btn" data-bs-dismiss="modal">{{ trans('home.ok') }}</button>
                </div>
                
            </div>
        </div>
    </div>
    @endif

@endsection

@section('script')

<script>
    $('#branch_id').on('change',function(){
        $('#change_branch_form').submit();
    });
    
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
                    $('#msg_details').html('<p>'+data.message+'</p>');
                    $('#msg_modal').modal('show');
                        
                    $('#cart_total_price_show').html(data.cart_total_price+' {{ trans('home.EGP') }}');
                    $('#cart_items_count_show').html(data.cart_item_count);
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