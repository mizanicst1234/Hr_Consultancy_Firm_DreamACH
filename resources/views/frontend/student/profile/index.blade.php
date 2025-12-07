<div class="container mt-5">
    <h2 class="mb-4">My Profile</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    <div class="card mb-4" style="max-width: 800px;">
        <div class="row g-0">
            <div class="col-md-4 text-center p-3">
                @if($student->image)
                    <img src="{{ asset('storage/' . $student->image) }}" class="img-fluid img-thumbnail" alt="Profile Image">
                @else
                    <img src="{{ asset('images/default-user.png') }}" class="img-fluid img-thumbnail" alt="No Image">
                @endif
            </div>

            <div class="col-md-8">
                <div class="card-body">
                    <h4 class="card-title">{{ $student->name }}</h4>
                    <p><strong>Email:</strong> {{ $student->email }}</p>
                    @if($student->phone)<p><strong>Phone:</strong> {{ $student->phone }}</p>@endif
                    @if($student->university)<p><strong>University:</strong> {{ $student->university }}</p>@endif
                    @if($student->department)<p><strong>Department:</strong> {{ $student->department }}</p>@endif
                    @if($student->semester)<p><strong>Semester:</strong> {{ $student->semester }}</p>@endif
                    @if($student->city)<p><strong>City:</strong> {{ $student->city }}</p>@endif
                    @if($student->country)<p><strong>Country:</strong> {{ $student->country }}</p>@endif
                    @if($student->address)<p><strong>Address:</strong> {{ $student->address }}</p>@endif
                    <p><strong>Status:</strong> {{ ucfirst($student->status) }}</p>

                    <a href="{{ route('frontend.student.profile.edit') }}" class="btn btn-primary mt-2">Edit Profile</a>

                    <form action="{{ route('frontend.student.profile.destroy') }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete your profile?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger mt-2">Delete Profile</button>
                    </form>

                    <form action="{{ route('frontend.student.logout') }}" method="POST" class="d-inline mt-2">
                        @csrf
                        <button class="btn btn-secondary">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
