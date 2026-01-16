@extends('admin::layouts.admin')
<title>{{trans('admin.FinancialBox Operation')}}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.FinancialBox Operation') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.FinancialBox Operation') }}</li>
            </ol>
        </div>
        
    </div>
        
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card">
                <div class="card-body">
                    <p>
                      <a class="btn btn-primary" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample" data-parent="#transferAccordion">
                        {{trans('admin.In Come')}}
                      </a>
                      
                      <a class="btn btn-primary" data-toggle="collapse" href="#collapseExample1" role="button" aria-expanded="false" aria-controls="collapseExample1" data-parent="#transferAccordion">
                        {{trans('admin.Out Come')}}
                      </a>
                      
                    </p>
                    <div id="transferAccordion">
                        
                        <div class="collapse" id="collapseExample">
                          <div class="card card-body">
                            <div class="table-responsive">
                                <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                                    <thead>
                                     <tr>
                                        <th><input type="checkbox" id="checkAll"/></th>
                                        <th>{{trans('admin.Admin Name')}}</th>
                                        <th>{{ trans('admin.operation_id') }}</th>
                                        <th>{{ trans('admin.operation_type') }}</th>
                                        <th>{{ trans('admin.payment_type') }}</th>
                                        <th>{{ trans('admin.type') }}</th>
                                        <th>{{ trans('admin.value') }}</th>
                                        <th>{{ trans('admin.balance') }}</th>
                                        <th>{{ trans('admin.operations') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($FinancialOperationsIncomes as $FinancialOperation)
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
                                <div>
                                    {{ $FinancialOperationsIncomes->links() }}
                                </div>
                            </div>
                             
                          </div>
                        </div>
                        <div class="collapse" id="collapseExample1">
                          <div class="card card-body">
                            <div class="table-responsive">
                                <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                                    <thead>
                                     <tr>
                                        <th><input type="checkbox" id="checkAll"/></th>
                                        <th>{{trans('admin.Admin Name')}}</th>
                                        <th>{{ trans('admin.operation_id') }}</th>
                                        <th>{{ trans('admin.operation_type') }}</th>
                                        <th>{{ trans('admin.payment_type') }}</th>
                                        <th>{{ trans('admin.type') }}</th>
                                        <th>{{ trans('admin.value') }}</th>
                                        <th>{{ trans('admin.balance') }}</th>
                                        <th>{{ trans('admin.operations') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($FinancialOperationsOutcomes as $FinancialOperation)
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
                                
                                <div>
                                    {{ $FinancialOperationsOutcomes->links() }}
                                </div>
                            </div>
                             
                          </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->

@endsection

@section('script')
@endsection