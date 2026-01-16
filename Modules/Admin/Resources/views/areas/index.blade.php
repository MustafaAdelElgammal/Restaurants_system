@extends('admin::layouts.admin')
<title>{{ __('admin.areas') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.areas') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.areas') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('areas_edit')
            <button class="btn ripple btn-info publishOrUnpublish" data-model="areas"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
            <button type="button" class="btn ripple btn-primary" data-toggle="modal" data-target="#deliveryModal">{{ __('admin.change_delivery_cost_all') }}</button>

            @endcan
            @can('areas_create')
            <a class="btn ripple btn-primary" href="{{ route('areas.create') }}"><i class="fe fe-external-link"></i> {{ __('admin.add_new_item') }}</a>
            @endcan
            <button type="button" id="toggleForm" class="btn ripple btn-info">{{ __('admin.filter') }}</button>
        </div>

        
        
    </div>
  
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card custom-card overflow-hidden">
                        <div class="card-body" id="filterForm" style="display:none">
                             <form method="GET" action ="{{route('areas.index')}}">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <lable for="branch_id">{{ __('admin.branches') }}</lable>
                                        <select class="form-control select2" name="branch_id" id="branch_id">
                                            <option></option>
                                            @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}" {{ (request()->has('branch_id') && request()->get('branch_id') == $branch->id)?'selected':'' }}>{{ (App::getLocale() == 'en')?$branch->title_en:$branch->title_ar }}</option>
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
        </div>
        <div class="modal fade" id="deliveryModal" role="dialog">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title" id="addEditCitiesLabel">{{ __('admin.change_delivery_cost_all') }}</h4>
                    </div>
                    <form method="post" action="{{ route('branches.delivery_cost_all') }}" enctype="multipart/form-data">
                        <div class="modal-body">
                            {{ csrf_field() }}
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label for="delivery_cost">Delivery Cost</label>
                                    <input type="number" min="0" step="0.01" class="form-control" name="delivery_cost" id="delivery_cost" value="0.00" required>
                                </div>
                            </div>
                        </div>
            
                        <div class = "modal-footer">
                            <span class ="margin-right-10 loading hide"><i class = "fa fa-spin fa-spinner"></i></span>
                            <button type="submit" class="btn btn-info">{{__("admin.save")}}</button>
                            <button type="button" class="btn btn-danger" data-dismiss = "modal">{{__("admin.close")}}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    
        
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card">
                <div class="card-body">
                   
                    <div class="table-responsive">
                        <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                            <thead>
                            <tr>
                                <th><input type="checkbox" id="checkAll"/></th>
                                <th>{{trans('admin.id')}}</th>
                                <th>{{ trans('admin.name') }}</th>
                                <th>{{ trans('home.branch') }}</th>
                                <th>{{ trans('home.delivery_time') }}</th>
                                <th>{{ trans('home.delivery_cost') }}</th>
                                <th>{{ trans('home.status') }}</th>
                                <th>{{ trans('admin.operations') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($areas as $area)
                                <tr id="{{$area->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$area->id}}"/></td>
                                    <td> {{ $area->id }}</td>
                                    
                                    <td>{{(App::getLocale() == 'en')?$area->name_en:$area->name_ar}}</td>
                                    <td>{{ $area->Branch->title_en ?? ' ' }}</td>
                                    <td> {{ $area->delivery_time }}</td>
                                    <td> {{ $area->delivery_cost }}</td>
                                    <td>{{ ($area->status == 1)?trans('admin.published'):trans('admin.unpublished') }}</td>
                                    
                                    <td>
                                        @can('areas_edit')
                                        <a href="{{ route('areas.edit', $area->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('areas_delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-offer-{{ $area->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                    </td>
                                    @can('areas_delete')
                                    <form action="{{ route('areas.destroy', $area->id) }}" method="post" id="delete-offer-{{ $area->id }}" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    @endcan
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

@section('script')
<script>
    $('#toggleForm').on('click', function() {
        $('#filterForm').slideToggle(); 
    });
</script>
@endsection