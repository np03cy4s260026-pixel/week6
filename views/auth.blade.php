@extends('layout')
@section('title', $heading)
@section('content')
<section class="form-box">
    <h2>{{ $heading }}</h2>
    @include('partials.errors')
    <form method="post">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50" value="{{ $username }}">
        <label for="password">Password</label>
        <input type="password" id="password" name="password">
        <button type="submit">{{ $heading }}</button>
    </form>
</section>
@endsection
