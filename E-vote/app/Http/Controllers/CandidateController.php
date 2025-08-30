<?php
namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CandidateController extends Controller
{
       public function index()
       {
              // Fetch all candidates from the database
              $candidates = Candidate::all();

              // Pass the candidates data to the view
              return view('candidate.index', compact('candidates'));
       }

       public function create()
       {
              // Fetch all departments for the dropdown
              $departments = Department::all();

              // Pass departments to the create view
              return view('candidate.create', compact('departments'));
       }

       public function store(Request $request)
       {
              // Validate input
              $request->validate([
                     'name' => 'required|string|max:100',
                     'department_name' => 'required|string|max:50|exists:departments,department_name',
                     'position' => 'required|string|max:50',
              ]);

              // Create new candidate
              Candidate::create([
                     'name' => $request->name,
                     'department_name' => $request->department_name,
                     'position' => $request->position,
              ]);

              Log::info('New candidate added', ['name' => $request->name]);

              // Redirect to dashboard with success message
              return redirect()->route('admin.dashboard')->with('success', 'Candidate added successfully.');
       }

       public function edit($id)
       {
              // Fetch the candidate by ID
              $candidate = Candidate::findOrFail($id);

              // Fetch all departments for the dropdown
              $departments = Department::all();

              // Pass candidate and departments to the edit view
              return view('candidate.edit', compact('candidate', 'departments'));
       }

       public function update(Request $request, $id)
       {
              // Fetch the candidate by ID
              $candidate = Candidate::findOrFail($id);

              // Validate input
              $request->validate([
                     'name' => 'required|string|max:100',
                     'department_id' => 'required|string|max:50|exists:departments,department_name',
                     'position' => 'required|string|max:50',
              ]);

              // Update candidate
              $candidate->update([
                     'name' => $request->name,
                     'department_id' => $request->department_id,
                     'position' => $request->position,
              ]);

              Log::info('Candidate updated', ['id' => $id, 'name' => $request->name]);

              // Redirect to dashboard with success message
              return redirect()->route('admin.dashboard')->with('success', 'Candidate updated successfully.');
       }

       public function destroy($id)
       {
              // Fetch the candidate by ID
              $candidate = Candidate::findOrFail($id);

              // Delete the candidate
              $candidate->delete();

              Log::info('Candidate deleted', ['id' => $id]);

              // Redirect to dashboard with success message
              return redirect()->route('admin.dashboard')->with('success', 'Candidate deleted successfully.');
       }
}