@extends('admin::layouts.admin')
<title>{{ __('admin.payment_methods') }} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.payment_methods') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.payment_methods') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('payment_methods_edit')
            <button class="btn ripple btn-info publishOrUnpublish" data-model="payment_methods"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
            @endcan
            {{--
            @can('payment_methods_create')
            <a class="btn ripple btn-primary" href="{{route('payment_methods.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.payment_methods')}}</a>
            @endcan
            --}}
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
                                    <th>{{ trans('admin.id') }}</th>
                                    <th>{{ trans('admin.title_en') }}</th>
                                    <th>{{ trans('admin.title_ar') }}</th>
                                    <th>{{ trans('admin.status') }}</th>
                                    <th>{{ trans('admin.order_by') }}</th>
                                    <th>{{ trans('admin.operations') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($payment_methods as $x)
                                <tr id="{{$x->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$x->id}}"/></td>
                                    <td> {{ $x->id }}</td>
                                    <td> {{ $x->title_en }}</td>
                                    <td> {{ $x->title_ar }}</td>
                                    <td>@if($x->status == 1) {{trans('admin.active')}} @else {{trans('admin.inactive')}} @endif</td>
                                    <td> {{ $x->order_by}}</td>
                                    <td>
                                        @can('payment_methods_edit')
                                        <a href="{{ route('payment_methods.edit', $x->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('payment_methods_delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-paymentMethods-{{ $x->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                    </td>
                                    @can('payment_methods_delete')
                                    <form action="{{ route('payment_methods.destroy', $x->id) }}" method="post" id="delete-paymentMethods-{{ $x->id }}" class="d-none">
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
