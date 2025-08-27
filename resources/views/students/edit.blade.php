<h2>Edit Student</h2>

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

@if ($errors->any())
    <div>
        <strong>Whoops!</strong> There were some problems with your input.
        <ul>
            @foreach ($errors->all() as $error)
                <li style="color:red;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div>
        <label>Full Name:<span style="color:red;">*</span></label>
        <input type="text" name="full_name" value="{{ old('full_name', $student->full_name) }}" required><br><br>
        @error('full_name') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Gender:<span style="color:red;">*</span></label>
        <select name="gender" required>
            <option value="male" {{ old('gender', $student->gender) == 'male' ? 'selected' : '' }}>Male</option>
            <option value="female" {{ old('gender', $student->gender) == 'female' ? 'selected' : '' }}>Female</option>
        </select>
        @error('gender') <div style="color:red;">{{ $message }}</div> @enderror<br><br>
    </div>

    <div>
        <label>Date of Birth:<span style="color:red;">*</span></label>
        <input type="date" name="dob" value="{{ old('dob', $student->dob) }}" required><br><br>
        @error('dob') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Grade:<span style="color:red;">*</span></label>
        <input type="text" name="grade" value="{{ old('grade', $student->grade) }}" required><br><br>
        @error('grade') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Address:<span style="color:red;">*</span></label>
        <textarea name="address" required>{{ old('address', $student->address) }}</textarea><br><br>
        @error('address') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Phone Number:<span style="color:red;">*</span></label>
        <input type="text" name="phone_no" value="{{ old('phone_no', $student->phone_no) }}" required><br><br>
        @error('phone_no') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Email:<span style="color:red;">*</span></label>
        <input type="email" name="email" value="{{ old('email', $student->email) }}" required><br><br>
        @error('email') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Medium:<span style="color:red;">*</span></label>
        <select name="medium" required>
            <option value="tamil" {{ old('medium', $student->medium) == 'tamil' ? 'selected' : '' }}>Tamil</option>
            <option value="english" {{ old('medium', $student->medium) == 'english' ? 'selected' : '' }}>English</option>
        </select>
        @error('medium') <div style="color:red;">{{ $message }}</div> @enderror<br><br>
    </div>

    <div>
        <label>Status:<span style="color:red;">*</span></label>
        <select name="status" required>
            <option value="active" {{ old('status', $student->status) == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status', $student->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status') <div style="color:red;">{{ $message }}</div> @enderror<br><br>
    </div>

    <div>
        <label>Photo:<span style="color:red;">*</span></label>
        @if($student->photo)
            <div>
                <img src="{{ asset('uploads/students/' . $student->photo) }}" alt="Student Photo" width="100">
            </div>
        @endif
        <input type="file" name="photo">
        @error('photo') <div style="color:red;">{{ $message }}</div> @enderror<br><br>
    </div>

    <div>
        <button type="submit">Update Student</button>
    </div>
</form>
<br><br>
<button><a href="/students">STUDENT</a></button>