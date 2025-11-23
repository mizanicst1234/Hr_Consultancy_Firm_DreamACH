@extends('layouts.app')

@section('title', 'Edit Testimonial')

@section('page')
<div class="container">
    <h3>Edit Testimonial</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Name *</label>
            <input name="name" class="form-control" value="{{ old('name', $testimonial->name) }}" required>
        </div>

        <div class="form-group">
            <label>Position</label>
            <input name="position" class="form-control" value="{{ old('position', $testimonial->position) }}">
        </div>

        <div class="form-group">
            <label>Company</label>
            <input name="company" class="form-control" value="{{ old('company', $testimonial->company) }}">
        </div>

        <div class="form-group">
            <label>Message *</label>
            <textarea name="message" class="form-control" rows="4" required>{{ old('message', $testimonial->message) }}</textarea>
        </div>

        <div class="form-group">
            <label>Rating (1–5)</label>
            <input name="rating" type="number" min="1" max="5" class="form-control"
                   value="{{ old('rating', $testimonial->rating) }}">
        </div>

        <div class="form-group">
            <label>Display Order</label>
            <input name="display_order" type="number" min="0" class="form-control"
                   value="{{ old('display_order', $testimonial->display_order) }}">
        </div>

        <div class="form-group form-check">
            <input type="checkbox" name="is_published" class="form-check-input" id="is_published"
                   {{ $testimonial->is_published ? 'checked' : '' }}>
            <label class="form-check-label" for="is_published">Published</label>
        </div>

        <button class="btn btn-success mt-2" type="submit">Update</button>
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary mt-2">Back</a>
    </form>
</div>
@endsection
