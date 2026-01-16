@extends('admin::layouts.admin')
<title>{{ __('admin.Forms') }} /__('admin.edit_item') }}</title>

@section('style')
<style>
    .select2.select2-container{
        width:100% !important;
    }
</style>
@endsection
@section('content')
    <div class="page-header">
                            @include('components.form_nav')

        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.Forms') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('Forms.index') }}">{{ __('admin.Forms') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.edit_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
              
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'PATCH','url' => route('Forms.update',$form->id),'files' => true]) !!}
                            <div class="row">
                              <div class="form-group col-md-6">
                                <label for="name">{{trans('home.title')}} {{ trans('home.en') }} <span style="color:red;font-size: medium;">*</span>:</label>
                                <input type="text" class="form-control" placeholder="{{trans('home.title')}} {{ trans('home.en') }}" name="title_en" value="{{$form->title_en}}" id="title_en" required>
                              </div>
        
                              <div class="form-group col-md-6">
                                <label for="name">{{trans('home.title')}} {{ trans('home.ar') }} <span style="color:red;font-size: medium;">*</span>:</label>
                                <input type="text" class="form-control" placeholder="{{trans('home.title')}} {{ trans('home.ar') }}" name="title_ar" value="{{$form->title_ar}}" id="title_ar" required>
                              </div>
                              
                                 <div class="form-group col-md-12">
                                    @if($form->image != null && $form->image != '')
                                        <label for="image">{{ trans('home.image') }} </label>
                                        <img src="{{ url('uploads/forms/source') }}/{{ $form->image }}" />
                                    @endif
                                </div>
                                
                                <!--<div class="form-group col-md-6">-->
                                <!--    @if($form->youtube_link)-->
                                <!--    <iframe width="100%" height="200" src="{{$form->youtube_link}}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>-->
                                <!--    @endif-->
                                <!--</div>-->
                                
                              <div class="form-group col-md-6">
                                <label>{{ trans('home.status') }} <span style="color:red;font-size: medium;">*</span></label>
                                <select class="form-control" name="status" id="status" required>
                                  <option></option>
                                  <option value="1" {{ ($form->status == 1)?'selected':'' }}>{{ trans('home.yes') }}</option>
                                  <option value="0" {{ ($form->status == 0)?'selected':'' }}>{{ trans('home.no') }}</option>
                                </select>
                              </div>
        
                              <div class="form-group col-md-6">
                                <label for="image">{{ trans('home.image') }} (920*370)</label>
                                <input type="file" accept="image/*" class="form-control" placeholder="{{trans('home.image')}}" name="image" >
                              </div>
                            <!--  <div class="form-group col-md-12">-->
                            <!--    <label for="youtube_link">{{trans('home.youtube_link')}} :</label>-->
                            <!--    <input type="url" class="form-control" value="{{ $form->youtube_link }}" placeholder="{{trans('home.youtube_link')}}" name="youtube_link" id="youtube_link">-->
                            <!--</div>-->
                            
                                
                              <div class="form-group col-md-6">
                                <label for="text_en">{{ trans('home.text') }} {{ trans('home.en') }}</label>
                                <textarea class="form-control area1" rows="5" name="text_en" placeholder="{{trans('home.text_en')}}">{{ $form->text_en }}</textarea>
                              </div>
        
                              <div class="form-group col-md-6">
                                <label for="text_ar">{{ trans('home.text') }} {{ trans('home.ar') }}</label>
                                <textarea class="form-control area1" rows="5" name="text_ar" placeholder="{{trans('home.text_ar')}}">{{ $form->text_ar }}</textarea>
                              </div>
                              
                              <div class="form-group col-md-6">
                                <label>{{ trans('home.meta_keywords') }}</label>
                                <textarea class="form-control" rows="5" name="meta_keywords" placeholder="{{trans('home.meta_keywords')}}">{{ $form->meta_keywords }}</textarea>
                              </div>
        
                              <div class="form-group col-md-6">
                                <label>{{ trans('home.meta_description') }}</label>
                                <textarea class="form-control" rows="5" name="meta_description" placeholder="{{trans('home.meta_description')}}">{{ $form->meta_description }}</textarea>
                              </div>
                              
                              
                              <div class="form-group col-md-6">
                                <label for="link">{{trans('home.link')}}<span style="color:red;font-size: medium;">*</span>:</label>
                                <input type="text" class="form-control" placeholder="{{trans('home.link')}}" name="link" value="{{$form->link}}" id="link" required>
                              </div>
                              
                              
                            </div>
                              <div class="btns-bottom">
                                  @can('Forms_edit')
                                  <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('home.submit')}}</button>
                                  @endcan
                                  <a href="{{ route('Forms.index') }}" id="back" class="btn btn-danger mr-1">{{trans('home.back')}}</a>
                              </div>
                            {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
