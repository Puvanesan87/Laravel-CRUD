<h1>Teacher Details</h1>

<h2>{{ $teacher->full_name }}</h2>

<p><strong>Full Name:</strong> {{ $teacher->full_name }}</p>
<p><strong>Gender:</strong> {{ ucfirst($teacher->gender) }}</p>
<p><strong>DOB:</strong> {{ $teacher->dob }}</p>
<p><strong>Age:</strong> {{ $teacher->age }}</p>
<p><strong>Address:</strong> {{ $teacher->address }}</p>
<p><strong>Phone:</strong> {{ $teacher->phone_no }}</p>
<p><strong>Email:</strong> {{ $teacher->email }}</p>
<p><strong>Subject:</strong> {{ $teacher->subject }}</p>
<p><strong>Medium:</strong> {{ ucfirst($teacher->medium) }}</p>
<p><strong>Status:</strong> {{ ucfirst($teacher->status) }}</p>

@if($teacher->photo)
    <p><strong>Photo:</strong></p>
    <img src="{{ asset('uploads/teachers/'.$teacher->photo) }}" width="150" alt="Teacher Photo">
@else
    <p>No Photo Available</p>
@endif

<p>
    <a href="{{ route('teachers.index') }}">Back</a>
</p>
