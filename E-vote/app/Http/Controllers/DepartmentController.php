<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use Illuminate\Support\Facades\Log;

class DepartmentController extends Controller
{
    public function index()
    {
        // Fetch all departments from the database
        $departments = Department::all();

        // Pass the departments data to the view
        return view('department.index', compact('departments'));
    }

    public function create()
    {
        // No additional data needed for create
        return view('department.create');
    }

    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'department_name' => 'required|string|max:50|unique:departments,department_name',
        ]);

        // Create new department
        Department::create([
            'department_name' => $request->department_name,
        ]);

        Log::info('New department added', ['department_name' => $request->department_name]);

        // Redirect to department index with success message
        return redirect()->route('department.index')->with('success', 'Department added successfully.');
    }

    public function edit($id)
    {
        // Fetch the department by ID
        $department = Department::findOrFail($id);

        // Pass department to the edit view
        return view('department.edit', compact('department'));
    }

    public function update(Request $request, $id)
    {
        // Fetch the department by ID
        $department = Department::findOrFail($id);

        // Validate input, unique except for itself
        $request->validate([
            'department_name' => 'required|string|max:50|unique:departments,department_name,' . $id . ',department_id',
        ]);

        // Update department
        $department->update([
            'department_name' => $request->department_name,
        ]);

        Log::info('Department updated', ['id' => $id, 'department_name' => $request->department_name]);

        // Redirect to department index with success message
        return redirect()->route('department.index')->with('success', 'Department updated successfully.');
    }

    public function destroy($id)
    {
        // Fetch the department by ID
        $department = Department::findOrFail($id);

        // Delete the department
        $department->delete();

        Log::info('Department deleted', ['id' => $id]);

        // Redirect to department index with success message
        return redirect()->route('department.index')->with('success', 'Department deleted successfully.');
    }
}
