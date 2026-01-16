@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
@endsection

@section('title')

    {{ trans('home.Forms') }}
@endsection

@section('content')
<!-- breadcrumbs area start -->
 <div class="breadcrumb-area ">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <ul class="breadcrumb w-100 d-flex">
                        <li><a href="{{url('/')}}">{{trans('home.Home')}}</a></li>
                        <li class="active">{{ trans('home.Forms Details')}}
                        </li>
                    </ul>
                   
                </div>
             
            </div>
        </div>
    </div>
    <!-- breadcrumbs area end -->

    <!-- form section start -->
    <div class="blog_page_section my-6">
        <div class="container">
            <div class="row justify-content-center">
			    <div class="col-lg-10">
                            <h2 class="section_title text-center mb-4">{{ (App::getLocale() == 'en')?$form->title_en:$form->title_ar }}</h2>
                      
                       <!-- <div class="tab_box">-->
                       <!--     @if($form->image)-->
                			    <!--<div class="col-lg-12">-->
                       <!--             <div class="form-img text-center">-->
                       <!--                 <a href="#">-->
                       <!--                     <img class="lazyload" data-src="{{ url('uploads/forms/source') }}/{{ $form->image }}" alt="{{ (App::getLocale() == 'en')?$form->title_en:$form->title_ar }}" />-->
                                            
                       <!--                 </a>-->
                       <!--             </div>  -->
                			    <!--</div>-->
                			    <!--@endif-->
                       <!--     @if(App::getLocale() == 'en')-->
                       <!--         @if($form->text_en != null && $form->text_en != '')-->
                       <!--             <p>{!! $form->text_en !!}</p>-->
                       <!--         @endif-->
                       <!--     @else-->
                       <!--         @if($form->text_ar != '' && $form->text_ar != null)-->
                       <!--             {{--<h4>{{ trans('home.description') }}</h4>--}}-->
                       <!--             <p>{!! $form->text_ar !!}</p>-->
                       <!--         @endif-->
                       <!--     @endif-->
                       <!-- </div>-->
                  
                    
                </div>
                <div class="col-lg-10 ">
                        <div class="meals_wrapper ">
                            @if($form->getQuestions != null && count($form->getQuestions) > 0)
                            <form action="{{ route('postForm') }}" method="POST" class="row" id="form-submit">
                                @csrf
                            <div class="col-sm-4 mb-3">
                                <label  class="restorant_lbl">{{trans('home.Name')}}</label>
                                <input type="text" class="form-control restorant_input" name="name" required>    
                            </div>
                            <div class="col-sm-4 mb-3">
                                <label class="restorant_lbl">{{trans('home.Phone')}}</label>
                                <input type="text" class="form-control restorant_input" name="phone" required></div>    
                            <div class="col-sm-4 mb-3">
                                <label class="restorant_lbl">{{trans('home.Order No')}}</label>
                                <input type="text" class="form-control restorant_input" name="order_id" required>    
                            </div>
                            <div class="col-sm-4 mb-3">
                                <label class="restorant_lbl">{{trans('home.Visit Date')}}</label>
                                <input type="date" class="form-control restorant_input" name="visit_date" required>    
                            </div>
                            <div class="col-sm-4 mb-3">
                                <label class="restorant_lbl">{{trans('home.Visit Time')}}</label>
                                <input type="time" class="form-control restorant_input" name="visit_time" required>    
                            </div>
                            <div class="col-sm-4 mb-3">
                                <label class="restorant_lbl">{{trans('home.Branches')}}</label>
                                <select class="js-example-basic-single form-control restorant_input w-100" name="branch_id" id="branch_id">
                                        <option></option>
                                        @foreach($branches as $branch)
                                             <option value="{{ $branch->id }}" >{{ (App::getLocale() =='en')?$branch->title_en:$branch->title_ar }}</option>
                                        @endforeach
                                </select>
                            </div>
                                <input type="hidden" class="form-control restorant_input" value="{{ $form->id }}" name="form_id" />
                                    
                                @foreach($form->getQuestions as $form_question)
                                <input type="hidden" value="{{ $form_question->id }}" name="form_questions[]" />
                                <div class="form-group col-12">
                                    <label for="form_question_{{ $form_question->id }}"  class="restorant_lbl">
                                        {{ (App::getLocale() == 'en')?$form_question->question_en:$form_question->question_ar }}
                                        @if($form_question->required == 1)
                                        <span style="color:red;">*</span>
                                        @endif
                                    </label>
                                    @if(in_array($form_question->type_answer,['choice']) && $form_question->getAnswers != null && count($form_question->getAnswers) > 0)
                                    
                                    <div class="form-control py-4 mb-3 px-0" style="height: auto;">
                                         @foreach($form_question->getAnswers as $answer)
                                        
                                        <label class="radio-card no_border" for="form_question_{{ $form_question->id }}_{{ $answer->id }}">
                                                <input type="radio" value="{{ (App::getLocale() == 'en') ? $answer->answer_en : $answer->answer_ar }}" 
                                                       name="form_question_{{ $form_question->id }}"  class="form-check-input payment_method" id="form_question_{{ $form_question->id }}_{{ $answer->id }}" {{ ($form_question->required == 1)?'required':'' }}-1">
                                                <span class="custom-radio"></span>
                                                <span class="radio-label">{{ (App::getLocale() == 'en') ? $answer->answer_en : $answer->answer_ar }}</span>
                                            </label>
                                        
                                        @endforeach
                                    </div>
                                    @elseif($form_question->type_answer == 'choice_multi' && $form_question->getAnswers != null && count($form_question->getAnswers) > 0)
                                    <div class="form-control py-4 mb-3" style="height: auto;">
                                        @foreach($form_question->getAnswers as $answer)
                                        <div class="custome-checkbox form_check ">
                                          <input class="form-check-input" type="checkbox" value="{{ (App::getLocale() == 'en')?$answer->answer_en:$answer->answer_ar }}" name="form_question_{{ $form_question->id }}[]" id="form_question_{{ $form_question->id }}_{{ $answer->id }}">
                                          <label class="form-check-label restorant_lbl" for="form_question_{{ $form_question->id }}_{{ $answer->id }}">
                                            {{ (App::getLocale() == 'en')?$answer->answer_en:$answer->answer_ar }}
                                          </label>
                                        </div>
                                        @endforeach
                                    </div>
                                    @elseif(in_array($form_question->type_answer,['text']))
                                    <div class="form-group nomargin">
                                        <input type="{{ $form_question->type_answer }}" name="form_question_{{ $form_question->id }}" id="form_question_{{ $form_question->id }}" class="form-control restorant_input" placeholder="{{ trans('home.write_your_answer') }}" {{ ($form_question->required == 1)?'required':'' }} />
                                        <!--<div class="edit_icon my-3">-->
                                        <!--   <i class="fas fa-edit"></i>-->
                                        <!--</div>-->
                                    </div>
                                   
                                   
                                    </div>      
                                    @endif
                                    
                                </div>
                                @endforeach
                                <div class="col-12 d-flex justify-content-center mt-4">
                                    <button type="submit" class="btn main_btn w-50">{{ trans('home.submit') }}</button>
                                </div>
                            </form>
                            @endif
                        </div>
                        </div>
                   
		       </div>
		</div>

        </div>
    </div>
    <!-- form section end -->


@endsection


@section('script')
<script>
    
    $('#form-submit').on('submit',function(e){
        @foreach($form->getQuestions->where('type_answer','choice_multi') as $form_question)
            @if($form_question->required == 1)
            var value = $('input[name="form_question_{{ $form_question->id }}[]"]:checked').length;
            console.log(value);
            if(value == 0){
                alert('{{ (App::getLocale() == 'en')?$form_question->question_en:$form_question->question_ar }} : {{ trans('home.required') }}');
                e.preventDefault();
            }
            
            @endif
        @endforeach
    });
</script>
@endsection
    