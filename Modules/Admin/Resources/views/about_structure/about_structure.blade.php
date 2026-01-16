@extends('admin::layouts.admin')
<title>{{trans('home.about_structure')}}</title>

@section('content')


  <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.about_structure') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.about_structure') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('about_structure_add_edit')
                <a class="btn mr-1 shadow-z-2 btn-success" href="{{ route('about_structure.create') }}" >{{trans('home.add')}}</a>
            @endcan
            @can('about_structure_delete')
                <button type="button" name="btn_delete" id="btn_delete" class="btn mr-1 shadow-z-2 btn-danger"><i class="icon-trash"></i>{{trans('home.delete')}}</button>
            @endcan
            @can('about_structure_add_edit')
              <button type="button" name="btn_active" id="btn_active" class="btn mr-1 shadow-z-2 btn-secondary">{{trans('home.published')}} / {{ trans('home.unpublished') }}</button>
            @endcan
        </div>

    </div>
    
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card">
                <div class="card-body">
                    
                    <div class="table-responsive">
                        <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                            <thead>
                                  <th><input type="checkbox" id="checkAll"/></th>
                                  <th>{{trans('home.id')}}</th>
                                  <th>{{trans('home.title')}} {{ trans('home.en') }}</th>
                                  <th>{{trans('home.title')}} {{ trans('home.ar') }}</th>
                                  <th>{{trans('home.status')}}</th>
                                  <th>{{trans('home.order')}}</th>
                              </thead>
                                <tbody>
                                  @foreach ($abouts as $x)
                                    <tr id="{{$x->id}}">
                                        <td> <input type="checkbox" name="checkbox" class="tableChecked"  value="{{$x->id}}" /> </td>
            
                                        <td> {{ $x->id }}</td>
                                        @can('about_structure_add_edit')
                                        <td> <a href="{{ route('about_structure.edit', $x->id) }}">{{ $x->title }}</a></td>
                                        <td> <a href="{{ route('about_structure.edit', $x->id) }}">{{ $x->title_ar }}</a></td>
                                        @else
                                        <td>{{ $x->title }}</td>
                                        <td>{{ $x->title_ar }}</td>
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
