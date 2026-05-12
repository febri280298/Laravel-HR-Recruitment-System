<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\JobPosition;
use App\Services\RankingService;
use Illuminate\Http\Request;

class RankingController extends Controller
{
    protected RankingService $rankingService;
    public function __construct(RankingService $rankingService) { $this->rankingService = $rankingService; }

    public function index(Request $request)
    {
        $jobs = JobPosition::active()->get();
        $query = Application::with(['user.profile','user.education','user.experiences','user.skills','job'])
            ->whereNotIn('status',['withdrawn']);

        if ($request->job_id) $query->where('job_position_id',$request->job_id);
        if ($request->status) $query->where('status',$request->status);

        $rankings = $query->orderByDesc('ranking_score')->get();
        $scoreBreakdowns = [];
        foreach ($rankings as $app) {
            $scoreBreakdowns[$app->id] = $this->rankingService->getScoreBreakdown($app);
        }
        return view('hrd.ranking', compact('rankings','jobs','scoreBreakdowns'));
    }

    public function recalculate(Request $request)
    {
        $jobId = $request->job_id;
        if ($jobId) {
            $this->rankingService->calculateJobRankings($jobId);
        } else {
            $jobIds = Application::distinct()->pluck('job_position_id');
            foreach ($jobIds as $id) { $this->rankingService->calculateJobRankings($id); }
        }
        return back()->with('success','Ranking berhasil dihitung ulang!');
    }
}
