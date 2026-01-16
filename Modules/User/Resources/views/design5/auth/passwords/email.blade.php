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

<section id="contact">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">

                

                <form method="POST" class="row" action="{{ route('password.email') }}">
                    @csrf
                    @if (session('status'))
                    <div class="form-group col-12 mb-3">
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    </div>
                    @endif
                    <div class="form-group col-12 mb-3">
                        <label for="email" class="form-label">{{ trans('home.email') }}</label>

                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                        @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    
                    <div class="form-group col-12 mb-3 text-center">
                        <button type="submit" class="btn main-btn">{{ trans('home.send_password_reset_link') }}</button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
