@extends('admin::layouts.admin')
<title>{{ __('admin.settings') }} / {{ __('admin.edit') }} {{ __('admin.settings') }}</title>


@section('style')
<style>
    .select2.select2-container {
        width: 100% !important;
    }
</style>
@endsection
@section('content')
<div class="page-header">
    <div>
        <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.settings') }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ __('admin.edit') }} {{ __('admin.settings') }}
            </li>
        </ol>
    </div>
</div>
<div class="row">
    <div class="col-sm-12">
        <div class="card">

            <div class="card-body">
                <div class="card-block">
                    <form class="form form-group " method="post" action="{{ route('settings.update',$setting->id) }}"
                        enctype="multipart/form-data">
                        {{csrf_field()}}
                        {{method_field('PUT')}}




                        <!-- Row -->
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card custom-card">
                                    <div class="card-body">

                                        <div aria-multiselectable="true" class="accordion" id="accordion"
                                            role="tablist">
                                            <div class="card">
                                                <div class="card-header" id="headingOne" role="tab">
                                                    <a aria-controls="collapseOne" aria-expanded="true"
                                                        data-toggle="collapse"
                                                        href="#collapseOne">{{trans('admin.general_settings')}}</a>
                                                </div>
                                                <div aria-labelledby="headingOne" class="collapse show"
                                                    data-parent="#accordion" id="collapseOne" role="tabpanel">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="form-group col-md-6">
                                                                <label for="lang">{{__('admin.default_lang')}}:</label>
                                                                <select class="form-control select2" name="default_lang"
                                                                    id="lang" required>
                                                                    <option value="en" {{ ($setting->
                                                                        default_lang=="en")?'selected':''
                                                                        }}>{{__('admin.en')}}</option>
                                                                    <option value="ar" {{ ($setting->
                                                                        default_lang=="ar")?'selected':''
                                                                        }}>{{__('admin.ar')}}</option>
                                                                </select>
                                                            </div>

                                                            <div class="form-group col-md-6">
                                                                <label for="hotline">{{__('admin.hotline')}}</label>
                                                                <input type="file" class="form-control" id="hotline"
                                                                    accept="image/*" name="hotline"
                                                                    placeholder="{{__('admin.hotline')}}"
                                                                    value="{{$setting->hotline}}">
                                                            </div>
                                                            @if($setting->hotline)
                                                            <div class="form-group col-md-12">
                                                                <img src="{{ url('uploads/configuration/source') }}/{{ $setting->hotline }}"
                                                                    style="background-color: #bc9051;" />
                                                            </div>
                                                            @endif
                                                            <div class="form-group col-md-4">
                                                                <label for="phone1">{{__('admin.phone')}} 1</label>
                                                                <input type="number" class="form-control" id="mobile"
                                                                    pattern="[0-9]{9,15}" name="phone1"
                                                                    placeholder="{{__('admin.phone')}} 1"
                                                                    value="{{$setting->phone1}}" required>
                                                            </div>

                                                            <div class="form-group col-md-4">
                                                                <label for="phone2">{{__('admin.phone')}} 2</label>
                                                                <input type="number" class="form-control" id="phone2"
                                                                    pattern="[0-9]{9,15}" name="phone2"
                                                                    placeholder="{{__('admin.phone')}} 2"
                                                                    value="{{$setting->phone2}}">
                                                            </div>

                                                            <div class="form-group col-md-4">
                                                                <label for="phone3">{{__('admin.phone3')}}</label>
                                                                <input type="number" class="form-control" id="phone2"
                                                                    pattern="[0-9]{9,15}" name="phone3"
                                                                    placeholder="{{__('admin.phone3')}}"
                                                                    value="{{$setting->phone3}}">
                                                            </div>

                                                            <div class="form-group col-md-6">
                                                                <label
                                                                    for="contact_email">{{__('admin.contact_email')}}</label>
                                                                <input type="email" class="form-control"
                                                                    id="contact_email" name="contact_email"
                                                                    placeholder="{{__('admin.contact_email')}}"
                                                                    value="{{$setting->contact_email}}" required>
                                                            </div>

                                                            <div class="form-group col-md-6">
                                                                <label for="email">{{__('admin.email')}}</label>
                                                                <input type="email" class="form-control" id="email"
                                                                    name="email" placeholder="{{__('admin.email')}}"
                                                                    value="{{$setting->email}}" required>
                                                            </div>

                                                            <div class="form-group col-md-6">
                                                                <label
                                                                    for="admin_email">{{__('admin.admin_email')}}</label>
                                                                <input type="email" class="form-control"
                                                                    id="admin_email"
                                                                    placeholder="{{__('admin.admin_email')}}"
                                                                    name="admin_email" value="{{$setting->admin_email}}"
                                                                    required>
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label
                                                                    for="career_email">{{__('admin.career_email')}}</label>
                                                                <input type="text" class="form-control"
                                                                    id="career_email"
                                                                    placeholder="{{__('admin.career_email')}}"
                                                                    name="career_email"
                                                                    value="{{$setting->career_email}}">
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                                <label
                                                                    for="delivery_time">{{__('admin.delivery_time')}}</label>
                                                                <input type="text" class="form-control"
                                                                    id="delivery_time" name="delivery_time"
                                                                    value="{{$setting->delivery_time}}">
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                                <label
                                                                    for="pickup_time">{{__('admin.pickup_time')}}</label>
                                                                <input type="text" class="form-control" id="pickup_time"
                                                                    name="pickup_time"
                                                                    value="{{$setting->pickup_time}}">
                                                            </div>


                                                            <div class="form-group col-md-4">
                                                                <label
                                                                    for="minimum_charge">{{__('admin.minimum_charge')}}</label>
                                                                <input type="text" class="form-control"
                                                                    id="minimum_charge" name="minimum_charge"
                                                                    value="{{$setting->minimum_charge}}">
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                                <label
                                                                    for="service_charge">{{__('admin.service_charge')}}</label>
                                                                <input type="text" class="form-control"
                                                                    id="service_charge" name="service_charge"
                                                                    value="{{$setting->service_charge}}">
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                                <label for="vat">{{__('admin.vat')}}</label>
                                                                <input type="text" class="form-control" id="vat"
                                                                    name="vat" value="{{$setting->vat}}">
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                                <label for="open_time">{{__('admin.open_time')}}</label>
                                                                <input type="time" class="form-control" id="open_time"
                                                                    name="open_time" value="{{$setting->open_time}}">
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                                <label
                                                                    for="close_time">{{__('admin.close_time')}}</label>
                                                                <input type="time" class="form-control" id="close_time"
                                                                    name="close_time" value="{{$setting->close_time}}">
                                                            </div>

                                                            @if($package->pickup_status == 1)
                                                            <div class="form-group col-md-4">
                                                                <label
                                                                    for="pickup_status">{{__('admin.pickup_status')}}</label>
                                                                <select class="form-control select2"
                                                                    name="pickup_status" id="pickup_status" required>
                                                                    <option></option>
                                                                    <option value="1" {{ ($setting->pickup_status ==
                                                                        1)?'selected':''
                                                                        }}>{{ trans('admin.yes') }}</option>
                                                                    <option value="0" {{ ($setting->pickup_status ==
                                                                        0)?'selected':''
                                                                        }}>{{ trans('admin.no') }}</option>
                                                                </select>
                                                            </div>
                                                            @endif
                                                            <div class="form-group col-md-4">
                                                                <label
                                                                    for="delivery_status">{{__('admin.delivery_status')}}</label>
                                                                <select class="form-control select2"
                                                                    name="delivery_status" id="delivery_status"
                                                                    required>
                                                                    <option></option>
                                                                    <option value="1" {{ ($setting->delivery_status ==
                                                                        1)?'selected':''
                                                                        }}>{{ trans('admin.yes') }}</option>
                                                                    <option value="0" {{ ($setting->delivery_status ==
                                                                        0)?'selected':''
                                                                        }}>{{ trans('admin.no') }}</option>
                                                                </select>
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                                <label
                                                                    for="dine_in_status">{{__('admin.dine_in_status')}}</label>
                                                                <select class="form-control select2"
                                                                    name="dine_in_status" id="dine_in_status" required>
                                                                    <option></option>
                                                                    <option value="1" {{ ($setting->dine_in_status ==
                                                                        1)?'selected':''
                                                                        }}>{{ trans('admin.yes') }}</option>
                                                                    <option value="0" {{ ($setting->dine_in_status ==
                                                                        0)?'selected':''
                                                                        }}>{{ trans('admin.no') }}</option>
                                                                </select>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card">
                                                <div class="card-header" id="headingTwo" role="tab">
                                                    <a aria-controls="collapseTwo" aria-expanded="false"
                                                        class="collapsed" data-toggle="collapse"
                                                        href="#collapseTwo">{{trans('admin.social_media')}}</a>
                                                </div>
                                                <div aria-labelledby="headingTwo" class="collapse"
                                                    data-parent="#accordion" id="collapseTwo" role="tabpanel">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="form-group col-md-6">
                                                                <label for="facebook">{{__('admin.facebook')}}</label>
                                                                <input type="text" class="form-control" id="facebook"
                                                                    placeholder="{{__('admin.facebook')}}"
                                                                    name="facebook" value="{{$setting->facebook}}">
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label for="youtube">{{__('admin.youtube')}}</label>
                                                                <input type="text" class="form-control" id="youtube"
                                                                    placeholder="{{__('admin.youtube')}}" name="youtube"
                                                                    value="{{$setting->youtube}}">
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label for="twitter">{{__('admin.twitter')}}</label>
                                                                <input type="text" class="form-control" id="twitter"
                                                                    placeholder="{{__('admin.twitter')}}" name="twitter"
                                                                    value="{{$setting->twitter}}">
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label for="instgram">{{__('admin.instgram')}}</label>
                                                                <input type="text" class="form-control" id="instgram"
                                                                    placeholder="{{__('admin.instgram')}}"
                                                                    name="instgram" value="{{$setting->instgram}}">
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label for="tiktok">{{__('admin.tiktok')}}</label>
                                                                <input type="text" class="form-control" id="tiktok"
                                                                    placeholder="{{__('admin.tiktok')}}" name="tiktok"
                                                                    value="{{$setting->tiktok}}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @if($package->pre_order_status == 1)
                                            <div class="card">
                                                <div class="card-header" id="headingThree" role="tab">
                                                    <a aria-controls="collapseThree" aria-expanded="false"
                                                        class="collapsed" data-toggle="collapse"
                                                        href="#collapseThree">{{trans('admin.pre_order')}}</a>
                                                </div>
                                                <div aria-labelledby="headingThree" class="collapse"
                                                    data-parent="#accordion" id="collapseThree" role="tabpanel">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="form-group col-md-4">
                                                                <label for="pre_order">{{__('admin.pre_order')}}</label>
                                                                <select class="form-control select2" name="pre_order"
                                                                    id="pre_order" required>
                                                                    <option></option>
                                                                    <option value="1" {{ ($setting->pre_order ==
                                                                        1)?'selected':'' }}>{{
                                                                        trans('admin.yes') }}</option>
                                                                    <option value="0" {{ ($setting->pre_order ==
                                                                        0)?'selected':'' }}>{{
                                                                        trans('admin.no') }}</option>
                                                                </select>
                                                            </div>

                                                            <div class="form-group col-md-4" id="date_time_order_group">
                                                                <label
                                                                    for="date_time_order">{{__('admin.date_time_order')}}</label>
                                                                <select class="form-control select2"
                                                                    name="date_time_order" id="date_time_order"
                                                                    required>
                                                                    <option></option>
                                                                    <option value="1" {{ ($setting->date_time_order ==
                                                                        1)?'selected':''
                                                                        }}>{{ trans('admin.yes') }}</option>
                                                                    <option value="0" {{ ($setting->date_time_order ==
                                                                        0)?'selected':''
                                                                        }}>{{ trans('admin.no') }}</option>
                                                                </select>
                                                            </div>

                                                            <div class="form-group col-md-4"
                                                                id="pre_order_text_status_group">
                                                                <label>{{ __('admin.pre_order_text_status') }}</label>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="pre_order_text_status"
                                                                        id="pre_order_text_status_on" value="1" {{
                                                                        ($setting->pre_order_text_status ==
                                                                    1)?'checked':''
                                                                    }}>
                                                                    <label class="form-check-label"
                                                                        for="pre_order_text_status_on">
                                                                        {{ __('admin.enabled') }}
                                                                    </label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="pre_order_text_status"
                                                                        id="pre_order_text_status_off" value="0" {{
                                                                        ($setting->pre_order_text_status ==
                                                                    0)?'checked':''
                                                                    }}>
                                                                    <label class="form-check-label"
                                                                        for="pre_order_text_status_off">
                                                                        {{ __('admin.disabled') }}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div id="pre_order_text_group">

                                                                <div>
                                                                    <label
                                                                        for="pre_order_text">{{__('admin.pre_order_text')}}</label>
                                                                    <input type="text" class="form-control"
                                                                        id="pre_order_text" name="pre_order_text"
                                                                        value="{{$setting->pre_order_text}}">
                                                                </div>
                                                                <div>
                                                                    <label
                                                                        for="pre_order_text">{{__('admin.pre_order_text_ar')}}</label>
                                                                    <input type="text" class="form-control"
                                                                        id="pre_order_text_ar" name="pre_order_text_ar"
                                                                        value="{{$setting->pre_order_text_ar}}">
                                                                </div>
                                                            </div>


                                                        </div>
                                                    </div>
                                                </div><!-- collapse -->
                                            </div>
                                            @endif
                                            <div class="card">
                                                <div class="card-header" id="headingFour" role="tab">
                                                    <a aria-controls="collapseFour" aria-expanded="false"
                                                        class="collapsed" data-toggle="collapse"
                                                        href="#collapseFour">{{trans('admin.points')}}</a>
                                                </div>
                                                <div aria-labelledby="headingFour" class="collapse"
                                                    data-parent="#accordion" id="collapseFour" role="tabpanel">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="form-group col-md-4">
                                                                <label
                                                                    for="point_value">{{__('admin.point_value')}}</label>
                                                                <input type="text" class="form-control" id="point_value"
                                                                    name="point_value"
                                                                    value="{{$setting->point_value}}">
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                                <label
                                                                    for="point_perc">{{__('admin.point_perc')}}</label>
                                                                <input type="number" class="form-control"
                                                                    id="point_perc" name="point_perc"
                                                                    value="{{$setting->point_perc}}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div><!-- collapse -->
                                            </div>
                                        </div><!-- accordion -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Row -->










                        {{--<div class="form-group col-md-8">
                            <label for="android_url">{{__('admin.android_url')}}</label>
                            <input type="url" class="form-control" id="android_url"
                                placeholder="{{__('admin.android_url')}}" name="android_url"
                                value="{{$setting->android_url}}">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="android_app_ver">{{__('admin.android_app_ver')}}</label>
                            <input type="text" class="form-control" id="android_app_ver"
                                placeholder="{{__('admin.android_app_ver')}}" name="android_app_ver"
                                value="{{$setting->android_app_ver}}">
                        </div>

                        <div class="form-group col-md-8">
                            <label for="ios_url">{{__('admin.ios_url')}}</label>
                            <input type="url" class="form-control" id="ios_url" placeholder="{{__('admin.ios_url')}}"
                                name="ios_url" value="{{$setting->ios_url}}">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="ios_app_ver">{{__('admin.ios_app_ver')}}</label>
                            <input type="text" class="form-control" id="ios_app_ver"
                                placeholder="{{__('admin.ios_app_ver')}}" name="ios_app_ver"
                                value="{{$setting->ios_app_ver}}">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="google_link">{{__('admin.google_link')}}</label>
                            <input type="text" class="form-control" id="google_link"
                                placeholder="{{__('admin.google_link')}}" name="google_link"
                                value="{{$setting->google_link}}">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="sms_user_name">{{__('admin.sms_user_name')}}</label>
                            <input type="text" class="form-control" placeholder="{{__('admin.sms_user_name')}}"
                                id="sms_user_name" name="sms_user_name" value="{{$setting->sms_user_name}}">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="sms_password">{{__('admin.sms_password')}}</label>
                            <input type="text" class="form-control" id="sms_password"
                                placeholder="{{__('admin.sms_password')}}" name="sms_password"
                                value="{{$setting->sms_password}}">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="sms_sender">{{__('admin.sms_sender')}}</label>
                            <input type="text" class="form-control" id="sms_sender" name="sms_sender"
                                value="{{$setting->sms_sender}}">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="client_id">{{__('admin.client_id')}}</label>
                            <input type="text" class="form-control" id="client_id" name="client_id"
                                value="{{$setting->client_id}}">
                        </div>
                        --}}

                </div>


                <div class="form-group">
                    <button class="btn btn-primary" type="submit">{{__('admin.update')}}</button>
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

        function togglePreOrderFields() {
            let preOrder = $('#pre_order').val();
            let textStatus = $('input[name="pre_order_text_status"]:checked').val();

            // Hide all initially
            $('#date_time_order_group').hide();
            $('#pre_order_text_status_group').hide();
            $('#pre_order_text_group').hide();

            // Show when pre_order = 1
            if (preOrder == "1") {
                $('#date_time_order_group').show();
                $('#pre_order_text_status_group').show();

                // Show pre_order_text only when text_status = 1
                if (textStatus == "1") {
                    $('#pre_order_text_group').show();
                }
            }
        }

        // Initial state on page load
        togglePreOrderFields();

        // On change of pre_order select
        $('#pre_order').change(function () {
            togglePreOrderFields();
        });

        // On change of pre_order_text_status radio
        $('input[name="pre_order_text_status"]').change(function () {
            togglePreOrderFields();
        });
    });
