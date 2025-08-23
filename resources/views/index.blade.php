@extends('frontend.layout.layout')
@section('title', 'Friend Society')
@section('login')
    <div class="d-flex align-items-center justify-content-center min-vh-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="row">
                        <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center">
                            <img src="{{ asset('frontend/images/undraw_remotely_2j6y.svg') }}" alt="Image"
                                class="img-fluid">
                        </div>

                        <div class="col-md-6 contents d-flex align-items-center">
                            <div class="w-100">
                                <div class="mb-4 text-center">
                                    <h3>Sign In</h3>
                                    <p class="mb-4">Lorem ipsum dolor sit amet elit. Sapiente sit aut eos consectetur
                                        adipisicing.</p>
                                </div>
                                <form action="#" method="post">
                                    <div class="form-group first">
                                        <label for="username">Username</label>
                                        <input type="text" class="form-control" id="username">
                                    </div>

                                    <div class="form-group last mb-4">
                                        <label for="password">Password</label>
                                        <input type="password" class="form-control" id="password">
                                    </div>

                                    <div class="d-flex mb-5 align-items-center">
                                        <label class="control control--checkbox mb-0">
                                            <span class="caption">Remember me</span>
                                            <input type="checkbox" checked="checked" />
                                            <div class="control__indicator"></div>
                                        </label>
                                        <span class="ml-auto"><a href="{{ route('home.forgot.password') }}"
                                                class="forgot-pass">Forgot
                                                Password</a></span>
                                    </div>

                                    <input type="submit" value="Log In" class="btn btn-block btn-primary">
                                    <!-- Register link -->
                                    <div class="text-center mt-3">
                                        <small>Don’t have an account? <a href="{{ route('register') }}">Register
                                                here</a></small>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
