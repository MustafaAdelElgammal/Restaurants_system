@extends('admin::layouts.admin')
<title>{{trans('home.about_structure')}} /  {{trans('home.edit')}} {{trans('home.about_structure')}}</title>

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <div class="card-title-wrap bar-warning">
                    <h4 class="card-title">{{trans('home.edit')}} {{trans('home.about_structure')}}</h4>
                </div>
            </div>
            <div class="card-body">
                <div class="card-block">

                    {!! Form::open(['method'=>'PATCH','url' => route('about_structure.update',$about->id),'files' => true]) !!}
                    <div class="row">
                      <div class="form-group col-md-12">
                        <label for="name">{{trans('home.title')}} {{ trans('home.en') }}:</label>
                        <input type="text" class="form-control" placeholder="{{trans('home.title')}} {{ trans('home.en') }}" name="title" value="{{$about->title}}" id="title" >
                      </div>

                      <div class="form-group col-md-12">
                        <label for="name">{{trans('home.title')}} {{ trans('home.ar') }}:</label>
                        <input type="text" class="form-control" placeholder="{{trans('home.title')}} {{ trans('home.ar') }}" name="title_ar" value="{{$about->title_ar}}" id="title_ar" >
                      </div>

                      <div class="form-group col-md-6">
                        <label>{{ trans('home.status') }}</label>
                        <select class="form-control select2" name="status" id="status" required>
                          <option></option>
                          <option value="1" {{ ($about->status == 1)?'selected':'' }}>{{ trans('home.yes') }}</option>
                          <option value="0" {{ ($about->status == 0)?'selected':'' }}>{{ trans('home.no') }}</option>
                        </select>
                      </div>

                      <div class="form-group col-md-6">
                        <label>{{ trans('home.order') }}</label>
                        <input type="number" min="1" value="{{ $about->order_by }}" step="1" class="form-control" placeholder="{{trans('home.order')}}" name="order_by" required >
                      </div>
                      
                      @if($about->image)
                      <div class="form-group col-md-6">
                        <span>{{trans('home.imageshow')}} :</span> 
                        <img src="{{url('public/uploads/abouts/source')}}/{{$about->image}}" width="200">
                      </div>
                      @endif
                          
                      <div class="form-group col-md-6">
                        <label>{{ trans('home.image') }}</label>
                        <input type="file" accept="image/*" class="form-control" placeholder="{{trans('home.image')}}" name="image" >
                      </div>
                      
                      <div class="form-group col-md-12">
                        <label>{{ trans('home.text') }} {{ trans('home.en') }}</label>
                        <textarea class="form-control area1" name="text" placeholder="{{trans('home.text')}}">{{ $about->text }}</textarea>
                      </div>

                      <div class="form-group col-md-12">
                        <label>{{ trans('home.text') }} {{ trans('home.ar') }}</label>
                        <textarea class="form-control area1" name="text_ar" placeholder="{{trans('home.text')}}">{{ $about->text_ar }}</textarea>
                      </div>
                    </div>
                      <div class="btns-bottom">
                          @can('about_structure_add_edit')
                          <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('home.submit')}}</button>
                          @endcan
                          <a href="{{ route('about_structure.index') }}" id="back" class="btn btn-danger mr-1">{{trans('home.back')}}</a>
                      </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

