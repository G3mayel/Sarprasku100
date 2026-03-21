<?php

use Inertia\Inertia;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // 📄 lihat laporan sendiri
    public function index()
    {
        $reports = Report::with('category', 'photos')
            ->where('student_id', auth()->id())
            ->latest()
            ->paginate(10);

        return Inertia::render('Student/Reports/Index', [
            'reports' => $reports
        ]);
    }

    // 📝 kirim laporan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'description' => 'required',
            'photo' => 'nullable|image'
        ]);

        $report = Report::create([
            'student_id' => auth()->id(),
            'category_id' => $validated['category_id'],
            'description' => $validated['description'],
            'status' => 'pending'
        ]);

        // upload foto (opsional)
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('reports');

            $report->photos()->create([
                'path' => $path
            ]);
        }

        return redirect()->back();
    }

    // 🔍 detail laporan (opsional)
    public function show($id)
    {
        $report = Report::with('category', 'photos')
            ->where('student_id', auth()->id()) // penting!
            ->findOrFail($id);

        return Inertia::render('Student/Reports/Show', [
            'report' => $report
        ]);
    }
}
