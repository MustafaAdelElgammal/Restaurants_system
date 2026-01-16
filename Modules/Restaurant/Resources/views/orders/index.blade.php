@extends('admin::layouts.admin')
<title>{{ __('admin.orders') }}</title>
@section('style')
<style>
    .pending-order{
        background-color: #ff506dc4 !important;
    }
    .select2-container {
        width: 100% !important;
    }
</style>
@endsection

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.orders') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.orders') }}</li>
            </ol>
        </div>
        <div class="btn btn-list">
            <button type="button" id="toggleForm" class="btn ripple btn-info">{{ __('admin.filter') }}</button>
            @if($package->manual_ordering_status == 1)
                @can('orders_create')
                    @if(Auth::guard('admin')->user()->hasFinanceBox())
                    <a class="btn ripple btn-primary" href="{{route('admin.orders.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.orders')}}</a>
                    @endif
                @endcan
            @endif
        </div>
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden" id="filterForm" style="display:none">
                
                <div class="card-body" id="filterForm" style="display:none">
                    <form action="{{ route('admin.orders') }}" method="GET">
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
                            <div class="form-group col-md-6">
                                <lable for="payment_method_id">{{ __('admin.payment_methods') }}</lable>
                                <select class="form-control select2" name="payment_method_id" id="payment_method_id">
                                    <option></option>
                                    @foreach($payment_methods as $payment_method)
                                    <option value="{{ $payment_method->id }}" {{ (request()->has('payment_method_id') && request()->get('payment_method_id') == $payment_method->id)?'selected':'' }}>{{ (App::getLocale() == 'en')?$payment_method->title_en:$payment_method->title_ar }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <lable for="coupon">{{ __('admin.coupons') }}</lable>
                                <select class="form-control select2" name="coupon" id="coupon">
                                    <option></option>
                                    @foreach($coupons as $coupon)
                                    <option value="{{ $coupon->coupon_code }}" {{ (request()->has('coupon') && request()->get('coupon') == $coupon->coupon_code)?'selected':'' }}>{{ $coupon->coupon_code }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <lable for="status">{{ __('admin.status') }}</lable>
                                <select class="form-control select2" name="status" id="status">
                                    <option></option>
                                    @foreach($status as $key => $value)
                                    <option value="{{ $key }}" {{ (request()->has('status') && request()->get('status') === $key)?'selected':'' }}>{{ __('admin.'.$value) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="form-group col-md-6">
                                <lable for="delivery_id">{{ __('admin.delivery') }}</lable>
                                <select class="form-control select2" name="delivery_id" id="delivery_id">
                                    <option></option>
                                    @foreach($delivery as $deliver)
                                    <option value="{{ $deliver->id }}" {{ (request()->has('delivery_id') && request()->get('delivery_id') == $deliver->id)?'selected':'' }}>{{ $deliver->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <lable for="order_type">{{ __('admin.order_type') }}</lable>
                                <select class="form-control select2" name="order_type" id="order_type">
                                    <option></option>
                                    <option value="delivery" {{ (request()->has('order_type') && request()->get('order_type') == 'delivery')?'selected':'' }}>{{ trans('admin.delivery') }}</option>
                                    <option value="pickup" {{ (request()->has('order_type') && request()->get('order_type') == 'pickup')?'selected':'' }}>{{ trans('admin.pickup') }}</option>
                                    <option value="dine_in" {{ (request()->has('order_type') && request()->get('order_type') == 'dine_in')?'selected':'' }}>{{ trans('admin.dine_in') }}</option>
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
                    
                    <div class="table-responsive">
                        {{$dataTable->table(['class' => 'table table-bordered border-t0 key-buttons text-nowrap w-100'])}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- End Row -->
@endsection

@push('scripts')
    {{$dataTable->scripts()}}
    <script>
    $('#toggleForm').on('click', function() {
        $('#filterForm').slideToggle(); 
    });
</script>
@endpush
