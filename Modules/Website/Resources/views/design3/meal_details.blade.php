<form action="{{ route('addToCart') }}" id="add_to_cart_from" method="POST">
    @csrf
    <input type="hidden" value="{{ $meal->id }}" name="meal_id" />
    <input type="hidden" value="{{ (\Cookie::get('order_type') !== null)?\Cookie::get('order_type'):'delivery' }}" name="order_type" id="order_type"  />
    <input type="hidden" value="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}" name="branch_id" />
    
    <div class="row" style="margin-bottom: 15px;">
        <div class="col-md-12">
            <div class="alert alert-danger" id="alert_msg" style="display:none;" role="alert">
                <i class="fa fa-exclamation-triangle" aria-hidden="true"></i> <p class="message"></p>
            </div>
        </div>
        <div class="col-md-12">
            <h5>{{ trans('home.add_from_menu_options') }} : {{ trans('home.price_according_to_choice') }}</h5>
        </div>
        <div class="col-md-6">
            <img src="{{ url('uploads/meals/source') }}/{{ $meal->image }}" alt="{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}" />
        </div>
        <div class="col-md-6">
            <h5>{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</h5>
            <p>{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}</p>
        </div>
        <div class="col-md-6">
            <div class="quantity">
                <button class="btn btn-primary qty-minus" type="button">-</button>
                <input class="qty" style="max-width: 100px;" type="number" name="quantity" value="1" readonly>
                <button class="btn btn-primary qty-plus" type="button">+</button>
            </div>
        </div>
        
        @if(! ($meal->has_sizes == 1 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0))
        <div class="col-md-6 text-center">
            @if($meal->meal_price['discount_price'] > 0)
            <h4 style="margin-top: 15px;">{{ __('home.price') }} : {{ $meal->meal_price['meal_discount_price'] }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</h5>
            @else
            <h4 style="margin-top: 15px;">{{ __('home.price') }} : {{ $meal->meal_price['meal_price'] }} {{ trans('home.EGP') }}</h5>
            @endif
        </div>
        @endif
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
                                (<span> {{ $meal_size_price['meal_size_discount_price'] }} <del>{{ $meal_size_price['meal_size_price'] }}</del> {{ trans('home.EGP') }} </span>)
                                @else
                                (<span> {{ $meal_size_price['meal_size_price'] }} {{ trans('home.EGP') }} </span>)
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
                    <a data-toggle="collapse" data-parent="#accordion" href="#collapse{{$meal->id}}_{{ $meal_choice->id }}">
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
                </h4>
            </div>
            <div id="collapse{{$meal->id}}_{{ $meal_choice->id }}" class="panel-collapse collapse {{ ($key == 0)?'in':'' }}">
                <div class="panel-body" style="padding: 10px;">
                    <div class="row">
                        
                        @foreach($meal_choice->getMealSubChoices() as $meal_subChoice)
                        
                            @if($meal_choice->pivot->max == 1)
                            <div class="form-group col-md-4 text-left">
                                
                                <label for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}">
                                    <input type="radio" id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]" class="choices{{$meal_choice->id}}"> 
                                    <span>{{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}</span>
                                    @if($meal_subChoice->price > 0)
                                    <span>{{$meal_subChoice->price.' '.trans('home.EGP')}}</span>
                                    @endif
                                </label>
                            </div>
                            @else
                            <div class="form-group col-md-4 text-left">
                                
                                <label for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}">
                                    <input type="checkbox" id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]" class="choices{{$meal_choice->id}}"> 
                                    <span>{{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}</span>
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
