@extends('layouts.app')

@section('content')

<div class="container px-4 py-5 mx-auto">
  <div class="login-construct">
     <div class="card1">
        <div class="row justify-content-center border">
            <div class="col-md-4 col-5">

                <div class="row justify-content-center px-3 mb-3">
                    <img id="logo" src="{{ URL::to('/assets/img/logo.jpg') }}">
                </div>

                <h3 class="mb-5 text-center heading">Cornerstone</h3>
                <h6 class="msg-info">{{ __('Login to your account') }}</h6>

                <form method="POST" action="{{ route('login') }}">
                  @csrf
                    <div class="form-group"> 
                        <input type="email" id="email" class="form-control mb-2 @error('email') is-invalid @enderror" 
                        name="email" placeholder="Email Address"  value="{{ old('email') }}"
                        required autocomplete="email" autofocus>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <input type="password" id="password"  class="form-control mb-2 @error('password') is-invalid @enderror" 
                        name="password" placeholder="Password"
                        required autocomplete="current-password"> 
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="row justify-content-center my-3 px-3">
                        <button type="submit" class="btn-block btn-color">
                            {{ __('Login') }}
                         </button>  
                    </div>
                </form>

                <div class="row justify-content-center forgot-pass"> 
                    @if (Route::has('password.request'))    
                    <a href="{{ route('password.request') }}">
                        <small>{{ __('Forgot Your Password?') }}</small>
                      </a> 
                    @endif
                </div>

            </div>
        
            <div class="text-center bottom mt-3 mb-5 register-text">
                <p class="sm-text mx-auto mb-3">Don't have an account ? 
                    <a href="{{ route('register') }}" >
                        {{ __('Register') }}
                    </a>
                </p>
            </div>

        </div>

     </div> 
   </div>
</div>
@endsection
