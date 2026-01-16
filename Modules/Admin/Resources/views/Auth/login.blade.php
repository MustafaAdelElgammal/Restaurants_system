<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport">
    <meta name="description" content="Hyper Restaurant admin">
    <meta name="author" content="Hyper Design">
    <meta name="keywords" content="">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" type="image/x-icon"/>

    <!-- Title -->
    <title>{{ $configration->name }} | Login</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!---Fontawesome css-->
    <link href="{{ asset('admin_assets/plugins/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <!---Ionicons css-->
    <link href="{{ asset('admin_assets/plugins/ionicons/css/ionicons.min.css') }}" rel="stylesheet">

    <!---Typicons css-->
    <link href="{{ asset('admin_assets/plugins/typicons.font/typicons.css') }}" rel="stylesheet">

    <!---Feather css-->
    <link href="{{ asset('admin_assets/plugins/feather/feather.css') }}" rel="stylesheet">

    <!---Falg-icons css-->
    <link href="{{ asset('admin_assets/plugins/flag-icon-css/css/flag-icon.min.css') }}" rel="stylesheet">

    <!---Style css-->
    <link href="{{ asset('admin_assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('admin_assets/css/custom-style.css') }}" rel="stylesheet">
    <link href="{{ asset('admin_assets/css/skins.css') }}" rel="stylesheet">
    <link href="{{ asset('admin_assets/css/dark-style.css') }}" rel="stylesheet">
    <link href="{{ asset('admin_assets/css/custom-dark-style.css') }}" rel="stylesheet">

    <!---Select2 css-->
    <link href="{{ asset('admin_assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">

    <!--Mutipleselect css-->
    <link rel="stylesheet" href="{{ asset('admin_assets/plugins/multipleselect/multiple-select.css') }}">

    <!---Sidebar css-->
    <link href="{{ asset('admin_assets/plugins/sidebar/sidebar.css') }}" rel="stylesheet">

    <!---Jquery.mCustomScrollbar css-->
    <link href="{{ asset('admin_assets/plugins/jquery.mCustomScrollbar/jquery.mCustomScrollbar.css') }}"
          rel="stylesheet">

    <!---Sidemenu css-->
    <link href="{{ asset('admin_assets/plugins/sidemenu/closed-sidemenu.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>

</head>


<body class="main-body">
@include('sweetalert::alert')
<!-- Loader -->
<div id="global-loader">
    <img src="{{ asset('admin_assets/img/loader.svg') }}" class="loader-img" alt="Loader">
</div>
<!-- End Loader -->

<!-- Page -->
<div class="page main-signin-wrapper">

    <!-- Row -->
    <div class="row text-center pl-0 pr-0 ml-0 mr-0">
        <div class="col-lg-3 d-block mx-auto">
            <div class="text-center mb-2">
                <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" class="header-brand-img" alt="logo">
                <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" class="header-brand-img theme-logos" alt="logo">
            </div>
            <div class="card custom-card">
                <div class="card-body">
                    <h4 class="text-center">{{ __('admin.sign_in_to_your_account') }}</h4>
                    <form method="post" action="{{ route('admin.post.login') }}">
                        @csrf
                        <div class="form-group text-left">
                            <label for="email">{{ __('admin.email') }}</label>
                            <input id="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter your email" type="text">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>
                        <div class="form-group text-left">
                            <label for="password">{{ __('admin.password') }}</label>
                            <input id="password" name="password" class="form-control" placeholder="Enter your password" type="password">
                        </div>
                        <button type="submit" class="btn ripple btn-main-primary btn-block">{{ __('admin.sign_in') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->

</div>
<!-- End Page -->


<!-- Jquery js-->
<script src="{{ asset('admin_assets/plugins/jquery/jquery.min.js') }}"></script>

<!-- Bootstrap js-->
<script src="{{ asset('admin_assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- Ionicons js-->
<script src="{{ asset('admin_assets/plugins/ionicons/ionicons.js') }}"></script>

<!-- Rating js-->
<script src="{{ asset('admin_assets/plugins/rating/jquery.rating-stars.js') }}"></script>

<!-- Flot js-->
<script src="{{ asset('admin_assets/plugins/jquery.flot/jquery.flot.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/jquery.flot/jquery.flot.resize.js') }}"></script>
<script src="{{ asset('admin_assets/js/chart.flot.sampledata.js') }}"></script>

<!-- Chart.Bundle js-->
<script src="{{ asset('admin_assets/') }}/plugins/chart.js/Chart.bundle.min.js"></script>

<!-- Peity js-->
<script src="{{ asset('admin_assets/plugins/peity/jquery.peity.min.js') }}"></script>

<!-- Jquery-Ui js-->
<script src="{{ asset('admin_assets/plugins/jquery-ui/ui/widgets/datepicker.js') }}"></script>

<!-- Select2 js-->
<script src="{{ asset('admin_assets/plugins/select2/js/select2.min.js') }}"></script>

<!--MutipleSelect js-->
<script src="{{ asset('admin_assets/plugins/multipleselect/multiple-select.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/multipleselect/multi-select.js') }}"></script>

<!-- Jquery.mCustomScrollbar js-->
<script src="{{ asset('admin_assets/plugins/jquery.mCustomScrollbar/jquery.mCustomScrollbar.concat.min.js') }}"></script>

<!-- Perfect-scrollbar js-->
<script src="{{ asset('admin_assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>

<!-- Sidemenu js-->
<script src="{{ asset('admin_assets/plugins/sidemenu/sidemenu.js') }}"></script>

<!-- Sidebar js-->
<script src="{{ asset('admin_assets/plugins/sidebar/sidebar.js') }}"></script>

<!-- Sticky js-->
<script src="{{ asset('admin_assets/js/sticky.js') }}"></script>

<!-- Dashboard js-->
<script src="{{ asset('admin_assets/js/index.js') }}"></script>

<!-- Custom js-->
<script src="{{ asset('admin_assets/js/custom.js') }}"></script>

</body>
</html>
