@extends('admin::layouts.admin')
<title>{{trans('admin.FinancialTransfer')}} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.FinancialTransfer') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.FinancialTransfer') }}</li>
            </ol>
        </div>
        <div class="btn btn-list">
            <button type="button" id="toggleForm" class="btn ripple btn-info">{{ __('admin.filter') }}</button>
        </div>
       
    </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card custom-card overflow-hidden">
                        <div class="card-body" id="filterForm" style="display:none">
                             <form method="GET" action ="{{route('FinancialTransfer.index')}}">
                                <div class="row">
                                    
                                    <div class="form-group col-md-6">
                                        <lable for="branch_id">{{ __('admin.Admins') }}</lable>
                                        <select class="form-control select2" name="admin_id" id="admin_id">
                                            <option></option>
                                            @foreach($Admins as $Admin)
                                            <option value="{{ $Admin->id }}" {{ (request()->has('admin_id') && request()->get('admin_id') == $Admin->id)?'selected':'' }}>{{ $Admin->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <lable for="branch_id">{{ __('admin.To Admins') }}</lable>
                                        <select class="form-control select2" name="to_admin_id" id="to_admin_id">
                                            <option></option>
                                            @foreach($Admins as $Admin)
                                            <option value="{{ $Admin->id }}" {{ (request()->has('to_admin_id') && request()->get('to_admin_id') == $Admin->id)?'selected':'' }}>{{ $Admin->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                   
                                    <div class="form-group col-md-6">
                                        <lable for="branch_id">{{ __('admin.status') }}</lable>
                                        <select class="form-control select2" name="status" id="status">
                                            <option></option>
                                            <option value="Pending" {{ (request()->has('status') && request()->get('status') == 'Pending')?'selected':'' }}>{{ trans('home.Pending') }}</option>
                                            <option value="Accept" {{ (request()->has('status') && request()->get('status') == 'Accept')?'selected':'' }}>{{ trans('home.Accept') }}</option>
                                            <option value="Refuse" {{ (request()->has('status') && request()->get('status') == 'Refuse')?'selected':'' }}>{{ trans('home.Refuse') }}</option>
                                           
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="date_from">{{ trans('admin.date_from') }}</label>
                                        <input type="date" name="date_from" id="date_from" value="{{request('date_from') ? request('date_from') : ' ' }}" class="form-control" placeholder="select date" />
                                    </div>
                                    
                                    <div class="form-group col-md-6">
                                        <label for="date_to">{{ trans('admin.date_to') }}</label>
                                        <input type="date" name="date_to"  id="date_to" value="{{request('date_to') ? request('date_to') : ' ' }}" class="form-control" placeholder="select date" />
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
                                <th>{{ trans('admin.Admin') }}</th>
                                <th>{{ trans('admin.Admin Balance') }}</th>
                                <th>{{ trans('admin.To Admin') }}</th>
                                <th>{{ trans('admin.To Admin Balance') }}</th>
                                <th>{{ trans('admin.Amount') }}</th>
                                <th>{{ trans('admin.Status') }}</th>
                                <th>{{ trans('admin.created_at') }}</th>
                                <th>{{ trans('admin.operations') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($FinancialTransfers as $FinancialTransfer)
                                <tr id="{{$FinancialTransfer->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$FinancialTransfer->id}}"/></td>
                                    <td> {{ $FinancialTransfer->id }}</td>
                                    <td> {{ $FinancialTransfer->Admin->name ?? '' }}</td>
                                    <td>{{ $FinancialTransfer->FinancialBox->balance ?? ''}}</td>
                                    <td>{{ $FinancialTransfer->ToAdmin->name  ?? ''}}</td>
                                    <td>{{ $FinancialTransfer->ToFinancialBox->balance ?? ''}}</td>
                                    <td>{{ $FinancialTransfer->amount}}</td>
                                    <td> {{ $FinancialTransfer->status }}</td>
                                    <td> {{ $FinancialTransfer->created_at }}</td>
                               
                                    <td>
                                        
                                        @can('FinancialTransfer_delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-offer-{{ $FinancialTransfer->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                    </td>
                                    @can('FinancialTransfer_delete')
                                    <form action="{{ route('FinancialTransfer.destroy', $FinancialTransfer->id) }}" method="post" id="delete-offer-{{ $FinancialTransfer->id }}" class="d-none">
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