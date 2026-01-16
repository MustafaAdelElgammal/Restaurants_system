@extends('admin::layouts.admin')
<title>{{ __('admin.SubChoice') }} / {{ __('admin.edit_item') }}</title>

@section('style')


@endsection
@section('content')
<div class="page-header">
    <div>
        <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.SubChoice') }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('SubChoice.index') }}">{{ __('admin.SubChoice') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{__('admin.edit')}} {{__('admin.SubChoice')}}</li>
        </ol>
    </div>
    
</div>
<!-- Row -->
<div class="row">
    <div class="col-lg-12 col-md-12">
        <div class="card custom-card">
            <div class="card-body">
              
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card-body">
                            {!! Form::open(['method'=>'PATCH','url' => route('SubChoice.update',$SubChoice->id),'files' => true]) !!}
                                <div class="row">
                                    <div class="form-group col-6">
                                        <label for="title_ar">{{__('admin.Title_Ar')}}: <span class="tx-danger">*</span></label>
                                        <input type="text" name="title_ar" value="{{ $SubChoice->title_ar }}" placeholder="{{__('admin.Title_Ar')}}" value="{{ old('title_ar') }}" class="form-control" required>
                                        @error('title_ar')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    <div class="form-group col-6">
                                        <label for="title_en">{{__('admin.Title_En')}}: <span class="tx-danger">*</span></label>
                                        <input type="text" name="title_en" value="{{ $SubChoice->title_en }}" placeholder="{{__('admin.Title_En')}}" value="{{ old('title_en') }}" class="form-control" required>
                                        @error('title_en')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    <div class="form-group col-6">
                                        <label for="price">{{__('admin.price')}}: <span class="tx-danger">*</span></label>
                                        <input type="text" name="price" placeholder="{{__('admin.price')}}" value="{{ $SubChoice->price }}" class="form-control" required>
                                        @error('price')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>{{ __('admin.choices') }}</label>
                                        <select class="form-control select2" name="choice_id" id="choice_id" required>
                                            <option></option>
                                            @foreach($choices as $choice)
                                            <option value="{{ $choice->id }}" {{ ($choice->id == $SubChoice->choice_id)?'selected':'' }}>{{ (App::getLocale() == 'en')?$choice->title_en:$choice->title_ar }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group  col-6">
                                        <label for="status">{{__('admin.Status')}}: <span class="tx-danger">*</span></label>
                                        <select name="status" class="form-control select2">
                                            <option value="1" {{ $SubChoice->status == 1 ? 'selected' : null }}>Active</option>
                                            <option value="0" {{ $SubChoice->status == 0 ? 'selected' : null }}>Inactive</option>
                                        </select>
                                        @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    @if($branches != null && count($branches) > 1)
                                    
                                        <div class="row" id="unavaliable_branch" style="display:flex">
                                            <div class="form-group col-md-12">
                                                <hr/>
                                                <h3>{{ __('admin.unavaliable_branch') }}</h3>
                                            </div>
                                            @foreach($branches as $branch)
                                                <label >
                                                    <input type="checkbox" value="{{ $branch->id }}" name="unavaliable_branches_ids[]" {{ isset($unavaliablechoices[$branch->id]) && ($unavaliablechoices[$branch->id][0]->branch_id == $branch->id) ? 'checked' : '' }}/>
                                                    {{ (App::getLocale() == 'en')?$branch->title_en:$branch->title_ar }}
                                                </label>
                                                <input type="date" value="{{ $unavaliablechoices[$branch->id][0]->available_date ?? ' ' }}" name="available_date[]" />
                                             
                                            @endforeach
                                        </div>
                                    @endif
                                    
                                </div>

                                <div class="form-group pt-4">
                                    <button type="submit" class="btn btn-primary">{{__('admin.submit')}}</button>
                                    <a class="btn btn-danger" href="{{ route('SubChoice.index') }}">{{ __('admin.back') }}</a>
                                </div>
                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Row -->


@endsection
@section('script')

@endsection
