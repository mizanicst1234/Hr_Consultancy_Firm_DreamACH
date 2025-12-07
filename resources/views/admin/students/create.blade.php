@extends('layouts.app')

@section('title', 'Add Student')

@section('page')
<div class="container">
    <h3>Add Student</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.students.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Name *</label>
            <input name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label>Email *</label>
            <input name="email" class="form-control" type="email" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input name="phone" class="form-control" value="{{ old('phone') }}">
        </div>

        <div class="form-group">
            <label>University</label>
            <input name="university" class="form-control" value="{{ old('university') }}">
        </div>

        <div class="form-group">
            <label>Department</label>
            <input name="department" class="form-control" value="{{ old('department') }}">
        </div>

        <div class="form-group">
            <label>Semester</label>
            <input name="semester" class="form-control" value="{{ old('semester') }}">
        </div>

        <div class="form-group">
            <label>City</label>
            <input name="city" class="form-control" value="{{ old('city') }}">
        </div>

        <div class="form-group">
            <label>Country</label>
            <input name="country" class="form-control" value="{{ old('country') }}">
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea name="address" class="form-control">{{ old('address') }}</textarea>
        </div>

        {{-- Image Upload --}}
        <div class="form-group">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <div class="form-group">
            <label>Status *</label>
            <select name="status" class="form-control">
                <option value="active"   {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="blocked"  {{ old('status') == 'blocked' ? 'selected' : '' }}>Blocked</option>
            </select>
        </div>

        <button class="btn btn-success mt-2" type="submit">Save</button>
        <a href="{{ route('admin.students.index') }}" class="btn btn-secondary mt-2">Back</a>
    </form>
</div>
@endsection
