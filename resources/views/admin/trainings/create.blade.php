@extends('layouts.app')

@section('title', 'Add Training')

@section('page')
<div class="container">
    <h3>Add Training</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.trainings.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Title *</label>
            <input name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="form-group">
            <label>Type *</label>
            <select name="type" class="form-control">
                <option value="public" {{ old('type') == 'public' ? 'selected' : '' }}>Public</option>
                <option value="corporate" {{ old('type') == 'corporate' ? 'selected' : '' }}>Corporate</option>
            </select>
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
            <label>Start Date</label>
            <input name="start_date" type="date" class="form-control" value="{{ old('start_date') }}">
        </div>

        <div class="form-group">
            <label>End Date</label>
            <input name="end_date" type="date" class="form-control" value="{{ old('end_date') }}">
        </div>

        <div class="form-group">
            <label>Location</label>
            <input name="location" class="form-control" value="{{ old('location') }}">
        </div>

        <div class="form-group">
            <label>Capacity</label>
            <input name="capacity" type="number" min="1" class="form-control" value="{{ old('capacity') }}">
        </div>

        <div class="form-group">
            <label>Fee</label>
            <input name="fee" type="number" step="0.01" class="form-control" value="{{ old('fee') }}">
        </div>

        <div class="form-group form-check">
            <input type="checkbox" name="is_online" class="form-check-input" id="is_online" {{ old('is_online') ? 'checked' : '' }}>
            <label class="form-check-label" for="is_online">Online Training</label>
        </div>

        <div class="form-group">
            <label>Status *</label>
            <select name="status" class="form-control">
                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
            </select>
        </div>

        <!-- Image Upload -->
        <div class="form-group">
            <label>Training Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button class="btn btn-success mt-2" type="submit">Save</button>
        <a href="{{ route('admin.trainings.index') }}" class="btn btn-secondary mt-2">Back</a>
    </form>
</div>
@endsection
