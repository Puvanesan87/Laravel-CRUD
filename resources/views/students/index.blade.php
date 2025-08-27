<h1>Student List</h1>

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

<a href="{{ route('students.create') }}">+ Add Student</a>

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>ID</th>
           
            <th>Full Name</th>
            <th>Gender</th>
            <th>DOB</th>
            <th>Grade</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Status</th>
             <th>Photo</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    @foreach($students as $key => $student)
        <tr>
          
               <td>{{ $student->id }}</td>
           
            <td>{{ $student->full_name }}</td>
            <td>{{ ucfirst($student->gender) }}</td>
            <td>{{ $student->dob }}</td>
            <td>{{ $student->grade }}</td>
            <td>{{ $student->phone_no }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ ucfirst($student->status) }}</td>

             <td>
                @if($student->photo)
                    <img src="{{ asset('uploads/students/' . $student->photo) }}" width="50" height="50" style="border-radius:50%;">
                @else
                    No Photo
                @endif
            </td>

            <td>
                <a href="{{ route('students.show', $student->id) }}">View</a> |
                <a href="{{ route('students.edit', $student->id) }}">Edit</a> |
                <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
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

<button><a href="/subjects">SUBJECT</a> </button><br><br>
<button><a href="/teachers">TEACHER</a> </button>