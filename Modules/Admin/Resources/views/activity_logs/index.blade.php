@extends('admin::layouts.admin')
@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.activity_logs') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admins.index') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.activity_logs') }}</li>
            </ol>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="card-title-wrap bar-warning">
                        <div class="card-title-wrap bar-warning">
                            <h4 class="card-title">{{ trans('admin.activity_logs') }}</h4>
                        </div>
                    </div>
                </div>
                <div class="card-body collapse show">
                    <div class="card-block card-dashboard">
                        <table class="table table-striped table-bordered zero-configuration" id="">
                            <thead>
                            <th>{{trans('admin.id')}}</th>
                            <th>{{trans('admin.log_name')}}</th>
                            <th>{{trans('admin.description')}}</th>
                            <th>{{trans('admin.causer')}}</th>
                            <th>{{trans('admin.module_type')}}</th>
                            <th>{{trans('admin.created_at')}}</th>
                            <th>{{trans('admin.operations')}}</th>
                            </thead>
                            <tbody>
                            @foreach($activities as $activity)
                                <tr>
                                    <td>{{ $activity ->id }}</td>
                                    <td>{{ $activity->log_name }}</td>
                                    <td>{{ $activity->description }}</td>
                                    <td>{{ $activity->causer->name }}</td>
                                    <td>{{ $activity->subject_type }}</td>
                                    <td>{{ $activity->created_at }}</td>
                                    <td><a href="{{ route('getActivityLogById',$activity ->id ) }}"><i class="fa fa-eye"></i></a></td>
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

@section('script')
{{--    <script>--}}
{{--        $(document).ready(function () {--}}
{{--            $('#example1').DataTable({--}}
{{--                order: ['desc'],--}}
{{--            });--}}
{{--        });--}}
{{--    </script>--}}
    @endsection