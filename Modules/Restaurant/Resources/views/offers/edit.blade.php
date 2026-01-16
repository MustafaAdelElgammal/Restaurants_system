@extends('admin::layouts.admin')
<title>{{ __('admin.offers') }} / {{ __('admin.edit_item') }} </title>

@section('style')
<style>
    .select2.select2-container{
        width:100% !important;
    }
</style>
@endsection
@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.restaurants') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('offers.index') }}">{{ __('admin.offers') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.edit_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'PATCH','url' => route('offers.update',$offer->id),'files'=>'true']) !!}
                        <div class="row">
                            <div class="md-radio col-md-4">
                                <input type="radio" id="specific_menu_sections" name="type" class="offer_type" value="specific_menu_sections" {{ $offer->type == "specific_menu_sections" ? 'checked' : '' }}>
                                <label for="specific_menu_sections">
                                    {{ trans('admin.specific_menu_sections') }}
                                </label>
                            </div>
                            <div class="md-radio col-md-4">
                                <input type="radio" id="specific_meals" name="type" class="offer_type" value= "specific_meals" {{ $offer->type == "specific_meals" ? 'checked' : '' }}>
                                <label for="specific_meals" >
                                    {{ trans('admin.specific_meals') }}
                                </label>
                            </div>
                            <div class="md-radio col-md-4">
                                <input type="radio" id="total_order_price" name="type" class="offer_type" value= "total_order_price" {{ $offer->type == "total_order_price" ? 'checked' : '' }}>
                                <label for="total_order_price">
                                    {{ trans('admin.total_order_price') }}
                                </label>
                            </div>
                            <div class="form-group col-md-12">
                            @error('type')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-4">
                                <label for="available_until">{{trans('admin.available_until')}}:</label>
                                <input type="date" class="form-control" value="{{ $offer -> available_until }}" placeholder="{{trans('admin.available_until')}}" name="available_until" required>
                                @error('available_until')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-4">
                                <label for="this_order">{{trans('admin.this_order')}}:</label>
                                <input type="number" step="1" min="0" value="{{ $offer -> order_by }}" class="form-control" placeholder="{{trans('admin.this_order')}}" name="order_by" required>
                                @error('order_by')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-4">
                                <label for="active">{{trans('admin.active')}}:</label>
                                <select class="form-control select2" name="status" id="active" required>
                                    <option value="1" {{ ($offer -> status == 1)?'selected':'' }}>{{trans('admin.active')}}</option>
                                    <option value="0" {{ ($offer -> status == 0)?'selected':'' }}>{{trans('admin.inactive')}}</option>
                                </select>
                                @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            

                            <div class="form-group col-md-12" id="menu_sections" style='display:{{ ($offer->type == "specific_menu_sections" || $offer->type == "total_order_price")?"block":"none" }};'>
                                <label for="menu_section">{{trans('admin.menu_sections')}}:</label>
                                <select class="form-control select2" name="menu_sections[]" id="menu_section" multiple>
                                    <option></option>
                                    @foreach($menu_sections as $menu_section)
                                        <option value="{{ $menu_section->id }}" {{ (in_array($menu_section->id,$offer_menu_sections))?'selected':'' }}>{{ (App::getLocale() == 'en')?$menu_section->title_en:$menu_section->title_ar }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-12" id="all_meals" style="display:{{ ($offer->type == "specific_meals")?'block':'none' }};">
                                <label for="meals">{{trans('admin.meals')}}:</label>
                                <select class="form-control select2" name="meals[]" id="meals" multiple>
                                    <option></option>
                                    @foreach($meals as $meal)
                                        <option value="{{ $meal->id }}" {{ (in_array($meal->id,$offer_meals))?'selected':'' }}>{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-12"  id="total_order_price_div" style="display:{{ ($offer->type == "total_order_price")?'block':'none' }};">
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="total_order_price_input">{{trans('admin.total_order_price')}}:</label>
                                        <input type="number" step="1" min="0" value="{{ $offer->total_order_price }}" class="form-control" id="total_order_price_input" placeholder="{{trans('admin.total_order_price')}}" name="total_order_price">
                                        @error('total_order_price')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    <div class="form-group col-md-4">
                                        <label for="active">{{trans('admin.order_status')}}:</label>
                                        <select class="form-control select2" name="order_status" id="active" required>
                                            <option value="1" {{ ($offer -> order_status == 1)?'selected':'' }}>{{trans('admin.pickup')}}</option>
                                            <option value="0" {{ ($offer -> order_status == 0)?'selected':'' }}>{{trans('admin.delivery')}}</option>
                                            <option value="2" {{ ($offer -> order_status == 2)?'selected':'' }}>{{trans('admin.both')}}</option>
                                        </select>
                                        @error('order_status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                
                                    <div class="form-group col-md-4">
                                        <label for="user_segment_id">{{trans('admin.users_segmentations')}}:</label>
                                        <select class="form-control select2" name="user_segment_id" id="user_segment_id">
                                            <option></option>
                                            @foreach($users_segmentations as $user_segmentation)
                                            <option value="{{ $user_segmentation->id }}" {{ ($user_segmentation->id == $offer->user_segment_id)?'selected':'' }}>{{ $user_segmentation->title }}</option>
                                            @endforeach
                                        </select>
                                        @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                </div>
                            </div>
                            @if($branches != null && count($branches) > 1)
                            <div class="form-group col-md-12">
                                <label for="branches">{{ __('admin.branches') }}</label>
                                <div class="form-control">
                                    <label for="all_branches_option">{{ __('admin.for_all_branches') }}<input class="branches-toggle" type="radio" {{ ($offer->all_branches == 1)?'checked':'' }} name="all_branches" value="1" id="all_branches_option"/></label>
                                    <label for="selected_branches">{{ __('admin.for_selected_branches') }}<input class="branches-toggle" type="radio" {{ ($offer->all_branches == 0)?'checked':'' }} name="all_branches" value="0" id="selected_branches"/></label>
                                </div>
                            </div>
                            <div class="form-group col-md-12" id="branches_div" style="display:{{ ($offer->all_branches == 1)?'none':'block' }}">
                                
                                <select class="form-control select2" id="branches" name="branches[]" multiple>
                                    @foreach ($branches as $branch)
                                    <option  value="{{ $branch->id }}" {{ ($offer->branches_ids != null && $offer->branches_ids != '' && in_array($branch->id,explode(',',$offer->branches_ids)))?'selected':'' }}>{{ (App::getLocale() == 'en')?$branch->title_en:$branch->title_ar }}</option>
                                    @endforeach 
                                </select>
                            </div>
                            @else
                            <input type="hidden" value="1" name="all_branches" />
                            @endif
                            <div class="form-group col-md-6" id="discount_v">
                                <label>
                                    {{trans('admin.discount') }}
                                    <label for="percent_discount"> <input type="radio" {{ ($offer -> discount_status == 1 )?'checked':'' }} name="discount_status" value="1" id="percent_discount"/> {{trans('admin.as_percent')}}</label>
                                    <label for="value_discount"> <input type="radio" {{ ($offer -> discount_status == 0 )?'checked':'' }} name="discount_status" value="0" id="value_discount"/> {{trans('admin.as_value')}}</label>
                                    <label for="free_delivery"> <input type="radio" {{ ($offer -> free_delivery == 2 )?'checked':'' }} name="discount_status" value="2" id="free_delivery"/> {{trans('admin.free_delivery')}}</label>
                                </label>
                                <div id="discount_wrapper">

                                    <input type="number" step="0.01" min="0" value="{{ $offer -> discount }}" required class="form-control" id="discount" name="discount" required>
                                </div>
                                @error('discount_status')<span class="text-danger">{{ $message }}</span>@enderror
                                @error('discount')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <!--<div class="form-group col-md-6">-->
                            <!--    <label for="point">{{ trans('admin.point') }}: <span class="tx-danger">*</span></label>-->
                            <!--    <input type="number" min="0" step="0.5" value="{{ $offer->point }}" name="point" id="point" placeholder="{{ trans('admin.point') }}" required class="form-control">-->
                            <!--    @error('point')<span class="text-danger">{{ $message }}</span>@enderror-->
                            <!--</div>-->
                            
                            <div class="form-group col-md-6">
                                <label for="image">{{trans('admin.image')}}:</label>
                                <input type="file" accept="image/*" class="form-control" placeholder="{{trans('admin.image')}}" name="image">
                            </div>
                            <div class="form-group col-md-12">
                                @if($offer -> image)
                                <img src="{{ url('uploads/offers/source') }}/{{ $offer -> image }}" />
                                @endif
                            </div>  
                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                <a href="{{ route('offers.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('script')
<script>
    
    $('.branches-toggle').on('click',function(){
        var value = parseInt($(this).val());
        //console.log(value);
        if(value == 1){
            $('#branches_div').attr('style','display:none');
            $('#branches option').removeAttr('selected');
            $('#branches').val('');
            $('#branches').trigger("change");
        }else{
            $('#branches_div').attr('style','display:block');
        }
        console.log(value,'ddd');
    });
    
    $('.offer_type').on('click',function(){
        var type = $(this).val();
        $('#menu_section').val('');
        $('#meals').val('');
        $('#total_order_price_input').val('');
        
        if(type == 'specific_menu_sections'){
            $('#menu_sections').attr('style','display:block');
            $('#menu_section').attr('disabled',false)
            $('#all_meals').attr('style','display:none');
            $('#total_order_price_div').attr('style','display:none');
            $('#meals').attr('disabled',true);
            $('#total_order_price_input').attr('disabled',true);
        }else if(type == 'specific_meals'){
            $('#menu_sections').attr('style','display:none');
            $('#menu_section').attr('disabled',true)
            $('#all_meals').attr('style','display:block');
            $('#total_order_price_div').attr('style','display:none');
            $('#meals').attr('disabled',false);
            $('#total_order_price_input').attr('disabled',true);
        }else if(type == 'total_order_price'){
            $('#menu_sections').attr('style','display:block');
            $('#menu_section').attr('disabled',false)
            $('#all_meals').attr('style','display:none');
            $('#total_order_price_div').attr('style','display:block');
            $('#meals').attr('disabled',true);
            $('#total_order_price_input').attr('disabled',false);
        }else{
            
        }
        
        
    });
    /*
    $('#menu_section').select2({
        'placeholder':'{{trans('admin.menu_sections')}}',
    });
    $('#meals').select2({
        'placeholder':'{{trans('admin.meals')}}',
    });
    $('#active').select2({
        'placeholder':'{{trans('admin.active')}}',
    });
    */
</script>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    const discountWrapper = document.getElementById('discount_wrapper');
    const radios = document.querySelectorAll('input[name="discount_status"]');

    function toggleDiscountInput() {
        const selectedValue = document.querySelector('input[name="discount_status"]:checked').value;
        if (selectedValue === '2') {
            discountWrapper.style.display = 'none';
        } else {
            discountWrapper.style.display = 'block';
        }
    }

    radios.forEach(radio => {
        radio.addEventListener('change', toggleDiscountInput);
    });

    // run on page load
    toggleDiscountInput();
});
</script>


@endsection