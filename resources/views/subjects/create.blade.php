<h2>Add New Subject</h2>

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



<form action="{{ route('subjects.store') }}" method="POST">
    @csrf

    <div>
        <label >Subject Name:<span style="color:red;">*</span></label>
        <input type="text" name="subject_name" id="subject_name" value="{{ old('subject_name') }}" required><br><br>
        @error('subject_name') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label >Status:<span style="color:red;">*</span></label>
        <select name="status" id="status" required>
            <option value="active" {{ old('status')=='active' ? 'selected':'' }}>Active</option>
            <option value="inactive" {{ old('status')=='inactive' ? 'selected':'' }}>Inactive</option>
        </select>
        @error('status') <div style="color:red;">{{ $message }}</div> @enderror
    </div><br><br>

    <div>
        <button type="submit">Save</button>
        <a href="{{ route('subjects.index') }}">Back</a>
    </div>
</form>
<br><br>
<button><a href="/subjects">SUBJECT</a></button>