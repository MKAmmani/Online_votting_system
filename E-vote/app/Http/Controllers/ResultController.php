<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResultController extends Controller
{
    public function index()
    {
        // Restrict access to admin user
        if (!Auth::user()) {
            abort(403, 'Unauthorized access to election results.');
        }

        // Define the positions
        $positions = [
            'President',
            'Vice President',
            'Secretary General',
            'Vice Secretary',
            'PRO',
            'Others',
        ];

        // Fetch candidates with their department and vote count
        $candidates = Candidate::with('department')
            ->withCount('votes')
            ->get();

        return view('election.show', compact('positions', 'candidates'));
    }
}