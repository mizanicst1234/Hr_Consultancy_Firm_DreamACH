@extends('layouts.app')

@section('title', 'Students')

@section('page')
<div class="container">
    <h3>Students</h3>
    <a href="{{ route('admin.students.create') }}" class="btn btn-primary mb-2">Add Student</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>#</th>
            <th>Image</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>University</th>
            <th>Status</th>
            <th width="150">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($students as $student)
            <tr>
                <td>{{ $loop->iteration + ($students->currentPage()-1) * $students->perPage() }}</td>

                {{-- Student Image --}}
                <td>
                    @if($student->image)
                        <img src="{{ asset('storage/'  . $student->image) }}" 
                             alt="{{ $student->name }}" 
                             style="width:50px; height:50px; object-fit:cover; border-radius:50%;">
                    @else
                        <img src="{{ asset('asset/frontend/img/default-user.png') }}" 
                             alt="No Image" 
                             style="width:50px; height:50px; object-fit:cover; border-radius:50%;">
                    @endif
                </td>

                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td>{{ $student->university }}</td>
                <td>
                    <span class="badge 
                        @if($student->status === 'active') bg-success
                        @elseif($student->status === 'inactive') bg-secondary
                        @else bg-danger @endif">
                        {{ ucfirst($student->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('admin.students.destroy', $student) }}"
                          method="POST"
                          style="display:inline-block"
                          onsubmit="return confirm('Are you sure want to delete?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $students->links() }}
</div>
@endsection
