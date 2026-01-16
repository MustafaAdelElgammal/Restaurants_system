@extends('website::layouts.'.$layout_view_name)

@section('content')
<!-- Start head page -->
<section id="head-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ trans('home.home') }}</a></li>
              <li class="breadcrumb-item active" aria-current="page">{{ trans('home.reset_password') }}</li>
            </ol>
        </nav>
        <div class="section-title">
            <h2>{{ trans('home.reset_password') }}</h2>
        </div>
        
    </div>
</section>
<!-- End head page -->

<!-- Start categories -->
<section id="contact">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <form class="row" method="POST" action="{{ route('password.update') }}">
                    @csrf

                    <div class="form-group col-12 mb-3">
                        <label for="email" class="form-label">{{ trans('home.email') }}</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
                        @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="form-group col-12 mb-3">
                        <label for="password" class="form-label">{{ trans('home.pssword') }}</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                        @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="form-group col-12 mb-3">
                        <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                    </div>
                    
                    <div class="form-group col-12 mb-3 text-center">
                        <button type="submit" class="btn main-btn">{{ trans('home.reset_password') }}</button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
