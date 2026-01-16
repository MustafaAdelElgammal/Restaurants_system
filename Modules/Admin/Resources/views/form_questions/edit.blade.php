@extends('admin::layouts.admin')
<title>{{ (App::getLocale() == 'en')?$form->title_en:$form->title_ar }} /  {{ __('admin.edit questions') }}</title>

@section('content')
    <div class="page-header">
                            @include('components.form_nav')

        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.FormQuestion') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">                            
                    <a href="{{ route('Forms.index',$form->id) }}">{{ (App::getLocale() == 'en')?$form->title_en:$form->title_ar }}</a> 
                /</li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.edit questions') }}</li>
            </ol>
        </div>
        
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
                 <div class="card-header">
                <div class="card-title-wrap bar-warning">
                    <h4 class="card-title">
                        <a href="{{ route('Forms.index') }}">{{ (App::getLocale() == 'en')?$form->title_en:$form->title_ar }}</a> /
                        {{trans('home.edit')}} {{trans('home.questions')}}
                    </h4>
                </div>
            </div>
            <div class="card-body">
                <div class="card-block">
                    @if($errors->any())
                    <div class="alert alert-danger" role="alert">
                        @foreach($errors->all() as $error_msg)
                        <p>{{ $error_msg }}</p>
                        @endforeach
                    </div>
                    @endif
                    {!! Form::open(['method'=>'PATCH','url' => route('FormQuestion.update', $question->id),'files' => true]) !!}
                    <div class="row">
                        <input type="hidden" value="{{ $form->id }}" name="form_id"/>
                        <div class="form-group col-md-6">
                            <label for="question_en">{{ trans('home.question') }} {{ trans('home.en') }} <span style="color:red;font-size: medium;">*</span></label>
                            <input type="text" class="form-control" value="{{ $question->question_en }}" placeholder="{{trans('home.question')}} {{ trans('home.en') }}" name="question_en" id="question_en" required >
                        </div>
                      
                        <div class="form-group col-md-6">
                            <label for="question_ar">{{ trans('home.question') }} {{ trans('home.ar') }} <span style="color:red;font-size: medium;">*</span></label>
                            <input type="text" class="form-control" value="{{ $question->question_ar }}" placeholder="{{trans('home.question')}} {{ trans('home.ar') }}" name="question_ar" id="question_ar" required >
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="order_by">{{ trans('home.order_by') }} <span style="color:red;font-size: medium;">*</span></label>
                            <input type="number" min="1" value="{{ $question->order_by }}" step="1" class="form-control" placeholder="{{trans('home.order_by')}}" name="order_by" id="order_by" required >
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label>{{ trans('home.status') }} <span style="color:red;font-size: medium;">*</span></label>
                            <select class="form-control" name="status" id="status" required>
                              <option></option>
                              <option value="1" {{ ($question->status == 1)?'selected':'' }}>{{ trans('home.yes') }}</option>
                              <option value="0" {{ ($question->status == 0)?'selected':'' }}>{{ trans('home.no') }}</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="required"> {{trans('home.required')}} <span style="color:red;font-size: medium;">*</span></label>
                            <select name="required" class="form-control" id="required" required>
                                <option></option>
                                <option value="1" {{ ($question->required == 1)?'selected':'' }}>{{ trans('home.yes') }}</option>
                                <option value="0" {{ ($question->required == 0)?'selected':'' }}>{{ trans('home.no') }}</option>
                            </select>
                        </div>
                        
                        <div class="form-group col-md-6" >
                            <label for="question"> {{trans('home.type_answer')}} <span style="color:red;font-size: medium;">*</span></label>
                            <select name="type_answer" class="form-control" id="type_answer" required>
                                <option></option>
                                <option value="text" {{ ($question->type_answer == 'text')?'selected':'' }}>{{ trans('home.text') }}</option>
                                <!--<option value="email" {{ ($question->type_answer == 'email')?'selected':'' }}>{{ trans('home.email') }}</option>-->
                                <!--<option value="date" {{ ($question->type_answer == 'date')?'selected':'' }}>{{ trans('home.date') }}</option>-->
                                <option value="choice" {{ ($question->type_answer == 'choice')?'selected':'' }}>{{ trans('home.choice') }}</option>
                                <option value="choice_multi" {{ ($question->type_answer == 'choice_multi')?'selected':'' }}>{{ trans('home.choice_multi') }}</option>
                            </select>
                        </div>
                        
                        <div class=" col-md-12 choice_answer" style="display:{{ ($question->type_answer == 'choice' || $question->type_answer == 'choice_multi')?'block':'none' }}">
                            <a href="javascript:void(0);" id="add_answer_btn" class="btn btn-info" title="Add field">{{ trans('home.add') }} {{ trans('home.answers') }}</a>
                            <hr>
                            <div  id="field_wrapper">
                                @if($question->type_answer == 'choice' || $question->type_answer == 'choice_multi')
                                    @foreach($question->getAnswers as $answer)
                                    <div class="col-md-12 row">
                                        <input type="hidden" value="{{ $answer->id }}" name="old_answer_ids[]" />
                                        <div class="form-group col-md-6">
                                            <label for="answer"> {{trans('home.answer')}} {{ trans('home.en') }} <span style="color:red;font-size: medium;">*</span></label>
                                            <input type="text" class="form-control" value="{{ $answer->answer_en }}" placeholder="{{trans('home.answer')}} {{ trans('home.en') }}" name="old_answer_en[]" required >
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="answer"> {{trans('home.answer')}} {{ trans('home.ar') }} <span style="color:red;font-size: medium;">*</span></label>
                                            <input type="text" class="form-control" value="{{ $answer->answer_ar }}" placeholder="{{trans('home.answer')}} {{ trans('home.ar') }}" name="old_answer_ar[]" required >
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <a href="javascript:void(0);" data-answer="{{ $answer->id }}" class="delete_button btn btn-danger">{{trans('home.delete')}}</a>
                                        </div>
                                        <hr>
                                    </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="btns-bottom">
                        @can('FormQuestion_edit')
                        <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('home.submit')}}</button>
                        @endcan
                        <a href="{{ route('FormQuestion.index') }}?form_id={{ $form->id }}" id="back" class="btn btn-danger mr-1">{{trans('home.back')}}</a>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
            </div>
        </div>
    </div>
    <!-- End Row -->
