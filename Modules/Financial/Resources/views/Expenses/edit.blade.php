@extends('admin::layouts.admin')
<title>{{trans('admin.Expenses')}} /{{ __('admin.Edit Expenses') }} </title>

@section('style')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-draw@1.0.4/dist/leaflet.draw.css"/>
<style>
  #map { height: 550px; width: 100%; border-radius: 10px; }
</style>
@endsection

@section('content')
<div class="page-header">
    <h2 class="main-content-title">{{ __('admin.Edit Expenses') }}</h2>
</div>

<div class="card">
    <div class="card-body">
        {!! Form::open(['method'=>'PATCH','url' => route('Expenses.update',$Expenses->id),'files'=>'true']) !!}
        
        
     
   
        <div class="form-group">
            <label>{{trans('admin.Branches')}}</label>
            <select name="branch_id" class="form-control" required>
                @foreach($Branches as $Branch)
                    <option value="{{ $Branch->id }}" {{ $Expenses->branch_id == $Branch->id ? 'selected' : '' }}>
                        {{ $Branch->title_en }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group select-group">
            <label>{{ trans('admin.ExpenseTypes') }}</label>
                <select class="form-control select2" name="expense_type_id" id="expense_type_id" required>
                    <option></option>
                    @foreach($ExpenseTypes as $ExpenseType)
                        <option value="{{ $ExpenseType->id }}" {{ $Expenses->expense_type_id == $ExpenseType->id ? 'selected' : '' }}>{{ $ExpenseType->name }}</option>
                    @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>{{trans('admin.amount')}}</label>
            <input type="text" name="amount" class="form-control" value="{{$Expenses->amount}}"> 
        </div>
        <div class="form-group">
            <label>{{trans('admin.note')}}</label>
            <input type="text" name="note" class="form-control"  value="{{$Expenses->note}}"> 
        </div>
        @if($Expenses->image != null)
          <img src="{{ url('uploads/Expenses/source') }}/{{ $Expenses->image }}">
        @endif
        
        <input type="file" name="image" class="form-control"> 


        
       
        <div class="mt-3">
            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('Expenses.index') }}" class="btn btn-secondary">Back</a>
        </div>

        {!! Form::close() !!}
    </div>
</div>
@endsection


@section('script')

@endsection
