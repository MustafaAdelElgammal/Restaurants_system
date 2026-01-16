@extends('admin::layouts.admin')
<title>{{ __('admin.Table') }} / {{ __('admin.add_new_item') }}</title>

@section('style')
<style>
    .select2.select2-container{
        width:100% !important;
    }
</style>
@endsection
@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.Table') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('Table.index') }}">{{ __('admin.Table') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add') }} {{ __('admin.Table') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
               
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'Table.store', 'data-toggle'=>'validator','files' => true]) !!}
                        <div class="row">
                            
                            <div class="form-group col-md-6">
                                <label for="name">{{trans('admin.name')}}: <span style="color: red;">*</span></label>
                                <input type="text" class="form-control" placeholder="{{trans('admin.name')}}" name="name" id="name" required>
                                @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="hall">{{trans('admin.hall')}}: <span style="color: red;">*</span></label>
                                <input type="text" class="form-control" placeholder="{{trans('admin.hall')}}" name="hall" id="hall" required>
                                @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-4">
                                <label for="persons_count">{{trans('admin.persons_count')}}: <span style="color: red;">*</span></label>
                                <input type="number" step="1" min="1" value="1" class="form-control" placeholder="{{trans('admin.persons_count')}}" name="persons_count" id="persons_count" required>
                                @error('persons_count')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-4" id="branches_div" >
                                <label for="branch_id">{{trans('admin.branches')}}: <span style="color: red;">*</span></label>
                                <select class="form-control select2" id="branches" name="branch_id" >
                                    <option></option>
                                    @foreach ($Branches as $branch)
                                    <option  value="{{ $branch->id }}">{{ (App::getLocale() == 'en')?$branch->title_en:$branch->title_ar }}</option>
                                    @endforeach 
                                </select>
                            </div>
                            
                            <div class="form-group col-md-4">
                                <label for="status">{{trans('admin.status')}}: <span style="color: red;">*</span></label>
                                <select class="form-control select2" name="status" id="status" required>
                                    <option value="1" selected>{{trans('admin.active')}}</option>
                                    <option value="0">{{trans('admin.inactive')}}</option>
                                </select>
                                @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            

                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                <a href="{{ route('Table.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
