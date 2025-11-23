@extends('layouts.app')

@section('title', 'Events')

@section('page')
<div class="container">
    <h3>Events</h3>
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary mb-2">Add Event</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Date & Time</th>
            <th>Location</th>
            <th>Status</th>
            <th width="150">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($events as $event)
            <tr>
                <td>{{ $loop->iteration + ($events->currentPage()-1) * $events->perPage() }}</td>
                <td>{{ $event->title }}</td>
                <td>
                    {{ $event->event_datetime ? $event->event_datetime->format('d M Y, h:i A') : '-' }}
                </td>
                <td>{{ $event->location ?? '-' }}</td>
                <td>
                    <span class="badge
                        @if($event->status === 'upcoming') bg-success
                        @elseif($event->status === 'completed') bg-secondary
                        @else bg-danger @endif">
                        {{ ucfirst($event->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('admin.events.destroy', $event) }}"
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

    {{ $events->links() }}
</div>
@endsection
