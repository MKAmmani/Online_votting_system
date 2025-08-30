<?php

namespace App\Http\Controllers;

use App\Models\Voter;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\VotersImport;

class VoterController extends Controller
{
    public function index()
    {
        // Fetch voter statistics
        $totalVoters = Voter::count();
        $votersCast = Voter::where('is_voted', true)->count();
        $votersNotCast = Voter::where('is_voted', false)->count();

        Log::info('Voter statistics accessed', [
            'total_voters' => $totalVoters,
            'voters_cast' => $votersCast,
            'voters_not_cast' => $votersNotCast
        ]);

        return view('voter.index', compact('totalVoters', 'votersCast', 'votersNotCast'));
    }

    public function upload()
    {
        // Fetch departments for potential future use
        $departments = Department::all();

        return view('voter.upload', compact('departments'));
    }

    public function store(Request $request)
    {
        // Validate the uploaded file
        $request->validate([
            'voter_file' => 'required|mimes:xlsx,xls|max:2048', // Max 2MB
        ]);

        try {
            // Import voters from Excel
            Excel::import(new VotersImport, $request->file('voter_file'));

            Log::info('Voter file uploaded successfully', [
                'file_name' => $request->file('voter_file')->getClientOriginalName()
            ]);

            return redirect()->route('voter.index')->with('success', 'Voters uploaded successfully.');
        } catch (\Exception $e) {
            Log::error('Voter upload failed', [
                'error' => $e->getMessage(),
                'file_name' => $request->file('voter_file')->getClientOriginalName()
            ]);

            return back()->withErrors(['voter_file' => 'Failed to upload voters: ' . $e->getMessage()]);
        }
    }
}