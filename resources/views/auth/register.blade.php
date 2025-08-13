@extends('layouts.app')

@section('content')
<div class="container px-4 py-5 mx-auto">
  <div class="login-construct">
     <div class="card1">
        <div class="row justify-content-center border my-auto">
            <div class="col-md-4 col-5">

                <div class="row justify-content-center px-3 mb-3">
                    <img id="logo" src="{{ URL::to('/assets/img/logo.jpg') }}">
                </div>

                <h3 class="mb-5 text-center heading">Cornerstone</h3>
                <h6 class="msg-info">{{ __('Login to your account') }}</h6>

                <form method="POST" action="{{ route('register') }}">
                  @csrf
                  <div class="form-group"> 
                        <input type="text" id="name" class="form-control mb-2 @error('name') is-invalid @enderror" 
                        name="name" placeholder="Name"  value="{{ old('name') }}"
                        required autocomplete="name" autofocus>
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group"> 
                        <input type="text" id="surname" class="form-control mb-2 @error('surname') is-invalid @enderror" 
                        name="surname" placeholder="Surname"  value="{{ old('surname') }}"
                        required autocomplete="surname" autofocus>
                        @error('surname')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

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
                        required autocomplete="new-password"> 
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    
                    <div class="form-group">
                        <input type="password" id="password-confirm"  class="form-control mb-2 @error('password') is-invalid @enderror" 
                        name="password_confirmation" placeholder="Confirm Password"
                        required autocomplete="new-password"> 
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="row justify-content-center my-3 px-3">
                        <button type="submit" class="btn-block btn-color">
                            {{ __('Register') }}
                         </button>  
                    </div>

                    <div class="row justify-content-center forgot-pass">   
                        <a href="{{ route('login') }}">
                            <small>{{ __('Back to Login') }}</small>
                        </a> 
                    </div> 

                </form>

            </div>
        </div>

     </div> 
   </div>
</div>
@endsection
