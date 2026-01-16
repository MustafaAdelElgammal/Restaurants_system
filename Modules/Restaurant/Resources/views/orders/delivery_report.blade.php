@extends('admin::layouts.admin')
<title>{{ __('admin.delivery_report') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.delivery_report') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.delivery_report') }}</li>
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
                    <form action="{{ route('admin.delivery_report') }}" method="GET">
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
                    <div>
                        <h6 class="card-title mb-1">{{__('admin.delivery_report')}}</h6>
                    </div>
                    
                    <div class="table-responsive">
                        <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                            <thead>
                                <th><input type="checkbox" id="checkAll"/></th>
                                <th>{{ __('admin.id')}}</th>
                                <th>{{ __('admin.branch')}}</th>
                                <th>{{ __('admin.name')}}</th>
                                {{--<th>{{ __('admin.email')}}</th>--}}
                                <th>{{ __('admin.phone')}}</th>
                                <th>{{ __('admin.being_delivered') }}</th>
                                <th>{{ __('admin.in_delivery') }}</th>
                                <th>{{ __('admin.was_deliverd') }}</th>
                                <th>{{ __('admin.count_orders') }}</th>
                                <th>{{ __('admin.total_orders') }}</th>
                                <th>{{ __('admin.avg_delivery_period') }}</th>
                                <th>{{ __('admin.delivery_fees') }}</th>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                @php
                                $delivery_status = $order->pluck('status_count','status');
                                @endphp
                                <tr id="{{ $order[0]->delivery_id }}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{ $order[0]->delivery_id }}"/></td>
                                    <td>{{ $order[0]->delivery_id }}</td>
                                    <td>{{ (App::getLocale() == 'en')?$order[0]->getDelivery->getBranch->title_en:$order[0]->getDelivery->getBranch->title_ar }}</td>
                                    <td>{{ $order[0]->getDelivery->name }}</td>
                                    {{--<td>{{ $order[0]->getDelivery->email }}</td>--}}
                                    <td>{{ $order[0]->getDelivery->phone }}</td>
                                    
                                    <td>{{ (isset($delivery_status[3]))?$delivery_status[3]:0 }}</td>
                                    <td>{{ (isset($delivery_status[7]))?$delivery_status[7]:0 }}</td>
                                    <td>{{ (isset($delivery_status[4]))?$delivery_status[4]:0 }}</td>
                                    
                                    <td>{{ $order->sum('status_count') }}</td>
                                    <td>{{ $order->sum('total_orders') }}</td>
                                    <td>{{ $order->sum('avg_delivery_period') }}</td>
                                    <td>{{ (isset($delivery_status[4]))?($delivery_status[4] * $order[0]->getDelivery->fees):0 }}</td>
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