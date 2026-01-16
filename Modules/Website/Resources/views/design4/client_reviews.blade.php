@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('client_reviews') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('client_reviews')}}"/>
@endsection

@section('style')
<style>
    .client-review label, .client-review td{
      font-weight: 600;
      color: #000000; 
    }
    
    .client-review .form-check-label{
        display: block;
        text-align: center;
        font-size: 21px;
        cursor: pointer;
    }
    .client-review .form-check-label.active{
        transform: scale(1.5);
        transition: all 0.5s ease-in-out;
    }
    .infinity{
        font-size: 40px !important;
      line-height: 0.7;
    }
    .has-error select{
        border: 1px solid red !important;
    }
    .has-error input{
        border: 1px solid red !important;
    }
    
    .has-error td:first-child{
        border: 1px solid red !important;
    }
</style>
@endsection
@section('title')
    {{ trans('home.client_reviews') }}
@endsection

@section('content')

<!-- Start head page -->
    <section id="head-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ trans('home.home') }}</a></li>
                  <li class="breadcrumb-item active" aria-current="page">{{ trans('home.client_reviews') }}</li> 
                </ol>
            </nav>
            <div class="text-center">
                <div class="head-logo">
                    <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="">
                </div>
            </div>
        </div>
    </section>

    <!-- START Category -->
    <section id="contact" class="client-review">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{ trans('home.client_reviews') }}</h1>
                    <form action="{{ route('post_client_reviews') }}" method="post" role="form" class="form-search" id="contactus_form">
                  
                        <div id="alert-message" class="alert alert-success" style="display:{{ ($errors->has('msg')) ? 'block' : 'none' }};margin-top: 20px;">
                            <i class="fa fa-exclamation-triangle" aria-hidden="true"></i> 
                            <span class="message">
                                @if ($errors->has('msg'))
                                <strong>{{ $errors->first('msg') }}</strong>
                                @endif
                            </span>
                        </div>
              
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-sm-4 inputbox form-group">
                                <label for="branch_id">{{ __('home.branches') }} <span style="color:red">*</span></label>
                                  
                                <select name="branch_id" id="branch_id" class="form-control" >
                                    <option value="">{{ __('home.branches') }}</option>
                                    @foreach($branches as $branch)
                                    <option value="{{$branch->id}}">{{ $branch->title_ar }}</option>
                                    @endforeach
                                </select>
                                <span class="help-block">
                                    @if ($errors->has('branch_id'))
                                      {{ $errors->first('branch_id') }}
                                    @endif
                                </span>
                            </div>
                          
                            <div class="col-sm-8 inputbox form-group">
                                <label for="ordered_meal">{{ __('home.ordered_meal') }}</label>
                                <input type="text" name="ordered_meal" class="form-control" id="ordered_meal" placeholder=" {{ __('home.ordered_meal') }} ">
                                <span class="help-block">
                                  @if($errors->has('ordered_meal'))
                                      {{ $errors->first('ordered_meal') }}
                                    @endif
                                </span>
                            </div>
                          
                            <div class="col-sm-4 inputbox form-group">
                                <label for="client_name">{{ __('home.client_name') }} <span style="color:red">*</span></label>
                                <input type="text" name="client_name" class="form-control" id="client_name" placeholder=" {{ __('home.client_name') }} " >
                                <span class="help-block">
                                  @if($errors->has('client_name'))
                                      {{ $errors->first('client_name') }}
                                    @endif
                                </span>
                            </div>
                          
                            <div class="col-sm-4 inputbox form-group">
                                <label for="client_phone">{{ __('home.client_phone') }} <span style="color:red">*</span></label>
                                <input type="text" name="client_phone" class="form-control" id="client_phone" placeholder="{{ __('home.client_phone') }}" >
                                <span class="help-block">
                                  @if($errors->has('client_phone'))
                                      {{ $errors->first('client_phone') }}
                                    @endif
                                </span>
                            </div>
                          
                          
                            <div class="col-sm-4  inputbox form-group">
                                <label for="client_birth_date">{{ __('home.client_birth_date') }}</label>
                                <input type="date" name="client_birth_date" class="form-control" id="client_birth_date" placeholder=" {{ __('home.client_birth_date') }} " >
                                <span class="help-block">
                                  @if ($errors->has('client_birth_date'))
                                      {{ $errors->first('client_birth_date') }}
                                    @endif
                                </span>
                            </div>
                          
                            <div class="col-sm-12 inputbox form-group">
                                <div>
                                    <table class="table">
                                        <tbody>
                                            <tr class="inputbox form-group hospitality_week">
                                                <td>{{ __('home.hospitality') }} <span style="color:red">*</span></td>
                                                <td>
                                                    <label class="form-check-label" for="hospitality_week" title="weak">
                                                        <input class="form-check-input" type="radio" name="hospitality" id="hospitality_week" value="weak">
                                                        &#128544;
                                                    </label>
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="hospitality_acceptable" title="acceptable">
                                                        <input class="form-check-input" type="radio" name="hospitality" id="hospitality_acceptable" value="acceptable">
                                                        &#128532;
                                                    </label>
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="hospitality_good" title="good">
                                                        <input class="form-check-input" type="radio" name="hospitality" id="hospitality_good" value="good">
                                                        &#128523;
                                                    </label>
                                                </td>                                          
                                                <td>
                                                    <label class="form-check-label" for="hospitality_excellent" title="excellent">
                                                        <input class="form-check-input" type="radio" name="hospitality" id="hospitality_excellent" value="excellent">
                                                        &#128525;
                                                    </label>
                                                </td> 
                                          </tr>
                                          
                                          <tr class="inputbox form-group cleanliness_week">
                                                <td>{{ __('home.cleanliness') }} <span style="color:red">*</span></td>
                                                <td>
                                                    <label class="form-check-label" for="cleanliness_week" title="weak">
                                                        <input class="form-check-input" type="radio" name="cleanliness" id="cleanliness_week" value="weak">
                                                        &#128544;
                                                    </label>
                                                    <!--<label for="cleanliness_week"> {{ __('home.weak') }} <input type="radio" name="cleanliness" value="weak" id="cleanliness_week"/></label>-->
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="cleanliness_acceptable" title="acceptable">
                                                        <input class="form-check-input" type="radio" name="cleanliness" id="cleanliness_acceptable" value="acceptable">
                                                        &#128532;
                                                    </label>
                                                    <!--<label for="cleanliness_acceptable"> {{ __('home.acceptable') }} <input type="radio" name="cleanliness" value="acceptable" id="cleanliness_acceptable" /></label>-->
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="cleanliness_good" title="good">
                                                        <input class="form-check-input" type="radio" name="cleanliness" id="cleanliness_good" value="good">
                                                        &#128523;
                                                    </label>
                                                  <!--<label for="cleanliness_good"> {{ __('home.good') }} <input type="radio" name="cleanliness" value="good" id="cleanliness_good" /></label>-->
                                                </td>                                          
                                                <td>
                                                    <label class="form-check-label" for="cleanliness_excellent" title="excellent">
                                                        <input class="form-check-input" type="radio" name="cleanliness" id="cleanliness_excellent" value="excellent">
                                                        &#128525;
                                                    </label>
                                                  <!--<label for="cleanliness_excellent"> {{ __('home.excellent') }} <input type="radio" name="cleanliness" value="excellent" id="cleanliness_excellent" /></label>-->
                                                </td> 
                                            </tr>
                                            <tr class="inputbox form-group service_speed_week">
                                                <td>{{ __('home.service_speed') }} <span style="color:red">*</span></td>
                                                <td>
                                                    <label class="form-check-label" for="service_speed_week" title="weak">
                                                        <input class="form-check-input" type="radio" name="service_speed" id="service_speed_week" value="weak">
                                                        &#128544;
                                                    </label>
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="service_speed_acceptable" title="acceptable">
                                                        <input class="form-check-input" type="radio" name="service_speed" id="service_speed_acceptable" value="acceptable">
                                                        &#128532;
                                                    </label>
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="service_speed_good" title="good">
                                                        <input class="form-check-input" type="radio" name="service_speed" id="service_speed_good" value="good">
                                                        &#128523;
                                                    </label>
                                                </td>                                          
                                                <td>
                                                    <label class="form-check-label" for="service_speed_excellent" title="excellent">
                                                        <input class="form-check-input" type="radio" name="service_speed" id="service_speed_excellent" value="excellent">
                                                        &#128525;
                                                    </label>
                                                </td> 
                                            </tr>
                                            <tr class="inputbox form-group food_quality_week">
                                                <td>{{ __('home.food_quality') }} <span style="color:red">*</span></td>
                                                <td>
                                                    <label class="form-check-label" for="food_quality_week" title="weak">
                                                        <input class="form-check-input" type="radio" name="food_quality" id="food_quality_week" value="weak">
                                                        &#128544;
                                                    </label>
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="food_quality_acceptable" title="acceptable">
                                                        <input class="form-check-input" type="radio" name="food_quality" id="food_quality_acceptable" value="acceptable">
                                                        &#128532;
                                                    </label>
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="food_quality_good" title="good">
                                                        <input class="form-check-input" type="radio" name="food_quality" id="food_quality_good" value="good">
                                                        &#128523;
                                                    </label>
                                                </td>                                          
                                                <td>
                                                    <label class="form-check-label" for="food_quality_excellent" title="excellent">
                                                        <input class="form-check-input" type="radio" name="food_quality" id="food_quality_excellent" value="excellent">
                                                        &#128525;
                                                    </label>
                                                </td> 
                                            </tr>
                                          
                                            {{--
                                            <tr class="inputbox form-group worker_appearance_week">
                                                <td>{{ __('home.worker_appearance') }} <span style="color:red">*</span></td>
                                                <td>
                                                    <label class="form-check-label" for="worker_appearance_week" title="weak">
                                                        <input class="form-check-input" type="radio" name="worker_appearance" id="worker_appearance_week" value="weak">
                                                        &#128544;
                                                    </label>
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="worker_appearance_acceptable" title="acceptable">
                                                        <input class="form-check-input" type="radio" name="worker_appearance" id="worker_appearance_acceptable" value="acceptable">
                                                        &#128532;
                                                    </label>
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="worker_appearance_good" title="good">
                                                        <input class="form-check-input" type="radio" name="worker_appearance" id="worker_appearance_good" value="good">
                                                        &#128523;
                                                    </label>
                                                </td>                                          
                                                <td>
                                                    <label class="form-check-label" for="worker_appearance_excellent" title="excellent">
                                                        <input class="form-check-input" type="radio" name="worker_appearance" id="worker_appearance_excellent" value="excellent">
                                                        &#128525;
                                                    </label>
                                                </td> 
                                            </tr>
                                            <tr class="inputbox form-group place_design_week">
                                                <td>{{ __('home.place_design') }} <span style="color:red">*</span></td>
                                                <td>
                                                    <label class="form-check-label" for="place_design_week" title="weak">
                                                        <input class="form-check-input" type="radio" name="place_design" id="place_design_week" value="weak">
                                                        &#128544;
                                                    </label>
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="place_design_acceptable" title="acceptable">
                                                        <input class="form-check-input" type="radio" name="place_design" id="place_design_acceptable" value="acceptable">
                                                        &#128532;
                                                    </label>
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="place_design_good" title="good">
                                                        <input class="form-check-input" type="radio" name="place_design" id="place_design_good" value="good">
                                                        &#128523;
                                                    </label>
                                                </td>                                          
                                                <td>
                                                    <label class="form-check-label" for="place_design_excellent" title="excellent">
                                                        <input class="form-check-input" type="radio" name="place_design" id="place_design_excellent" value="excellent">
                                                        &#128525;
                                                    </label>
                                                </td> 
                                            </tr>
                                            <tr class="inputbox form-group temperature_week">
                                                <td>{{ __('home.temperature') }} <span style="color:red">*</span></td>
                                                <td>
                                                    <label class="form-check-label" for="temperature_week" title="weak">
                                                        <input class="form-check-input" type="radio" name="temperature" id="temperature_week" value="weak">
                                                        &#128544;
                                                    </label>
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="temperature_acceptable" title="acceptable">
                                                        <input class="form-check-input" type="radio" name="temperature" id="temperature_acceptable" value="acceptable">
                                                        &#128532;
                                                    </label>
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="temperature_good" title="good">
                                                        <input class="form-check-input" type="radio" name="temperature" id="temperature_good" value="good">
                                                        &#128523;
                                                    </label>
                                                </td>                                          
                                                <td>
                                                    <label class="form-check-label" for="temperature_excellent" title="excellent">
                                                        <input class="form-check-input" type="radio" name="temperature" id="temperature_excellent" value="excellent">
                                                        &#128525;
                                                    </label>
                                                </td> 
                                            </tr>
                                            --}}
                                            <tr class="inputbox form-group ordered_received_week">
                                                <td>{{ __('home.ordered_received') }} <span style="color:red">*</span></td>
                                                <td>
                                                    <label class="form-check-label" for="ordered_received_week" title="weak">
                                                        <input class="form-check-input" type="radio" name="ordered_received" id="ordered_received_week" value="weak">
                                                        &#128544;
                                                    </label>
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="ordered_received_acceptable" title="acceptable">
                                                        <input class="form-check-input" type="radio" name="ordered_received" id="ordered_received_acceptable" value="acceptable">
                                                        &#128532;
                                                    </label>
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="ordered_received_good" title="good">
                                                        <input class="form-check-input" type="radio" name="ordered_received" id="ordered_received_good" value="good">
                                                        &#128523;
                                                    </label>
                                                </td>                                          
                                                <td>
                                                    <label class="form-check-label" for="ordered_received_excellent" title="excellent">
                                                        <input class="form-check-input" type="radio" name="ordered_received" id="ordered_received_excellent" value="excellent">
                                                        &#128525;
                                                    </label>
                                                </td>
                                            </tr>
                                            <tr class="inputbox form-group visit_count_one">
                                                <td>{{ __('home.visit_count') }} <span style="color:red">*</span></td>
                                                <td>
                                                    <label class="form-check-label" for="visit_count_one" title="{{ __('home.one_time') }}">
                                                        <input class="form-check-input" type="radio" name="visit_count" id="visit_count_one" value="one">
                                                        1
                                                    </label>
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="visit_count_two" title="{{ __('home.two_time') }}">
                                                        <input class="form-check-input" type="radio" name="visit_count" id="visit_count_two" value="two">
                                                        2
                                                    </label>
                                                </td>
                                                <td>
                                                    <label class="form-check-label" for="visit_count_three" title="{{ __('home.three_time') }}">
                                                        <input class="form-check-input" type="radio" name="visit_count" id="visit_count_three" value="three">
                                                        3
                                                    </label>
                                                </td>                                          
                                                <td>
                                                    <label class="form-check-label" for="visit_count_many" title="{{ __('home.many_times') }}">
                                                        <input class="form-check-input" type="radio" name="visit_count" id="visit_count_many" value="many">
                                                        &#8734;
                                                    </label>
                                                </td>
                                                <!--<td><label for="visit_count_one"> {{ __('home.one') }} <input type="radio" name="visit_count" value="one" id="visit_count_one"/></label></td>-->
                                                <!--<td><label for="visit_count_two"> {{ __('home.two') }} <input type="radio" name="visit_count" value="two" id="visit_count_two"/></label></td>-->
                                                <!--<td><label for="visit_count_three"> {{ __('home.three') }} <input type="radio" name="visit_count" value="three" id="visit_count_three"/></label></td>-->
                                                <!--<td><label for="visit_count_many"> {{ __('home.many') }} <input type="radio" name="visit_count" value="many" id="visit_count_many"/></label></td>-->
                                            </tr>
                                            <tr class="inputbox form-group friends_suggestion_yes">
                                                <td>{{ __('home.friends_suggestion') }} <span style="color:red">*</span></td>
                                                <td  colspan="2">
                                                    <label class="form-check-label" for="friends_suggestion_yes">
                                                        <input class="form-check-input" type="radio" name="friends_suggestion" id="friends_suggestion_yes" value="yes">
                                                        &#128077;
                                                    </label>
                                                </td>
                                                <td  colspan="2">
                                                    <label class="form-check-label" for="friends_suggestion_no">
                                                        <input class="form-check-input" type="radio" name="friends_suggestion" id="friends_suggestion_no" value="no">
                                                        &#128078;
                                                    </label>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            {{--
                            <div class="col-sm-6  inputbox form-group">
                                <label for="client_email">{{ __('home.client_email') }}</label>
                                <input type="email" name="client_email" class="form-control" id="client_email" placeholder=" {{ __('home.client_email') }} " >
                                <span class="help-block">
                                  @if ($errors->has('client_email'))
                                      {{ $errors->first('client_email') }}
                                    @endif
                                </span>
                            </div>
                        
                            <div class="col-sm-12  inputbox form-group">
                                <label for="client_address">{{ __('home.client_address') }}</label>
                                <input type="text" name="client_address" class="form-control" id="client_address" placeholder="{{ __('home.client_address') }}" >
                                <span class="help-block">
                                  @if ($errors->has('client_address'))
                                      {{ $errors->first('client_address') }}
                                    @endif
                                </span>
                            </div>
                            --}}
                            <div class="col-sm-12  inputbox form-group">
                                <label for="comment">{{ __('home.comment') }}</label>
                                <input type="text" class="form-control" name="comment" id="comment" placeholder="{{ __('home.comment') }}">
                                <span class="help-block">
                                  @if ($errors->has('comment'))
                                      {{ $errors->first('comment') }}
                                    @endif
                                </span>
                            </div>
                            <div class="col-sm-12  inputbox merges">
                                <button type="submit" class="btn main-btn">{{ __('home.send') }}</button>
                            </div>
                        </div>
                    <!--row-->
                    
                  </form>
                </div>
            </div>
        </div>
    </section>

@endsection