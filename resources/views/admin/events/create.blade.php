@extends('layouts.app')

@section('title', 'Add Event')

@section('page')
<div class="container">
    <h3>Add Event</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.events.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Title *</label>
            <input name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="form-group">
            <label>Short Description</label>
            <textarea name="short_description" class="form-control">{{ old('short_description') }}</textarea>
        </div>

        <div class="form-group">
            <label>Full Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label>Event Date & Time</label>
            <input type="datetime-local" name="event_datetime" class="form-control"
                   value="{{ old('event_datetime') }}">
        </div>

        <div class="form-group">
            <label>Location</label>
            <input name="location" class="form-control" value="{{ old('location') }}">
        </div>

        <div class="form-group form-check">
            <input type="checkbox" name="is_paid" class="form-check-input" id="is_paid"
                   {{ old('is_paid') ? 'checked' : '' }}>
            <label class="form-check-label" for="is_paid">Paid Event</label>
        </div>

        <div class="form-group">
            <label>Fee</label>
            <input name="fee" type="number" step="0.01" class="form-control" value="{{ old('fee') }}">
        </div>

        <div class="form-group">
            <label>Registration Link</label>
            <input name="registration_link" type="url" class="form-control"
                   value="{{ old('registration_link') }}">
        </div>

        <div class="form-group">
            <label>Status *</label>
            <select name="status" class="form-control">
                <option value="upcoming" {{ old('status') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        <button class="btn btn-success mt-2" type="submit">Save</button>
        <a href="{{ route('admin.events.index') }}" class="btn btn-secondary mt-2">Back</a>
    </form>
</div>
@endsection
