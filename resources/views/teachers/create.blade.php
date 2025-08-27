<h2>Create Teacher</h2>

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

<form action="{{ route('teachers.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div>
        <label>Full Name:<span style="color:red;">*</span></label>
        <input type="text" name="full_name" value="{{ old('full_name') }}" required><br><br>
        @error('full_name') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Gender:<span style="color:red;">*</span></label><br>
        <input type="radio" name="gender" value="male" {{ old('gender') == 'male' ? 'checked' : '' }}> Male
        <input type="radio" name="gender" value="female" {{ old('gender') == 'female' ? 'checked' : '' }}> Female
        @error('gender') <div style="color:red;">{{ $message }}</div> @enderror <br><br>
    </div>

    <div>
        <label>Date of Birth:<span style="color:red;">*</span></label>
        <input type="date" name="dob" value="{{ old('dob') }}" required><br><br>
        @error('dob') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Address:<span style="color:red;">*</span></label>
        <textarea name="address" required>{{ old('address') }}</textarea><br><br>
        @error('address') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Phone No:<span style="color:red;">*</span></label>
        <input type="text" name="phone_no" value="{{ old('phone_no') }}" required><br><br>
        @error('phone_no') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Email:<span style="color:red;">*</span></label>
        <input type="email" name="email" value="{{ old('email') }}" required><br><br>
        @error('email') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Subject:<span style="color:red;">*</span></label>
        <input type="text" name="subject" value="{{ old('subject') }}" required><br><br>
        @error('subject') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Age:<span style="color:red;">*</span></label>
        <input type="number" name="age" value="{{ old('age') }}" required><br><br>
        @error('age') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Medium:<span style="color:red;">*</span></label>
        <select name="medium">
            <option value="tamil" {{ old('medium') == 'tamil' ? 'selected' : '' }}>Tamil</option>
            <option value="english" {{ old('medium') == 'english' ? 'selected' : '' }}>English</option>
        </select>
        @error('medium') <div style="color:red;">{{ $message }}</div> @enderror<br><br>
    </div>

    <div>
        <label>Status:<span style="color:red;">*</span></label>
        <select name="status">
            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status') <div style="color:red;">{{ $message }}</div> @enderror<br><br>
    </div>

    <div>
        <label>Photo:<span style="color:red;">*</span></label>
        <input type="file" name="photo">
        @error('photo') <div style="color:red;">{{ $message }}</div> @enderror<br><br>
    </div>

    <div>
        <button type="submit">Save Teacher</button>
        <a href="{{ route('teachers.index') }}">Cancel</a><br><br>
    </div>
</form>
<br><br>
<button><a href="/teachers">TEACHER</a></button>