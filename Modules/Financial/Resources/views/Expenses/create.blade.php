@extends('admin::layouts.admin')
<title>{{trans('admin.Expenses')}} /{{ __('admin.add_new_item') }} </title>

@section('style')
 <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <!-- Leaflet Draw CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-draw@1.0.4/dist/leaflet.draw.css"/>

  <style>
    #map {
      height: 550px;
      width: 100%;
      border-radius: 10px;
    }
  </style>
@endsection
@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.Expenses') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('Expenses.index') }}">{{ __('admin.Expenses') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add_new_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'Expenses.store', 'data-toggle'=>'validator', 'files'=>'true']) !!}

                        <div class="form-group select-group">
                            <label>{{ trans('admin.ExpenseTypes') }}</label>
                            <select class="form-control select2" name="expense_type_id" id="expense_type_id" required>
                                <option></option>
                                @foreach($ExpenseTypes as $ExpenseType)
                                    <option value="{{ $ExpenseType->id }}">{{ $ExpenseType->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group select-group">
                            <label>{{ trans('admin.Branches') }}</label>
                            <select class="form-control select2" name="branch_id" id="branch_id" required>
                                <option></option>
                                @foreach($Branches as $Branch)
                                    <option value="{{ $Branch->id }}">{{ $Branch->title_en }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>{{trans('admin.amount')}}</label>
                            <input type="text" name="amount" class="form-control"> 
                        </div>
                        <div class="form-group">
                            <label>{{trans('admin.note')}}</label>
                            <input type="text" name="note" class="form-control"> 
                        </div>
                        <div class="form-group">
                            <label>{{trans('admin.bill')}}</label>
                            <input type="file" name="image" class="form-control"> 
                        </div>
                                        
                     
                        <div class="btns-bottom">
                            <button type="submit" id="saveAreas" class="btn btn-success"><i class="icon-note"></i>{{trans('admin.submit')}}
                            </button>
                            <a href="{{ route('Expenses.index') }}" id="back" class="btn btn-danger mr-1">{{trans('admin.back')}}</a>
                        </div>

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')

@endsection