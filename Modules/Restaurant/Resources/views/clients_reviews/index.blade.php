@extends('admin::layouts.admin')
<title>{{ __('admin.clients_reviews') }} </title>

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div>
        <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.clients_reviews') }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ __('admin.clients_reviews') }}</li>
        </ol>
    </div>
    <div class="btn btn-list">
        
    </div>
</div>

<!-- End Page Header -->
<!-- Row -->
<div class="row">
    <div class="col-lg-12">
        <div class="card custom-card overflow-hidden">
            <div class="card-body">
              
                <div class="table-responsive">
                    <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                        <thead>
                            <tr>
                                {{--<th><input type="checkbox" id="checkall"></th>--}}
                                <th>#</th>
                                <th>{{__('admin.branch')}} </th>
                                <th>{{__('admin.ordered_meal')}} </th>
                                <th>{{__('admin.client_name')}} </th>
                                <th>{{__('admin.client_phone')}} </th>
                                <th>{{__('admin.client_email')}}</th>
                                <th>{{__('admin.client_birth_date')}}</th>
                                <th>{{__('admin.operation')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($clients_reviews as $client_review)
                             <tr id="row{{$client_review->id}}">
                                {{--<td><input type="checkbox" name="ids" class="checkboxclass" value="{{$client_review->id}}"></td>--}}
                                <td>{{ $client_review->id }}</td>
                                <td>{{ (App::getLocale() == 'en')?$client_review->getBranch->title_en:$client_review->getBranch->title_ar}}</td>
                                <td>{{$client_review->ordered_meal}}</td>
                                <td>{{ $client_review->client_name }}</td>
                                <td>{{ $client_review->client_phone }}</td>
                                <td>{{ $client_review->client_email }}</td>
                                <td>{{ $client_review->client_birth_date }}</td>
                                
                                <td>
                                    @can('clients_reviews_show')
                                    <a href="{{ route('clients_reviews.show', $client_review->id) }}" class="btn btn-info"> <i class="fa fa-eye"></i></a>
                                    @endcan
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