</script>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB2DM4_HwOA3s6WsWcyhRt5Q_NO9CoxZpU&callback=initMap" async
    defer></script>
<script type="text/javascript">
    function initMap() {
        var uluru = { lat: {{ $setting-> lat
    }}, lng: { { $setting -> long } } };
    var myOptions = {
        zoom: 15,
        center: new google.maps.LatLng({{ $setting-> lat }}, { { $setting -> long } })
                },
    map = new google.maps.Map(document.getElementById('map-canvas'), myOptions),
        marker = new google.maps.Marker({
            position: uluru,
            map: map,
        }),
        infowindow = new google.maps.InfoWindow;
    map.addListener('click', function (e) {
        map.setCenter(e.latLng);
        marker.setPosition(e.latLng);
        infowindow.setContent("Latitude: " + e.latLng.lat() +
            "<br>" + "Longitude: " + e.latLng.lng());
        infowindow.open(map, marker);
        var s = $('.lat').val(e.latLng.lat());
        var ss = $('.long').val(e.latLng.lng());
    });
    var geocoder = new google.maps.Geocoder();

    google.maps.event.addListener(map, 'click', function (event) {
        geocoder.geocode({
            'latLng': event.latLng
        }, function (results, status) {
            if (status == google.maps.GeocoderStatus.OK) {
                if (results[0]) {
                    var s = $('.address').val(results[0].formatted_address);
                }
            }
        });
    });
        }

</script>
@endsection