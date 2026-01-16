@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $meal->description_en }} {{ $meal->description_ar }}"/>
    <meta name="keywords" content="{{ $meal->title_en }} {{ $meal->title_ar }}">
    <meta property="og:url" content="{{ route('show_meal',$meal->id) }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}"/>
    <meta property="og:description" content="{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}"/>
    <meta property="og:image" content="{{ url('uploads/meals/source') }}/{{$meal->image}}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}">
    <meta name="twitter:description" content="{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}">
    <meta name="twitter:image" content="{{ url('uploads/meals/source') }}/{{$meal->image}}">
    <link rel="canonical" href="{{ route('show_meal',$meal->id) }}"/>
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
    {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}
@endsection

@section('content')


<!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area shadow text-center dark bg-fixed text-light" style="background-image: url({{ asset('uploads/configuration/source') }}/{{ $configration->home_image }});">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{ trans('home.meal_details') }}</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{route('home')}}"><i class="fas fa-home"></i> {{ trans('home.home') }}</a></li>
                        <li><a href="{{route('menu')}}">{{ trans('home.menu') }}</a></li>
                        <li class="active">{{ trans('home.meal_details') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start meal 
    ============================================= -->
    <div class="food-menu-area path-less carousel-shadow bg-gray">
        <div class="container">
            <div class="row">
                
                <div class="col-md-12 choose-branches text-center">
                    @include(('website::'.$layout_view_name.'.components.change_branches'))
                </div>
                
                <div class="col-md-4">
                    <div class="meal-img">
                        <img src="{{ url('uploads/meals/source') }}/{{$meal->image}}" alt="{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}">
                    </div>
                </div>
                
                <div class="col-md-8 menu-lists">
                    <div class="info thumb">
                        <form action="{{ route('addToCart') }}" id="add_to_cart_from" method="POST">
                            @csrf
                            <input type="hidden" value="{{ $meal->id }}" name="meal_id" />
                            <input type="hidden" value="{{ (\Cookie::get('order_type') !== null)?\Cookie::get('order_type'):'delivery' }}" name="order_type" id="order_type"  />
                            <input type="hidden" value="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}" name="branch_id" />
                        
                            <h4><a href="#">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</a></h4>
                            <p>{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}</p>
                            <div class="price">
                                @if($meal->meal_price['discount_price'] > 0)
                                    <h5>{{ $meal->meal_price['meal_discount_price'] }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</h5>
                                @else
                                    <h5>{{ $meal->meal_price['meal_price'] }} {{ trans('home.EGP') }}</h5>
                                @endif
                            </div>
                            <div class="quantity" style="margin-bottom: 15px;">
                                <button class="btn btn-primary qty-minus" type="button">-</button>
                                <input class="qty" style="max-width: 100px;" type="number" name="quantity" id="quantity" value="1" readonly>
                                <button class="btn btn-primary qty-plus" type="button">+</button>
                            </div>
                        
                            @if($meal->has_sizes == 1 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0)
                            <div class="panel-group" id="accordion-sizes">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" data-parent="#accordion-sizes" href="#collapse-sizes">
                                                {{ trans('home.choose_from_sizes') }}
                                            </a>
                                        </h4>
                                    </div>
                                    
                                    <div id="collapse-sizes" class="panel-collapse collapse in">
                                        <div class="panel-body" style="padding: 10px;">
                                            @foreach($meal->getMealSizes as $key => $meal_size)
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="meal_size_{{ $meal_size->id }}">
                                                        <input type="radio" id="meal_size_{{ $meal_size->id }}" {{ ($key == 0)?'checked':'' }} name="size_id" value="{{ $meal_size->id }}" >
                                                        {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }} 
                                                        @php
                                                        $meal_size_price = $meal->getMealSizePrice($meal_size->size_id);
                                                        @endphp
                                                        @if($meal_size_price['discount_price'] > 0)
                                                        ({{ $meal_size_price['meal_size_discount_price'] }} <del>{{ $meal_size_price['meal_size_price'] }}</del> {{ trans('home.EGP') }})
                                                        @else
                                                        ({{ $meal_size_price['meal_size_price'] }} {{ trans('home.EGP') }})
                                                        @endif
                                                    </label>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            
                            @if($meal->getMealChoices != null && count($meal->getMealChoices) > 0)
                            <div class="panel-group" id="accordion">
                                @foreach($meal->getMealChoices as $key => $meal_choice)
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h4 class="panel-title text-left">
                                            <a data-toggle="collapse" data-parent="#accordion" href="#collapse{{$meal->id}}_{{ $meal_choice->id }}" style="display: block ruby;">
                                                {{ (App::getLocale() == 'en')?$meal_choice->title_en:$meal_choice->title_ar }}
                                                ( @if($meal_choice->pivot->min >= 1)
                                                    {{trans('home.maximum_select').' '.$meal_choice->pivot->max . ' '.trans('home.item')}}
                                                    @else
                                                    {{trans('home.optional')}}
                                                    @endif
                                                 ) : 
                                                <div class="choices_text" id="choices_text{{ $meal_choice->id }}"></div>
                                            </a>
                                        </h4>
                                    </div>
                                    <div id="collapse{{$meal->id}}_{{ $meal_choice->id }}" class="panel-collapse collapse {{ ($key == 0)?'in':'' }}">
                                        <div class="panel-body" style="padding: 10px;">
                                            <div class="row">
                                                
                                                @foreach($meal_choice->getMealSubChoices() as $meal_subChoice)
                                                
                                                    @if($meal_choice->pivot->max == 1)
                                                    <div class="form-group col-md-4 text-left">
                                                        <label for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" style="display: block ruby;">
                                                            <input type="radio" id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]" class="choices{{$meal_choice->id}}"> 
                                                            <div>{{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}</div>
                                                            @if($meal_subChoice->price > 0)
                                                            <div>{{$meal_subChoice->price.' '.trans('home.EGP')}}</div>
                                                            @endif
                                                        </label>
                                                    </div>
                                                    @else
                                                    <div class="form-group col-md-4 text-left">
                                                        
                                                        <label for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" style="display: block ruby;">
                                                            <input type="checkbox" id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]" class="choices{{$meal_choice->id}}"> 
                                                            <div>{{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}</div>
                                                            @if($meal_subChoice->price > 0)
                                                            <div>{{$meal_subChoice->price.' '.trans('home.EGP')}}</div>
                                                            @endif
                                                        </label>
                                                    </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endif
    

                            <div class="button">
                                @if(\Cookie::get('branch_id') !== null || ($branches != null && count($branches) == 1))
                                <button class="btn btn-theme effect btn-md" type="submit" >{{trans('home.add to cart')}}</button>
                                @else
                                <p>please select branch</p>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @if($best_sales_meals != null && count($best_sales_meals) > 0)
    <!-- Start Food Menu
    ============================================= -->
    <div class="food-menu-area path-less carousel-shadow bg-gray">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <div class="site-heading text-center">
                        <h3>{{ trans('home.additional') }}</h3>
                    </div>
                </div>
                <div class="col-md-12">
        
                    <div class="menu-lists food-menu-carousel owl-carousel owl-theme text-center">
                        @foreach($best_sales_meals as $meal)
                    
                        <div class="item">
                            <div class="thumb">
                                <a href="{{ route('show_meal',$meal->id) }}">
                                    <img src="{{ url('uploads/meals/source') }}/{{ (App::getLocale() == 'en')?$meal->best_sales_image_en:$meal->best_sales_image_ar }}" alt="Thumb">
                                </a>
                                <div class="price">
                                    @if($meal->meal_price['discount_price'] > 0)
                                    <h5>{{ $meal->meal_price['meal_price'] }} <del>{{ $meal->meal_price['meal_discount_price'] }}</del> {{ trans('home.EGP') }}</h5>
                                    @else
                                    <h5>{{ $meal->meal_price['meal_price'] }} {{ trans('home.EGP') }}</h5>
                                    @endif
                                </div>
                            </div>
                            <div class="info">
                                <h4>
                                    <a href="{{ route('show_meal',$meal->id) }}">
                                        {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}
                                    </a>
                                </h4>
                                {{--<span>Mutton / Olive Oil / Salt</span>--}}
                                <p>{!! (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar !!}</p>
                                <div class="button">
                                    <a href="{{ route('show_meal',$meal->id) }}">{{ trans('home.order_now') }}</a>
                                </div>
                            </div>
                        </div>
                    
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Food Menu -->
    @endif

@endsection

@section('script')
<script>
    $('.qty-minus').on('click',function(){
        var qty = parseInt($('.qty').val());
        if(qty > 1){
            $('.qty').val((qty - 1));
        }
    });
    $('.qty-plus').on('click',function(){
        var qty = parseInt($('.qty').val());
        if(qty <= 9){
            $('.qty').val((qty + 1));
        }
    });
                
    @if($meal->getMealChoices != null && count($meal->getMealChoices) > 0)
        @foreach($meal->getMealChoices as $key => $meal_choice)
        $('input.choices{{$meal_choice->id}}').on('change',function(){
            
            var limit{{$meal_choice->id}} = {{$meal_choice->pivot->max}};
            console.log($('input.choices{{$meal_choice->id}}:checked').length);
            var main_div = $(this).parent().parent().parent().parent().parent();
            
            if($('input.choices{{$meal_choice->id}}:checked').length >= limit{{$meal_choice->id}}) {
                main_div.removeClass('in');
                main_div.parent().next().find('.collapse').addClass('in');
            }

            if($('input.choices{{$meal_choice->id}}:checked').length > limit{{$meal_choice->id}}) {
                this.checked = false;
                main_div.removeClass('in');
                main_div.parent().next().find('.collapse').addClass('in');
            }

            var html = '';
            $('input.choices{{$meal_choice->id}}:checked').each(function(){
                html += ' - '+$(this).next().html();
            });
            console.log(html);
            $('#choices_text{{$meal_choice->id}}').html(html);

        });
        @endforeach
    @endif
    </script>
@endsection