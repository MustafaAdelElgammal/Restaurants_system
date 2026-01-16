@extends('admin::layouts.admin')
<title>{{ __('admin.delivery_balance_operations') }} / {{ __('admin.edit_item') }}</title>


@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.delivery_balance_operations') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.delivery_balance_operations') }}</li>
            </ol>
        </div>
        <div class="btn btn-list">
            <button type="button" id="toggleForm" class="btn ripple btn-info">{{ __('admin.filter') }}</button>
            
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body" id="filterForm" style="display:none">
                    <div>
                        <h6 class="card-title mb-1">{{__('admin.delivery_balance_operations')}}</h6>
                    </div>
                    <form action="{{ route('admin.deliveryBalanceOperations') }}" method="GET">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="date_from">{{trans('admin.date_from')}}</label>
                                <input type="date" name="date_from" id="date_from" value="{{ (request()->has('date_from'))?request()->get('date_from'):'' }}" class="form-control" placeholder="{{trans('admin.date_from')}}" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="date_to">{{trans('admin.date_to')}}</label>
                                <input type="date" name="date_to" id="date_to" value="{{ (request()->has('date_to'))?request()->get('date_to'):'' }}" class="form-control" placeholder="{{trans('admin.date_to')}}" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="delivery_id">{{trans('admin.delivery')}}</label>
                                <select name="delivery_id" id="delivery_id" class="form-control select2">
                                    <option></option>
                                    @foreach($deliveries as $delivery)
                                    <option value="{{ $delivery->id }}" {{ (request()->has('delivery_id') && request()->get('delivery_id') == $delivery->id)?'selected':'' }}>{{ $delivery->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label for="status">{{trans('admin.status')}}</label>
                                <select name="status" id="status" class="form-control select2">
                                    <option></option>
                                    <option value="income" {{ (request()->has('status') && request()->get('status') == 'income')?'selected':'' }}>{{ __('admin.income') }}</option>
                                    <option value="outcome" {{ (request()->has('status') && request()->get('status') == 'outcome')?'selected':'' }}>{{ __('admin.outcome') }}</option>
                                </select>
                            </div>
                            
                            <div class="form-group col-md-12">
                                <button type="submit" class="btn btn-success">{{ __('admin.filter') }}</button>
                            </div>
                        </div>
                    </form>
                </div>    
                <div>
                    
                    <div class="table-responsive">
                        <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                            <thead>
                                <th>{{trans('admin.id')}}</th>
                                <th>{{trans('admin.delivery')}}</th>
                                <th>{{trans('admin.amount')}}</th>
                                <th>{{trans('admin.status')}}</th>
                                <th>{{trans('admin.balance')}}</th>
                                <th>{{trans('admin.causer')}}</th>
                                <th>{{trans('admin.causer_id')}}</th>
                            </thead>
                            <tbody>
                                @foreach($balance_operations as $balance_operation)
                                <tr id="{{ $balance_operation -> id }}">
                                    <td>{{ $balance_operation->id }}</td>
                                    <td>{{ $balance_operation->getDelivery->name }}</td>
                                    <td>{{ $balance_operation->amount }}</td>
                                    <td>{{ __('admin.'.$balance_operation->status) }}</td>
                                    <td>{{ $balance_operation->balance }}</td>
                                    <td>{{ $balance_operation->causer }}</td>
                                    <td>
                                        {{ $balance_operation->getCauserName() }}
                                    </td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
     <script>
    $('#toggleForm').on('click', function() {
        $('#filterForm').slideToggle(); 
    });
</script>
@endpush