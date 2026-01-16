@extends('admin::layouts.admin')
<title>{{ __('admin.SystemNotifications') }} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.SystemNotifications') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.SystemNotifications') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('SystemNotifications_edit')
            <button class="btn ripple btn-info publishOrUnpublish" data-model="SystemNotifications"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
            @endcan
            @can('SystemNotifications_create')
            <a class="btn ripple btn-primary" href="{{route('SystemNotifications.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.SystemNotifications')}}</a>
            @endcan
        </div>
        
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body">
                    @php
                    $limitExceeded = session()->pull('notification_limit_exceeded');
                    @endphp
                    
                    @if($limitExceeded)
                        <div class="alert alert-danger">
                            {{ __('home.You have exceeded your notifications limit') }}
                        </div>
                    @endif
                   
                    <div class="table-responsive">
                        <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="checkAll"/></th>
                                    <th>{{ trans('admin.id') }}</th>
                                    
                                    <th>{{ trans('admin.image') }}</th>
                                    <th>{{ trans('admin.title') }}</th>
                                    <th>{{ trans('admin.text') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($SystemNotifications as $x)
                                <tr id="{{$x->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$x->id}}"/></td>
                                    <td> {{ $x->id }}</td>
                                    <td><img src="{{ url('public/uploads/SystemNotifications/source') }}/{{ $x->image }}" /></td>
                                    
                                    <td> {{ $x->title }}</td>
                                    <td> {{ $x->text }}</td>
                                    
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
