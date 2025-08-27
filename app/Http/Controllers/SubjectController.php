<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
   
    public function index()
    {
        
        $subjects = Subject::all();
        return view('subjects.index', compact('subjects'));
    }

   
    public function create()
    {
         return view('subjects.create');
    }

   
public function store(Request $request)
{
    try {
        $validated = $request->validate([
            'subject_name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        Subject::create($validated);
       
        return redirect()->route('subjects.index')->with('success', 'Subject successfully inserted into database');

    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}



   
    public function show(Subject $subject)
    {
        return view('subjects.show', compact('subject'));
    }


    public function edit(Subject $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

   
    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'subject_name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $subject->update($validated);

        return redirect()->route('subjects.index')->with('success', 'Subject successfully updated database');
    }

   
    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('subjects.index')->with('success', 'Subject successfully deleted database');
    }
}
