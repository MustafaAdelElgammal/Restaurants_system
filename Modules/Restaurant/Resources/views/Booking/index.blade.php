@extends('admin::layouts.admin')
<title>{{ __('admin.Bookings') }}  </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.Bookings') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.Bookings') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            {{--
            @can('Booking_create')
            <a class="btn ripple btn-primary" href="{{route('Booking.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.Bookings')}}</a>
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
                                    <th>{{ trans('admin.name') }}</th>
                                    <th>{{ trans('admin.phone') }}</th>
                                    <th>{{ trans('admin.date') }}</th>
                                    <th>{{ trans('admin.time') }}</th>
                                    <th>{{ trans('admin.seat') }}</th>
                                    <th>{{ trans('admin.operations') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($Bookings as $x)
                                <tr id="{{$x->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$x->id}}"/></td>
                                    <td> {{ $x->id }}</td>
                                    <td> {{ $x->name }}</td>
                                    <td> {{ $x->phone }}</td>
                                    <td> {{ $x->date }}</td>
                                    <td> {{ $x->time }}</td>
                                    <td>@if($x->seat == 1) {{trans('admin.Outdoor')}} @else {{trans('admin.Indoor')}} @endif</td>
                                    <td>
                                        @can('Booking_edit')
                                        <a href="{{ route('Booking.edit', $x->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('Booking_delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-Bookings-{{ $x->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                    </td>
                                    @can('Booking_delete')
                                    <form action="{{ route('Booking.destroy', $x->id) }}" method="post" id="delete-Bookings-{{ $x->id }}" class="d-none">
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
