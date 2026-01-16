@extends('admin::layouts.admin')
<title>{{ (App::getLocale() == 'en')?$form->title_en:$form->title_ar }} /  {{ __('admin.questions') }}</title>

@section('content')
    <div class="page-header">
                            @include('components.form_nav')

        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.FormQuestion') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">                            
                    <a href="{{ route('Forms.index',$form->id) }}">{{ (App::getLocale() == 'en')?$form->title_en:$form->title_ar }}</a> 
                /</li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.questions') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('FormQuestion_edit')
            <button class="btn ripple btn-info publishOrUnpublish" data-model="FormQuestion"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
            @endcan
            @can('FormQuestion_create')
            <a class="btn ripple btn-primary" href="{{route('FormQuestion.create')}}?form_id={{ $form->id }}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.FormQuestion')}}</a>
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
                            <th>{{trans('home.question')}} </th>
                            <th>{{trans('home.type_answer')}} </th>
                            <th>{{trans('home.status')}}</th>
                            <th>{{trans('home.order')}}</th>
                        </thead>
                        <tbody>
                            @foreach ($questions as $x)
                            <tr id="{{$x->id}}">
                                <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$x->id}}" /></td>
                                <td>{{ $x->id }}</td>
                                @can('FormQuestion_edit')
                                <td>
                                    <a href="{{ route('FormQuestion.edit', $x->id) }}?form_id={{ $form->id }}">
                                    {{ (App::getLocale() == 'en')?$x->question_en:$x->question_ar }}
                                    </a>
                                </td>
                                @else
                                <td>{{ (App::getLocale() == 'en')?$x->question_en:$x->question_ar }}</td>
                                @endcan
                                <td>{{ trans('home.'.$x->type_answer) }}</td>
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
