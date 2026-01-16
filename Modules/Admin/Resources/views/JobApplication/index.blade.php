@extends('admin::layouts.admin')
<title>{{ __('admin.JobApplication') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.JobApplication') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.JobApplication') }}</li>
            </ol>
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
                                    <th>{{trans('home.id')}}</th>
                                    <th>{{trans('home.name')}} </th>
                                    <th>{{trans('home.email')}}</th>
                                    <th>{{trans('home.mobile')}}</th>
                                    <th>{{trans('home.created_at')}}</th>
                                </thead>
                                <tbody>
                                  @foreach ($JobApplications as $x)
                                    <tr id="{{$x->id}}">
                                        <td> {{ $x->id }}</td>
                                        <td> <a href="{{ route('JobApplication.show', $x->id) }}">{{ $x->name }}</a></td>
                                        <td> <a href="{{ route('JobApplication.show', $x->id) }}">{{ $x->email }}</a></td>
                                        <td> <a href="{{ route('JobApplication.show', $x->id) }}">{{ $x->mobile }}</a></td>
                                        <td> {{ $x->created_at }}</td>
                                       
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
