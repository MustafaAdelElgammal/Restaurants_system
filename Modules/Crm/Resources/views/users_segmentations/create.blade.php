@extends('admin::layouts.admin')
<title>{{trans('admin.users_segmentations')}} / {{ __('admin.add') }} {{ __('admin.users_segmentations') }} </title>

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
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add') }} {{ __('admin.users_segmentations') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
               
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'users_segmentations.store', 'data-toggle'=>'validator','files' => true]) !!}
                        <div class="row">
                            
                            <div class="form-group col-md-6">
                                <label for="title">{{trans('admin.title')}}: <span style="color: red;">*</span></label>
                                <input type="text" class="form-control" placeholder="{{trans('admin.title')}}" name="title" id="title" required>
                                @error('title')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="type">{{trans('admin.type')}}: <span style="color: red;">*</span></label>
                                <select class="form-control select2" name="type" id="type" required>
                                    <option></option>
                                    <option value="new_users">{{trans('admin.new_users')}}</option>
                                    <option value="orders_count">{{trans('admin.orders_count')}}</option>
                                    <option value="total_orders_amount">{{trans('admin.total_orders_amount')}}</option>
                                    <option value="no_orders">{{trans('admin.no_orders')}}</option>
                                </select>
                                @error('type')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-6" style="display: none;">
                                <label for="type_value">{{trans('admin.type_value')}}: <span style="color: red;">*</span></label>
                                <input type="number" step="1" min="0" value="0" class="form-control" placeholder="{{trans('admin.type_value')}}" name="type_value" id="type_value">
                                @error('type_value')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-6" style="display: none;">
                                <label for="days_count">{{trans('admin.days_count')}}: <span style="color: red;">*</span></label>
                                <input type="number" step="1" min="1" max="90" value="1" class="form-control" placeholder="{{trans('admin.days_count')}}" name="days_count" id="days_count">
                                @error('days_count')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                <a href="{{ route('users_segmentations.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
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
            
            $('#type_value').attr('disabled',true);
            $('#days_count').attr('disabled',true);
            
        }else if(type == 'no_orders'){
            $('#type_value').parent().attr('style','display: none;');
            $('#days_count').parent().attr('style','display: block;');
            
            $('#type_value').attr('disabled',true);
            $('#days_count').attr('disabled',false);
        }else{
            $('#type_value').parent().attr('style','display: block;');
            $('#days_count').parent().attr('style','display: block;');
            
            $('#type_value').attr('disabled',false);
            $('#days_count').attr('disabled',false);
        }
    });
</script>
@endsection
