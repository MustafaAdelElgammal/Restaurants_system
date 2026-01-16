@extends('admin::layouts.admin')
<title>{{trans('admin.Expenses')}}  </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.Expenses') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.Expenses') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
          
            @can('Expenses_create')
            <a class="btn ripple btn-primary" href="{{ route('Expenses.create') }}"><i class="fe fe-external-link"></i> {{ __('admin.add_new_item') }}</a>
            @endcan
            <button type="button" id="toggleForm" class="btn ripple btn-info">{{ __('admin.filter') }}</button>

        </div>

        
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="card custom-card overflow-hidden">
                    <div class="card-body" id="filterForm" style="display:none">
                         <form method="GET" action ="{{route('Expenses.index')}}">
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
                                    <lable for="branch_id">{{ __('admin.ExpenseTypes') }}</lable>
                                    <select class="form-control select2" name="expense_type_id" id="expense_type_id">
                                        <option></option>
                                        @foreach($ExpenseTypes as $ExpenseType)
                                        <option value="{{ $ExpenseType->id }}" {{ (request()->has('expense_type_id') && request()->get('expense_type_id') == $ExpenseType->id)?'selected':'' }}>{{ $ExpenseType->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="date_from">{{ trans('home.date_from') }}</label>
                                    <input type="date" name="date_from" id="date_from" value="{{request('date_from') ? request('date_from') : ' ' }}" class="form-control" placeholder="select date" />
                                </div>
                                
                                <div class="form-group col-md-6">
                                    <label for="date_to">{{ trans('home.date_to') }}</label>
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
                                <th>{{ trans('admin.Admin name') }}</th>
                                <th>{{ trans('home.Expense Type') }}</th>
                                <th>{{ trans('home.Branch') }}</th>
                                <th>{{ trans('home.amount') }}</th>
                                <th>{{ trans('home.created_at') }}</th>
                                <th>{{ trans('admin.operations') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($Expenses as $Expenses)
                                <tr id="{{$Expenses->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$Expenses->id}}"/></td>
                                    <td> {{ $Expenses->id }}</td>
                                    <td> {{ $Expenses->Admin->name }}</td>
                                    <td>{{ $Expenses->ExpenseType->name ?? ' ' }}</td>
                                    <td>{{ $Expenses->Branch->title_en ?? ' ' }}</td>
                                    <td> {{ $Expenses->amount }}</td>
                                    <td> {{ $Expenses->created_at }}</td>
                               
                                    <td>
                                        @can('Expenses_edit')
                                        <a href="{{ route('Expenses.edit', $Expenses->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('Expenses_delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-offer-{{ $Expenses->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                    </td>
                                    @can('Expenses_delete')
                                    <form action="{{ route('Expenses.destroy', $Expenses->id) }}" method="post" id="delete-offer-{{ $Expenses->id }}" class="d-none">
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