@extends('layout')
@section('title', 'Delete course')
@section('content')
<section class="form-box">
    @include('partials.errors')
    <p>Are you sure you want to delete <strong>{{ $record['title'] }}</strong>?</p>
    <form method="post">
        <button type="submit">Yes, delete</button>
        <a href="index.php">Cancel</a>
    </form>
</section>
@endsection
