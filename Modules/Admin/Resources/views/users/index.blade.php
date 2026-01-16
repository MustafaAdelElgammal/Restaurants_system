@extends('admin::layouts.admin')
<title>{{ __('admin.users') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.users') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.users') }}</li>
            </ol>
        </div>
        <div class="btn btn-list">
            @can('users_edit')
            <button class="btn ripple btn-info publishOrUnpublish" data-model="users"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
            @endcan
            @can('users_create')
            <a class="btn ripple btn-primary" href="{{ route('users.create') }}"><i class="fe fe-external-link"></i>{{ __('admin.add_new_item') }}</a>
            @endcan
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body">
                    
                    <div class="table-responsive">
                        {{$dataTable->table(['class' => 'table table-bordered border-t0 key-buttons text-nowrap w-100'])}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{$dataTable->scripts()}}
@endpush
