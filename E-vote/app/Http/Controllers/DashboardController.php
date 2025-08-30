<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Voter;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $positions = [
            'President',
            'Vice President',
            'Secretary General',
            'Vice Secretary',
            'PRO',
            'Others',
        ];

        $candidates = Candidate::with('department')->get();

        $registration_number = session('voter_registration');
        $hasVoted = false;
        if ($registration_number) {
            $voter = Voter::where('registration_number', $registration_number)->first();
            $hasVoted = $voter ? $voter->is_voted : false;
        }

        return view('election.dashboard', compact('positions', 'candidates', 'hasVoted'));
    }
}