@endsection

@section('script')

<script>
$('.delete_button').on('click',function(){
    var btn = $(this);
    var answer_id = btn.data('answer');
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $.ajax({
        url:"{{ route('admin.form_question_delete_answer') }}",
        type:'POST',
        data:{answer_id:answer_id},
        success:function()
        {
            btn.parent().parent().remove();
        }
    });
});
$(document).ready(function(){
        var maxField = 10; //Input fields increment limitation
        var addButton = $('#add_answer_btn'); //Add button selector
        var wrapper = $('#field_wrapper'); //Input field wrapper
        var fieldHTML = '<div class="col-md-12 row"><div class="form-group col-md-6"><label for="answer"> {{trans('home.answer')}} {{ trans('home.en') }} <span style="color:red;font-size: medium;">*</span></label><input type="text" class="form-control" placeholder="{{trans('home.answer')}} {{ trans('home.en') }}" name="answer_en[]"></div>';
        fieldHTML += '<div class="form-group col-md-6"><label for="answer"> {{trans('home.answer')}} {{ trans('home.ar') }} <span style="color:red;font-size: medium;">*</span></label><input type="text" class="form-control" placeholder="{{trans('home.answer')}} {{ trans('home.ar') }}" name="answer_ar[]"></div>';
        fieldHTML += '<div class="form-group col-md-3"><a href="javascript:void(0);" class="remove_button btn btn-danger">{{trans('home.delete')}}</a></div><hr></div>';
        var x = 1; //Initial field counter is 1

        //Once add button is clicked
        $(addButton).click(function(){
            //Check maximum number of input fields
            if(x < maxField){
                x++; //Increment field counter
                $(wrapper).append(fieldHTML); //Add field html
            }
           $('.correct').select2({
                'placeholder' : '{{trans('home.correct')}}',
            });
        });

        //Once remove button is clicked
        $(wrapper).on('click', '.remove_button', function(e){
            e.preventDefault();
            $(this).parent().parent().remove(); //Remove field html
            x--; //Decrement field counter
        });
    });

$('#type_answer').on('change',function(){
    var value = $(this).val();
    if(value == 'choice' || value == 'choice_multi'){
        $(this).parent().next().attr('style','display:block');
    }
    else{
        $(this).parent().next().attr('style','display:none');
    }
});
</script>
@endsection
