<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\MissionConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Mail\MissionCreatedMail;
use Illuminate\Support\Facades\Mail;


class MissionController extends Controller
{
public function index()
{
    
    if (Auth::user()->role === 'Administrator') {
        $missions = Mission::orderBy('created_at', 'desc')->get();
    } elseif (Auth::user()->role === 'Destination') {
        $missions = Mission::where('supervisor_id', Auth::user()->id)
            ->orderBy('created_at', 'desc')
            ->get();
    } elseif (Auth::user()->role === 'Teacher') {
        $missions = Mission::where('teacher_id', Auth::user()->id)
            ->orderBy('created_at', 'desc')
            ->get();
    } elseif (Auth::user()->role === 'Daf') {
        $missions = Mission::all()->sortByDesc('created_at');
    }
     elseif (Auth::user()->role === 'Coporo') {
        $missions = Mission::all()->sortByDesc('created_at');
    } elseif (Auth::user()->role === 'Supervisor') {
        $missions = Mission::all()->sortByDesc('created_at');
    } else {
        $missions = Mission::where('user_id', Auth::user()->id)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    return view('missions.index', compact('missions'));
}


    public function create()
    {
        $supervisors = User::where('function', 'Destination')->get();
        $teachers = User::where('function', 'Teacher')->get();
        return view('missions.create', compact('supervisors', 'teachers'));
    }


public function store(Request $request)
{
    $validated = $request->validate([
        'purpose' => 'required|string|max:255',
        'destination' => 'required|string|max:255',
        'means_of_transport' => 'required|string|max:255',
        'departure_date' => 'required|date',
        'returning_date' => 'required|date|after:departure_date',
        'account_number' => 'nullable|string|max:255',
        'mission_allowances' => 'required|string|max:255',
        'supervisor_id' => 'required|exists:users,id',
        'teacher_id' => 'required|exists:users,id',
    ]);

    $validated['user_id'] = Auth::id();
    $validated['duration'] = ceil(
        (strtotime($validated['returning_date']) - strtotime($validated['departure_date'])) / (60 * 60 * 24)
    );

    $mission = Mission::create($validated);


    Mail::to("dushimimanaalexandre1@gmail.com")->send(new MissionCreatedMail($mission));

    return redirect()->route('missions.index')->with('success', 'Mission authorization created successfully and email sent.');
}


    public function show(Mission $mission)
    {
       $user = User::where('id', $mission->teacher_id)->first();
        return view('missions.show', compact('mission', 'user'));
    }
}