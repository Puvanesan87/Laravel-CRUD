<h2>Subjects List</h2>

<a href="{{ route('subjects.create') }}">Add New Subject</a><br><br><br>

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




<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>ID</th>
            <th>Subject Name</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($subjects as $subject)
            <tr>
                <td>{{ $subject->id }}</td>
                <td>{{ $subject->subject_name }}</td>
                <td>{{ ucfirst($subject->status) }}</td>
                <td>
                    <a href="{{ route('subjects.show', $subject->id) }}">View</a> |
                    <a href="{{ route('subjects.edit', $subject->id) }}">Edit</a> |
                    <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<br><br>

<button><a href="/students">STUDENT</a> </button><br><br>
<button><a href="/teachers">TEACHER</a> </button>