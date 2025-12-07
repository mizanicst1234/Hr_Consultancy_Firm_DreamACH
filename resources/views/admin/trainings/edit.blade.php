@extends('layouts.app')

@section('title', 'Edit Training')

@section('page')
<div class="container">
    <h3>Edit Training</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.trainings.update', $training) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Title *</label>
            <input name="title" class="form-control" value="{{ old('title', $training->title) }}" required>
        </div>

        <div class="form-group">
            <label>Type *</label>
            <select name="type" class="form-control">
                <option value="public" {{ $training->type == 'public' ? 'selected' : '' }}>Public</option>
                <option value="corporate" {{ $training->type == 'corporate' ? 'selected' : '' }}>Corporate</option>
            </select>
        </div>

        <div class="form-group">
            <label>Short Description</label>
            <textarea name="short_description" class="form-control">{{ old('short_description', $training->short_description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Full Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $training->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Start Date</label>
            <input name="start_date" type="date" class="form-control"
                   value="{{ old('start_date', optional($training->start_date)->format('Y-m-d')) }}">
        </div>

        <div class="form-group">
            <label>End Date</label>
            <input name="end_date" type="date" class="form-control"
                   value="{{ old('end_date', optional($training->end_date)->format('Y-m-d')) }}">
        </div>

        <div class="form-group">
            <label>Location</label>
            <input name="location" class="form-control" value="{{ old('location', $training->location) }}">
        </div>

        <div class="form-group">
            <label>Capacity</label>
            <input name="capacity" type="number" min="1" class="form-control"
                   value="{{ old('capacity', $training->capacity) }}">
        </div>

        <div class="form-group">
            <label>Fee</label>
            <input name="fee" type="number" step="0.01" class="form-control"
                   value="{{ old('fee', $training->fee) }}">
        </div>

        <div class="form-group form-check">
            <input type="checkbox" name="is_online" class="form-check-input" id="is_online"
                   {{ $training->is_online ? 'checked' : '' }}>
            <label class="form-check-label" for="is_online">Online Training</label>
        </div>

        <div class="form-group">
            <label>Status *</label>
            <select name="status" class="form-control">
                <option value="draft" {{ $training->status == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ $training->status == 'published' ? 'selected' : '' }}>Published</option>
                <option value="archived" {{ $training->status == 'archived' ? 'selected' : '' }}>Archived</option>
            </select>
        </div>

        <!-- Training Image -->
        <div class="form-group mt-2">
            <label>Training Image</label>
            <input type="file" name="image" class="form-control">
            @if($training->image)
                <img src="{{ asset('storage/' . $training->image) }}" 
                     alt="Training Image" 
                     width="120" 
                     class="mt-2" 
                     style="object-fit: cover; border-radius: 5px;">
            @endif
        </div>

        <button class="btn btn-success mt-2" type="submit">Update</button>
        <a href="{{ route('admin.trainings.index') }}" class="btn btn-secondary mt-2">Back</a>
    </form>
</div>
@endsection
