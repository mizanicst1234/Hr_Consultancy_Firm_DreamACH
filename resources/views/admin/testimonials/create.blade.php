@extends('layouts.app')

@section('title', 'Add Testimonial')

@section('page')
<div class="container">
    <h3>Add Testimonial</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.testimonials.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Name *</label>
            <input name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label>Position</label>
            <input name="position" class="form-control" value="{{ old('position') }}">
        </div>

        <div class="form-group">
            <label>Company</label>
            <input name="company" class="form-control" value="{{ old('company') }}">
        </div>

        <div class="form-group">
            <label>Message *</label>
            <textarea name="message" class="form-control" rows="4" required>{{ old('message') }}</textarea>
        </div>

        <div class="form-group">
            <label>Rating (1–5)</label>
            <input name="rating" type="number" min="1" max="5" class="form-control" value="{{ old('rating') }}">
        </div>

        <div class="form-group">
            <label>Display Order</label>
            <input name="display_order" type="number" min="0" class="form-control" value="{{ old('display_order', 0) }}">
        </div>

        <div class="form-group form-check">
            <input type="checkbox" name="is_published" class="form-check-input" id="is_published"
                   {{ old('is_published', true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_published">Published</label>
        </div>

        <button class="btn btn-success mt-2" type="submit">Save</button>
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary mt-2">Back</a>
    </form>
</div>
@endsection
