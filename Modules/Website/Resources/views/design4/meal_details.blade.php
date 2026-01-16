<div class="item_data d-flex px-0">
        @if($meal->image)
         <img src="{{ url('uploads/meals/source') }}/{{ $meal->image }}" alt="{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}">

        @else
            <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"  alt="">
        @endif 
    <div class="mt-3">
        <h2 class="mb-2">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</h2>
        <p>{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}</p>
    </div>
</div>

<form action="{{ route('addToCart') }}" id="add_to_cart_from" method="POST">
    @csrf
    <input type="hidden" value="{{ $meal->id }}" name="meal_id" id="meal_id"  />
    <input type="hidden" value="{{ (\Cookie::get('order_type') !== null)?\Cookie::get('order_type'):'delivery' }}" name="order_type" id="order_type"  />
    <input type="hidden" value="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}" name="branch_id" />
    
    <div class="alert alert-danger" id="alert_msg" style="display:none;" role="alert">
        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i> <p class="message"></p>
    </div>
    
    <div class="quantity1 mb-3">
        <div class="num-block">
            <div class="d-flex justify-content-between align-items-center">
                <div class="num-in d-flex">
                    <button class="qty-minus minus dis d-flex justify-content-center align-items-center" type="button" data-mealid="{{ $meal->id }}"><i class="fas fa-minus"></i></button>
                    <input type="number" class="form-control quantity in-num" value="1" min="1" max="10" name="quantity" id="quantity" data-mealid="{{ $meal->id }}" />
                    <button class="qty-plus plus  d-flex justify-content-center align-items-center" type="button" data-mealid="{{ $meal->id }}"><i class="fas fa-plus"></i></button>
                </div>
                {{--
                <div class="show_price price" id="show_price">
                    <p class="mb-0">
                       {{$meal->price}} EGP
                    </p>
                </div>
                --}}
            </div>
        </div>
    </div>
    <div class="accordion" id="accordionExample">
        @if($meal->has_sizes == 1 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0)
            <div class="accordion-item mb-3">
                <h2 class="accordion-header" id="headingTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        {{trans('home.Size :')}}</button>
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                    <div class="accordion-body pb-0">
                        <div class="d-flex flex-wrap">
                            @foreach($meal->getMealSizes as $key => $meal_size)

                                @php
                                    $meal_size_price = $meal->getMealSizePrice($meal_size->size_id);
                                @endphp
                                <div class="form_check check_modal radio-card">
                                @if($meal_size_price['discount_price'] > 0)
                                    <input data-sizeprice="{{ $meal_size_price['meal_size_discount_price'] }}" type="radio" id="meal_size_{{ $meal_size->id }}" {{ ($key==0)?'checked':'' }} name="size_id" value="{{ $meal_size->id }}">
                                    <label for="meal_size_{{ $meal_size->id }}">
                                        <span>
                                            {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                                        </span>
                                        <span class="radio-label" for="meal_size_{{ $meal_size->id }}">
                                            (<span> {{ $meal_size_price['meal_size_discount_price'] }} <del>{{ $meal_size_price['meal_size_price'] }}</del> {{ trans('home.EGP') }} </span>)
                                        </span>
                                    </label>
                                @else
                                    <input data-sizeprice="{{ $meal_size_price['meal_size_price'] }}" type="radio" id="meal_size_{{ $meal_size->id }}" {{ ($key==0)?'checked':'' }} name="size_id" value="{{ $meal_size->id }}">
                                    <label for="meal_size_{{ $meal_size->id }}">
                                        <span>
                                            {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                                        </span>
                                        <span class="radio-label" for="meal_size_{{ $meal_size->id }}">
                                            (<span> {{ $meal_size_price['meal_size_price'] }} {{ trans('home.EGP') }} </span>)
                                        </span>
                                    </label>
                                @endif
                                </div>
                            @endforeach    

                        </div>
                    </div>
                </div>
            </div>
        @else
            @php
                $meal_price = $meal->meal_price;
            @endphp
            
            <div class="row">
                <div class="col-md-12">
                    @if($meal_price['discount_price'] > 0)
                    <h5>{{ __('home.price') }} : {{ $meal_price['meal_discount_price'] }} <del>{{ $meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</h5>
                    @else
                    <h5>{{ __('home.price') }} : {{ $meal_price['meal_price'] }} {{ trans('home.EGP') }}</h5>
                    @endif
                </div>
            </div>
        @endif
        @if($package->cross_selling_status == 1)
            @if($meal->getMealChoices != null && count($meal->getMealChoices) > 0)
                @foreach($meal->getMealChoices as $key => $meal_choice) 
                    <div class="accordion-item mb-3">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{$meal_choice->id}}" aria-expanded="true" aria-controls="collapse-{{$meal_choice->id}}">
                                {{ (App::getLocale() == 'en')?$meal_choice->title_en:$meal_choice->title_ar }}
                                ( <span>
                                    @if($meal_choice->pivot->min >= 1)
                                    {{trans('home.maximum_select').' '.$meal_choice->pivot->max . ' '.trans('home.item')}}
                                    @else
                                    {{trans('home.optional')}}
                                    @endif
                                </span> ):
                                <span class="choices_text{{$meal_choice->id}}"></span>
                            </button>
                        </h2>
                        <div id="collapse-{{$meal_choice->id}}" class="accordion-collapse collapse show" aria-labelledby="heading-{{$meal_choice->id}}" data-bs-parent="#accordionExample">
                            <div class="accordion-body ">
                                <div class="d-flex flex-wrap">
                                    @foreach($meal_choice->getMealSubChoices() as $meal_subChoice)
                                        @if($meal_choice->pivot->max == 1)
                                        <div class="form_check check_modal radio-card">
                                            <input data-choiceprice="{{ $meal_subChoice->price }}" type="radio" id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]" class="choices{{$meal_choice->id}}">
                                            <label for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}">
                                                <span class="choice-text">
                                                    {{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}
                                                </span>
                                                @if($meal_subChoice->price > 0)
                                                    <span>{{$meal_subChoice->price.' '.trans('home.EGP')}}</span>
                                                @endif
                                            </label>
                                        </div>
                                        @else
                                        <div class="form_check check_modal radio-card">
                                            <input class="choices{{$meal_choice->id}}" data-choiceprice="{{ $meal_subChoice->price }}" type="checkbox" id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]">
                                            <label for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" >
                                                <span class="choice-text">
                                                    {{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}
                                                </span>
                                                @if($meal_subChoice->price > 0)
                                                    <span>{{$meal_subChoice->price.' '.trans('home.EGP')}}</span>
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
            @endif
        @endif
        
    </div>

    <div class="meal-btn my-4">
    </div>
</form>
                            
<script>
    $('.qty-minus').on('click',function(){
        var qty = parseInt($('#quantity').val());
        if(qty > 1){
            $('#quantity').val((qty - 1));
        }
    });
    $('.qty-plus').on('click',function(){
        var qty = parseInt($('#quantity').val());
        if(qty <= 9){
            $('#quantity').val((qty + 1));
        }
    });
                
    @if($meal->getMealChoices != null && count($meal->getMealChoices) > 0)
        @foreach($meal->getMealChoices as $key => $meal_choice)
        
            $('input.choices{{$meal_choice->id}}').on('change',function(){
                
                var limit = {{$meal_choice->pivot->max}};
                
                var main_div = $(this).parent().parent().parent().parent();
                
                if($('input.choices{{$meal_choice->id}}:checked').length >= limit) {
                    main_div.removeClass('show');
                    //main_div.next().find('.collapse').addClass('show');
                }

                if($('input.choices{{$meal_choice->id}}:checked').length > limit) {
                    this.checked = false;
                    main_div.removeClass('show');
                    //main_div.next().find('.collapse').addClass('show');
                }

                var html = '';
                $('input.choices{{$meal_choice->id}}:checked').each(function(index,ele){
                    html += ' - '+$(ele).next().find('.choice-text').html();
                });
                
                $('.choices_text{{$meal_choice->id}}').html(html);

            });
        
        @endforeach
    @endif
</script>
