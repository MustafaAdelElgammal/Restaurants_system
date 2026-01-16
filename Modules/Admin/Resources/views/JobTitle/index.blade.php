@extends('admin::layouts.admin')
<title>{{ __('admin.JobTitle') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.JobTitle') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.JobTitle') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('JobTitle_edit')
            <button class="btn ripple btn-info publishOrUnpublish" data-model="blogs"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
            @endcan
            @can('JobTitle_create')
            <a class="btn ripple btn-primary" href="{{ route('JobTitle.create') }}"> 
                <i class="fe fe-external-link"></i> {{ __('admin.add JobTitle') }}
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
                                    <th><input type="checkbox" id="checkAll"/></th>
                                    <th>{{trans('home.id')}}</th>
                                    <th>{{trans('home.name')}} {{ trans('home.en') }}</th>
                                    <th>{{trans('home.name')}} {{ trans('home.ar') }}</th>
                                    <th>{{trans('home.status')}}</th>
                                </thead>
                                <tbody>
                                  @foreach ($JobTitles as $x)
                                    <tr id="{{$x->id}}">
                                        <td> <input type="checkbox" name="checkbox" class="tableChecked"  value="{{$x->id}}" /> </td>
                                        <td> {{ $x->id }}</td>
                                        <td> <a href="{{ route('JobTitle.edit', $x->id) }}">{{ $x->name_en }}</a></td>
                                        <td> <a href="{{ route('JobTitle.edit', $x->id) }}">{{ $x->name_ar }}</a></td>
                                       
                                        <td>@if($x->status) {{ trans('home.published') }} @else {{ trans('home.unpublished') }} @endif</td>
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
