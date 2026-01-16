@extends('admin::layouts.admin')
<title>{{trans('home.Atm')}}  / {{ __('admin.Edit Atm') }} </title>

@section('style')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-draw@1.0.4/dist/leaflet.draw.css"/>
<style>
  #map { height: 550px; width: 100%; border-radius: 10px; }
</style>
@endsection

@section('content')
<div class="page-header">
    <h2 class="main-content-title">{{ __('admin.Edit Atm') }}</h2>
</div>

<div class="card">
    <div class="card-body">
        {!! Form::open(['method'=>'PATCH','url' => route('Atm.update',$Atm->id),'files'=>'true']) !!}
        
        <div class="form-group">
            <label>{{ trans('home.bank') }} </label>
            <input type="text" class="form-control" name="bank" value="{{ $Atm->bank }}" required>
        </div>
        <div class="form-group">
            <label>{{ trans('home.code') }} </label>
            <input type="text" class="form-control" name="code" value="{{ $Atm->code }}" required>
        </div>
     
        <div class="form-group">
            <label>{{trans('home.Branches')}}</label>
            <select name="branch_id" class="form-control" required>
                @foreach($Branches as $Branch)
                    <option value="{{ $Branch->id }}" {{ $Atm->branch_id == $Branch->id ? 'selected' : '' }}>
                        {{ $Branch->title_en }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>{{trans('home.status')}}</label>
            <select name="status" class="form-control" required>
                <option value="1" {{ $Atm->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $Atm->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        
       
        <div class="mt-3">
            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('Atm.index') }}" class="btn btn-secondary">Back</a>
        </div>

        {!! Form::close() !!}
    </div>
</div>
@endsection


@section('script')

@endsection
