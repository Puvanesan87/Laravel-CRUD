<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
   
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

   
    public function create()
    {
         return view('students.create');
    }

  
  public function store(Request $request)
{
    // Validation
    $validated = $request->validate([
        'full_name' => 'required|string|max:255',
        'gender' => 'required|in:male,female',
        'dob' => 'required|date',
        'grade' => 'required|string',
        'address' => 'required|string',
        'phone_no' => 'required|string|unique:students,phone_no',
        'email' => 'required|email|unique:students,email',
        'age' => 'required|integer|',
        'medium' => 'required|in:tamil,english',
        'status' => 'required|in:active,inactive',
        'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

  
    if ($request->hasFile('photo')) {
        $imageName = time().'_'.$request->photo->getClientOriginalName();
        $request->photo->move(public_path('uploads/students'), $imageName);
        $validated['photo'] = $imageName;
    }

  
    Student::create($validated);

 
    return redirect()->route('students.index')->with('success', 'Student successfully instersted database');
}

   
    public function show(Student $student)
    {
         return view('students.show', compact('student'));
    }

   
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

   
  public function update(Request $request, Student $student)
{
    // Validation
    $validated = $request->validate([
        'full_name' => 'required|string|max:255',
        'gender' => 'required|in:male,female',
        'dob' => 'required|date',
        'grade' => 'required|string',
        'address' => 'required|string',
        'phone_no' => 'required|string|unique:students,phone_no,' . $student->id,
        'email' => 'required|email|unique:students,email,' . $student->id,
        'medium' => 'required|in:tamil,english',
        'status' => 'required|in:active,inactive',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

  
    if ($request->hasFile('photo')) {
        // old photo delete (optional)
        if ($student->photo && file_exists(public_path('uploads/students/' . $student->photo))) {
            unlink(public_path('uploads/students/' . $student->photo));
        }

        $imageName = time() . '_' . $request->photo->getClientOriginalName();
        $request->photo->move(public_path('uploads/students'), $imageName);
        $validated['photo'] = $imageName;
    }

    // Update data
    $student->update($validated);

    return redirect()->route('students.index')->with('success', 'Student successfully updated database');
}

   
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Students successfully deleted database');
    }
}
