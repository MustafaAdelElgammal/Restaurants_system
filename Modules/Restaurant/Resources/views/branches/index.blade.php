@extends('admin::layouts.admin')
<title>{{ __('admin.branches') }}</title>

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div>
        <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.branches') }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ __('admin.branches') }}</li>
        </ol>
    </div>
    <div class="btn btn-list">
        {{--
        <a class="btn ripple btn-info" href="#" id="publishOrUnpublish"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</a>
        --}}
        @can('branches_create')
        <a class="btn ripple btn-primary" href="{{route('branches.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.branch')}}</a>
        @endcan
        @can('branches_edit')
        <a href="{{ route('branches.active_all') }}" class="btn ripple btn-info">{{ __('admin.active_all') }}</a>
        <button type="button" class="btn ripple btn-danger" data-toggle="modal" data-target="#exampleModal">{{ __('admin.busy_all') }}</button>
        <!--<button type="button" class="btn ripple btn-primary" data-toggle="modal" data-target="#deliveryModal">{{ __('admin.change_delivery_cost_all') }}</button>-->
        @endcan
        {{--
        @can('branches_delete')
        <a class="btn ripple btn-danger" href="#" id="deleteallselected"><i class="fe fe-trash"></i>{{__('admin.Delete_All')}}</a>
        @endcan
        --}}
    </div>
</div>
@can('branches_edit')

<div class="modal fade" id="exampleModal" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="addEditCitiesLabel">{{ __('admin.busy_all') }}</h4>
            </div>
            <form method="post" action="{{ route('branches.busy_all') }}" enctype="multipart/form-data">
                <div class="modal-body">
                    {{ csrf_field() }}
                    
                    <div class="row">
                        <div class="form-group col-md-12">
                            <label for="busy_hours">Hours</label>
                            <input type="number" step="1" min="1" value="1" class="form-control" id="busy_hours" name="busy_hours" required/>
                        </div>
                    </div>
                </div>
    
                <div class = "modal-footer">
                    <span class = "margin-right-10 loading hide"><i class = "fa fa-spin fa-spinner"></i></span>
                    <button type="submit" class="btn btn-info">{{__("admin.save")}}</button>
                    <button type="button" class="btn btn-danger" data-dismiss = "modal">{{__("admin.close")}}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan
<!-- End Page Header -->
<!-- Row -->
<div class="row">
    <div class="col-lg-12">
        <div class="card custom-card overflow-hidden">
            <div class="card-body">
                @php
                    $limitExceeded = session()->pull('branches_limit_exceeded');
                @endphp
                
                @if($limitExceeded)
                    <div class="alert alert-danger">
                        {{ __('home.You have exceeded your branch limit') }}
                    </div>
                @endif


                
                <div class="table-responsive">
                    <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                        <thead>
                            <tr>
                                {{--<th><input type="checkbox" id="checkall"></th>--}}
                                <th>#</th>
                                <th>{{__('admin.Title_Ar')}} </th>
                                <th>{{__('admin.Title_En')}} </th>
                                <th>{{__('admin.address_ar')}} </th>
                                <th>{{__('admin.open_time')}} </th>
                                <th>{{__('admin.close_time')}} </th>
                                <th>{{__('admin.Status')}}</th>
                                <th>{{ trans('admin.QR_code') }}</th>
                                <th>{{__('admin.Edit')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($branches as $branch)
                             <tr id="row{{$branch->id}}">
                                {{--<td><input type="checkbox" name="ids" class="checkboxclass" value="{{$branch->id}}"></td>--}}
                                <td>{{ $branch->id }}</td>
                                <td>{{$branch->title_ar}}</td>
                                <td>{{$branch->title_en}}</td>
                                <td>{{$branch->address_en}}</td>
                                <td>{{$branch->open_time}}</td>
                                <td>{{$branch->close_time}}</td>
                                <td>@if($branch->status == 1)
                                        {{__('admin.Active')}}
                                    @elseif($branch->status == 0)
                                        {{__('admin.Inactive') }}
                                    @elseif($branch->status == 2)
                                        {{__('admin.Busy') }}
                                    @else
                                    
                                    @endif
                                </td>
                                <td style="display: grid;">
                                    @if($branch->qr_code_img != null && $branch->qr_code_img != '')
                                    <a href="{{ url('uploads/branches/qrcodes') }}/{{ $branch->qr_code_img }}" target="_blank">
                                        <img src="{{ url('uploads/branches/qrcodes') }}/{{ $branch->qr_code_img }}" width="200" />
                                    </a>
                                    @endif
                                    <a href="{{ route('QrMenu', [$branch->id,$branch->slug]) }}" target="_blank" class="btn btn-primary mt-2"> {{ trans('admin.show') }}</a>
                                </td>
                                <td>
                                    @can('branches_edit')
                                    <a href="{{ route('branches.edit', $branch->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                    @endcan
                                    
                                    
                                    @can('branches_delete')
                                    <a href="javascript:void(0);" onclick='Delete("delete-branch-{{ $branch->id }}")' class="btn btn-danger">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                    @endcan
                                    
                                </td>
                                {{--
                                @can('branches_delete')
                                <form action="{{ route('branches.destroy', $branch->id) }}" method="post" id="delete-branch-{{ $branch->id }}" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                @endcan
                                --}}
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
