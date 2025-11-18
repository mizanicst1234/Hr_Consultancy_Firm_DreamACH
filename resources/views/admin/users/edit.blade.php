@extends('layouts.app')

@section('title', "Users")

@section('page')
<div class="container">
    <h3>Edit Customer</h3>

    {{-- Show validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Name</label>
            <input name="name" value="{{ old('name', $user->name) }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input name="email" value="{{ old('email', $user->email) }}" class="form-control" type="email">
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Address</label>
            <input name="address" value="{{ old('address', $user->address) }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Profile Image</label>
            <input type="file" name="image" class="form-control-file" accept="image/*">
        </div>

        @if ($user->image)
            <div class="mb-3">
                <p>Current Image:</p>
                <img src="{{ asset($user->image) }}" alt="User Image" style="max-width: 150px; height: auto; border-radius: 5px;">
            </div>
        @endif

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection

