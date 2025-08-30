@extends('members::layouts.master')

@section('title', 'Profile')
@section('pagetitle', 'Profile')
@section('member')

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-12">


                <div class="container mt-5">
                    <div class="row justify-content-center">
                        <div class="col-md-12">

                            {{-- Profile Information Card --}}

                            <div class="card shadow-sm mb-4">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <a href="{{ route('member.dashboard') }}" class="btn btn-primary btn-sm"><i
                                            class="bi bi-skip-backward-fill"></i></a>
                                </div>
                                <div class="card-header">
                                    <h5 class="mb-0">Profile Information</h5>
                                    <p class="mb-0 small text-muted">Update your account's profile information.</p>
                                </div>


                                <div class="card-body">
                                    {{-- Email verification form --}}
                                    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
                                        @csrf
                                    </form>

                                    {{-- Profile update form --}}
                                    <form method="POST" action="{{ route('member.profile.update') }}"
                                        enctype="multipart/form-data">

                                        @csrf
                                        @method('PUT')

                                        <div class="row mb-3">
                                            {{-- Name --}}
                                            <div class="col-md-6">
                                                <label for="name" class="form-label">Name <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="name" id="name"
                                                    class="form-control @error('name') is-invalid @enderror"
                                                    value="{{ old('name', $user->name) }}">
                                                @error('name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Phone --}}
                                            <div class="col-md-6">
                                                <label for="phone" class="form-label">Phone <span
                                                        class="text-danger">*</span></label>
                                                <input type="number" name="phone" id="phone"
                                                    class="form-control @error('phone') is-invalid @enderror"
                                                    value="{{ old('phone', $user->phone) }}">
                                                @error('phone')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            {{-- Email --}}
                                            <div class="col-md-6">
                                                <label for="email" class="form-label">Email <span
                                                        class="text-danger">*</span></label>
                                                <input type="email" name="email" id="email"
                                                    class="form-control @error('email') is-invalid @enderror"
                                                    value="{{ old('email', $user->email) }}">
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror

                                                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                                                    <div class="mt-2">
                                                        <p class="small text-warning mb-1">Your email address is unverified.
                                                        </p>
                                                        <button form="send-verification"
                                                            class="btn btn-sm btn-outline-primary">
                                                            Click here to re-send the verification email
                                                        </button>

                                                        @if (session('status') === 'verification-link-sent')
                                                            <p class="mt-2 text-success small">
                                                                A new verification link has been sent to your email address.
                                                            </p>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>

                                            {{-- Profile Photo --}}
                                            <div class="col-md-6">
                                                <label for="profile_photo" class="form-label">Profile Photo</label>
                                                <input type="file" name="profile_photo" id="profile_photo"
                                                    class="form-control @error('profile_photo') is-invalid @enderror">
                                                @error('profile_photo')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror

                                                @if ($user->profile_photo)
                                                    <div class="mt-2">
                                                        <img src="{{ asset($user->profile_photo) }}" alt="Profile Photo"
                                                            width="100" class="rounded">
                                                    </div>
                                                @endif
                                            </div>
                                        </div>



                                        <div class="d-flex justify-content-center align-items-center gap-3 mt-3">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save me-1"></i> Save
                                            </button>
                                        </div>

                                        {{-- @if (session('status') === 'profile-updated')
                                <span class="text-success small">Saved.</span>
                            @endif --}}
                                </div>
                                </form>
                            </div>
                        </div>

                        {{-- Password Update Card --}}
                        <div class="card shadow-sm mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Update Password</h5>
                                <p class="mb-0 small text-muted">
                                    Ensure your account is using a long, random password to stay secure.
                                </p>
                            </div>

                            <div class="card-body">
                                <form method="POST" action="{{ route('member.password.update') }}">
                                    @csrf
                                    @method('PUT')

                                    {{-- Current Password --}}
                                    <div class="row mb-3">
                                        <label for="current_password" class="col-md-4 col-form-label text-md-end">
                                            Current Password <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <input type="password" name="current_password" id="current_password"
                                                    class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                                    autocomplete="current-password">
                                                <button type="button" class="btn btn-outline-secondary"
                                                    onclick="togglePassword('current_password', this)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            @error('current_password', 'updatePassword')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- New Password --}}
                                    <div class="row mb-3">
                                        <label for="password" class="col-md-4 col-form-label text-md-end">
                                            New Password <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <input type="password" name="password" id="password"
                                                    class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                                    autocomplete="new-password">
                                                <button type="button" class="btn btn-outline-secondary"
                                                    onclick="togglePassword('password', this)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            @error('password', 'updatePassword')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Confirm Password --}}
                                    <div class="row mb-3">
                                        <label for="password_confirmation" class="col-md-4 col-form-label text-md-end">
                                            Confirm Password <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <input type="password" name="password_confirmation"
                                                    id="password_confirmation"
                                                    class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror"
                                                    autocomplete="new-password">
                                                <button type="button" class="btn btn-outline-secondary"
                                                    onclick="togglePassword('password_confirmation', this)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            @error('password_confirmation', 'updatePassword')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>


                                    {{-- Save Button --}}
                                    <div class="d-flex justify-content-center align-items-center gap-3 mt-3">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-1"></i> Save
                                        </button>
                                    </div>

                                    {{-- Success Message --}}
                                    @if (session('status') === 'password-updated')
                                        <p class="text-success text-center mt-2">Password updated successfully.</p>
                                    @endif
                                </form>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        @section('scripts')
            <script>
                function togglePassword(fieldId, btn) {
                    const input = document.getElementById(fieldId);
                    const icon = btn.querySelector("i");

                    if (input.type === "password") {
                        input.type = "text";
                        icon.classList.replace("fa-eye", "fa-eye-slash");
                    } else {
                        input.type = "password";
                        icon.classList.replace("fa-eye-slash", "fa-eye");
                    }
                }
            </script>


        @endsection
    @endsection
