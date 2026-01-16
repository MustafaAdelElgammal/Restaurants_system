@extends('admin::layouts.admin')
<title>{{ __('admin.testomnials') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.testomnials') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.testomnials') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('testomnials_edit')
            <button class="btn ripple btn-info publishOrUnpublish" data-model="blogs"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
            @endcan
            @can('testomnials_create')
            <a class="btn ripple btn-primary" href="{{ route('testomnials.create') }}"> 
                <i class="fe fe-external-link"></i> {{ __('admin.add testomnials') }}
            </a>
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
                                  <th><input type="checkbox" id="checkAll"/></th>
                                  <th>{{trans('home.id')}}</th>
                                  <th>{{trans('home.name')}}</th>
                                  <th>{{trans('home.position')}}</th>
                                  <th>{{trans('home.status')}}</th>
                                  <th>{{trans('home.order')}}</th>
                                </thead>
                                <tbody>
                                  @foreach ($testomnials as $x)
                                    <tr id="{{$x->id}}">
                                        <td> <input type="checkbox" name="checkbox" class="tableChecked"  value="{{$x->id}}" /> </td>
                                        <td> {{ $x->id }}</td>
                                        @can('testomnials_edit')
                                        <td> <a href="{{ route('testomnials.edit', $x->id) }}">{{ (App::getLocale() == 'en')?$x->name:$x->name_ar }}</a></td>
                                        <td> <a href="{{ route('testomnials.edit', $x->id) }}">{{ (App::getLocale() == 'en')?$x->position:$x->position_ar }}</a></td>
                                        @else
                                        <td>{{ (App::getLocale() == 'en')?$x->name:$x->name_ar }}</td>
                                        <td>{{ (App::getLocale() == 'en')?$x->position:$x->position_ar }}</td>
                                        @endcan
                                        <td>@if($x->status) {{ trans('home.published') }} @else {{ trans('home.unpublished') }} @endif</td>
                                        <td>{{ $x->order_by }}</td>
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
