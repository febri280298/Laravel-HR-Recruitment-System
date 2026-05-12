<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Screening;
use App\Models\ActivityLog;
use App\Services\RankingService;
use Illuminate\Http\Request;

class ScreeningController extends Controller
{
    protected RankingService $rankingService;
    public function __construct(RankingService $rankingService) { $this->rankingService = $rankingService; }

    public function index(Request $request)
    {
        $query = Application::with(['user.profile','user.education','user.experiences','job.department','screenings'])
            ->where('status','applied');
        if ($request->job_id) $query->where('job_position_id',$request->job_id);
        $applications = $query->latest()->paginate(15);
        return view('hrd.screening.index', compact('applications'));
    }

    public function show(Application $application)
    {
        $application->load(['user.profile','user.education','user.experiences','user.skills','user.documents','job.requirements','job.skills','screenings.notes']);
        $scoreBreakdown = $this->rankingService->getScoreBreakdown($application);
        return view('hrd.screening.show', compact('application','scoreBreakdown'));
    }

    public function submit(Request $request, Application $application)
    {
        $request->validate(['result'=>'required|in:passed,failed,on_hold','notes'=>'nullable|string']);
        Screening::create([
            'application_id' => $application->id,
            'screened_by' => auth()->id(),
            'result' => $request->result,
            'notes' => $request->notes,
            'score' => $request->score,
        ]);
        if ($request->result === 'passed') {
            $application->update(['status' => 'interview']);
            $this->rankingService->calculateJobRankings($application->job_position_id);
        } elseif ($request->result === 'failed') {
            $application->update(['status' => 'rejected']);
        }
        ActivityLog::create(['user_id'=>auth()->id(),'action'=>'screening','description'=>"Screening {$request->result} untuk ".$application->user->name]);
        return back()->with('success','Hasil screening berhasil disimpan!');
    }
}
