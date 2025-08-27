<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{

    public function index()
    {
        $teachers = Teacher::all();
        return view('teachers.index', compact('teachers'));
    }

  
    public function create()
    {
          return view('teachers.create');
    }

   
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
            'dob' => 'required|date',
            'address' => 'required|string',
            'phone_no' => 'required|string|unique:teachers,phone_no',
            'email' => 'required|email|unique:teachers,email',
            'subject' => 'required|string|max:255',
            'age' => 'required|integer',
            'medium' => 'required|string|max:50',
            'status' => 'required|in:active,inactive',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Photo save
        if ($request->hasFile('photo')) {
            $imageName = time() . '_' . $request->photo->getClientOriginalName();
            $request->photo->move(public_path('uploads/teachers'), $imageName);
            $validated['photo'] = $imageName;
        }

        Teacher::create($validated);

        return redirect()->route('teachers.index')->with('success', 'Teacher successfully insterted');
    }
    // Show single teacher
    public function show(Teacher $teacher)
    {
        return view('teachers.show', compact('teacher'));
    }

    // Edit teacher form
    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    
    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
            'dob' => 'required|date',
            'address' => 'required|string',
            'phone_no' => 'required|string|unique:teachers,phone_no,' . $teacher->id,
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'subject' => 'required|string|max:255',
            'age' => 'required|integer',
            'medium' => 'required|string|max:50',
            'status' => 'required|in:active,inactive',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // old photo delete (optional)
        if ($request->hasFile('photo')) {
            if ($teacher->photo && file_exists(public_path('uploads/teachers/' . $teacher->photo))) {
                unlink(public_path('uploads/teachers/' . $teacher->photo));
            }
            
            $imageName = time() . '_' . $request->photo->getClientOriginalName();
            $request->photo->move(public_path('uploads/teachers'), $imageName);
            $validated['photo'] = $imageName;
        }

        $teacher->update($validated);

        return redirect()->route('teachers.index')->with('success', 'Teachers successfully updated database');
    }


   
   public function destroy(Teacher $teacher)
    {
        if ($teacher->photo && file_exists(public_path('uploads/teachers/' . $teacher->photo))) {
            unlink(public_path('uploads/teachers/' . $teacher->photo));
        }

        $teacher->delete();

        return redirect()->route('teachers.index')->with('success', 'Teachers successfully deleted database');
    }
}
