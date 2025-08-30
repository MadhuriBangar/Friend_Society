@extends('admin.layouts.layout')

@section('title', 'Profile')
@section('pagetitle', 'Profile')
@section('admin')

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-12">


                @include('profile.partials.update-profile-information-form')

            </div>
        </div>
    </div>
@endsection
