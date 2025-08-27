<h1>Teachers List</h1>

@if(session('success'))
    <div>
        <strong>Success!</strong> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div>
        <strong>Error!</strong> {{ session('error') }}
    </div>
@endif

<p>
    <a href="{{ route('teachers.create') }}">+ Add New Teacher</a>
</p>

<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Gender</th>
            <th>Subject</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Status</th>
            <th>Photo</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($teachers as $teacher)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $teacher->full_name }}</td>
                <td>{{ ucfirst($teacher->gender) }}</td>
                <td>{{ $teacher->subject }}</td>
                <td>{{ $teacher->email }}</td>
                <td>{{ $teacher->phone_no }}</td>
                <td>{{ ucfirst($teacher->status) }}</td>
                <td>
                    @if($teacher->photo)
                        <img src="{{ asset('uploads/teachers/'.$teacher->photo) }}" width="50" height="50" alt="Teacher Photo">
                    @else
                        No Image
                    @endif
                </td>
                <td>
                    <a href="{{ route('teachers.show', $teacher->id) }}">View</a> |
                    <a href="{{ route('teachers.edit', $teacher->id) }}">Edit</a> |
                    <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" style="text-align:center;">No Teachers Found</td>
            </tr>
        @endforelse
    </tbody>
</table><br><br>

<button><a href="/students">STUDENT</a> </button><br><br>
<button><a href="/subjects">SUBJECT</a> </button>