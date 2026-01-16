@extends('admin::layouts.admin')
<title>{{ __('admin.FormUserAnswer') }} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.FormUserAnswer') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.FormUserAnswer') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('FormUserAnswer_delete')
                <button type="button" name="btn_delete" id="btn_delete" class="btn mr-1 shadow-z-2 btn-danger"><i class="icon-trash"></i>{{trans('home.delete')}}</button>
            @endcan
            @can('FormUserAnswer_edit')
                <button type="button" name="btn_active" id="btn_active" class="btn mr-1 shadow-z-2 btn-secondary">{{trans('home.published')}} / {{ trans('home.unpublished') }}</button>
            @endcan
        </div>
        
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body">
                    
                  <table  class="table table-striped table-bordered excep-print-btns" id="datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{trans('admin.name')}}</th>
                            <th>{{trans('admin.branch')}}</th>
                            <th>{{trans('admin.phone')}}</th>
                            <th>{{trans('admin.order_id')}}</th>
                            <th>{{trans('admin.visit date')}}</th>
                            <th>{{trans('admin.visit time')}}</th>
                            <th>{{trans('admin.created_at')}}</th>
                            
                        </tr>
                        
                    </thead>
                    <tbody>
                        @foreach ($FormUsers as $keyy => $FormUser)
                        <tr id="{{$keyy}}">
                            <td>{{ $keyy +1 }}</td>
                            <td>
                                <a href="{{route('FormUserAnswer.show',$FormUser->id)}}">{{ $FormUser->name }}</a>
                            </td>
                            <td>{{ $FormUser->getBranch->title_en }}</td>
                            <td>{{ $FormUser->phone }}</td>
                            <td>{{ $FormUser->order_id }}</td>
                            <td>{{ $FormUser->visit_date }}</td>
                            <td>{{ $FormUser->visit_time }}</td>
                            <td>{{ $FormUser->created_at }}</td>
                            
                        </tr>
                        @endforeach
                    </tbody>
                  </table>
                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->
@endsection
