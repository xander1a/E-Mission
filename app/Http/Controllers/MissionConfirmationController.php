<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\MissionConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MissionConfirmationController extends Controller
{
    public function supervisorConfirm(Request $request, Mission $mission)
    {
     
        MissionConfirmation::updateOrCreate(
            [
                'mission_id' => $mission->id,
                'confirmation_type' => 'supervisor'
            ],
            [
                'user_id' => Auth::id(),
                'confirmed_at' => now(),
                'comments' => $request->comments
            ]
        );

        // dd('here');

        return redirect()->back()->with('success', 'Mission approved successfully.');
    }

    public function destinationConfirm(Request $request, Mission $mission)
    {
        // $this->authorize('destinationConfirm', $mission);

        $data = [
            'user_id' => Auth::id(),
            'confirmed_at' => now(),
            'comments' => $request->comments
        ];

        if ($request->has('arrival_time')) {
            $data['arrival_time'] = $request->arrival_time;
        }

        if ($request->has('departure_time')) {
            $data['departure_time'] = $request->departure_time;
            
            // Mark mission as completed when departure is confirmed
            $mission->update(['status' => 'completed']);
        }

        MissionConfirmation::updateOrCreate(
            [
                'mission_id' => $mission->id,
                'confirmation_type' => 'destination_institution'
            ],
            $data
        );

        return redirect()->back()->with('success', 'Destination confirmation updated successfully.');
    }

    public function showSupervisorForm(Mission $mission)
    {
       $mission->load('confirmation');

        return view('confirmation.supervisor', compact('mission'));
    }



    public function approve(Request $request, Mission $mission, $role)
{
    // Debug: Check current user and mission
    \Log::info('Approval attempt', [
        'user_role' => auth()->user()->role,
        'approval_role' => $role,
        'mission_id' => $mission->id,
        'current_mission_status' => $mission->status
    ]);

    $updated = false;

    // dd(auth()->user()->role);

    switch ($role) {
        case 'daf':
            if (auth()->user()->role === 'Daf') { // Check if this should be 'DAF' instead
                
                // dd('here');
                $result = $mission->update(['daf_approval' => 'approved']);
                $updated = $result;
                \Log::info('DAF approval update result', ['success' => $result]);
            } else {
                \Log::warning('Unauthorized DAF approval attempt', ['user_role' => auth()->user()->role]);
            }
            break;

        case 'teacher':
            if (auth()->user()->role === 'Teacher') {
                $result = $mission->update(['teacher_approval' => 'approved']);
                $updated = $result;
                \Log::info('Teacher approval update result', ['success' => $result]);
            } else {
                \Log::warning('Unauthorized Teacher approval attempt', ['user_role' => auth()->user()->role]);
            }
            break;

        case 'Supervisor':
            if (auth()->user()->role === 'Supervisor') {
                $result = $mission->update(['supervisor_approval' => 'approved']);
                $updated = $result;
                \Log::info('Supervisor approval update result', ['success' => $result]);
            } else {
                \Log::warning('Unauthorized Supervisor approval attempt', ['user_role' => auth()->user()->role]);
            }
            break;

        case 'destination':
            if (auth()->user()->role === 'Destination') {
                $result = $mission->update(['destination_approval' => 'approved']);
                $updated = $result;
                \Log::info('Destination approval update result', ['success' => $result]);
            } else {
                \Log::warning('Unauthorized Destination approval attempt', ['user_role' => auth()->user()->role]);
            }
            break;

               case 'coporo':
            if (auth()->user()->role === 'Coporo') {
                $result = $mission->update(['coporo_approval' => 'approved']);
                $updated = $result;
                \Log::info('Coporo approval update result', ['success' => $result]);
            } else {
                \Log::warning('Unauthorized Coporo approval attempt', ['user_role' => auth()->user()->role]);
            }
            break;

        default:
            \Log::error('Invalid approval role', ['role' => $role]);
            return redirect()->back()->with('error', 'Invalid approval role.');
    }

    if (!$updated) {
        return redirect()->back()->with('error', 'You are not authorized to approve this mission or update failed.');
    }

    // Refresh the mission to get updated values
    $mission->refresh();

    // Check if all approvals are complete
    if (

        $mission->teacher_approval === 'approved' &&
        $mission->supervisor_approval === 'approved' &&
        $mission->destination_approval === 'approved' &&
        $mission->coporo_approval === 'approved'

    ) {
        $statusUpdate = $mission->update(['status' => 'approved']);
        \Log::info('Final status update result', ['success' => $statusUpdate]);
    }

    return redirect()->back()->with('success', 'Mission approved successfully.');
}
}