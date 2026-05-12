<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\JobPosition;
use App\Models\Interview;
use App\Models\ActivityLog;
use App\Models\Company;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        // ── Core Stats ──
        $stats = [
            'total_applicants'     => Application::count(),
            'active_jobs'          => JobPosition::where('status','active')->count(),
            'pending_screening'    => Application::where('status','applied')->count(),
            'scheduled_interviews' => Interview::where('status','scheduled')->count(),
            'hired_this_month'     => Application::where('status','hired')
                                        ->whereMonth('updated_at',$now->month)
                                        ->whereYear('updated_at',$now->year)->count(),
            'conversion_rate'      => $this->getConversionRate(),
            // Pipeline counts
            'screened'   => Application::whereIn('status',['screening','interview','assessment','offered','hired','staff_medical','staff_contract','offering','offering_accepted'])->count(),
            'interviewed'=> Application::whereIn('status',['interview','assessment','offered','hired','staff_medical','staff_contract','offering','offering_accepted'])->count(),
            'assessed'   => Application::whereIn('status',['assessment','offered','hired','staff_medical','staff_contract','offering','offering_accepted'])->count(),
            'offered'    => Application::whereIn('status',['offered','hired','offering','offering_accepted','staff_contract'])->count(),
            'hired'      => Application::where('status','hired')->count(),
            // Extra
            'new_today'  => Application::whereDate('created_at', today())->count(),
            'this_week'  => Application::whereBetween('created_at', [$now->startOfWeek(), $now->copy()->endOfWeek()])->count(),
        ];

        // ── Top Candidates ──
        $topCandidates = Application::with(['user.profile','job.company','job.department'])
            ->whereNotNull('ranking_score')
            ->orderByDesc('ranking_score')
            ->take(6)->get();

        // ── Today Interviews ──
        $todayInterviews = Interview::with(['application.user','application.job.company','panels.user'])
            ->whereDate('scheduled_at', today())
            ->orderBy('scheduled_at')->get();

        // ── Recent Activities ──
        $recentActivities = ActivityLog::with('user')
            ->latest()->take(6)->get();

        // ── Monthly Chart Data ──
        $monthlyData  = $this->getMonthlyData();
        $monthlyHired = $this->getMonthlyHired();

        // ── Deadline Approaching (≤14 hari) ──
        $deadlineJobs = JobPosition::with('company','department')
            ->where('status','active')
            ->whereNotNull('close_date')
            ->whereBetween('close_date', [today(), today()->addDays(14)])
            ->orderBy('close_date')
            ->take(5)->get();

        // ── Status Distribution ──
        $statusDist = Application::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total','status')
            ->toArray();

        // ── Per-company stats ──
        $companyStats = Company::withCount(['jobPositions as active_jobs' => fn($q) => $q->where('status','active')])
            ->where('is_active',true)
            ->get()
            ->map(function($co) {
                // Hitung total pelamar via job positions
                $co->applications_count = \App\Models\Application::whereIn(
                    'job_position_id',
                    \App\Models\JobPosition::where('company_id', $co->id)->pluck('id')
                )->count();
                return $co;
            });

        // ── New applicants last 7 days (sparkline) ──
        $last7 = collect(range(6,0))->map(fn($d) =>
            Application::whereDate('created_at', today()->subDays($d))->count()
        )->toArray();

        return view('hrd.dashboard', compact(
            'stats','topCandidates','todayInterviews','recentActivities',
            'monthlyData','monthlyHired','deadlineJobs','statusDist',
            'companyStats','last7'
        ));
    }

    private function getConversionRate(): int {
        $total = Application::count();
        $hired = Application::where('status','hired')->count();
        return $total > 0 ? round(($hired/$total)*100) : 0;
    }

    private function getMonthlyData(): array {
        return collect(range(1,12))->map(fn($m) =>
            Application::whereYear('created_at',now()->year)->whereMonth('created_at',$m)->count()
        )->toArray();
    }

    private function getMonthlyHired(): array {
        return collect(range(1,12))->map(fn($m) =>
            Application::where('status','hired')->whereYear('updated_at',now()->year)->whereMonth('updated_at',$m)->count()
        )->toArray();
    }
}