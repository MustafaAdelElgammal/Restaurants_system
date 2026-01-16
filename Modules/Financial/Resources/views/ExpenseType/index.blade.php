@extends('admin::layouts.admin')
<title>{{trans('admin.ExpenseType')}}  </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.ExpenseType') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.ExpenseType') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
          
            @can('ExpenseType_create')
            <a class="btn ripple btn-primary" href="{{ route('ExpenseType.create') }}"><i class="fe fe-external-link"></i> {{ __('admin.add_new_item') }}</a>
            @endcan
        </div>
        <div class="modal fade" id="deliveryModal" role="dialog">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    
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
                                <th>{{ trans('home.status') }}</th>
                                <th>{{ trans('admin.operations') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($ExpenseTypes as $ExpenseType)
                                <tr id="{{$ExpenseType->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$ExpenseType->id}}"/></td>
                                    <td> {{ $ExpenseType->id }}</td>
                                    <td> {{ $ExpenseType->name }}</td>
                                    <td>{{ ($ExpenseType->status == 1)?trans('admin.published'):trans('admin.unpublished') }}</td>

                                    <td>
                                        @can('ExpenseType_edit')
                                        <a href="{{ route('ExpenseType.edit', $ExpenseType->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('ExpenseType_delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-offer-{{ $ExpenseType->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                    </td>
                                    @can('ExpenseType_delete')
                                    <form action="{{ route('ExpenseType.destroy', $ExpenseType->id) }}" method="post" id="delete-offer-{{ $ExpenseType->id }}" class="d-none">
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
@endsection