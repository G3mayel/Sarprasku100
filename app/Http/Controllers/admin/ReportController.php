<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Report;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('user', 'category', 'photos')
            ->latest()
            ->paginate(10);

        return Inertia::render('Admin/Reports/Index', [
            'reports' => $reports
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $report = Report::findOrFail($id);

        $request->validate([
            'status' => 'required'
        ]);

        $report->update([
            'status' => $request->status
        ]);

        $report->statusHistories()->create([
            'status' => $request->status,
            'changed_by' => auth()->id()
        ]);

        return back();
    }

    public function destroy($id)
    {
        $report = Report::findOrFail($id);

        $report->delete();

        return back();
    }
}
