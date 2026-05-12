<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Application;
use App\Models\JobPosition;
use App\Models\Role;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_admin' => User::whereHas('role', fn($q)=>$q->where('slug','admin'))->count(),
            'total_hrd' => User::whereHas('role', fn($q)=>$q->where('slug','hrd'))->count(),
            'total_applicants' => User::whereHas('role', fn($q)=>$q->where('slug','applicant'))->count(),
            'total_jobs' => JobPosition::count(),
            'total_applications' => Application::count(),
            'total_hired' => Application::where('status','hired')->count(),
        ];
        $recentUsers = User::with('role')->latest()->take(10)->get();
        $monthLabels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $userGrowth = collect(range(1,12))->map(fn($m)=>User::whereYear('created_at',now()->year)->whereMonth('created_at',$m)->count())->toArray();
        $applicationGrowth = collect(range(1,12))->map(fn($m)=>Application::whereYear('created_at',now()->year)->whereMonth('created_at',$m)->count())->toArray();
        return view('admin.dashboard', compact('stats','recentUsers','monthLabels','userGrowth','applicationGrowth'));
    }
}
