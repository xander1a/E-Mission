<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function create(Mission $mission)
    {


        // Check if mission is approved or completed
        if (!in_array($mission->status, ['approved', 'completed'])) {
            return redirect()->route('missions.index')
                ->with('error', 'You can only create reports for approved or completed missions.');
        }

        return view('teacher.report', compact('mission'));
    }



    public function show(Report $report)
{
    

    $report->load('mission', 'user');
    
    return view('reports.show', compact('report'));
}
    public function store(Request $request, Mission $mission)
    {
      

        $validated = $request->validate([
            'report_content' => 'required|string|min:50',
        ], [
            'report_content.required' => 'Please provide a report description.',
            'report_content.min' => 'Report must be at least 50 characters long.',
        ]);

        $report = Report::create([
            'mission_id' => $mission->id,
            'user_id' => auth()->id(),
            'content' => $validated['report_content'],
        ]);

        return redirect()->route('missions.show', $mission)
            ->with('success', 'Mission report submitted successfully!');
    }
}