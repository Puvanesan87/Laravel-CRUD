<h2>Add New Student</h2>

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

<form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

  

    <div>
    <label>Full Name: <span style="color:red;">*</span></label>
    <input type="text" name="full_name" value="{{ old('full_name') }}" required><br><br>
    @error('full_name') 
        <div style="color:red;">{{ $message }}</div> 
    @enderror
</div>

    <div>
        <label>Gender:<span style="color:red;">*</span></label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
        </select>
        @error('gender') <div style="color:red;">{{ $message }}</div> @enderror<br><br>
    </div>

    <div>
        <label>Date of Birth:<span style="color:red;">*</span></label>
        <input type="date" name="dob" value="{{ old('dob') }}" required><br><br>
        @error('dob') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Grade:<span style="color:red;">*</span></label>
        <input type="text" name="grade" value="{{ old('grade') }}" required><br><br>
        @error('grade') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Address:<span style="color:red;">*</span></label>
        <textarea name="address" required>{{ old('address') }}</textarea><br><br>
        @error('address') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Phone Number:<span style="color:red;">*</span></label>
        <input type="text" name="phone_no" value="{{ old('phone_no') }}" required><br><br>
        @error('phone_no') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Email:<span style="color:red;">*</span></label>
        <input type="email" name="email" value="{{ old('email') }}" required><br><br>
        @error('email') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

      <div>
        <label>Age:<span style="color:red;">*</span></label>
        <input type="age" name="age" value="{{ old('age') }}" required><br><br>
        @error('age') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Medium:<span style="color:red;">*</span></label>
        <select name="medium" required>
            <option value="">Select Medium</option>
            <option value="tamil" {{ old('medium') == 'tamil' ? 'selected' : '' }}>Tamil</option>
            <option value="english" {{ old('medium') == 'english' ? 'selected' : '' }}>English</option>
        </select>
        @error('medium') <div style="color:red;">{{ $message }}</div> @enderror<br><br>
    </div>

    <div>
        <label>Status:<span style="color:red;">*</span></label>
        <select name="status" required>
            <option value="">Select Status</option>
            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status') <div style="color:red;">{{ $message }}</div> @enderror<br><br>
    </div>

    <div>
        <label>Photo:<span style="color:red;">*</span></label>
        <input type="file" name="photo" required>
        @error('photo') <div style="color:red;">{{ $message }}</div> @enderror<br><br>
    </div>

    <div>
        <button type="submit">Save Student</button>
    </div>
</form>
<br><br>
<button><a href="/students">STUDENT</a></button>