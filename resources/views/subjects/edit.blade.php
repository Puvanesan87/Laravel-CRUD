<h2>Edit Subject</h2>

@if($errors->any())
    <div>
        <strong>Whoops!</strong> There were some problems with your input.
        <ul>
            @foreach($errors->all() as $error)
                <li style="color:red;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('success'))
    <div>
        <strong>Success!</strong> {{ session('success') }}
    </div>
@endif

@if (session('error')) 
    <div>
        <strong>Error!</strong> {{ session('error') }}
    </div>
@endif 

<form action="{{ route('subjects.update', $subject->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label>Subject Name:<span style="color:red;">*</span></label>
        <input type="text" name="subject_name" id="subject_name" value="{{ old('subject_name', $subject->subject_name) }}" required><br><br>
        @error('subject_name') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label >Status:<span style="color:red;">*</span></label>
        <select name="status" id="status" required>
            <option value="active" {{ old('status', $subject->status)=='active' ? 'selected':'' }}>Active</option>
            <option value="inactive" {{ old('status', $subject->status)=='inactive' ? 'selected':'' }}>Inactive</option>
        </select>
        @error('status') <div style="color:red;">{{ $message }}</div> @enderror
    </div><br><br>

    <div>
        <button type="submit">Update</button>
        <a href="{{ route('subjects.index') }}">Back</a>
    </div>
</form>
<br><br>
<button><a href="/subjects">SUBJECT</a></button>