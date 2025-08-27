<h1>Subject Details</h1>

<div>
    <p><strong>ID:</strong> {{ $subject->id }}</p>
    <p><strong>Subject Name:</strong> {{ $subject->subject_name }}</p>
    <p><strong>Status:</strong> {{ ucfirst($subject->status) }}</p>
</div>

<div>
 <br><br>
<button><a href="/subjects">SUBJECT</a></button>
    |
    <a href="{{ route('subjects.edit', $subject->id) }}">Edit</a>
</div>
