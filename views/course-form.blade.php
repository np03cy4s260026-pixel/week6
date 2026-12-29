@extends('layout')
@section('title', $heading)
@section('content')
<section class="form-box">
    <h2>{{ $heading }}</h2>
    @include('partials.errors')
    <form method="post" enctype="multipart/form-data">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="{{ $values['title'] }}">

        <label for="description">Description</label>
        <textarea id="description" name="description">{{ $values['description'] }}</textarea>

        <label for="level_id">Level</label>
        <select id="level_id" name="level_id">
            @foreach($levels as $level)
                <option value="{{ $level['level_id'] }}" {{ $values['level_id'] === (string) $level['level_id'] ? 'selected' : '' }}>{{ $level['level_name'] }}</option>
            @endforeach
        </select>

        <label for="length_weeks">Length in weeks</label>
        <input type="number" id="length_weeks" name="length_weeks" value="{{ $values['length_weeks'] }}">

        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

        <label for="alt">Image description</label>
        <input type="text" id="alt" name="alt" value="{{ $values['alt'] }}">

        <button type="submit">{{ $button }}</button>
        <a href="index.php">Cancel</a>
    </form>
</section>
@endsection
