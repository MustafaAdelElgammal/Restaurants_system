@extends('admin::layouts.admin')
<title>{{trans('admin.Customers')}} </title>

@section('style')
<style>
    .select2-container {
        width: 100% !important;
    }
</style>
@endsection

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.Customers') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.Customers') }}</li>
            </ol>
        </div>
        <div class="btn btn-list">
            <button type="button" id="toggleForm" class="btn ripple btn-info">{{ __('admin.filter') }}</button>
        </div>
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden" id="filterForm" style="display:none">
                
                <div class="card-body" >
                    <form action="{{ route('Customers') }}" method="GET">
                        <div class="row">
                            
                            <div class="form-group col-md-6">
                                <lable class="form-label" for="segmentation_id">{{ __('admin.users_segmentations') }}</lable>
                                <select class="form-control select2" name="segmentation_id" id="segmentation_id">
                                    <option></option>
                                    @foreach($users_segmentations as $user_segmentation)
                                    <option value="{{ $user_segmentation->id }}" {{ (request()->has('segmentation_id') && request()->get('segmentation_id') == $user_segmentation->id)?'selected':'' }}>{{ $user_segmentation->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="form-group col-md-12">
                                <button type="submit" class="btn btn-primary">{{ __('admin.search') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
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
    <script>
    $('#toggleForm').on('click', function() {
        $('#filterForm').slideToggle(); 
    });
</script>
@endpush
