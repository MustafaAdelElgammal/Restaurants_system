@extends('admin::layouts.admin')
<title>{{trans('admin.FinancialBox Operation')}} / {{ __('admin.add_new_item') }}</title>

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
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.FinancialBox') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('FinancialBox.index') }}">{{ __('admin.FinancialBox') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add_new_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
              
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'FinancialBox.store', 'data-toggle'=>'validator', 'files'=>'true']) !!}

                       
                        <div class="form-group select-group">
                            <label>{{ trans('admin.type') }}</label>
                            <select class="form-control select2" name="type" id="type" required>
                                <option value=""></option>
                                <option value="admin">{{ trans('admin.admin') }}</option>
                                <option value="atm">{{ trans('admin.atm') }}</option>
                            </select>
                        </div>
                        
                        <div class="form-group select-group" id="admin_select" style="display:none">
                            <label>{{ trans('admin.Admins') }}</label>
                            <select class="form-control select2" name="admin_id">
                                <option value=""></option>
                                @foreach($Admins as $Admin)
                                    <option value="{{ $Admin->id }}">{{ $Admin->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group select-group" id="atm_select" style="display:none">
                            <label>{{ trans('admin.Atms') }}</label>
                            <select class="form-control select2" name="atm_id">
                                <option value=""></option>
                                @foreach($Atms as $Atm)
                                    <option value="{{ $Atm->id }}">{{ $Atm->bank }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group select-group">
                            <label>{{ trans('home.Branches') }}</label>
                            <select class="form-control select2" name="branch_id" id="branch_id" required>
                                <option></option>
                                @foreach($Branches as $Branch)
                                    <option value="{{ $Branch->id }}">{{ $Branch->title_en }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>{{ trans('home.status') }}</label>
                            <select class="form-control select2" name="status" id="status" required>
                                <option></option>
                                <option value="1">{{ trans('home.yes') }}</option>
                                <option value="0" selected>{{ trans('home.no') }}</option>
                            </select>
                        </div>
                        
                     
                        <div class="btns-bottom">
                            <button type="submit" id="saveAreas" class="btn btn-success"><i class="icon-note"></i>{{trans('home.submit')}}
                            </button>
                            <a href="{{ route('FinancialBox.index') }}" id="back" class="btn btn-danger mr-1">{{trans('home.back')}}</a>
                        </div>

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
$(document).ready(function () {

    $('#type').on('change', function () {
        let type = $(this).val();

        // اخفاء الكل
        $('#admin_select, #atm_select').hide();

        if (type === 'admin') {
            $('#admin_select').show();
        } else if (type === 'atm') {
            $('#atm_select').show();
        }
    });

});
</script>

@endsection