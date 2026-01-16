@extends('admin::layouts.admin')
<title>{{ __('admin.testomnials') }} /{{ __('admin.edit_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.testomnials') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('testomnials.index') }}">{{ __('admin.testomnials') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.edit_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
              
                <div class="card-body">
                    <div class="card-block">
                        
                    {!! Form::open(['method'=>'PATCH','url' => route('testomnials.update',$testomnial->id),'files' => true]) !!}
                    <div class="row">
                      <div class="form-group col-md-6">
                        <label for="name">{{trans('home.name')}} {{ trans('home.en') }}:</label>
                        <input type="text" class="form-control" placeholder="{{trans('home.name')}} {{ trans('home.en') }}" name="name" value="{{$testomnial->name}}" id="name" >
                      </div>

                      <div class="form-group col-md-6">
                        <label for="name">{{trans('home.name')}} {{ trans('home.ar') }}:</label>
                        <input type="text" class="form-control" placeholder="{{trans('home.name')}} {{ trans('home.ar') }}" name="name_ar" value="{{$testomnial->name_ar}}" id="name_ar" >
                      </div>
                      
                      <div class="form-group col-md-6">
                        <label for="name">{{trans('home.position')}} {{ trans('home.en') }}:</label>
                        <input type="text" class="form-control" placeholder="{{trans('home.position')}} {{ trans('home.en') }}" name="position" value="{{$testomnial->position}}" id="position" >
                      </div>

                      <div class="form-group col-md-6">
                        <label for="name">{{trans('home.position')}} {{ trans('home.ar') }}:</label>
                        <input type="text" class="form-control" placeholder="{{trans('home.position')}} {{ trans('home.ar') }}" name="position_ar" value="{{$testomnial->position_ar}}" id="position_ar" >
                      </div>

                      <div class="form-group col-md-6">
                        <label>{{ trans('home.status') }}</label>
                        <select class="form-control" name="status" id="status" required>
                          <option></option>
                          <option value="1" {{ ($testomnial->status == 1)?'selected':'' }}>{{ trans('home.yes') }}</option>
                          <option value="0" {{ ($testomnial->status == 0)?'selected':'' }}>{{ trans('home.no') }}</option>
                        </select>
                      </div>

                      <div class="form-group col-md-6">
                        <label>{{ trans('home.order') }}</label>
                        <input type="number" min="1" value="{{ $testomnial->order_by }}" step="1" class="form-control" placeholder="{{trans('home.order')}}" name="order_by" required >
                      </div>
                      
                      @if($testomnial->image)
                      <div class="form-group col-md-6">
                        <span>{{trans('home.imageshow')}} :</span> 
                        <img src="{{url('public/uploads/testomnials/source')}}/{{$testomnial->image}}" width="200">
                      </div>
                      @endif
                          
                      <div class="form-group col-md-6">
                        <label>{{ trans('home.image') }}</label>
                        <input type="file" accept="image/*" class="form-control" placeholder="{{trans('home.image')}}" name="image" >
                      </div>
                      
                      <div class="form-group col-md-12">
                        <label>{{ trans('home.text') }} {{ trans('home.en') }}</label>
                        <textarea class="form-control" name="text" placeholder="{{trans('home.text')}}">{{ $testomnial->text }}</textarea>
                      </div>

                      <div class="form-group col-md-12">
                        <label>{{ trans('home.text') }} {{ trans('home.ar') }}</label>
                        <textarea class="form-control" name="text_ar" placeholder="{{trans('home.text')}}">{{ $testomnial->text_ar }}</textarea>
                      </div>
                    </div>
                      <div class="btns-bottom">
                          @can('testomnials_edit')
                          <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('home.submit')}}</button>
                          @endcan
                          <a href="{{ route('testomnials.index') }}" id="back" class="btn btn-danger mr-1">{{trans('home.back')}}</a>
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
        $('#status').select2({
            'placeholder' : 'إختر الحالة ',
        });
        $('#lang').select2({
            'placeholder' : 'أختار اللغة',
        });

        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#showimage')
                        .attr('src', e.target.result)
                        .width(150)
                        .height(200);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

    </script>
@endsection
