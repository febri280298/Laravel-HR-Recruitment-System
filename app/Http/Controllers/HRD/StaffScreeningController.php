<?php
namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Screening;
use App\Services\RankingService;
use Illuminate\Http\Request;

class StaffScreeningController extends Controller
{
    protected RankingService $rankingService;
    public function __construct(RankingService $rankingService) { $this->rankingService = $rankingService; }

    // Pre Screening - Staff (tampilkan lamaran untuk posisi staff)
    public function index(Request $request)
    {
        $query = Application::with(['user.profile','user.education','user.experiences','job.department','screenings'])
            ->whereHas('job', fn($q) => $q->where('position_type', 'staff'))
            ->where('status', 'applied');

        if ($request->job_id) $query->where('job_position_id', $request->job_id);
        // DataTables di view handle pagination — load semua sekaligus
        $applications = $query->latest()->get();

        return view('hrd.staff.screening', compact('applications'));
    }

    public function show(Application $application)
    {
        // Redirect ke halaman Pre Screening baru (modal review di sana)
        return redirect()->route('hrd.staff.screening-new')
            ->with('info', 'Gunakan tombol Review di halaman baru.');
    }

    public function submit(Request $request, Application $application)
    {
        $request->validate([
            'recommendation' => 'required|in:pass,fail,hold',
            'notes'          => 'nullable|string',
        ]);

        Screening::create([
            'application_id'  => $application->id,
            'screened_by'     => auth()->id(),
            'recommendation'  => $request->recommendation,
            'notes'           => $request->notes,
            'screened_at'     => now(),
        ]);

        if ($request->recommendation === 'pass') {
            $application->updateStatus('screening_passed', 'Lulus pre screening staff');
        } elseif ($request->recommendation === 'fail') {
            $application->updateStatus('rejected', 'Tidak lulus pre screening staff');
        }

        return redirect()->route('hrd.staff.screening')->with('success', 'Hasil screening disimpan!');
    }
}
