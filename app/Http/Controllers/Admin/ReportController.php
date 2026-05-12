<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\User;
use App\Models\JobPosition;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $stats = [
            'total_applicants' => User::whereHas('role',fn($q)=>$q->where('slug','applicant'))->count(),
            'total_applications' => Application::count(),
            'total_hired' => Application::where('status','hired')->count(),
            'total_rejected' => Application::where('status','rejected')->count(),
        ];
        $applicationsByDept = Application::with('job.department')
            ->get()->groupBy(fn($a)=>$a->job->department->name??'Lainnya')
            ->map->count()->sortDesc();
        $applicationsByStatus = Application::selectRaw('status, count(*) as count')->groupBy('status')->pluck('count','status');
        return view('admin.reports.index', compact('stats','applicationsByDept','applicationsByStatus'));
    }

    public function export(Request $request)
    {
        $type = $request->type ?? 'applicants';
        $format = $request->format ?? 'excel';
        // Trigger export based on type (Excel/PDF/CSV)
        // In full implementation this would use Maatwebsite/Excel or DomPDF
        return back()->with('success', 'Export sedang diproses. File akan didownload otomatis.');
    }
}
