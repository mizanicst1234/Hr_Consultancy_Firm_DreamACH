@extends('layouts.app')

@section('title', 'Trainings')

@section('page')
<div class="container">
    <h3>Trainings</h3>
    <a href="{{ route('admin.trainings.create') }}" class="btn btn-primary mb-2">Add Training</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>#</th>
            <th>Image</th> <!-- Added Image Column -->
            <th>Title</th>
            <th>Type</th>
            <th>Start</th>
            <th>End</th>
            <th>Status</th>
            <th width="150">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($trainings as $training)
            <tr>
                <td>{{ $loop->iteration + ($trainings->currentPage()-1) * $trainings->perPage() }}</td>
                <td>
                    @if($training->image)
                        <img src="{{ asset('storage/' . $training->image) }}" 
                             alt="{{ $training->title }}" 
                             width="50" 
                             height="50" 
                             style="object-fit: cover; border-radius: 5px;">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $training->title }}</td>
                <td>{{ ucfirst($training->type) }}</td>
                <td>{{ $training->start_date ? $training->start_date->format('d M Y') : '-' }}</td>
                <td>{{ $training->end_date ? $training->end_date->format('d M Y') : '-' }}</td>
                <td>
                    <span class="badge
                        @if($training->status === 'published') bg-success
                        @elseif($training->status === 'draft') bg-secondary
                        @else bg-warning @endif">
                        {{ ucfirst($training->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.trainings.edit', $training) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('admin.trainings.destroy', $training) }}"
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

    {{ $trainings->links() }}
</div>
@endsection
