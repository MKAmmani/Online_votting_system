<?php

namespace App\Http\Controllers;

use App\Models\Voter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class VoterAuthController extends Controller
{
    public function index()
    {
        return view('voter.login');
    }

    public function login(Request $request)
    {
        Log::info('Voter login attempt', [
            'registration_number' => $request->registration_number,
            'phone_number' => $request->phone_number,
            'session_id' => session()->getId()
        ]);

        $request->validate([
            'registration_number' => 'required|string|max:20',
            'phone_number' => 'required|string|max:15',
        ]);

        // Normalize inputs (trim and optionally convert case)
        $registration_number = trim($request->registration_number);
        $phone_number = trim($request->phone_number);

        // Find voter (case-insensitive for registration_number)
        $voter = Voter::whereRaw('LOWER(registration_number) = ?', [strtolower($registration_number)])
            ->where('phone_number', $phone_number)
            ->first();

        if (!$voter) {
            Log::warning('Voter login failed: No matching voter', [
                'registration_number' => $registration_number,
                'phone_number' => $phone_number
            ]);
            return back()->withErrors(['credentials' => 'Invalid registration number or phone number.']);
        }

        if ($voter->is_voted) {
            Log::info('Voter already voted', ['voter_id' => $voter->id]);
            return redirect()->route('election.results')->with('error', 'You have already voted.');
        }

        // Log in using voter guard
        Auth::guard('voter')->login($voter, $request->filled('remember'));
        Log::info('Voter logged in successfully', [
            'voter_id' => $voter->id,
            'session_id' => session()->getId()
        ]);

        if (Auth::guard('voter')->check()) {
            return redirect()->intended(route('election.dashboard'));  // Or '/voter/dashboard'
        }

        Log::error('Voter login failed: Session not created', ['voter_id' => $voter->id]);
        return back()->withErrors(['credentials' => 'Login failed due to session issue.']);
    }

    public function logout(Request $request)
    {
        Auth::guard('voter')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect(route('voter.login'));
    }

}