@extends('admin::layouts.admin')
<title>{{ __('admin.Bundles') }} / {{ __('admin.edit_item') }}</title>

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
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.Bundle') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('Bundle.index') }}">{{ __('admin.Bundle') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.edit') }} {{ __('admin.Bundle') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
               
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'PATCH','url' => route('Bundle.update',$Bundle->id),'files' => true]) !!}
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="title_en">{{trans('admin.title_en')}}:</label>
                                <input type="text" class="form-control" value="{{ $Bundle->title_en }}" placeholder="{{trans('admin.title_en')}}" name="title_en" required>
                                @error('title_en')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="title_ar">{{trans('admin.title_ar')}}:</label>
                                <input type="text" class="form-control" value="{{ $Bundle->title_ar }}" placeholder="{{trans('admin.title_ar')}}" name="title_ar" required>
                                @error('title_ar')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="short_desc_en">{{trans('admin.short_desc_en')}}:</label>
                                <textarea type="text" class="form-control" value="{{ $Bundle->short_desc_en }}" placeholder="{{trans('admin.short_desc_en')}}" name="short_desc_en" >
                               {{ $Bundle->short_desc_en }}
                                </textarea>
                                @error('short_desc_en')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="short_desc_ar">{{trans('admin.short_desc_ar')}}:</label>
                                <textarea type="text" class="form-control" value="{{ $Bundle->short_desc_ar }}" placeholder="{{trans('admin.short_desc_ar')}}" name="short_desc_ar" >
                               {{ $Bundle->short_desc_ar }}
                                </textarea>
                                @error('short_desc_ar')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="desc_en">{{trans('admin.desc_en')}}:</label>
                                <textarea type="text" class="form-control area1" value="{{ $Bundle->desc_en }}" placeholder="{{trans('admin.desc_en')}}" name="desc_en" >
                               {{ $Bundle->desc_en }}
                                </textarea>
                                @error('desc_en')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="desc_ar">{{trans('admin.desc_ar')}}:</label>
                                <textarea type="text" class="form-control area1" value="{{ $Bundle->desc_ar }}" placeholder="{{trans('admin.desc_ar')}}" name="desc_ar" >
                               {{ $Bundle->desc_ar }}
                                </textarea>
                                @error('desc_ar')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-4">
                                <label for="status">{{trans('admin.status')}}:</label>
                                <select class="form-control select2" name="status" id="status" required>
                                    <option value="1" {{ ($Bundle->status == 1)?'selected':'' }}>{{trans('admin.active')}}</option>
                                    <option value="0" {{ ($Bundle->status == 0)?'selected':'' }}>{{trans('admin.inactive')}}</option>
                                </select>
                                @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-4">
                                <label for="price">{{trans('admin.price')}}:</label>
                                <input type="number" class="form-control" value="{{ $Bundle->price }}" placeholder="{{trans('admin.price')}}" name="price" required>
                                @error('price')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-4">
                                <label for="image">{{trans('admin.image')}}:</label>
                                <input type="file" accept="image/*" class="form-control" placeholder="{{trans('admin.image')}}" name="image">
                                @error('image')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            @if($Bundle->image)
                            <div class="form-group col-md-12">
                                <img src="{{ url('public/uploads/Bundles/source') }}/{{ $Bundle->image }}" width="200"/>
                            </div>
                            @endif
                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                <a href="{{ route('Bundle.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
