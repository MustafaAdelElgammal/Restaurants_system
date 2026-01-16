@extends('admin::layouts.admin')
<title>{{ __('admin.regions') }} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.regions') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.regions') }}</li>
            </ol>
        </div>

        <div class="btn btn-list">
            @can('regions_edit')
            <button class="btn ripple btn-info publishOrUnpublish" data-model="regions"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
            @endcan
            @can('regions_create')
            <a class="btn ripple btn-primary" href="{{ route('regions.create') }}"><i class="fe fe-external-link"></i> Add new </a>
            @endcan
        </div>
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card">
                <div class="card-body">
                    
                    <div class="table-responsive">
                        <div class="table-responsive">
                            {!! $dataTable->table(['class'=>'table table-bordered border-t0 key-buttons text-nowrap w-100']) !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->
    

@endsection

@section('script')
{{$dataTable->scripts()}}
@endsection