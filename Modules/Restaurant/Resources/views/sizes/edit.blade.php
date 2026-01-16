@extends('admin::layouts.admin')
<title>{{ __('admin.sizes') }} / {{ __('admin.edit_item') }}</title>

@section('content')
<div class="page-header">
    <div>
        <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.sizes') }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('sizes.index') }}">{{ __('admin.sizes') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{__('admin.edit')}} {{__('admin.sizes')}}</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12 col-md-12">
        <div class="card custom-card">
            <div class="card-body">
               
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card-body">
                            {!! Form::open(['method'=>'PATCH','url' => route('sizes.update',$size->id),'files' => true]) !!}
                                <div class="row">
                                    <div class="form-group col-6">
                                        <label for="title_ar">{{__('admin.Title_Ar')}}: <span class="tx-danger">*</span></label>
                                        <input type="text" name="title_ar" value="{{ $size->title_ar }}" placeholder="{{__('admin.Title_Ar')}}" value="{{ old('title_ar') }}" class="form-control" required>
                                        @error('title_ar')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    <div class="form-group col-6">
                                        <label for="title_en">{{__('admin.Title_En')}}: <span class="tx-danger">*</span></label>
                                        <input type="title_en" name="title_en" value="{{ $size->title_en }}" placeholder="{{__('admin.Title_En')}}" value="{{ old('title_en') }}" class="form-control" required>
                                        @error('title_en')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group  col-6">
                                        <label for="status">{{__('admin.Status')}}: <span class="tx-danger">*</span></label>
                                        <select name="status" class="form-control select2">
                                            <option value="1" {{ $size->status == 1 ? 'selected' : null }}>Active</option>
                                            <option value="0" {{ $size->status == 0 ? 'selected' : null }}>Inactive</option>
                                        </select>
                                        @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    <div class="form-group col-md-6">
                                        <label for="order_by">{{ trans('admin.order_by') }}: <span class="tx-danger">*</span></label>
                                        <input type="number" min="0" value="{{ $size->order_by }}" step="1" name="order_by" value="0" placeholder="{{ trans('admin.order_by') }}" required class="form-control">
                                        @error('order_by')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    <div class="btns-bottom col-md-12">
                                        <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                        <a href="{{ route('sizes.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
                                    </div>
                                </div>
                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
