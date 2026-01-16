@extends('admin::layouts.admin')
<title>{{ __('admin.countries') }} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.countries') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.countries') }}</li>
            </ol>
        </div>
{{--        @can('country-create')--}}
            <div class="btn btn-list">
                <a class="btn ripple btn-primary" href="{{ route('countries.create') }}">
                    <i class="fe fe-external-link"></i> {{ __('admin.add_new_item') }}
                </a>
            </div>
{{--        @endcan--}}
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped mg-b-0" id="example1">
                            <thead>
                            <tr>
                                <th>ID</th>
                                {{--<th>{{ trans('admin.flag') }}</th>--}}
                                <th>{{ trans('admin.name') }} en</th>
                                <th>{{ trans('admin.name') }} ar</th>
                                <th>{{ trans('admin.published') }}/{{ trans('admin.unpublished') }}</th>
                                <th>{{ trans('home.lang_code') }}</th>
                                <th>{{ trans('admin.currency_code') }}</th>
                                <th>{{ trans('home.country_code') }}</th>
                                <th>{{ trans('home.phone_code') }}</th>
                                <th>{{ trans('admin.operations') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($countries as $country)
                                <tr>
                                    <th scope="row">{{ $country->id }}</th>
                                    {{--<th>
                                        <img class="img-responsive center-block" id="showimage" align="center" src="{{ url('uploads/countries/source') }}/{{ $country->img }}" alt="No Image">
                                    </th>--}}
                                    <td>{{$country->name_en}}</td>
                                    <td>{{$country->name_ar}}</td>
                                    <td>{{ ($country->status == 1)?trans('admin.published'):trans('admin.unpublished') }}</td>
                                    <td>{{ $country->lang_code }}</td>
                                    <td>{{ $country->currency_code }}</td>
                                    <td>{{ $country->country_code }}</td>
                                    <td>{{ $country->phone_code }}</td>
                                    <td>
                                        <div style="display: flex">
{{--                                            @can('country-update')--}}
                                                <a href="{{ route('countries.edit', $country->id) }}">
                                                    <div class="fonticon-wrap">
                                                        <i class="fa fa-edit"></i>
                                                    </div>
                                                </a>
{{--                                            @endcan--}}
{{--                                            @can('country-delete')--}}
                                                <a onclick="Delete({{'deleteForm'.$country->id}})" id="type-warning">
                                                    <div class="col-md-4 col-sm-6 col-12">
                                                        <div class="fonticon-wrap">
                                                            <i class="fa fa-trash"></i>
                                                        </div>
                                                    </div>
                                                </a>
                                                <form id="deleteForm{{$country->id}}"
                                                      action="{{route('countries.destroy',$country->id)}}"
                                                      method="post">
                                                    @method("DELETE")
                                                    @csrf
                                                </form>
{{--                                            @endcan--}}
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
