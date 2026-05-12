<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPosition;
use App\Services\RankingService;
use Illuminate\Http\Request;

class RankingController extends Controller
{
    private RankingService $rankingService;

    public function __construct(RankingService $rankingService)
    {
        $this->rankingService = $rankingService;
    }

    public function index()
    {
        $jobs = JobPosition::withCount(['applications' => fn($q) => $q->whereNotIn('status', ['withdrawn'])])
            ->with('department')
            ->orderByDesc('applicant_count')
            ->get();

        return view('hrd.ranking.index', compact('jobs'));
    }

    public function jobRanking(JobPosition $job)
    {
        $applications = Application::where('job_position_id', $job->id)
            ->whereNotIn('status', ['withdrawn'])
            ->with(['user.profile', 'user.education', 'user.experiences', 'user.skills'])
            ->orderByDesc('ranking_score')
            ->orderBy('ranking_position')
            ->paginate(20);

        return view('hrd.ranking.job', compact('job', 'applications'));
    }

    public function calculateRanking(Request $request)
    {
        $request->validate(['job_position_id' => 'required|exists:job_positions,id']);

        try {
            $this->rankingService->calculateJobRankings($request->job_position_id);
            $job = JobPosition::find($request->job_position_id);
            return response()->json([
                'success' => true,
                'message' => "Ranking untuk posisi {$job->title} berhasil dihitung.",
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function scoreBreakdown(Application $application)
    {
        $breakdown = $this->rankingService->getScoreBreakdown($application);
        return response()->json(['success' => true, 'data' => $breakdown]);
    }
}
