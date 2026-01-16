@extends('admin::layouts.admin')
<title>{{ __('admin.blogs') }} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.blogs') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.blogs') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('blogs_edit')
            <button class="btn ripple btn-info publishOrUnpublish" data-model="blogs"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
            @endcan
            @can('blogs_create')
            <a class="btn ripple btn-primary" href="{{ route('blogs.create') }}">
                <i class="fe fe-external-link"></i> {{ __('admin.add_new_item') }}
            </a>
            @endcan
        </div>
        
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body">
                    
                    <div class="table-responsive">
                        <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                            <thead>
                            <tr>
                                <th><input type="checkbox" id="checkAll"/></th>
                                <th>{{trans('admin.id')}}</th>
                                <th>{{ trans('admin.blog_categories') }}</th>
                                <th>{{ trans('admin.title') }}</th>
                                <th>{{ trans('home.order') }}</th>
                                <th>{{ trans('home.status') }}</th>
                                <th>{{ trans('admin.operations') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($blogs as $blog)
                                <tr id="{{$blog->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$blog->id}}"/></td>
                                    <td> {{ $blog->id }}</td>
                                    
                                    <td>@if($blog->category) {{ (App::getLocale() == 'en')?$blog->category->title_en:$blog->category->title_ar}} @endif</td>
                                    <td>{{(App::getLocale() == 'en')?$blog->title_en:$blog->title_ar}}</td>
                                    <td>{{ $blog->order_by }}</td>
                                    <td>{{ ($blog->status == 1)?trans('admin.published'):trans('admin.unpublished') }}</td>
                                    
                                    <td>
                                        @can('blogs_edit')
                                        <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('blogs_delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-offer-{{ $blog->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                    </td>
                                    @can('blogs_delete')
                                    <form action="{{ route('blogs.destroy', $blog->id) }}" method="post" id="delete-offer-{{ $blog->id }}" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    @endcan
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->
@endsection
