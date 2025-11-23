@extends('layouts.app')

@section('title', 'Testimonials')

@section('page')
<div class="container">
    <h3>Testimonials</h3>
    <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary mb-2">Add Testimonial</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Position / Company</th>
            <th>Rating</th>
            <th>Published</th>
            <th>Order</th>
            <th width="150">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($testimonials as $testimonial)
            <tr>
                <td>{{ $loop->iteration + ($testimonials->currentPage()-1)*$testimonials->perPage() }}</td>
                <td>{{ $testimonial->name }}</td>
                <td>
                    {{ $testimonial->position }}<br>
                    <small>{{ $testimonial->company }}</small>
                </td>
                <td>{{ $testimonial->rating ?? '-' }}</td>
                <td>
                    <span class="badge {{ $testimonial->is_published ? 'bg-success' : 'bg-secondary' }}">
                        {{ $testimonial->is_published ? 'Yes' : 'No' }}
                    </span>
                </td>
                <td>{{ $testimonial->display_order }}</td>
                <td>
                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('admin.testimonials.destroy', $testimonial) }}"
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

    {{ $testimonials->links() }}
</div>
@endsection
