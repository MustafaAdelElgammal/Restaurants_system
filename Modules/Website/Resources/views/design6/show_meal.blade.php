@extends('website::layouts.'.$layout_view_name)

@section('meta')
<meta name="robots" content="noindex">
<meta name="description" content="{{ $meal->description_en }} {{ $meal->description_ar }}" />
<meta name="keywords" content="{{ $meal->title_en }} {{ $meal->title_ar }}">
<meta property="og:url" content="{{ route('show_meal',$meal->id) }}" />
<meta property="og:type" content="article" />
<meta property="og:title" content="{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}" />
<meta property="og:description"
    content="{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}" />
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

<main>
    <section class="header_wrap">
        <div class="container">

            <div class="row ">
                @if($setting->add_to_cart_status == 1)
                <div class="col-lg-12">
                    @include(('website::'.$layout_view_name.'.components.change_branches'))
                </div>
                @endif
                <div class="col-lg-4 col-md-4">
                    @if($meal->image)
                        <img src="{{ url('uploads/meals/source') }}/{{ $meal->image }}" alt="meal image" class="meal_image">
                    @else
                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                    @endif    

                </div>
                <div class="col-lg-4 col-md-8">
                    <h3 class="meal_title my-4 "> {{(App::getLocale() == 'en')?$meal->title_en:$meal->title_ar}} </h3>
                    @if($meal->has_sizes == 0 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0)
                        @if($meal->meal_price['discount_price'] > 0)
                        <p class="meal_price">{{ __('home.price') }} : {{ $meal->meal_price['meal_discount_price'] }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</p>
                        @else
                        <p class="meal_price">{{ __('home.price') }} : {{ $meal->meal_price['meal_price'] }} {{trans('home.EGP') }}</p>
                        @endif
                    @else
                    <p class="meal_price">{{ __('home.price') }} : {{ $meal->meal_price['meal_price'] }}
                        {{trans('home.EGP') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <section class="meals_section tb-space">
        <div class="container">
            <form action="{{ route('addToCart') }}" id="add_to_cart_from" method="POST">
                @csrf
                <input type="hidden" value="{{ $meal->id }}" name="meal_id" />
                <input type="hidden" value="1" name="quantity" />
                <input type="hidden" value="{{ (\Cookie::get('order_type') !== null)?\Cookie::get('order_type'):'delivery' }}" name="order_type" id="order_type"  />
                <input type="hidden" value="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}" name="branch_id" /> 
                
                <div class="row justify-content-center">
                    
                    <div class="col-md-10">
                        @if($meal->has_sizes == 1 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0)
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
                                        <div class="col-md-4">
                                            <div class="form_check extras_checkbox">
                                                @if($setting->add_to_cart_status == 1)
                                                <input class="form-check-input meal_size" data-sizeprice="{{ $meal_size_price['meal_size_discount_price'] }}" type="radio" id="meal_size_{{ $meal_size->id }}" {{ ($key==0)?'checked':'' }} name="size_id" value="{{ $meal_size->id }}">
                                                @endif
                                                <label class="form-check-label" for="meal_size_{{ $meal_size->id }}">
                                                    {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                                                    (<span> {{ $meal_size_price['meal_size_discount_price'] }} <del>{{ $meal_size_price['meal_size_price'] }}</del> {{ trans('home.EGP') }} </span>)
                                                </label>
                                            </div>
                                        </div>
                                        @else
                                        <div class="col-md-4">
                                            <div class="form_check extras_checkbox">
                                                @if($setting->add_to_cart_status == 1)
                                                <input class="form-check-input meal_size" data-sizeprice="{{ $meal_size_price['meal_size_price'] }}" type="radio" id="meal_size_{{ $meal_size->id }}" {{ ($key==0)?'checked':'' }} name="size_id" value="{{ $meal_size->id }}">
                                                @endif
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
                                        <div>
                                            <h5 class=" text-center my-4">
                                                {{ (App::getLocale() ==
                                                'en')?$meal_choice->title_en:$meal_choice->title_ar }}
                                                ( <span>
                                                    @if($meal_choice->pivot->min >= 1)
                                                    {{trans('home.maximum_select').' '.$meal_choice->pivot->max . '
                                                    '.trans('home.item')}}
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
                                                <div class="col-md-4">
                                                    <div class="form_check extras_checkbox">
                                                        @if($setting->add_to_cart_status == 1)
                                                        <input data-choiceprice="{{ $meal_subChoice->price }}"
                                                            type="radio"
                                                            id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}"
                                                            value="{{$meal_subChoice->id}}"
                                                            name="choices[{{$meal_choice->id}}][]"
                                                            class="form-check-input meal_subchoice choices{{$meal_choice->id}}" />
                                                        @endif
                                                        <label class="form-check-label"
                                                            for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}">
                                                            {{(App::getLocale() ==
                                                            'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}
                                                            @if($meal_subChoice->price > 0)
    
                                                            <span>{{$meal_subChoice->price.'
                                                                '.trans('home.EGP')}}</span>
                                                            @endif
                                                        </label>
                                                    </div>
                                                </div>
                                                @else
                                                <div class="col-md-4">
                                                    <div class="form_check extras_checkbox">
                                                        @if($setting->add_to_cart_status == 1)
                                                        <input data-choiceprice="{{ $meal_subChoice->price }}" type="checkbox" id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]" class="form-check-input meal_subchoice choices{{$meal_choice->id}}" />
                                                        @endif
                                                        <label class="form-check-label" for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" class="form-check-label">
                                                            {{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}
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
                
                    <div class="row  justify-content-end">
                        <div class="col-md-3">
                            @if($setting->add_to_cart_status == 1)
                                @if(!empty(\Cookie::get('branch_id')) && $branch != null && $branch != ' ')
                                <button class="btn  rounded-3 main-btn add_to_cart  w-100" type="submit">
                                    <img src="{{ asset('Design1/images/icons/cart.png') }}" class="pr-2">
                                    {{ trans('home.add to cart') }}
                                </button>
                                @else
                                <a class="btn  rounded-3 main-btn add_to_cart  w-100" href="#change_branch_form">
                                    {{ trans('home.select_branch') }}
                                    <img src="{{ asset('Design1/images/icons/cart.png') }}" class="pr-2"> 
                                </a>
                                @endif
                            @else
                            <a class="btn  rounded-3 main-btn w-100" href="tel: +2{{ $setting->phone1 }}">
                                {{ trans('home.call_us_on') }} {{ $setting->phone1 }}
                                 
                            </a>
                            @endif
                        </div>
                    </div>
                
                </div>
            </form
        </div>
    </section>

</main>



@endsection

@section('script')

<script>
    $('#branch_id').on('change', function () {
        $('#change_branch_form').submit();
    });
</script>


@endsection