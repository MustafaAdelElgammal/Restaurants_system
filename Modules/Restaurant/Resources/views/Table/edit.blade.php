@extends('admin::layouts.admin')
<title>{{ __('admin.Table') }} / {{ __('admin.edit_item') }}</title>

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
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.edit') }} {{ __('admin.Table') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'PATCH','url' => route('Table.update',$Table->id),'files' => true]) !!}
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="title_en">{{trans('admin.name')}}: <span style="color: red;">*</span></label>
                                <input type="text" class="form-control" placeholder="{{trans('admin.name')}}" value="{{$Table->name}}" name="name" required>
                                @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="hall">{{trans('admin.hall')}}: <span style="color: red;">*</span></label>
                                <input type="text" class="form-control" placeholder="{{trans('admin.hall')}}" value="{{$Table->hall}}" name="hall" id="hall" required>
                                @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-4">
                                <label for="persons_count">{{trans('admin.persons_count')}}: <span style="color: red;">*</span></label>
                                <input type="number" min="1" step="1" class="form-control" placeholder="{{trans('admin.number')}}" value="{{$Table->persons_count}}" name="persons_count" required>
                                @error('no')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-4">
                                <label for="persons_count">{{trans('admin.branches')}}: <span style="color: red;">*</span></label>
                                <select class="form-control select2" id="branch_id" name="branch_id">
                                    @foreach ($Branches as $branch)
                                    <option  value="{{ $branch->id }}" {{ ($Table->branch_id != null && $Table->branch_id != '' )?'selected':'' }}>{{ (App::getLocale() == 'en')?$branch->title_en:$branch->title_ar }}</option>
                                    @endforeach 
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="status">{{trans('admin.status')}}:</label>
                                <select class="form-control select2" name="status" id="status" required>
                                    <option value="1" {{ ($Table->status == 1)?'selected':'' }}>{{trans('admin.active')}}</option>
                                    <option value="0" {{ ($Table->status == 0)?'selected':'' }}>{{trans('admin.inactive')}}</option>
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
