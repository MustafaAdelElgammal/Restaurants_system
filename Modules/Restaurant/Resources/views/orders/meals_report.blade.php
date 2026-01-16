@extends('admin::layouts.admin')
<title>{{ __('admin.meals_report') }}</title>

@section('head')
<title>{{ __('admin.orders') }}</title>
@endsection
@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.meals_report') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.meals_report') }}</li>
            </ol>
        </div>
        <div class="btn btn-list">
            <button type="button" id="toggleForm" class="btn ripple btn-info">{{ __('admin.filter') }}</button>
            
        </div>
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body" id="filterForm" style="display:none">
                    <form action="{{ route('admin.meals_report') }}" method="GET">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <lable for="date_from">{{ __('admin.date_from') }}</lable>
                                <input type="date" name="date_from" value="{{ (request()->has('date_from'))?request()->get('date_from'):'' }}" id="date_from" class="form-control" placeholder="{{ __('admin.date_from') }}"/>
                            </div>
                            <div class="form-group col-md-6">
                                <lable for="date_to">{{ __('admin.date_to') }}</lable>
                                <input type="date" name="date_to" value="{{ (request()->has('date_to'))?request()->get('date_to'):'' }}" id="date_to" class="form-control" placeholder="{{ __('admin.date_to') }}"/>
                            </div>
                            <div class="form-group col-md-6">
                                <lable for="branch_id">{{ __('admin.branches') }}</lable>
                                <select class="form-control select2" name="branch_id" id="branch_id">
                                    <option></option>
                                    @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ (request()->has('branch_id') && request()->get('branch_id') == $branch->id)?'selected':'' }}>{{ (App::getLocale() == 'en')?$branch->title_en:$branch->title_ar }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <lable for="menu_id">{{ __('admin.menus') }}</lable>
                                <select class="form-control select2" name="menu_id" id="menu_id">
                                    <option></option>
                                    @foreach($menus as $menu)
                                    <option value="{{ $menu->id }}" {{ (request()->has('menu_id') && request()->get('menu_id') == $menu->id)?'selected':'' }}>{{ (App::getLocale() == 'en')?$menu->title_en:$menu->title_ar }}</option>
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
    
    <!-- End Row -->
@endsection

@push('scripts')
    {{$dataTable->scripts()}}
     <script>
    $('#toggleForm').on('click', function() {
        $('#filterForm').slideToggle(); 
    });
</script>
@endpush