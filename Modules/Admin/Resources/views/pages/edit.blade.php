@extends('admin::layouts.admin')
<title>{{ __('admin.pages') }} /{{ __('admin.edit_item') }}</title>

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
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.pages') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('pages.index') }}">{{ __('admin.pages') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add') }} {{ __('admin.pages') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'PATCH','url' => route('pages.update',$page->id),'files' => true]) !!}
                        <div class="row">
                            <div class="form-group col-6">
                                <label for="title_ar">{{__('admin.Title_Ar')}}: <span class="tx-danger">*</span></label>
                                <input type="text" name="title_ar" placeholder="{{__('admin.Title_Ar')}}" value="{{ $page->title_ar }}" class="form-control" required>
                                @error('title_ar')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-6">
                                <label for="title_en">{{__('admin.Title_En')}}: <span class="tx-danger">*</span></label>
                                <input type="title_en" name="title_en" placeholder="{{__('admin.Title_En')}}" value="{{ $page->title_en }}" class="form-control" required>
                                @error('title_en')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-6">
                                <label for="text_ar">{{__('admin.text_ar')}}: </label>
                                <textarea name="text_ar" class="form-control area1" id="text_ar" placeholder="{{__('admin.text_ar')}}">{{ $page->text_ar }}</textarea>
                                @error('text_ar')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-6">
                                <label for="text_en">{{__('admin.text_en')}}: </label>
                                <textarea name="text_en" class="form-control area1" id="text_en" placeholder="{{__('admin.text_en')}}">{{ $page->text_en }}</textarea>
                                @error('text_en')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label for="status">{{trans('admin.status')}}:</label>
                                <select class="form-control select2" name="status" id="status" required>
                                    <option value="1" {{ ($page->status == 1)?'selected':'' }}>{{trans('admin.active')}}</option>
                                    <option value="0" {{ ($page->status == 0)?'selected':'' }}>{{trans('admin.inactive')}}</option>
                                </select>
                                @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="image">{{trans('admin.image')}}:</label>
                                <input type="file" accept="image/*" class="form-control" placeholder="{{trans('admin.image')}}" name="image">
                                @error('image')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            @if($page->image)
                            <div class="form-group col-md-12">
                                <img src="{{ url('public/uploads/pages/source') }}/{{ $page->image }}" />
                            </div>
                            @endif
                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                <a href="{{ route('pages.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
