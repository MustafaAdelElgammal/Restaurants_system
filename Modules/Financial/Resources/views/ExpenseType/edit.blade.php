@extends('admin::layouts.admin')
<title>{{trans('admin.ExpenseType')}} /{{ __('admin.edit_item') }} </title>

@section('style')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-draw@1.0.4/dist/leaflet.draw.css"/>
<style>
  #map { height: 550px; width: 100%; border-radius: 10px; }
</style>
@endsection

@section('content')
<div class="page-header">
    <h2 class="main-content-title">{{ __('admin.Edit ExpenseType') }}</h2>
</div>

<div class="card">
    <div class="card-body">
        {!! Form::open(['method'=>'PATCH','url' => route('ExpenseType.update',$ExpenseType->id),'files'=>'true']) !!}
        
       
        <div class="form-group">
            <label>{{trans('home.name')}}</label>
            <input type="text" name="name" class="form-control" value="{{$ExpenseType->name}}">
        </div>

        <div class="form-group">
            <label>{{trans('home.status')}}</label>
            <select name="status" class="form-control" required>
                <option value="1" {{ $ExpenseType->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $ExpenseType->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        
       
        <div class="mt-3">
            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('ExpenseType.index') }}" class="btn btn-secondary">Back</a>
        </div>

        {!! Form::close() !!}
    </div>
</div>
@endsection


@section('script')

@endsection
