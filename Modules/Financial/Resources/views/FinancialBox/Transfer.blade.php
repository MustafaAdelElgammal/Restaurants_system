@extends('admin::layouts.admin')
<title>{{trans('admin.FinancialBox')}}  </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.FinancialBox') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.FinancialBox') }}</li>
            </ol>
        </div>
     
    </div>
    
    
        
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card">
                <div class="card-body">
                    <p>
                      <a class="btn btn-primary" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample" data-parent="#transferAccordion">
                        {{trans('admin.Transfer To')}}
                      </a>
                      
                      <a class="btn btn-primary" data-toggle="collapse" href="#collapseExample1" role="button" aria-expanded="false" aria-controls="collapseExample1" data-parent="#transferAccordion">
                        {{trans('admin.Transfer From')}}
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
                                    @foreach($ToFinancialTransfers as $FinancialTransfer)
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
                                <div>
                                    {{ $ToFinancialTransfers->links() }}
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
                                    @foreach($FromFinancialTransfers as $FinancialTransfer)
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
                                <div>
                                    {{ $FromFinancialTransfers->links() }}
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