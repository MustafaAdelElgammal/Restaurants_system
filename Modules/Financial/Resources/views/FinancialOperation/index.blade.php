@extends('admin::layouts.admin')
<title>{{trans('admin.FinancialOperation')}} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.FinancialOperation') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.FinancialOperation') }}</li>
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
                        <form method="GET" action ="{{route('FinancialOperation.index')}}">
                            <div class="row">
                                {{--<div class="form-group col-md-6">
                                    <lable for="branch_id">{{ __('admin.branches') }}</lable>
                                    <select class="form-control select2" name="admin_id" id="admin_id">
                                        <option></option>
                                        @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}" {{ (request()->has('branch_id') && request()->get('branch_id') == $branch->id)?'selected':'' }}>{{ (App::getLocale() == 'en')?$branch->title_en:$branch->title_ar }}</option>
                                        @endforeach
                                    </select>
                                </div>--}}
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
                                    <lable for="branch_id">{{ __('admin.FinancialBoxs') }}</lable>
                                    <select class="form-control select2" name="financal_box_id" id="financal_box_id">
                                        <option></option>
                                        @foreach($FinancialBoxs as $FinancialBox)
                                        <option value="{{ $FinancialBox->id }}" {{ (request()->has('financal_box_id') && request()->get('financal_box_id') == $Admin->id)?'selected':'' }}>{{ $FinancialBox->admin_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <lable for="branch_id">{{ __('admin.operation_type') }}</lable>
                                    <select class="form-control select2" name="operation_type" id="operation_type">
                                        <option></option>
                                        <option value="order"    {{ (request()->has('operation_type') && request()->get('operation_type') == 'order')?'selected':'' }}>{{ trans('home.order') }}</option>
                                        <option value="transfer" {{ (request()->has('operation_type') && request()->get('operation_type') == 'transfer')?'selected':'' }}>{{ trans('home.transfer') }}</option>
                                        <option value="expenses" {{ (request()->has('operation_type') && request()->get('operation_type') == 'expenses')?'selected':'' }}>{{ trans('home.expenses') }}</option>
                                       
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <lable for="branch_id">{{ __('admin.type') }}</lable>
                                    <select class="form-control select2" name="type" id="type">
                                        <option></option>
                                        <option value="income"    {{ (request()->has('type') && request()->get('type') == 'income')?'selected':'' }}>{{ trans('home.income') }}</option>
                                        <option value="outcome" {{ (request()->has('type') && request()->get('type') == 'outcome')?'selected':'' }}>{{ trans('home.outcome') }}</option>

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
                                <th>{{trans('admin.Admin Name')}}</th>
                                <th>{{ trans('admin.operation_id') }}</th>
                                <th>{{ trans('admin.operation_typ') }}</th>
                                <th>{{ trans('admin.payment_type') }}</th>
                                <th>{{ trans('admin.type') }}</th>
                                <th>{{ trans('admin.value') }}</th>
                                <th>{{ trans('admin.balance') }}</th>
                                <th>{{ trans('admin.operations') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($FinancialOperations as $FinancialOperation)
                                <tr id="{{$FinancialOperation->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$FinancialOperation->id}}"/></td>
                                    <td> {{ $FinancialOperation->Admin->name ??''}}</td>
                                    <td> {{ $FinancialOperation->operation_id }}</td>
                                    <td>{{ $FinancialOperation->operation_type}}</td>
                                    <td>{{ $FinancialOperation->payment_type}}</td>
                                    <td>{{ $FinancialOperation->type}}</td>
                                    <td>{{ $FinancialOperation->value}}</td>
                                    <td> {{ $FinancialOperation->balance }}</td>
                               
                                    <td>
                                        
                                        @can('FinancialOperation delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-offer-{{ $FinancialOperation->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                    </td>
                                    @can('FinancialOperation delete')
                                    <form action="{{ route('FinancialOperation.destroy', $FinancialOperation->id) }}" method="post" id="delete-offer-{{ $FinancialOperation->id }}" class="d-none">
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