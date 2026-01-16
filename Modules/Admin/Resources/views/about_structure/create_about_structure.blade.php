@extends('admin::layouts.admin')
<title>{{trans('home.about_structure')}} /  {{trans('home.add')}} {{trans('home.about_structure')}}</title>

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <div class="card-title-wrap bar-warning">
                    <h4 class="card-title">{{trans('home.add')}} {{trans('home.about_structure')}}</h4>
                </div>
            </div>
            <div class="card-body">
                <div class="card-block">
                    {!! Form::open(['route' => 'about_structure.store', 'data-toggle'=>'validator','files' => true]) !!}
                    <div class="row">
                      <div class="form-group col-md-12">
                        <label>{{ trans('home.title') }} {{ trans('home.en') }}</label>
                        <input type="text" class="form-control" placeholder="{{trans('home.name')}}" name="title" required >
                      </div>

                      <div class="form-group col-md-12">
                        <label>{{ trans('home.title') }} {{ trans('home.ar') }}</label>
                        <input type="text" class="form-control" placeholder="{{trans('home.name')}}" name="title_ar" required >
                      </div>

                      <div class="form-group col-md-4">
                        <label>{{ trans('home.status') }}</label>
                        <select class="form-control select2" name="status" id="status" required>
                          <option></option>
                          <option value="1" selected>{{ trans('home.yes') }}</option>
                          <option value="0">{{ trans('home.no') }}</option>
                        </select>
                      </div>

                      <div class="form-group col-md-4">
                        <label>{{ trans('home.order') }}</label>
                        <input type="number" min="1" value="1" step="1" class="form-control" placeholder="{{trans('home.order')}}" name="order_by" required >
                      </div>
                      
                      <div class="form-group col-md-4">
                        <label>{{ trans('home.image') }}</label>
                        <input type="file" accept="image/*" class="form-control" placeholder="{{trans('home.image')}}" name="image" required >
                      </div>
                      
                      <div class="form-group col-md-12">
                        <label>{{ trans('home.text') }} {{ trans('home.en') }}</label>
                        <textarea class="form-control area1" name="text" placeholder="{{trans('home.text')}}"></textarea>
                      </div>

                      <div class="form-group col-md-12">
                        <label>{{ trans('home.text') }} {{ trans('home.ar') }}</label>
                        <textarea class="form-control area1" name="text_ar" placeholder="{{trans('home.text')}}"></textarea>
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

