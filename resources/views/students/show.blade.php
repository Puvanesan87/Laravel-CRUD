<h1>Student Details</h1>



<div>
   
     <p><strong>Full Name:</strong> {{ ($student->full_name) }}</p>
    <p><strong>Gender:</strong> {{ ($student->gender) }}</p>
    <p><strong>Date of Birth:</strong> {{ $student->dob }}</p>
    <p><strong>Grade:</strong> {{ $student->grade }}</p>
    <p><strong>Address:</strong> {{ $student->address }}</p>
    <p><strong>Phone:</strong> {{ $student->phone_no }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Medium:</strong> {{ ucfirst($student->medium) }}</p>
    <p><strong>Status:</strong> {{ ucfirst($student->status) }}</p>
</div>

<div>
    @if($student->photo)
        <img src="{{ asset('uploads/students/' . $student->photo) }}" alt="{{ $student->full_name }}" width="200">
    @else
        <img src="{{ asset('uploads/no-image.png') }}" alt="No Image" width="200">
    @endif
</div>
<br><br>
<div>
    <button><a href="{{ route('students.index') }}">STUDENT</a></button>
</div>
