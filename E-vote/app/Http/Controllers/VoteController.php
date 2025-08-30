<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\Voter;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VoteController extends Controller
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

        return view('election.result', compact('positions', 'candidates', 'hasVoted'));
    }

    public function submit(Request $request)
    {
        // Validate: requires at least one vote, each valid candidate ID
        $request->validate([
            'vote' => 'required|array',
            'vote.*' => 'exists:candidates,id',
        ]);

        // Get voter by registration_number from session
        $registration_number = session('voter_registration');
        if (!$registration_number) {
            return redirect()->route('election.dashboard')->with('error', 'You are not logged in as a voter.');
        }

        $voter = Voter::where('registration_number', $registration_number)->first();

        if (!$voter) {
            return redirect()->route('election.dashboard')->with('error', 'You are not registered as a voter.');
        }

        if ($voter->is_voted) {
            return redirect()->route('election.dashboard')->with('error', 'You have already voted.');
        }

        // Save votes
        foreach ($request->vote as $position => $candidate_id) {
            // Verify candidate belongs to position (extra security)
            $candidate = Candidate::find($candidate_id);
            if ($candidate->position !== $position) {
                return redirect()->route('election.dashboard')->with('error', 'Invalid candidate for position.');
            }

            Vote::create([
                'voter_id' => $voter->voter_id,
                'candidate_id' => $candidate_id,
                'vote_timestamp' => now(),
            ]);
        }

        $voter->is_voted = true;
        $voter->save();

        Log::info('Vote submitted successfully for voter: ' . $registration_number);

        return redirect()->route('election.dashboard')->with('success', 'Your vote has been submitted successfully!');
    }
}