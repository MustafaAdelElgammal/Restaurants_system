@extends('admin::layouts.admin')
<title>{{ __('admin.FormUserAnswer') }} </title>

@section('content')
    <div class="page-header">
        
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.FormUserAnswer') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.FormUserAnswer') }}</li>
            </ol>
        </div>
        
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body">
                    
                        <div class="container">
                            <div class="row">
                                
                                
                                <div class="form-group col-md-6">
                                    <label>{{trans('admin.Branch')}}</label>
                                    <h3>{{ $FormUser->getBranch->title_en }}</p>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>{{trans('admin.Name')}}</label>
                                    <h3>{{ $FormUser->name }}</p>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>{{trans('admin.Phone')}}</label>
                                    <h3>{{ $FormUser->phone }}</p>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>{{trans('admin.Order No')}}</label>
                                    <h3>{{ $FormUser->order_id }}</p>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>{{trans('admin.Visit Date')}}</label>
                                    <h3>{{ $FormUser->visit_date }}</p>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>{{trans('admin.Visit Time')}}</label>
                                    <h3>{{ $FormUser->visit_time }}</p>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>{{trans('admin.Created at')}}</label>
                                    <h3>{{ $FormUser->created_at }}</p>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>{{trans('admin.Updated at')}}</label>
                                    <h3>{{ $FormUser->updated_at }}</p>
                                </div>
                                 <hr>
                                
                                <div class="form-group col-md-12">
                                    <h1>{{trans('admin.Questions')}}</h1>
                                </div>
                                <hr>
                                @foreach ($users_answers as $keyy => $user_answers)
                                    <div class="row">
                                    
                                        @foreach($questions as $key => $question)
                                            @php
                                            $question_user_answer = $user_answers->where('question_id',$question->id)->first();
                                            @endphp
                                            <div class="form-group col-md-6">
                                                <label>{{$question->question_en}}</label>
                                                <h3>{{ ($question_user_answer != null && $question_user_answer != '')?$question_user_answer->answer_text:'' }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                       
                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->
@endsection
