@extends('admin::layouts.admin')
<title>{{trans('admin.users_segmentations')}} / {{ __('admin.edit') }} {{ __('admin.users_segmentations') }} </title>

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
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.users_segmentations') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('users_segmentations.index') }}">{{ __('admin.users_segmentations') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.edit') }} {{ __('admin.users_segmentations') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
              
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'PATCH','url' => route('users_segmentations.update',$user_segmentation->id),'files' => true]) !!}
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="title">{{trans('admin.title')}}: <span style="color: red;">*</span></label>
                                <input type="text" class="form-control" value="{{ $user_segmentation->title }}" placeholder="{{trans('admin.title')}}" name="title" id="title" required>
                                @error('title')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="type">{{trans('admin.type')}}: <span style="color: red;">*</span></label>
                                <select class="form-control select2" name="type" id="type" required>
                                    <option></option>
                                    <option value="new_users" {{ ($user_segmentation->type == 'new_users')?'selected':'' }}>{{trans('admin.new_users')}}</option>
                                    <option value="orders_count" {{ ($user_segmentation->type == 'orders_count')?'selected':'' }}>{{trans('admin.orders_count')}}</option>
                                    <option value="total_orders_amount" {{ ($user_segmentation->type == 'total_orders_amount')?'selected':'' }}>{{trans('admin.total_orders_amount')}}</option>
                                    <option value="no_orders" {{ ($user_segmentation->type == 'no_orders')?'selected':'' }}>{{trans('admin.no_orders')}}</option>
                                </select>
                                @error('type')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-6" style="display: {{ (in_array($user_segmentation->type,['orders_count','total_orders_amount']))?'block':'none' }};">
                                <label for="type_value">{{trans('admin.type_value')}}: <span style="color: red;">*</span></label>
                                <input type="number" step="1" min="0" value="{{ $user_segmentation->type_value }}" class="form-control" placeholder="{{trans('admin.type_value')}}" name="type_value" id="type_value">
                                @error('type_value')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-6" style="display: {{ (in_array($user_segmentation->type,['orders_count','total_orders_amount','no_orders']))?'block':'none' }};">
                                <label for="days_count">{{trans('admin.days_count')}}: <span style="color: red;">*</span></label>
                                <input type="number" step="1" min="1" max="90" value="{{ $user_segmentation->days_count }}" class="form-control" placeholder="{{trans('admin.days_count')}}" name="days_count" id="days_count">
                                @error('days_count')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                <a href="{{ route('ads.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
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
    $('#type').on('change',function(){
        var type = $(this).val();
        
        if(type == 'new_users'){
            $('#type_value').parent().attr('style','display: none;');
            $('#days_count').parent().attr('style','display: none;');
            
            $('#type_value').val('');;
            $('#days_count').val('');;
            
        }else if(type == 'no_orders'){
            $('#type_value').parent().attr('style','display: none;');
            $('#days_count').parent().attr('style','display: block;');
            
            $('#type_value').val('');;
        }else{
            $('#type_value').parent().attr('style','display: block;');
            $('#days_count').parent().attr('style','display: block;');
        }
    });
</script>
@endsection
