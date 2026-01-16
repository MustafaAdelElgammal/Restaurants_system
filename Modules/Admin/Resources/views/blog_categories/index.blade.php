@extends('admin::layouts.admin')
<title>{{ __('admin.blog_categories') }} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.blog_categories') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.blog_categories') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('blog_categories_edit')
            <button class="btn ripple btn-info publishOrUnpublish" data-model="blog_categories"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
            @endcan
            @can('blog_categories_create')
            <a class="btn ripple btn-primary" href="{{ route('blog_categories.create') }}">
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
                                <th>{{ trans('admin.title') }} {{ __('admin.en') }}</th>
                                <th>{{ trans('admin.title') }} {{ __('admin.ar') }}</th>
                                <th>{{ trans('home.order') }}</th>
                                <th>{{ trans('home.status') }}</th>
                                <th>{{ trans('admin.operations') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($blog_categories as $category)
                                <tr id="{{$category->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$category->id}}"/></td>
                                    <td> {{ $category->id }}</td>
                                    
                                    <td>{{$category->title_en}}</td>
                                    <td>{{$category->title_ar}}</td>
                                    <td>{{ $category->order_by }}</td>
                                    <td>{{ ($category->status == 1)?trans('admin.published'):trans('admin.unpublished') }}</td>
                                    
                                    <td>
                                        @can('blog_categories_edit')
                                        <a href="{{ route('blog_categories.edit', $category->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('blog_categories_delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-offer-{{ $category->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                    </td>
                                    @can('blog_categories_delete')
                                    <form action="{{ route('blog_categories.destroy', $category->id) }}" method="post" id="delete-offer-{{ $category->id }}" class="d-none">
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
