@extends('admin::layouts.admin')
<title>{{ __('admin.coupons') }} / {{ __('admin.add') }} {{ __('admin.coupons') }}</title>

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
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.coupons') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('coupons.index') }}">{{ __('admin.coupons') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add') }} {{ __('admin.coupons') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
               
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'coupons.store', 'data-toggle'=>'validator','files'=>'true']) !!}
                        <div class="row">
                            
                            <div class="form-group col-md-6" >
                                <label for="coupon_code">{{__('admin.coupon_code')}}:</label>
                                <input type="text" class="form-control" id="coupon_code" placeholder="{{__('admin.coupon_code')}}" name="coupon_code" required>
                                @error('coupon_code')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="available_until">{{__('admin.available_until')}}:</label>
                                <input type="date" class="form-control" placeholder="{{__('admin.available_until')}}" name="available_until" required>
                                @error('available_until')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-4">
                                <label for="publish">{{__('admin.publish')}}:</label>
                                <select name="publish" class="form-control select2" id="publish">
                                    <option value="0" selected>{{ __('admin.no') }}</option>
                                    <option value="1">{{ __('admin.yes') }}</option>
                                </select>
                                @error('publish')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-4" id="discount_v">
                                <label> {{__('admin.discount') }}</label>
                                <label for="percent_discount"> <input type="radio" checked name="discount_status" value="1" id="percent_discount" required/> {{__('admin.as_percent')}}</label>
                                <label for="value_discount"> <input type="radio" name="discount_status" value="0" id="value_discount" required/> {{__('admin.as_value')}}</label>
                                
                                <input type="number" step="0.01" min="0" value="0" required class="form-control" id="discount" name="discount" required>
                                @error('discount_status')<span class="text-danger">{{ $message }}</span>@enderror
                                @error('discount')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            @if($branches != null && count($branches) > 1)
                            <div class="form-group col-md-4">
                                <label for="branches">{{ __('admin.branches') }}</label>
                                <div class="form-control">
                                    <label for="all_branches_option"> {{ __('admin.for_all_branches') }} <input class="branches-toggle" type="radio" checked name="all_branches" value="1" id="all_branches_option"/></label>
                                    <label for="selected_branches"> {{ __('admin.for_selected_branches') }} <input class="branches-toggle" type="radio" name="all_branches" value="0" id="selected_branches"/></label>
                                </div>
                            </div>
                            <div class="form-group col-md-12" id="branches_div" style="display:none">
                                <select class="form-control select2" id="branches" name="branches[]" multiple>
                                    @foreach ($branches as $branch)
                                    <option  value="{{ $branch->id }}">{{ (App::getLocale() == 'en')?$branch->title_en:$branch->title_ar }}</option>
                                    @endforeach 
                                </select>
                            </div>
                            @else
                            <input type="hidden" value="1" name="all_branches" />
                            @endif
                            
                            <div class="form-group col-md-4">
                                <label for="free_delivery">{{__('admin.free_delivery')}}:</label>
                                <select name="free_delivery" class="form-control select2" id="free_delivery">
                                    <option value="0" selected>{{ __('admin.no') }}</option>
                                    <option value="1">{{ __('admin.yes') }}</option>
                                </select>
                                @error('free_delivery')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-4">
                                <label for="total_order_price">{{__('admin.total_order_price')}}:</label>
                                <input type="number" min="0" step="1" value="0" class="form-control" placeholder="{{__('admin.total_order_price')}}" name="total_order_price" required>
                                @error('total_order_price')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-4">
                                <label for="max_used_per_user">{{__('admin.max_used_per_user')}}:</label>
                                <input type="number" min="1" step="1" value="1" class="form-control" placeholder="{{__('admin.max_used_per_user')}}" name="max_used_per_user" required>
                                @error('max_used_per_user')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-4">
                                <label for="status">{{__('admin.status')}}:</label>
                                <select name="status" class="form-control select2" id="status">
                                    <option value="0">{{ __('admin.no') }}</option>
                                    <option value="1" selected>{{ __('admin.yes') }}</option>
                                </select>
                                @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-4">
                                <label for="order_status">{{__('admin.order_status')}}:</label>
                                <select name="order_status" class="form-control select2" id="order_status">
                                    <option value="0">{{ __('admin.delivery') }}</option>
                                    <option value="1">{{ __('admin.pickup') }}</option>
                                    <option value="2">{{ __('admin.both') }}</option>
                                </select>
                                @error('order_status')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-4">
                                <label for="user_segment_id">{{trans('admin.users_segmentations')}}:</label>
                                <select class="form-control select2" name="user_segment_id" id="user_segment_id">
                                    <option></option>
                                    @foreach($users_segmentations as $user_segmentation)
                                    <option value="{{ $user_segmentation->id }}">{{ $user_segmentation->title }}</option>
                                    @endforeach
                                </select>
                                @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                <a href="{{ route('coupons.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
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
    $('#free_delivery').on('change',function(){
        var freeDelivery = parseInt($(this).val());
        if(freeDelivery == 1){
            $('#discount_v').attr('style','display:none');
            $('#discount').val('0');
        }else{
            $('#discount_v').attr('style','display:block');
        }
    });
    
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
        //console.log(value,'ddd');
    });
    
</script>

@endsection