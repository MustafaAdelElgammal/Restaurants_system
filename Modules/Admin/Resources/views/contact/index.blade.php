@extends('admin::layouts.admin')
<title>{{ __('admin.contact_us') }} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.contact_us') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.contact_us') }}</li>
            </ol>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body">
                   
                    <div class="table-responsive">
                        <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                            <thead>
                                <tr>
                                    <th>{{trans('admin.id')}}</th>
                                    <th>{{trans('admin.name')}}</th>
                                    <th>{{trans('admin.email')}}</th>
                                    <th>{{trans('admin.phone')}}</th>
                                    <th>{{trans('admin.subject')}}</th>
                                    <th>{{ trans('admin.operations') }}</th>
                                </tr>

                            </thead>
                            <tbody>
                            @foreach ($contacts as $x)
                                <tr id="{{$x->id}}" style="{{ (!$x->seen)?'background: #122e4c;color: #e8ebef;':'' }}">
                                    <td> {{ $x->id }}</td>
                                    <td>{{ $x->name }}</td>
                                    <td>{{ $x->email }}</td>
                                    <td>{{ $x->phone }}</td>
                                    <td>{{ $x->subject }}</td>
                                    <td>
                                        <a href="{{ route('contactus.edit', $x->id) }}" class="btn btn-info"> <i class="fa fa-eye"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection