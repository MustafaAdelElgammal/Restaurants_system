@extends('admin::layouts.admin')
<title>{{ __('admin.blogs') }} / {{ __('admin.edit_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.blogs') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('blogs.index') }}">{{ __('admin.blogs') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.edit_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'PATCH','url' => route('blogs.update',$blog->id),'files'=>'true']) !!}
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="title_en">{{trans('admin.title')}} {{ trans('admin.en') }} :</label>
                                <input type="text" class="form-control" placeholder="{{trans('admin.title')}}" name="title_en" value="{{$blog->title_en}}" id="title_en" >
                            </div>

                            <div class="form-group col-md-6">
                                <label for="title_ar">{{trans('admin.title')}} {{ trans('admin.ar') }} :</label>
                                <input type="text" class="form-control" placeholder="{{trans('admin.title')}}" name="title_ar" value="{{$blog->title_ar}}" id="title_ar" >
                            </div>
                            <div class="form-group col-md-12">
                                <label>{{ __('admin.link') }}</label>
                                <input type="text" value="{{ $blog->link }}" class="form-control" placeholder="{{__('admin.link')}}" name="link" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.order_by') }}</label>
                                <input type="number" value="{{ $blog->order_by }}" min="1" step="1" class="form-control" placeholder="{{__('admin.order_by')}}" name="order_by" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.image') }}</label>
                                <input type="file" accept="image/*" class="form-control" name="image">
                            </div>
                            @if($blog->image != null && $blog->image != '')
                            <div class="form-group col-md-12">
                                <label>{{ __('admin.image') }}</label>
                                <img src="{{ url('public/uploads/blogs/source') }}/{{ $blog->image }}" />
                            </div>
                            @endif
                            <div class="form-group col-md-6">
                                <label>{{ trans('admin.status') }}</label>
                                <select class="form-control select2" name="status" id="status" required>
                                    <option></option>
                                    <option value="1" {{ ($blog -> status == 1)?'selected':'' }}>{{ trans('admin.yes') }}</option>
                                    <option value="0" {{ ($blog -> status == 0)?'selected':'' }}>{{ trans('admin.no') }}</option>
                                </select>
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.blog_categories') }}</label>
                                <select class="form-control select2" name="blog_category_id" id="blog_category_id" required>
                                    <option></option>
                                    @foreach($blog_categories as $blog_category)
                                    <option value="{{ $blog_category->id }}" {{ ($blog_category->id == $blog->blog_category_id)?'selected':'' }}>{{ (App::getLocale() == 'en')?$blog_category->title_en:$blog_category->title_ar }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.description') }} {{ __('admin.en') }} </label>
                                <textarea class="form-control" rows="5" name="description_en" id="description_en">{{ $blog->description_en }}</textarea>
                            </div>
    
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.description') }} {{ __('admin.ar') }}</label>
                                <textarea class="form-control" rows="5" name="description_ar" id="description_ar">{{ $blog->description_ar }}</textarea>
                            </div>
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.text') }} {{ __('admin.en') }} </label>
                                <textarea class="form-control area1" name="text_en" id="text_en">{{ $blog->text_en }}</textarea>
                            </div>
    
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.text') }} {{ __('admin.ar') }}</label>
                                <textarea class="form-control area1" name="text_ar" id="text_ar">{{ $blog->text_ar }}</textarea>
                            </div>
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.meta_key') }} </label>
                                <textarea class="form-control" name="meta_keywords" id="meta_keywords">{{ $blog->meta_key }}</textarea>
                            </div>
    
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.meta_desc') }}</label>
                                <textarea class="form-control" name="meta_desc" id="meta_desc">{{ $blog->meta_desc }}</textarea>
                            </div>

                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('admin.submit')}}</button>
                                <a href="{{ route('blogs.index') }}" id="back" class="btn btn-danger mr-1">{{trans('admin.back')}}</a>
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
