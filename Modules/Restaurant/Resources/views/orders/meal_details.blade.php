<form action="{{ route('admin.orders.addMeal') }}" id="add_to_cart_from" method="POST">
    @csrf
    <input type="hidden" value="{{ $meal->id }}" name="meal_id" />
    <input type="hidden" value="{{ $branch->id }}" name="branch_id" />
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-danger" id="alert_msg" style="display:none;" role="alert">
                <i class="fa fa-exclamation-triangle" aria-hidden="true"></i> <p class="message"></p>
            </div>
        </div>
        <div class="col-md-12">
            <div class="alert alert-success" id="success_msg" style="display:none;" role="alert">
                <i class="fa fa-exclamation-triangle" aria-hidden="true"></i> <p class="message">{{ trans('admin.meal_add_successfully') }}</p>
            </div>
        </div>
        <div class="col-md-12">
            <h5>{{ trans('home.add_from_menu_options') }} : {{ trans('home.price_according_to_choice') }}</h5>
        </div>
        <div class="col-md-8">
            <h5>{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</h5>
            <p>{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}</p>
        </div>
        <div class="col-md-4">
            <div class="quantity">
                <button class="btn btn-primary qty-minus" type="button">-</button>
                <input class="qty" style="max-width: 100px;" type="text" name="quantity" value="1">
                <button class="btn btn-primary qty-plus" type="button">+</button>
            </div>
        </div>
        
    </div>
    @if($meal->has_sizes == 1 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0)
    <div id="accordion-sizes">
        <div class="card">
            <a class="btn btn-primary text-right" data-toggle="collapse" href="#collapse-sizes">
                {{ trans('home.choose_from_sizes') }}
            </a>
            <div id="collapse-sizes" class="collapse show" data-parent="#accordion-sizes">
                <div class="card-body">
                    <div class="row">
                        @foreach($meal->getMealSizes as $key => $meal_size)
            
                        <div class="col-sm-12 col-md-4">
                            <input type="radio" id="meal_size_{{ $meal_size->id }}" {{ ($key == 0)?'checked':'' }} name="size_id" value="{{ $meal_size->id }}" >
                            <label for="meal_size_{{ $meal_size->id }}"> 
                                {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }} 
                                @php
                                $meal_size_price = $meal->getMealSizeBranchPrice($branch->id,$meal_size->size_id);
                                @endphp
                                @if($meal_size_price['discount_price'] > 0)
                                (<span> {{ $meal_size_price['meal_size_discount_price'] }} <del>{{ $meal_size_price['meal_size_price'] }}</del> {{ trans('home.EGP') }} </span>)
                                @else
                                (<span> {{ $meal_size_price['meal_size_price'] }} {{ trans('home.EGP') }} </span>)
                                @endif
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="row">
        @php
            $meal_price = $meal->getMealBranchPrice($branch->id);
        @endphp
        <div class="col-md-12">
            @if($meal_price['discount_price'] > 0)
            <h5>{{ __('home.price') }} : {{ $meal_price['meal_discount_price'] }} <del>{{ $meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</h5>
            @else
            <h5>{{ __('home.price') }} : {{ $meal_price['meal_price'] }} {{ trans('home.EGP') }}</h5>
            @endif
        </div>
    </div>
    @endif
    
    @if($meal->getMealChoices != null && count($meal->getMealChoices) > 0)
    <div id="accordion">
        @foreach($meal->getMealChoices as $key => $meal_choice)
        <div class="card">
        
            <a class="btn btn-primary text-right" data-toggle="collapse" href="#collapse{{$meal->id}}_{{ $meal_choice->id }}">
                {{ (App::getLocale() == 'en')?$meal_choice->title_en:$meal_choice->title_ar }}
                ( <span>
                    @if($meal_choice->pivot->min >= 1)
                    {{trans('home.maximum_select').' '.$meal_choice->pivot->max . ' '.trans('home.item')}}
                    @else
                    {{trans('home.optional')}}
                    @endif
                </span> ) :
                <span class="choices_text" id="choices_text{{ $meal_choice->id }}"></span>
            </a>

            <div id="collapse{{$meal->id}}_{{ $meal_choice->id }}" class="collapse {{ ($key == 0)?'show':'' }}" data-parent="#accordion">
                <div class="card-body">
                    <div class="row">
                        
                        @foreach($meal_choice->getMealSubChoices() as $meal_subChoice)
                        
                            @if($meal_choice->pivot->max == 1)
                            <div class="col-md-4">
                                <input type="radio" id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]" class="choices{{$meal_choice->id}}">
                                <label for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}">
                                    <span class="choice-text">{{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}</span>
                                    @if($meal_subChoice->price > 0)
                                    <span>{{$meal_subChoice->price.' '.trans('home.EGP')}}</span>
                                    @endif
                                </label>
                            </div>
                            @else
                            <div class="col-md-4">
                                <input type="checkbox" id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]" class="choices{{$meal_choice->id}}">
                                <label for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}">
                                    <span class="choice-text">{{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}</span>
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
    </div>
    @endif
</form>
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
                $('#alert_msg').attr('style','display:none;');

                var limit{{$meal_choice->id}} = {{$meal_choice->pivot->max}};
                var main_div = $(this).parent().parent().parent().parent();
                
                if($('input.choices{{$meal_choice->id}}:checked').length >= limit{{$meal_choice->id}}) {
                    main_div.removeClass('show');
                    main_div.parent().next().find('.collapse').addClass('show');
                }

                if($('input.choices{{$meal_choice->id}}:checked').length > limit{{$meal_choice->id}}) {
                    this.checked = false;
                    main_div.removeClass('show');
                    main_div.parent().next().find('.collapse').addClass('show');
                }

                var html = '';
                $('input.choices{{$meal_choice->id}}:checked').each(function(){
                    html += ' - '+$(this).next().find('.choice-text').html();
                });
                console.log(html);
                $('#choices_text{{$meal_choice->id}}').html(html);

            });
            
        @endforeach
    @endif
    </script>
