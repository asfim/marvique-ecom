@extends('frontend.account.layout')

@section('title', 'My Profile')

@section('account')
<h1 class="mv-account-title">My Profile</h1>

<form method="POST" action="{{ route('user.profile.update') }}" class="mv-account-card">
    @csrf
    @method('PUT')
    <h2>Account Information</h2>

    <label for="name" class="mv-label">Name</label>
    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="mv-input">
    @if($errors->profile->has('name')) <p class="mv-error">{{ $errors->profile->first('name') }}</p> @endif

    <label for="email" class="mv-label">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="mv-input">
    @if($errors->profile->has('email')) <p class="mv-error">{{ $errors->profile->first('email') }}</p> @endif

    <label for="profile_password" class="mv-label">Current Password (needed only to change email)</label>
    <input id="profile_password" type="password" name="current_password" autocomplete="current-password" class="mv-input">
    @if($errors->profile->has('current_password')) <p class="mv-error">{{ $errors->profile->first('current_password') }}</p> @endif

    <button type="submit" class="mv-account-btn">Save Changes</button>
</form>

<form method="POST" action="{{ route('user.password.update') }}" class="mv-account-card">
    @csrf
    @method('PUT')
    <h2>Change Password</h2>

    <label for="current_password" class="mv-label">Current Password</label>
    <input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="mv-input">
    @if($errors->password->has('current_password')) <p class="mv-error">{{ $errors->password->first('current_password') }}</p> @endif

    <label for="password" class="mv-label">New Password (at least 8 characters)</label>
    <input id="password" type="password" name="password" required autocomplete="new-password" class="mv-input">
    @if($errors->password->has('password')) <p class="mv-error">{{ $errors->password->first('password') }}</p> @endif

    <label for="password_confirmation" class="mv-label">Confirm New Password</label>
    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="mv-input">

    <button type="submit" class="mv-account-btn">Update Password</button>
</form>
@endsection
