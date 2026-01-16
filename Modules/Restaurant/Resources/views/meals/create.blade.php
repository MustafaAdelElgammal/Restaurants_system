@extends('admin::layouts.admin')
<title>{{ __('admin.meals') }} / {{ __('admin.add_new_item') }}</title>


@section('style')

@endsection

@section('content')
<div class="page-header">
    <div>
        <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.meals') }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('meals.index') }}">{{ __('admin.meals') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{__('admin.add')}} {{__('admin.meals')}}</li>
        </ol>
    </div>
    
</div>
<!-- Row -->
<div class="row">
    <div class="col-lg-12 col-md-12">
        <div class="card custom-card">
            <div class="card-body">
                
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card-body">

                            <form action="{{ route('meals.store') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="form-group col-6">
                                        <label for="title_ar">{{__('admin.Title_Ar')}}: <span class="tx-danger">*</span></label>
                                        <input type="text" name="title_ar" placeholder="{{__('admin.Title_Ar')}}" value="{{ old('title_ar') }}" class="form-control" required>
                                        @error('title_ar')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    <div class="form-group col-6">
                                        <label for="title_en">{{__('admin.Title_En')}}: <span class="tx-danger">*</span></label>
                                        <input type="title_en" name="title_en" placeholder="{{__('admin.Title_En')}}" value="{{ old('title_en') }}" class="form-control" required>
                                        @error('title_en')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    <div class="form-group col-6">
                                        <label for="description_ar">{{__('admin.description_ar')}}: </label>
                                        <textarea name="description_ar" class="form-control" rows="5" id="description_ar" placeholder="{{__('admin.description_ar')}}">{{ old('description_ar') }}</textarea>
                                        @error('description_ar')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    <div class="form-group col-6">
                                        <label for="description_en">{{__('admin.description_en')}}: </label>
                                        <textarea name="description_en" class="form-control" rows="5" id="description_en" placeholder="{{__('admin.description_en')}}">{{ old('description_en') }}</textarea>
                                        @error('description_en')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="order_by">{{ trans('admin.order_by') }}: <span class="tx-danger">*</span></label>
                                        <input type="number" min="1" step="1" value="1" name="order_by" placeholder="{{ trans('admin.order_by') }}" required class="form-control">
                                        @error('order_by')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="price">{{ trans('admin.price') }}: <span class="tx-danger">*</span></label>
                                        <input type="number" min="0" step="0.1" value="0" name="price" id="price" placeholder="{{ trans('admin.price') }}" required class="form-control">
                                        @error('price')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <!--<div class="form-group col-md-6">-->
                                    <!--    <label for="point">{{ trans('admin.point') }}: <span class="tx-danger">*</span></label>-->
                                    <!--    <input type="number" min="0" step="0.5" value="1" name="point" id="point" placeholder="{{ trans('admin.point') }}" required class="form-control">-->
                                    <!--    @error('point')<span class="text-danger">{{ $message }}</span>@enderror-->
                                    <!--</div>-->
                                    
                                    <div class="form-group col-6">
                                        <label for="menu_section_id">{{__('admin.menus')}}: <span class="tx-danger">*</span></label>
                                        <select name="menu_section_id" id="menu_section_id" class="form-control select2" required>
                                            <option></option>
                                            @foreach($menus as $menu)
                                            <option value="{{ $menu->id }}">{{ (App::getLocale() == 'en')?$menu->title_en:$menu->title_ar }}</option>
                                            @endforeach
                                        </select>
                                        @error('menu_section_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group  col-6">
                                        <label for="status">{{__('admin.Status')}}: <span class="tx-danger">*</span></label>
                                        <select name="status" class="form-control select2" required>
                                            <option value="1" {{ old('status') == 1 ? 'selected' : null }}>Active</option>
                                            <option value="0" {{ old('status') == 0 ? 'selected' : null }}>Inactive</option>
                                        </select>
                                        @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group  col-6">
                                        <label for="type">{{__('admin.type')}}: <span class="tx-danger">*</span></label>
                                        <select name="type" class="form-control select2" required>
                                            <option value="1" {{ old('type') == 1 ? 'selected' : null }}>{{trans('home.Meal')}}</option>
                                            <option value="2" {{ old('type') == 2 ? 'selected' : null }}>{{trans('home.additional')}}</option>
                                        </select>
                                        @error('type')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="image">{{trans('admin.image')}}:</label>
                                        <input type="file" accept="image/*" class="form-control" placeholder="{{trans('admin.image')}}" name="image" id="image">
                                    </div>
                                    <div class="form-group  col-4">
                                        <label for="has_sizes">{{__('admin.has_sizes')}}: <span class="tx-danger">*</span></label>
                                        <select name="has_sizes" id="has_sizes" class="form-control select2" required>
                                            <option value="1" {{ old('has_sizes') == 1 ? 'selected' : null }}>{{ __('admin.yes') }}</option>
                                            <option value="0" {{ old('has_sizes') == 0 ? 'selected' : null }}>{{ __('admin.no') }}</option>
                                        </select>
                                        @error('has_sizes')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group  col-4">
                                        <label for="show_home">{{__('admin.show_home')}}: <span class="tx-danger">*</span></label>
                                        <select name="show_home" class="form-control select2" required>
                                            <option value="1" {{ old('show_home') == 1 ? 'selected' : null }}>{{ __('admin.yes') }}</option>
                                            <option value="0" {{ old('show_home') == 0 ? 'selected' : null }}>{{ __('admin.no') }}</option>
                                        </select>
                                        @error('show_home')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group  col-4">
                                        <label for="meal_type">{{__('admin.meal_type')}}: <span class="tx-danger">*</span></label>
                                        <select name="meal_type" class="form-control select2" required>
                                            <option value="0" {{ old('meal_type') == 0 ? 'selected' : null }}>{{ __('admin.delivey') }}</option>
                                            <option value="1" {{ old('meal_type') == 1 ? 'selected' : null }}>{{ __('admin.pickup') }}</option>
                                            <option value="3" {{ old('meal_type') == 3 ? 'selected' : null }}>{{ __('admin.dine_in') }}</option>
                                            <option value="2" {{ old('meal_type') == 2 ? 'selected' : null }}>{{ __('admin.all') }}</option>
                                        </select>
                                        @error('meal_type')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group  col-4">
                                        <label for="best_sales">{{__('admin.best_sales')}}: <span class="tx-danger">*</span></label>
                                        <select name="best_sales" class="form-control select2" required>
                                            <option value="1" {{ old('best_sales') == 1 ? 'selected' : null }}>{{ __('admin.yes') }}</option>
                                            <option value="0" {{ old('best_sales') == 0 ? 'selected' : null }}>{{ __('admin.no') }}</option>
                                        </select>
                                        @error('best_sales')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="best_sales_image_ar">{{trans('admin.best_sales_image_ar')}}:</label>
                                        <input type="file" accept="image/*" class="form-control" placeholder="{{trans('admin.best_sales_image_ar')}}" name="best_sales_image_ar" id="best_sales_image_ar">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="best_sales_image_en">{{trans('admin.best_sales_image_en')}}:</label>
                                        <input type="file" accept="image/*" class="form-control" placeholder="{{trans('admin.best_sales_image_en')}}" name="best_sales_image_en" id="best_sales_image_en">
                                    </div>
                                    
                                </div>
                                @if($package->cross_selling_status == 1)
                                    <div class="form-group col-md-12">
                                        <label for="meal_related_ids_cross">{{trans('home.meals_related_cross')}} :</label>
                                        <select name="meal_related_ids_cross[]" id="meal_related_ids_cross" multiple class="form-control select2">
                                            <option></option>
                                            @foreach($meals_cross as $meal)
                                                <option value="{{ $meal->id }}">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="meal_related_ids">{{trans('home.meals_related_up')}} :</label>
                                        <select name="meal_related_ids_up[]" id="meal_related_ids_up" multiple class="form-control select2">
                                            <option></option>
                                            @foreach($meals_up as $meal)
                                                <option value="{{ $meal->id }}">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif
                                @if($branches != null && count($branches) > 1)
                                <div class="row" id="branches_prices" style="display:flex;">
                                    <div class="form-group col-md-12">
                                        <hr/>
                                        <h3>{{ __('admin.meal_prices_in_branches') }}</h3>
                                    </div>
                                    @foreach($branches as $branch)
                                    <input type="hidden" value="{{ $branch->id }}" name="branches_ids[]"/>
                                    <div class="form-group col-md-4">
                                        <label for="branch_price{{ $branch->id }}">{{ (App::getLocale() == 'en')?$branch->title_en:$branch->title_ar }}</label>
                                        <input type="number" min="0" step="0.1" value="0" name="branch_price{{ $branch->id }}" id="branch_price{{ $branch->id }}" class="form-control branches_prices" placeholder="{{ __('admin.price') }}"/>
                                    </div> 
                                    @endforeach
                                </div>
                                
                                <div class="row" id="unavaliable_branch" style="display:flex">
                                    <div class="form-group col-md-12">
                                        <hr/>
                                        <h3>{{ __('admin.unavaliable_branch') }}</h3>
                                    </div>
                                    @foreach($branches as $branch)
                                    <input type="checkbox" value="{{ $branch->id }}" name="unavaliable_branches_ids[]"/>
                                    <div class="form-group col-md-4">
                                        <label for="branch_price{{ $branch->id }}">{{ (App::getLocale() == 'en')?$branch->title_en:$branch->title_ar }}</label>
                                    </div> 
                                    @endforeach
                                </div>
                                @endif
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <hr/>
                                        <h3>{{ __('admin.meal_choices') }}</h3>
                                        <button class="btn btn-primary" type="button" id="add_meal_choice_btn">{{ __('admin.add') }} {{ __('admin.meal_choices') }}</button>
                                    </div> 
                                </div>
                                <div id="meal_choices_div">
                                    
                                </div>
                                
                                <div class="form-group pt-4">
                                    <button type="submit" class="btn btn-primary">{{__('admin.submit')}}</button>
                                    <a class="btn btn-danger" href="{{ route('meals.index') }}">{{ __('admin.back') }}</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Row -->


@endsection
@section('script')
<script>
    $('#has_sizes').on('change',function(){
        var value = parseInt($(this).val());
        if(! value){
            $('#branches_prices').attr('style','display:block');
        }else{
            $('#branches_prices').attr('style','display:none');
        }
    });
    
    $('#price').on('change',function(){
        var price = $(this).val();
        $('.branches_prices').val(price);
    });
    var sub_choices_index = 0;
    var sub_choices = <?php echo json_encode($sub_choices->toArray()); ?>;
    
    $('#add_meal_choice_btn').on('click',function(){
        var html = '<div class="row">';
        html +=     '<div class="form-group col-4">';
        html +=         '<label>{{__('admin.choices')}}: <span class="tx-danger">*</span></label>';
        html +=         '<select name="choices_ids[]" class="form-control select2 choices">';
        html +=             '<option></option>';
                            @foreach($choices as $choice)
        html +=             '<option value="{{ $choice->id }}">{{ (App::getLocale() == 'en')?$choice->title_en:$choice->title_ar }}</option>';
                            @endforeach
        html +=         '</select>';
        html +=     '</div>';
        html +=      '<div class="form-group col-md-3">';
        html +=          '<label>{{ trans('admin.min_required') }}: <span class="tx-danger">*</span></label>';
        html +=          '<input type="number" min="0" step="1" name="choices_min[]" value="0" placeholder="{{ trans('admin.min_required') }}" class="form-control">';
        html +=      '</div>';
        html +=      '<div class="form-group col-md-3">';
        html +=          '<label>{{ trans('admin.max_required') }}: <span class="tx-danger">*</span></label>';
        html +=          '<input type="number" min="0" step="1" name="choices_max[]" value="0" placeholder="{{ trans('admin.max_required') }}" class="form-control">';
        html +=      '</div>';
        html +=      '<div class="form-group col-md-2">';
        html +=          '<label>{{ trans('admin.order_by') }}: <span class="tx-danger">*</span></label>';
        html +=          '<input type="number" min="1" step="1" name="choices_order[]" value="1" placeholder="{{ trans('admin.order_by') }}" class="form-control">';
        html +=      '</div>';
        html +=      '<div class="form-group col-10">';
        html +=          '<label>{{__('admin.sub_choices')}}: <span class="tx-danger">*</span></label>';
        html +=          '<select name="sub_choices_'+sub_choices_index+'[]" multiple class="form-control select2 sub_choices">';
        html +=             '<option></option>';
        html +=          '</select>';
        html +=      '</div>';
        html +=      '<div class="form-group col-md-2">';
        html +=          '<button class="btn btn-danger delete_meal_choice_btn" type="button" style="margin-top: 30px;">{{ __('admin.delete') }}</button>';
        html +=      '</div>';
        html +=  '</div>';
        
        $('#meal_choices_div').append(html);
        $('.select2').select2({
            'placeholder':'Choose'
        });
        
        $('.choices').on('change',function(){
            var choice_id = $(this).val();
            //console.log(choice_id,sub_choices,sub_choices[choice_id]);
            //if(sub_choices[choice_id] =! undefined){
                //console.log(choice_id);
            var html = '<option></option>';
            $.each(sub_choices[choice_id],function(index,sub_choice){
                @if(App::getLocale() == 'en')
                html += '<option value="'+sub_choice.id+'">'+sub_choice.title_en+'</option>';
                @else
                html += '<option value="'+sub_choice.id+'">'+sub_choice.title_ar+'</option>';
                @endif
            });
            $(this).parent().parent().find('.sub_choices').html(html);
            //}
        });
        
        $('.delete_meal_choice_btn').on('click',function(){
            $(this).parent().parent().remove();
            sub_choices_index--;
        });
        sub_choices_index++;
    });
    
    $('.choices').on('change',function(){
        var choice_id = $(this).val();
        //console.log(choice_id,sub_choices,sub_choices[choice_id]);
        //if(sub_choices[choice_id] =! undefined){
            //console.log(choice_id);
        var html = '<option></option>';
        $.each(sub_choices[choice_id],function(index,sub_choice){
            @if(App::getLocale() == 'en')
            html += '<option value="'+sub_choice.id+'">'+sub_choice.title_en+'</option>';
            @else
            html += '<option value="'+sub_choice.id+'">'+sub_choice.title_ar+'</option>';
            @endif
        });
        $(this).parent().parent().find('.sub_choices').html(html);
        //}
    });
    
    $('.delete_meal_choice_btn').on('click',function(){
        $(this).parent().parent().remove();
    });
    
</script>
@endsection
