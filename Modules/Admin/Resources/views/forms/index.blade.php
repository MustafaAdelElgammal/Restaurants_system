@extends('admin::layouts.admin')
<title>{{ __('admin.Forms') }} /__('admin.edit_item') }}</title>

@section('content')
    <div class="page-header">

        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.Forms') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.Forms') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('Forms_edit')
            <button class="btn ripple btn-info publishOrUnpublish" data-model="Forms"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
            @endcan
            @can('Forms_create')
            <a class="btn ripple btn-primary" href="{{route('Forms.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.Forms')}}</a>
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
                                <th>{{trans('home.title')}} {{ trans('home.en') }}</th>
                                <th>{{trans('home.title')}} {{ trans('home.ar') }}</th>
                                <th>{{trans('home.status')}}</th>
                                <th>{{trans('home.link')}}</th>
                                <th>{{trans('home.options')}}</th>
                            </thead>
                            <tbody>
                              @foreach ($forms as $x)
                                <tr id="{{$x->id}}">
                                    <td> <input type="checkbox" name="checkbox" class="tableChecked"  value="{{$x->id}}" /> </td>
                                    <td> {{ $x->id }}</td>
                                    @can('Forms_edit')
                                    <td> <a href="{{ route('Forms.edit', $x->id) }}">{{ $x->title_en }}</a></td>
                                    <td> <a href="{{ route('Forms.edit', $x->id) }}">{{ $x->title_ar }}</a></td>
                                    @else
                                    <td>{{ $x->title_en }}</td>
                                    <td>{{ $x->title_ar }}</td>
                                    @endcan
                                    <td>@if($x->status) {{ trans('home.published') }} @else {{ trans('home.unpublished') }} @endif</td>
                                    <td><a href="{{ route('showForm',['id' => $x->id,'link' => $x->link]) }}" target="_blank">{{ trans('home.show') }}</a></td>

                                    <td>
                                        <a id="dropdownoption" style="padding:0px;" href="#" data-toggle="dropdown" class="nav-link position-relative dropdown-toggle">
                                            {{trans('home.options')}}
                                            <span class="selected-language d-none"></span>
                                        </a>
                                        <div aria-labelledby="dropdownoption" class="dropdown-menu dropdown-menu-right">
                                            <div class="arrow_box_right">
                                                @can('FormQuestion_show')
                                                <a href="{{ route('FormQuestion.index') }}?form_id={{ $x->id }}" class="dropdown-item py-1">
                                                    {{trans('home.questions')}}
                                                </a>
                                                @endcan
                                                @can('FormUserAnswer_show')
                                                <a href="{{ route('FormUserAnswer.index') }}?form_id={{ $x->id }}" class="dropdown-item py-1">
                                                    {{trans('home.FormUserAnswer')}}
                                                </a>
                                                @endcan
                                            </div>
                                        </div>
                                    </td>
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
