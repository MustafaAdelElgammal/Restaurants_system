@extends('admin::layouts.admin')
<title>{{trans('admin.FinancialBox Operation')}} / {{ __('admin.Edit FinancialBox') }}</title>

@section('style')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-draw@1.0.4/dist/leaflet.draw.css"/>
<style>
  #map { height: 550px; width: 100%; border-radius: 10px; }
</style>
@endsection

@section('content')
<div class="page-header">
    <h2 class="main-content-title">{{ __('admin.Edit FinancialBox') }}</h2>
</div>

<div class="card">
    <div class="card-body">
        {!! Form::open(['method'=>'PATCH','url' => route('FinancialBox.update',$FinancialBox->id),'files'=>'true']) !!}
        
        <div class="form-group select-group">
            <label>{{ trans('admin.type') }}</label>
            <select class="form-control select2" name="type" id="type" required>
                <option value=""></option>
                <option value="admin" {{ $FinancialBox->type == 'admin' ? 'selected' : '' }}>
                    {{ trans('admin.admin') }}
                </option>
                <option value="atm" {{ $FinancialBox->type == 'atm' ? 'selected' : '' }}>
                    {{ trans('admin.atm') }}
                </option>
            </select>
        </div>
        
        <div class="form-group select-group" id="admin_select">
            <label>{{ trans('admin.Admins') }}</label>
            <select name="admin_id" class="form-control select2">
                <option value=""></option>
                @foreach($Admins as $Admin)
                    <option value="{{ $Admin->id }}"
                        {{ ($FinancialBox->type == 'admin' && $FinancialBox->admin_id == $Admin->id) ? 'selected' : '' }}>
                        {{ $Admin->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group select-group" id="atm_select">
            <label>{{ trans('admin.Atms') }}</label>
            <select class="form-control select2" name="atm_id">
                <option value=""></option>
                @foreach($Atms as $Atm)
                    <option value="{{ $Atm->id }}"
                        {{ ($FinancialBox->type == 'atm' && $FinancialBox->admin_id == $Atm->id) ? 'selected' : '' }}>
                        {{ $Atm->bank }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>{{trans('admin.Branches')}}</label>
            <select name="branch_id" class="form-control select2" required>
                @foreach($Branches as $Branch)
                    <option value="{{ $Branch->id }}" {{ $FinancialBox->branch_id == $Branch->id ? 'selected' : '' }}>
                        {{ $Branch->title_en }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>{{trans('admin.status')}}</label>
            <select name="status" class="form-control select2" required>
                <option value="1" {{ $FinancialBox->status == 1 ? 'selected' : '' }}>{{trans('admin.Active')}}</option>
                <option value="0" {{ $FinancialBox->status == 0 ? 'selected' : '' }}>{{trans('admin.Inactive')}}</option>
            </select>
        </div>
        
        
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
          {{trans('admin.add balance')}}
        </button>
        
        <!-- Modal -->
        
        
       
        <div class="mt-3">
            <button type="submit" class="btn btn-success">{{trans('admin.Save')}}</button>
            <a href="{{ route('FinancialBox.index') }}" class="btn btn-secondary">{{trans('admin.Back')}}</a>
        </div>

        {!! Form::close() !!}
        
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{trans('admin.add balance')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <form action ="{{route('FinancialBox.addbalance')}}" method="POST">
                  @csrf
                  <div class="modal-body">
                   <input type="hidden" name="id" value="{{$FinancialBox->id}}">
                   <input type="number" name="balance" class="form-control"> 
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{trans('admin.Close')}}</button>
                    <button type="submit" class="btn btn-primary">{{trans('admin.Save changes')}}</button>
                  </div>
              </form>
            </div>
          </div>
        </div>

    </div>
</div>
@endsection


@section('script')
<script>
$(document).ready(function () {

    function toggleSelects(type) {
        $('#admin_select, #atm_select').hide();

        if (type === 'admin') {
            $('#admin_select').show();
        } else if (type === 'atm') {
            $('#atm_select').show();
        }
    }

    toggleSelects($('#type').val());

    // عند التغيير
    $('#type').on('change', function () {
        toggleSelects($(this).val());
    });

});
</script>

@endsection
