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
@section('style')

<style>
    .choose-branches {
        margin-top: 25px;
    }
    .choose-branches h4 {
        margin-top: 15px;
    }
</style>
@endsection

@section('title')
    {{ trans('home.menu') }}
@endsection

@section('content')
    <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area shadow text-center dark bg-fixed text-light" style="background-image: url({{ asset('uploads/configuration/source') }}/{{ $configration->home_image }});">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-3">
                    <ul class="breadcrumb">
                        <li><a href="{{route('home')}}"><i class="fas fa-home"></i> {{ trans('home.home') }}</a></li>
                        <li class="active">{{ trans('home.menu') }}</li>
                    </ul>
                </div>
                
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Food Menu
    ============================================= -->
    <div class="food-menu-area inc-isotop">
        <div class="container">
            <div class="food-menu-area text-center">
                <div class="row">
                    
                    @if($menus && $menus->count())
                    
                    <div class="col-md-12 choose-branches">
                        @include(('website::'.$layout_view_name.'.components.change_branches'))
                    </div>
                    <div class="col-md-12 food-menu-content">
                        <!-- Filter buttons -->
                        <div class="mix-item-menu text-center">
                            @foreach($menus as $menuKey => $menu)
                                <button class="{{ $loop->first ? 'active' : '' }}" data-filter=".cat{{$menuKey}}">
                                    {{ App::getLocale() == 'en' ? $menu->title_en : $menu->title_ar }}
                                </button>
                            @endforeach
                        </div>
    
                        <!-- Meals Grid -->
                        <div class="row text-center masonary">
                            <div id="portfolio-grid" class="menu-lists text-center row">
                                @foreach($menus as $menuKey => $menu)
                                    @foreach($menu->getMeals as $mealKey => $meal)
                                        <div class="item-single pf-item cat{{$menuKey}} col-md-4">
                                            <div class="item">
                                                <div class="thumb">
                                                    <a href="#">
                                                        <img src="{{ url('uploads/meals/source') }}/{{$meal->image}}" alt="{{ $meal->title_en }}">
                                                    </a>
                                                    <div class="price">
                                                        <h5>
                                                            @if($meal->meal_price['discount_price'] > 0)
                                                            {{ $meal->meal_price['meal_discount_price'] }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}
                                                            @else
                                                            {{ $meal->meal_price['meal_price'] }} {{ trans('home.EGP') }}
                                                            @endif
                                                        </h5>
                                                    </div>
                                                </div>
                                                <div class="info">
                                                    <h4><a href="{{ route('show_meal',$meal->id) }}">{{ App::getLocale() == 'en' ? $meal->title_en : $meal->title_ar }}</a></h4>
                                                    <p>{{ Str::limit(App::getLocale() == 'en' ? $meal->description_en : $meal->description_ar, 100) }}</p>
                                                    @if ( \Cookie::get('branch_id') !==null )
    
                                                    <div class="button">
                                                        @if(!empty(\Cookie::get('branch_id')) && $branch != null && $branch != ' ')
                                                        <button href="{{ route('show_meal',$meal->id) }}" class="btn btn-theme effect btn-md add_to_cart" data-mealid="{{ $meal->id }}" data-branchid="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}">
                                                            {{trans('home.add to cart')}}
                                                        </button>
                                                        @else
                                                        <p>{{ trans('home.must_choose_branch_first') }}</p>
                                                        @endif
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endforeach
                            </div>
                        </div>
                        
                    </div>
                    
                    <!-- Modal -->
                    <div class="modal fade" id="meal_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    <h4 class="modal-title">{{trans('home.add to cart')}}</h4>
                                </div>
                                <div class="modal-body" id="meal_details">
                                    
                                </div>
                                
                                <div class="modal-footer">
                                    @if($branch != null && $branch != '')
                                        @if($branch->availability)
                                        <button type="button" class="btn btn-theme effect btn-md" id="add_to_cart_btn">{{ trans('home.add_to_cart') }}</button>
                                        @else
                                        <p>({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} : {{ $branch->availability_msg }})</p>
                                        @endif
                                    @else
                                    <p>{{ trans('home.must choose branch First') }}</p>
                                    @endif
                                    <button type="button" class="btn btn-default" data-dismiss="modal">{{ trans('home.cancel') }}</button>
                                </div>
                                    
                            </div>
                                
                        </div>
                    </div>
                    
                    <!-- Modal -->
                    <div class="modal fade" id="msg_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    <h4 class="modal-title">{{trans('home.add to cart')}}</h4>
                                </div>
                                
                                <div class="modal-body" id="msg_details">
                                    
                                </div>
                                
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">{{ trans('home.ok') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- End Food Menu -->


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