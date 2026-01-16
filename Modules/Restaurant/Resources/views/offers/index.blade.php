@extends('admin::layouts.admin')
<title>{{ __('admin.offers') }} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.offers') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.offers') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('offers_edit')
            <button class="btn ripple btn-info publishOrUnpublish" data-model="offers"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
            @endcan
            @can('offers_create')
            <a class="btn ripple btn-primary" href="{{route('offers.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.offers')}}</a>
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
                                    <th>{{trans('admin.id')}}</th>
                                    <th>{{trans('admin.available_until')}}</th>
                                    <th>{{trans('admin.discount')}}</th>
                                    <th>{{trans('admin.discount_status')}}</th>
                                    <th>{{trans('admin.type')}}</th>
                                    <th>{{trans('admin.active')}}</th>
                                    <th>{{trans('admin.this_order')}}</th>
                                    <th>{{ trans('admin.operations') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($offers as $x)
                                <tr id="{{$x->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$x->id}}"/></td>
                                    <td> {{ $x->id }}</td>
                                    <td> {{ $x->available_until }}</td>
                                    <td> {{ $x->discount }}</td>
                                    <td>
                                        @if($x->discount_status == 1) {{trans('admin.as_percent')}} 
                                        @elseif($x->discount_status == 0) {{trans('admin.as_value')}}
                                        @elseif($x->discount_status == 2) {{trans('admin.free_delivery')}}
                                        @else
                                        @endif
                                    </td>
                                    <td>{{ trans('admin.'.$x->type) }}</td>
                                    <td>@if($x->status == 1) {{trans('admin.active')}} @else {{trans('admin.inactive')}} @endif</td>
                                    <td> {{ $x->order_by }}</td>
                                    <td>
                                        @can('offers_edit')
                                        <a href="{{ route('offers.edit', $x->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('offers_delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-offer-{{ $x->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                    </td>
                                    @can('offers_delete')
                                    <form action="{{ route('offers.destroy', $x->id) }}" method="post" id="delete-offer-{{ $x->id }}" class="d-none">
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
