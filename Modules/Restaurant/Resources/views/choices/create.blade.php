@extends('admin::layouts.admin')
<title>{{ __('admin.choices') }} / {{ __('admin.add_new_item') }}</title>

@section('style')


@endsection
@section('content')
<div class="page-header">
    <div>
        <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.choices') }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('choices.index') }}">{{ __('admin.choices') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{__('admin.add')}} {{__('admin.choices')}}</li>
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

                            <form action="{{ route('choices.store') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="form-group col-6">
                                        <label for="title_ar">{{__('admin.Title_Ar')}}: <span class="tx-danger">*</span></label>
                                        <input type="text" name="title_ar" placeholder="{{__('admin.Title_Ar')}}" value="{{ old('title_ar') }}" class="form-control" required>
                                        @error('title_ar')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    <div class="form-group col-6">
                                        <label for="title_en">{{__('admin.Title_En')}}: <span class="tx-danger">*</span></label>
                                        <input type="title_en" name="title_en" placeholder="{{__('admin.Title_En')}}" value="{{ old('title_en') }}" class="form-control" required>
                                        @error('title_en')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group col-6">
                                        <label for="status">{{__('admin.Status')}}: <span class="tx-danger">*</span></label>
                                        <select name="status" class="form-control select2">
                                            <option value="1" {{ old('status') == 1 ? 'selected' : null }}>Active</option>
                                            <option value="0" {{ old('status') == 0 ? 'selected' : null }}>Inactive</option>
                                        </select>
                                        @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    <!--<div class="form-group col-md-12">-->
                                    <!--    <hr/>-->
                                    <!--    <h3>{{ __('admin.sub_choices') }}</h3>-->
                                    <!--    <button class="btn btn-primary" type="button" id="add_sub_choise_btn">{{ __('admin.add') }} {{ __('admin.sub_choices') }}</button>-->
                                    <!--</div> -->
                                </div>
                                <!--<div id="sub_choices_div">-->
                                    
                                <!--</div>-->

                                <div class="form-group pt-4">
                                    <button type="submit" class="btn btn-primary">{{__('admin.submit')}}</button>
                                    <a class="btn btn-danger" href="{{ route('choices.index') }}">{{ __('admin.back') }}</a>
                                </div>
                            </form>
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
<script>
    $('#add_sub_choise_btn').on('click',function(){
        var html = '<div class="row">';
        html +=     '<div class="form-group col-6">';
        html +=         '<label>{{__('admin.Title_Ar')}}: <span class="tx-danger">*</span></label>';
        html +=         '<input type="text" class="form-control" placeholder="{{__('admin.Title_Ar')}}" name="titles_ar[]"/>';
        html +=     '</div>';
        html +=      '<div class="form-group col-6">';
        html +=          '<label>{{__('admin.Title_En')}}: <span class="tx-danger">*</span></label>';
        html +=         '<input type="text" class="form-control" placeholder="{{__('admin.Title_En')}}" name="titles_en[]"/>';
        html +=      '</div>';
        html +=      '<div class="form-group col-md-5">';
        html +=          '<label>{{ trans('admin.price') }}: <span class="tx-danger">*</span></label>';
        html +=          '<input type="text" min="0" step="0.01" name="prices[]" value="0" placeholder="{{ trans('admin.price') }}" class="form-control">';
        html +=      '</div>';
        html +=      '<div class="form-group col-md-5">';
        html +=          '<label for="status">{{__('admin.Status')}}: <span class="tx-danger">*</span></label>';
        html +=          '<select name="sub_choices_status[]" class="form-control select2">';
        html +=              '<option value="1" {{ old('status') == 1 ? 'selected' : null }}>Active</option>';
        html +=              '<option value="0" {{ old('status') == 0 ? 'selected' : null }}>Inactive</option>';
        html +=          '</select>';
        html +=      '</div>';
        html +=      '<div class="form-group col-md-2">';
        html +=          '<button class="btn btn-danger delete_sub_choice_btn" type="button" style="margin-top: 30px;">{{ __('admin.delete') }}</button>';
        html +=      '</div>';
        html +=  '</div>';
        
        $('#sub_choices_div').append(html);
        $('.select2').select2({
            'placeholder':'Choose'
        });
        
        $('.delete_sub_choice_btn').on('click',function(){
            $(this).parent().parent().remove();
        });
    });
    
    $('.delete_sub_choice_btn').on('click',function(){
        $(this).parent().parent().remove();
    });
    
</script>
@endsection
