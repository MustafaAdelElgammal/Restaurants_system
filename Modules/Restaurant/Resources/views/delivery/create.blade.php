@extends('admin::layouts.admin')
<title>{{ __('admin.delivery') }} / {{ __('admin.add_new_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.delivery') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('delivery.index') }}">{{ __('admin.delivery') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add_new_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'delivery.store', 'data-toggle'=>'validator', 'files'=>'true']) !!}
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="branch_id">{{__('admin.branches')}}</label>
                                <select class="form-control select2" name="branch_id" id="branch_id" required>
                                    <option></option>
                                    @foreach($branches as $branch)
                                    <option value="{{$branch->id}}" >{{ (App::getLocale() == 'en')?$branch->title_en:$branch->title_ar }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label for="name">{{__('admin.name')}}</label>
                                <input type="text" class="form-control" placeholder="{{ __('admin.name') }}" id="name" name="name" required>
                            </div>
    
                            <div class="form-group col-md-6">
                                <label for="email">{{__('admin.email')}}</label>
                                <input type="email" class="form-control" placeholder="{{ __('admin.email') }}" id="email" name="email" required>
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label for="phone">{{__('admin.phone')}}</label>
                                <input type="text" pattern="{0,9}*" class="form-control" placeholder="{{ __('admin.phone') }}" id="phone" name="phone" required>
                            </div>
                                
                            <div class="form-group col-md-4">
                                <label for="password">{{ __('admin.password') }}</label>
                                <input type="password" class="form-control" placeholder="{{ __('admin.password') }}" id="password" name="password" required>
                            </div>
        
                            <div class="form-group col-md-4">
                                <label for="fees">{{ __('admin.fees') }}</label>
                                <input type="number" min="0" value="0" step="0.01" class="form-control" placeholder="{{ __('admin.fees') }}" id="fees" name="fees" required>
                            </div>
    
                            <div class="form-group col-md-4">
                                <label for="active">{{ __('admin.active') }}</label>
                                <select class="form-control select2" name="active" id="active" required>
                                    <option value="1" selected>{{ __('admin.active') }}</option>
                                    <option value="0">{{ __('admin.block') }}</option>
                                </select>
                            </div>
                            
                            <div class="form-group col-md-12">
                                <label for="address">{{__('admin.address')}}</label>
                                <input type="text" class="form-control" placeholder="{{ __('admin.address') }}" id="address" name="address">
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label for="image">{{__('admin.image')}}</label>
                                <input type="file" class="form-control" accept="image/*" placeholder="{{ __('admin.image') }}" id="image" name="image">
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label for="id_image">{{__('admin.id_image')}}</label>
                                <input type="file" class="form-control" accept="image/*" placeholder="{{ __('admin.id_image') }}" id="id_image" name="id_image">
                            </div>
                            
                        </div>

                        <div class="btns-bottom">
                            <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.save')}}</button>
                            <a href="{{ route('delivery.index')}}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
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
        
    </script>
@endsection
