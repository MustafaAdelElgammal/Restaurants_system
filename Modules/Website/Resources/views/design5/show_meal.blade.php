@extends('website::layouts.'.$layout_view_name)

@section('meta')
<meta name="robots" content="noindex">
<meta name="description" content="{{ $meal->description_en }} {{ $meal->description_ar }}" />
<meta name="keywords" content="{{ $meal->title_en }} {{ $meal->title_ar }}">
<meta property="og:url" content="{{ route('show_meal',$meal->id) }}" />
<meta property="og:type" content="article" />
<meta property="og:title" content="{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}" />
<meta property="og:description" content="{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}" />
<meta property="og:image" content="{{ url('uploads/meals/source') }}/{{$meal->image}}" />
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}">
<meta name="twitter:description" content="{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}">
<meta name="twitter:image" content="{{ url('uploads/meals/source') }}/{{$meal->image}}">
<link rel="canonical" href="{{ route('show_meal',$meal->id) }}" />
@endsection

@section('title')
{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}
@endsection

@section('content')

<!-- Start Breadcrumb 
    ============================================= -->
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
            </div>
  
            <div class="row mt-4">
                <div class="col-lg-2 col-md-4">
                    @if($meal->image)
                        <img src="{{ url('uploads/meals/source') }}/{{ $meal->image }}" alt="{{(App::getLocale() == 'en')?$meal->title_en:$meal->title_ar}}" class="meal_image pr">
                    @else
                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                    @endif
                </div>
                <div class="col-lg-6 col-md-8">
                    <h3 class="meal_title">{{(App::getLocale() == 'en')?$meal->title_en:$meal->title_ar}}</h3>
                    <p class="meal_text">{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}</p>
                    @if($meal->has_sizes == 0 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0)

                    <div class="text-white fz-20 text-bold mb-3">
                                    @if($meal->meal_price['discount_price'] > 0)
                                
                                    <h2 class=" current_price mb-0">{{ __('home.price') }} : {{ $meal->meal_price['meal_discount_price']
                                        }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</h2>
                                    @else
                                    <h2 class=" current_price mb-0">{{ __('home.price') }} : {{ $meal->meal_price['meal_price'] }} {{
                                        trans('home.EGP') }}</h2>
                                    @endif
            
                    </div>
                    @endif
                
                </div>
                   
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Meals ============================================= -->
    <section class="meals_section tb-space">
        <div class="container">
                <form action="{{ route('addToCart') }}" id="add_to_cart_from" method="POST">
                    @csrf
                    <input type="hidden" value="{{ $meal->id }}" name="meal_id" />
                    <input type="hidden" value="1" name="quantity" />
                    <input type="hidden" value="{{ (\Cookie::get('order_type') !== null)?\Cookie::get('order_type'):'delivery' }}" name="order_type" id="order_type"  />
                    <input type="hidden" value="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}" name="branch_id" /> 
            <div class="row justify-content-center">
            @if($meal->has_sizes == 1 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0)
                <div class="col-md-10">
              
                    <div class="add_address_wrapper mb-4"> 
                        <div class="row mb-3">
                            <div class="col-lg-12 col-md-12">
                                   <h1 class="section_title text-center my-4">{{trans('home.Size :')}}</h1>

                                <div class="row">
                                    
            
                                    @foreach($meal->getMealSizes as $key => $meal_size)
            
                                    @php
                                    $meal_size_price = $meal->getMealSizePrice($meal_size->size_id);
                                    @endphp
                                    @if($meal_size_price['discount_price'] > 0)
                                    <div class="col-md-6">
                                       <div class="form_check extras_checkbox">
                                            <input class="form-check-input meal_size"
                                                data-sizeprice="{{ $meal_size_price['meal_size_discount_price'] }}" type="radio"
                                                id="meal_size_{{ $meal_size->id }}" {{ ($key==0)?'checked':'' }} name="size_id"
                                                value="{{ $meal_size->id }}">
                                            <label class="form-check-label" for="meal_size_{{ $meal_size->id }}">
                                                {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                                            
                                                (<span> {{ $meal_size_price['meal_size_discount_price'] }} <del>{{
                                                        $meal_size_price['meal_size_price'] }}</del> {{ trans('home.EGP') }} </span>)
                                            </label>
                                        </div>
                                    </div>
                                
                                    @else
                                     <div class="col-md-6">
                                       <div class="form_check extras_checkbox">
                                            <input class="form-check-input meal_size"
                                                data-sizeprice="{{ $meal_size_price['meal_size_price'] }}" type="radio"
                                                id="meal_size_{{ $meal_size->id }}" {{ ($key==0)?'checked':'' }} name="size_id"
                                                value="{{ $meal_size->id }}">
                                            <label class="form-check-label" for="meal_size_{{ $meal_size->id }}">
                                                {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                                                
                                                (<span> {{ $meal_size_price['meal_size_price'] }} {{ trans('home.EGP') }} </span>)
                                            </label>
                                        </div>
                                    </div>
                                    @endif
            
                                    @endforeach
                                </div>
                            </div>
                        </div>
        

                </div>
            @endif    
                <div class="col-12">
                    <div class="add_address_wrapper mb-4"> 
                        <div class="row mb-3">
                            <div class="col-12">
                                @if($meal->getMealChoices != null && count($meal->getMealChoices) > 0)
                                <h1 class="section_title text-center mb-4">{{trans('home.choices')}} :</h1>
    
                                        @foreach($meal->getMealChoices as $key => $meal_choice)
                                        <div >
                                            <h5 class=" text-center my-4">
                                                {{ (App::getLocale() == 'en')?$meal_choice->title_en:$meal_choice->title_ar }}
                                                ( <span>
                                                    @if($meal_choice->pivot->min >= 1)
                                                    {{trans('home.maximum_select').' '.$meal_choice->pivot->max . ' '.trans('home.item')}}
                                                    @else
                                                    {{trans('home.optional')}}
                                                    @endif
                                                </span> )
                                            </h5>
                                        </div>
                                            <div class="col-md-12">
                                                    <div class="row">
                                                        @foreach($meal_choice->getMealSubChoices() as $meal_subChoice)
                    
                                                        @if($meal_choice->pivot->max == 1)
                                                        <div class="col-md-6">
                                                            <div class="form_check extras_checkbox">
                                                                <input 
                                                                    data-choiceprice="{{ $meal_subChoice->price }}" type="radio"
                                                                    id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}"
                                                                    value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]"
                                                                  class="form-check-input meal_subchoice choices{{$meal_choice->id}}" />
                                                                <label class="form-check-label"
                                                                    for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}">
                                                                    {{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}
                                                                    @if($meal_subChoice->price > 0)
                                                                  
                                                                    <span>{{$meal_subChoice->price.' '.trans('home.EGP')}}</span>
                                                                    @endif
                                                                </label>
                                                            </div>
                                                        </div>
                                                        @else
                                                        <div class="col-md-6">
                                                            <div class="form_check extras_checkbox">
                                                                <input 
                                                                    data-choiceprice="{{ $meal_subChoice->price }}" type="checkbox"
                                                                    id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}"
                                                                    value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]"
                                                                    class="form-check-input meal_subchoice choices{{$meal_choice->id}}" />
                                                                <label class="form-check-label"
                                                                    for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" class="form-check-label">
                                                                    {{(App::getLocale() ==
                                                                    'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}
                                                                    @if($meal_subChoice->price > 0)
                                                                 
                                                                    <span>{{$meal_subChoice->price.' '.trans('home.EGP')}}</span>
                                                                    @endif
                                                                </label>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        @endforeach
                                                    </div>
                                            </div>
                                     
                                        @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
               
  
                </div>
            

            </div>
            <div class="row">
              <div class="col-12 d-flex justify-content-center my-5">
                        {{--@if(\Cookie::get('branch_id') !== null || ($branches != null && count($branches) == 1))--}}
                        @if(!empty(\Cookie::get('branch_id')) && $branch != null && $branch != ' ')
                                <button class="btn total_price d-flex justify-content-center align-items-center auto_width" type="submit">
                                    <img src="{{ asset('Design1/images/icons/cart.png') }}" class="pr-2">
                                    @if($meal->meal_price['discount_price'] > 0)
                                        {{ __('home.price') }} : {{ $meal->meal_price['meal_discount_price']}} 
                                                    <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}
                                    @else
                                        {{ __('home.price') }} : {{ $meal->meal_price['meal_price'] }} {{trans('home.EGP') }}
                                    @endif

                                </button>
                        @else
                        <a class="btn total_price d-flex justify-content-center align-items-center auto_width" href="#change_branch_form">
                            {{ trans('home.select_branch') }}
                            <img src="{{ asset('Design1/images/icons/cart.png') }}"  class="pr-2">
                                                    @if($meal->meal_price['discount_price'] > 0)
                                            {{ __('home.price') }} : {{ $meal->meal_price['meal_discount_price']
                                                }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}
                                            @else
                                            {{ __('home.price') }} : {{ $meal->meal_price['meal_price'] }} {{
                                                trans('home.EGP') }}
                                            @endif

                        </a>
                        @endif
                    <!--<div class="total_price d-flex justify-content-center align-items-center">-->
                    <!--    <div class="badge_count d-flex justify-content-center align-items-center">2</div>-->
                    <!--    <img src="./assets/img/icons/bxs_cart2.png" alt="" class="pr-2">-->
                    <!--</div>-->
                </div>
                </form>
            </div>
        </div>
    </section>
@if($package->cross_selling_status == 1)
 @if($best_sales_meals != null && count($best_sales_meals) > 0)

    <!-- Start Meals ============================================= -->
    <section class="meals_section tb-space">
        <div class="container">
            <div class="row">
                <div class="col-12 d-flex justify-content-between mb-3">
                    <h2 class="section_title">
                        {{trans('home.Additional')}}
                    </h2>
                    <a href="{{route('menu')}}" class="view_more">{{trans('home.View more')}}</a>
                </div>
                @foreach($best_sales_meals as $meal)
                <div class="col-md-4">
                    <div class="item">
                        <div class="card product_card">
                            <a href="{{ route('show_meal',$meal->id) }}">
                                <div class="card-img">
                                    @if($meal->image)
                                        <img src="{{ url('uploads/meals/source') }}/{{ (App::getLocale() == 'en')?$meal->best_sales_image_en:$meal->best_sales_image_ar }}" alt="">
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
                                <div class=" d-flex justify-content-between">
                                    <div class="product_price">
                                        {{$meal->price}} {{trans('home.EGP')}}</div>
                                    <div class="">
                                        <!--<button class="quantityBtn" data-bs-toggle="modal"-->
                                        <!--    data-bs-target="#mealDetailsModal-{{$meal->id}}">-->
                                        <!--    <i class="fa fa-plus" aria-hidden="true"></i>-->
                                        <!--</button>-->
                                        @if(!empty(\Cookie::get('branch_id')))
                                        <button class="quantityBtn" data-bs-toggle="modal"
                                            data-bs-target="#mealDetailsModal-{{$meal->id}}">
                                            <i class="fa fa-plus" aria-hidden="true"></i>
                                        </button>
                                        @else
                                        <p>must choose branch First</p>
                                        @endif


                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                @foreach($best_sales_meals as $meal)
                <!-- Modal -->
                <div class="modal fade restorant_modal" id="mealDetailsModal-{{$meal->id}}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content shadow">
                            <div class="meal-data">
                                <div class="item_data d-flex px-0">
                                    @if($meal->image)
                                         <img src="{{ url('uploads/meals/source') }}/{{ (App::getLocale() == 'en')?$meal->best_sales_image_en:$meal->best_sales_image_ar }}" alt="meal image">
                                    @else
                                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                                    @endif
            
                                    <div class="mt-3">
                                        <h2 class="mb-2">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</h2>
                                        <p>{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}</p>
                                        
                                    </div>
                                </div>
                                
                                <form action="{{ route('addToCart') }}" id="add_to_cart_from" method="POST">
                                    @csrf
                                    <input type="hidden" value="{{ $meal->id }}" name="meal_id" id="meal_id"  />
                                    <input type="hidden"
                                        value="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}"
                                        name="branch_id" />

                                    <div class="quantity1 mb-3">
                                        <div class="num-block">
                                           <div class="d-flex justify-content-between align-items-center">
                                                <div class="num-in d-flex">
                                               
                                                <button class="qty-minus minus dis d-flex justify-content-center align-items-center" type="button" data-mealid="{{ $meal->id }}">
                                                    <i class="fas fa-minus"></i></button>

                                                <input type="number" class="form-control quantity in-num" value="1" min="1" max="10" name="quantity" id="quantity" data-mealid="{{ $meal->id }}" />
                                                
                                                <button class="  qty-plus plus  d-flex justify-content-center align-items-center" type="button" data-mealid="{{ $meal->id }}">
                                                    <i class="fas fa-plus"></i></button>
                                            </div>
                                             
                                                <div class="show_price price" id="show_price">
                                                    <p class="mb-0">
                                                       0 {{trans('home.EGP')}} 
                                                    </p>
                                                </div>
                                                </div>
                                        </div>
                                    </div>
                                    <div class="accordion" id="accordionExample">
                                        @if($meal->getMealChoices != null && count($meal->getMealChoices) > 0)
                                            @foreach($meal->getMealChoices as $key => $meal_choice)
                                            <div class="accordion-item mb-3">
                                                <h2 class="accordion-header" id="headingOne">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#collapse-{{$meal_choice->id}}" aria-expanded="true" aria-controls="collapse-{{$meal_choice->id}}">
                                                        {{ (App::getLocale() == 'en')?$meal_choice->title_en:$meal_choice->title_ar }}
                                                        ( <span>
                                                            @if($meal_choice->pivot->min >= 1)
                                                            {{trans('home.maximum_select').' '.$meal_choice->pivot->max . ' '.trans('home.item')}}
                                                            @else
                                                            {{trans('home.optional')}}
                                                            @endif
                                                        </span> ):</button>
                                                </h2>
                                                <div id="collapse-{{$meal_choice->id}}" class="accordion-collapse collapse show"
                                                    aria-labelledby="heading-{{$meal_choice->id}}" data-bs-parent="#accordionExample">
                                                    <div class="accordion-body pt-0">
                                                        <div class="d-flex flex-wrap">
                                                            @foreach($meal_choice->getMealSubChoices() as $meal_subChoice)
                                                                @if($meal_choice->pivot->max == 1)

                                                                    <label class="radio-card">
                                                                        <input data-choiceprice="{{ $meal_subChoice->price }}" type="radio"
                                                                                id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}"
                                                                                value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]"
                                                                                class="choices{{$meal_choice->id}}">
                                                                        <span class="custom-radio"></span>
                                                                        <span class="radio-label">
                                                                            {{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}
                                                                            @if($meal_subChoice->price > 0)
                                                                                <br />
                                                                                <span>{{$meal_subChoice->price.' '.trans('home.EGP')}}</span>
                                                                            @endif
                                                                        </span> 
                                                                    </label>
                                                                @else
                                                                    <!--<label class="radio-card">-->
                                                                    <!--    <input data-choiceprice="{{ $meal_subChoice->price }}" type="checkbox"-->
                                                                    <!--            id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}"-->
                                                                    <!--            value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]"-->
                                                                    <!--            class="choices{{$meal_choice->id}}">-->
                                                                    <!--    <span class="radio-label">-->
                                                                    <!--        {{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}-->
                                                                    <!--        @if($meal_subChoice->price > 0)-->
                                                                                
                                                                    <!--            <span>{{$meal_subChoice->price.' '.trans('home.EGP')}}</span>-->
                                                                    <!--        @endif-->
                                                                    <!--    </span>-->
                                                                    <!--</label>-->
                                                                <div class="form_check check_modal radio-card">
                                                                    <input class="form-check-input" data-choiceprice="{{ $meal_subChoice->price }}" type="checkbox"
                                                                             id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}"
                                                                                value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]"
                                                                                class="choices{{$meal_choice->id}}">
                                                                    <label class="form-check-label" for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" >
                                                                        <!--<div>{{$meal_subChoice->price.' '.trans('home.EGP')}}</div>-->
                                                                              <span class="">
                                                                            {{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}
                                                                            @if($meal_subChoice->price > 0)
                                                                                
                                                                                <span>{{$meal_subChoice->price.' '.trans('home.EGP')}}</span>
                                                                            @endif
                                                                        </span>
                                                                    </label>
                                                                </div>
                                                                
                                                                @endif
                                                            @endforeach
                                                            
                                                            
                
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        @endif
                                        @if($meal->has_sizes == 1 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0)
                                            
                                            <div class="accordion-item mb-3">
                                                <h2 class="accordion-header" id="headingTwo">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                        {{trans('home.Size :')}}</button>
                                                    </button>
                                                </h2>
                                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                                    data-bs-parent="#accordionExample">
                                                    <div class="accordion-body pb-0">
                                                        <div class="d-flex flex-wrap">
                                                            @foreach($meal->getMealSizes as $key => $meal_size)
    
                                                                @php
                                                                    $meal_size_price = $meal->getMealSizePrice($meal_size->size_id);
                                                                @endphp
                                                                @if($meal_size_price['discount_price'] > 0)
                                                                    <label class="radio-card">
                                                                        <input data-sizeprice="{{ $meal_size_price['meal_size_discount_price'] }}" type="radio"
                                                                            id="meal_size_{{ $meal_size->id }}" {{ ($key==0)?'checked':'' }} name="size_id"
                                                                            value="{{ $meal_size->id }}">
                                                                        <span class="custom-radio" ></span>
                                                                        <span class="radio-label" for="meal_size_{{ $meal_size->id }}">
                                                                            {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                                                                            
                                                                            (<span> {{ $meal_size_price['meal_size_discount_price'] }} <del>{{
                                                                                    $meal_size_price['meal_size_price'] }}</del> {{ trans('home.EGP') }} </span>)
                                                                        </span>
                                                                    </label>
                                                                @else
                                                                    <label class="radio-card">
                                                                        <input data-sizeprice="{{ $meal_size_price['meal_size_discount_price'] }}" type="radio"
                                                                            id="meal_size_{{ $meal_size->id }}" {{ ($key==0)?'checked':'' }} name="size_id"
                                                                            value="{{ $meal_size->id }}">
                                                                        <span class="custom-radio" ></span>
                                                                        <span class="radio-label" for="meal_size_{{ $meal_size->id }}">
                                                                            {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                                                                         
                                                                            (<span> {{ $meal_size_price['meal_size_price'] }} {{ trans('home.EGP') }} </span>)
        
                                                                        </span>
                                                                    </label>
                                                                
                                                                @endif
                                                            @endforeach    
                
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        @else
                                            @if($meal->meal_price['discount_price'] > 0)
                                            {{ __('home.price') }} : {{ $meal->meal_price['meal_discount_price']
                                                }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}
                                            @else
                                            {{ __('home.price') }} : {{ $meal->meal_price['meal_price'] }} {{
                                                trans('home.EGP') }}
                                            @endif
                                        @endif
                                        <button type="submit" class="btn main_btn ">{{trans('home.Checkout')}}</button>
                                        
                                    </div>
            
            
                                    <div class="meal-btn my-4">
                                    </div>
                                </form>  
                            </div>
                        </div>
                    </div>
                </div>
                            
                @endforeach
                
            </div>
        </div>
    </section>
    <!-- End Meals -->
    @endif
@endif










@endsection

@section('script')

<script>
    $('#branch_id').on('change',function(){
        $('#change_branch_form').submit();
    });
    
    
    let best_sales_meals = @json($best_sales_meals);
    
    let mealId;
    
    function changeprice(mealId, quan){
    let meal = best_sales_meals.find(m => m.id === mealId);
    if(meal){
        let price = meal.price;
        // let price = (meal.meal_price.discount_price > 0) 
        //     ? meal.meal_price.meal_discount_price 
        //     : meal.meal_price.meal_price;

        let new_price = quan * price;
        // $('#show_price').html(new_price);
         $('#show_price').val(new_price);

    }
}

$('#quantity').on('change', function(){
    let quan   = parseInt($(this).val()) || 1;
    $('#quantity').val(quan); // تحديث الـ input
    changeprice(mealId, quan);
});

$('.qty-minus').on('click', function(){
     mealId = $(this).data('mealid');
    let $input = $('.quantity[data-mealid="'+mealId+'"]');
    let qty = parseInt($input.val()) || 1;
     if(qty == 1){
          $input.closest(".num-block").find(".minus").addClass("dis");
    }

    if(qty > 1){
        qty = qty - 1;
        // $('#quantity').val(qty).trigger('change');
        $input.val(qty).trigger('change');


    }
   
});

$('.qty-plus').on('click', function(){
    mealId = $(this).data('mealid');
    // let qty = parseInt($('#quantity').val()) || 1;
    let $input = $('.quantity[data-mealid="'+mealId+'"]');
    let qty = parseInt($input.val()) || 1;

    if(qty < 10){
        qty = qty + 1;
        // $('#quantity').val(qty).trigger('change');
         $input.val(qty).trigger('change');
          $input.closest(".num-block").find(".minus").removeClass("dis");
    }
});

</script>


@endsection