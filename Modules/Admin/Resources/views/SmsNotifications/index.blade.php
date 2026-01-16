@extends('admin::layouts.admin')
<title>{{ __('admin.SmsNotifications') }} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.SmsNotifications') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.SmsNotifications') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('SmsNotifications_edit')
            <button class="btn ripple btn-info publishOrUnpublish" data-model="SmsNotifications"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
            @endcan
            @can('SmsNotifications_create')
            <a class="btn ripple btn-primary" href="{{route('SmsNotifications.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.SmsNotifications')}}</a>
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
                                    <th>{{ trans('admin.id') }}</th>
                                    <th>{{ trans('admin.text') }}</th>
                                    <th>{{ trans('admin.send_status') }}</th>
                                    <th>{{ trans('admin.type') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($SmsNotifications as $x)
                                <tr id="{{$x->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$x->id}}"/></td>
                                    <td> {{ $x->id }}</td>
                                
                                    <td> {{ $x->text }}</td>
                                    <td> {{ ($x->send_status == 1)?'Sending' : 'pending' }}</td>
                                    <td> {{ ($x->type == 1 )?'General' :'other' }}</td>
                                    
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
