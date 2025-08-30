@extends('frontend.layout.layout')

@section('title', 'Login')

@section('content')
    <div class="container">
        <div class="forms-container">
            <div class="signin-signup">
                <form method="POST" action="{{ route('login') }}" class="sign-in-form">
                    @csrf
                    <h2 class="title">Sign in</h2>

                    <div class="input-field">
                        <i class="fas fa-user"></i>
                        <input type="email" placeholder="Email" name="email" value="{{ old('email') }}" />
                    </div>
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    <div class="input-field">
                        <i class="fas fa-lock"></i>
                        <input type="password" placeholder="Password" name="password" />
                    </div>
                    @error('password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    <div class="block mt-5">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" name="remember">
                            <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end mt-4 gap-3">
                        @if (Route::has('home.forgot.password'))
                            <a href="{{ route('home.forgot.password') }}">
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif
                        <input type="submit" value="Login" class="btn solid" />
                    </div>
                </form>

                <p class="mt-4">New here?
                    <a href="{{ route('register') }}" class="text-indigo-600">Sign up</a>
                </p>
            </div>
        </div>
    </div>
@endsection
