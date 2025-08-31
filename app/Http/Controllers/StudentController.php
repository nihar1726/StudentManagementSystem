<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the students.
     */
    public function index()
    {
        $students = Student::all();
        return view('students.index', ['students' => $students]);
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created student in the database.
     */
    public function store(Request $request)
    {
        // Add this line to debug your request and confirm form submission
        // dd($request->all());

        // This is a getRequest method which takes input from the form as a 
        // parameter and validates it before storing it in the database.

        // Request $request means it is an instance of the Request class
        // which is used to handle HTTP requests in Laravel.

        $request->validate([
            'name' => 'required|string|max:255',
            'fav_movie' => 'required|string|max:255',
            'fav_actor' => 'required|string|max:255'
        ]);

        // Create a new student record in the database
        // Create method is predefined in the Eloquent model
        // all() method retrieves all input data from the request

        Student::create($request->all());

        // Once the student is created, redirect to the students index page with a success message
        
        return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }

    /**
     * Display the specified student.
     */
    public function show(Student $student)
    {
        return view('students.show', ['student' => $student]);
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student)
    {
        return view('students.edit', ['student' => $student]);
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}

