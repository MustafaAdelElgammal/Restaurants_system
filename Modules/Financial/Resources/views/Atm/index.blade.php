@extends('admin::layouts.admin')
<title>{{trans('home.Atm')}}  </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.Atm') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.Atm') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
          
            @can('Atm_create')
            <a class="btn ripple btn-primary" href="{{ route('Atm.create') }}"><i class="fe fe-external-link"></i> {{ __('admin.add_new_item') }}</a>
            @endcan
            <button type="button" id="toggleForm" class="btn ripple btn-info">{{ __('admin.filter') }}</button>

        </div>

    </div>
    <div class="container">
         <div class="row">
            <div class="col-lg-12">
                <div class="card custom-card overflow-hidden">
                    <div class="card-body" id="filterForm" style="display:none">
                         <form method="GET" action ="{{route('Atm.index')}}">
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
                                <th>{{ trans('admin.Bank') }}</th>
                                <th>{{ trans('admin.code') }}</th>
                                <th>{{ trans('home.branch') }}</th>
                                <th>{{ trans('home.status') }}</th>
                                <th>{{ trans('admin.operations') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($Atms as $Atm)
                                <tr id="{{$Atm->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$Atm->id}}"/></td>
                                    <td> {{ $Atm->id }}</td>
                                    <td> {{ $Atm->bank }}</td>
                                    <td> {{ $Atm->code }}</td>
                                    <td>{{ $Atm->Branch->title_en ?? ' ' }}</td>
                                    <td>{{ ($Atm->status == 1)?trans('admin.published'):trans('admin.unpublished') }}</td>
                               
                                    <td>
                                        @can('Atm_edit')
                                        <a href="{{ route('Atm.edit', $Atm->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('Atm_delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-offer-{{ $Atm->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                    </td>
                                    @can('Atm_delete')
                                    <form action="{{ route('Atm.destroy', $Atm->id) }}" method="post" id="delete-offer-{{ $Atm->id }}" class="d-none">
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