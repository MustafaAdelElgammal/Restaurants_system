@extends('admin::layouts.admin')
<title>{{ __('admin.delivery') }} </title>


@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.delivery') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('delivery.index') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.delivery') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('delivery_create')
            <a class="btn ripple btn-primary" href="{{ route('delivery.create') }}"><i class="fe fe-external-link"></i>{{ __('admin.add_new_item') }} </a>
            @endcan
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body">
                    
                    <div class="table-responsive">
                        <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                            <thead>
                                <th><input type="checkbox" id="checkAll"/></th>
                                <th>{{trans('admin.id')}}</th>
                                <th>{{trans('admin.branch')}}</th>
                                <th>{{trans('admin.name')}}</th>
                                <th>{{trans('admin.email')}}</th>
                                <th>{{trans('admin.phone')}}</th>
                                <th>{{trans('admin.active')}}</th>
                                <th>{{trans('admin.fees')}}</th>
                                <th>{{trans('admin.balance')}}</th>
                                <th>{{trans('admin.operations')}}</th>
                            </thead>
                            <tbody>
                                @foreach($delivery as $deliver)
                                <tr id="{{ $deliver -> id }}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{ $deliver -> id }}"/></td>
                                    <td>{{ $deliver -> id }}</td>
                                    <td>{{ (App::getLocale() == 'en')?$deliver->getBranch->title_en:$deliver->getBranch->title_ar }}</td>
                                    <td>{{ $deliver->name }}</td>
                                    <td>{{ $deliver->email }}</td>
                                    <td>{{ $deliver->phone }}</td>
                                    <td>@if($deliver->active) {{ trans('admin.active') }} @else {{ trans('admin.block') }} @endif</td>
                                    <td>{{ $deliver->fees }}</td>
                                    <td>{{ $deliver->balance }}</td>
                                    <td>
                                        @can('delivery_edit')
                                        <a href="{{ route('delivery.edit', $deliver->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                        @endcan
                                        
                                        @can('delivery_delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-delivery-{{ $deliver->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                        
                                        @can('delivery_balance_withdrawal')
                                            @if($deliver->balance > 0)
                                            <form action="{{ route('admin.deliveryBalanceWithdrawal') }}" method="POST">
                                                @csrf
                                                <input type="hidden" value="{{ $deliver->id }}" name="delivery_id" />
                                                <input type="hidden" value="{{ Auth::guard('admin')->user()->id }}" name="admin_id" />
                                                <button type="submit" class="btn btn-info mt-1"> {{ __('admin.withdrawal') }}</button>
                                            </form>
                                            @endif
                                        @endcan
                                        
                                    </td>
                                    
                                    @can('delivery_delete')
                                    <form action="{{ route('delivery.destroy', $deliver->id) }}" method="post" id="delete-delivery-{{ $deliver->id }}" class="d-none">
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
@endsection