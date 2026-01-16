@extends('admin::layouts.admin')
<title>{{ __('admin.coupons') }}</title>
@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.coupons') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.coupons') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('coupons_edit')
            <button class="btn ripple btn-info publishOrUnpublish" data-model="coupons"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
            @endcan
            @can('coupons_create')
            <a class="btn ripple btn-primary" href="{{route('coupons.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.coupons')}}</a>
            @endcan
        </div>
        
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body">
                    
                    <div class="table-responsive">
                        <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                            <thead>
                            <tr>
                                <th><input type="checkbox" id="checkAll"/></th>
                                <th>{{__('admin.id')}}</th>
                                <th>{{__('admin.coupon_code')}}</th>
                                <th>{{__('admin.available_until')}}</th>
                                <th>{{__('admin.branches')}}</th>
                                <th>{{__('admin.discount')}}</th>
                                <th>{{__('admin.discount_status')}}</th>
                                <th>{{__('admin.total_order_price')}}</th>
                                <th>{{__('admin.free_delivery')}}</th>
                                <th>{{__('admin.status')}}</th>
                                <th>{{ trans('admin.operations') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($coupons as $x)
                                <tr>
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$x->id}}"/></td>
                                    <td>{{ $x->id }}</td>
                                    <td>{{ $x->coupon_code }}</td>
                                    <td>{{ $x->available_until }}</td>
                                    <td>
                                        @if($x->all_branches == 1)
                                        {{ __('admin.for_all_branches') }}
                                        @else
                                        {{ $x->getBranchesTitles(App::getLocale()) }}
                                        @endif
                                    </td>
                                    <td>{{ $x->discount }}</td>
                                    <td>@if($x->discount_status == 1) {{trans('admin.as_percent')}} @else {{trans('admin.as_value')}} @endif</td>
                                    <td>{{ $x->total_order_price }}</td>
                                    <td>@if($x->free_delivery == 1) {{trans('admin.yes')}} @else {{trans('admin.no')}} @endif</td>
                                    <td>@if($x->status == 1) {{trans('admin.active')}} @else {{trans('admin.not_active')}} @endif</td>
                                    <td>
                                        @can('coupons_edit')
                                        <a href="{{ route('coupons.edit', $x->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('coupons_delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-coupon-{{ $x->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                    </td>
                                    @can('coupons_delete')
                                    <form action="{{ route('coupons.destroy', $x->id) }}" method="post" id="delete-coupon-{{ $x->id }}" class="d-none">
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