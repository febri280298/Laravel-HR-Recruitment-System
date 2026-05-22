<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\JobPosition;
use App\Models\Application;
use App\Services\RankingService;
use Illuminate\Http\Request;

class JobController extends Controller
{
    protected RankingService $rankingService;
    public function __construct(RankingService $rankingService) { $this->rankingService = $rankingService; }

    public function index(Request $request) {
        $query = JobPosition::active()->with(['department','category','company']);
        if ($request->search) $query->where('title','like','%'.$request->search.'%');
        if ($request->work_type) $query->where('work_type',$request->work_type);
        if ($request->position_type) $query->where('position_type',$request->position_type);
        if ($request->company_id) $query->where('company_id',$request->company_id);
        $jobs = $query->latest()->paginate(12);
        $companies = \App\Models\Company::where('is_active',true)->get();
        $profileCompletion = auth()->user()?->profileCompletion() ?? 0;
        return view('applicant.jobs.index', compact('jobs','companies','profileCompletion'));
    }

    public function show(JobPosition $job) {
        $job->load(['department','category','requirements','skills']);
        $alreadyApplied = Application::where('user_id',auth()->id())->where('job_position_id',$job->id)->exists();
        return view('applicant.jobs.show', compact('job','alreadyApplied'));
    }

    public function apply(Request $request, JobPosition $job) {
        // License checkpoint — block submit lamaran kalau trial habis.
        \App\Support\LicenseGuard::enforce('Submit Lamaran');
        if (!$job->is_active) return back()->with('error','Lowongan sudah ditutup!');

        // Gate: kandidat harus lengkapi minimal 50% profil sebelum boleh apply
        $completion = auth()->user()->profileCompletion();
        if ($completion < 50) {
            return back()->with('error','Lengkapi profil minimal 50% dulu sebelum melamar.')
                ->with('cv_incomplete', $completion);
        }

        // Atomic: firstOrCreate cegah race condition (klik 2x cepat / parallel request).
        // Dilindungi unique constraint (user_id, job_position_id) di DB.
        try {
            $application = Application::firstOrCreate(
                ['user_id' => auth()->id(), 'job_position_id' => $job->id],
                [
                    'cover_letter' => $request->cover_letter,
                    'status'       => 'applied',
                    'applied_at'   => now(),
                ]
            );
        } catch (\Illuminate\Database\QueryException $e) {
            // Fallback kalau race terjadi PERSIS di antara firstOrCreate-internal-check & insert
            if ($e->errorInfo[1] ?? null === 1062) {
                return back()->with('error','Anda sudah melamar posisi ini!');
            }
            throw $e;
        }

        if (!$application->wasRecentlyCreated) {
            return back()->with('error','Anda sudah melamar posisi ini!');
        }

        $this->rankingService->calculateJobRankings($job->id);
        // Redirect kembali ke daftar lowongan supaya modal sukses muncul.
        // Kalau request datang dari /applications/* page, tetap arahkan ke applications.
        $back = url()->previous();
        if (str_contains($back, '/applicant/applications')) {
            return redirect()->route('applicant.applications')->with('success','Lamaran berhasil dikirim!');
        }
        return redirect()->route('applicant.jobs')->with('success','Lamaran berhasil dikirim!');
    }

    public function applications() {
        $applications = auth()->user()->applications()->with(['job.department'])->latest()->paginate(10);
        return view('applicant.applications', compact('applications'));
    }

    public function applicationDetail(Application $application) {
        abort_unless($application->user_id === auth()->id(), 403);
        $application->load(['job.department','job.company','statusLogs','interviews','hiring']);
        return view('applicant.application-detail', compact('application'));
    }

    /**
     * Kandidat respon offering dari halaman detail lamaran.
     * Status sebelumnya harus `offering` & hiring->status = 'pending'.
     */
    public function respondOffering(Request $request, Application $application)
    {
        abort_unless($application->user_id === auth()->id(), 403);

        $request->validate([
            'response' => 'required|in:accepted,rejected',
            'notes'    => 'nullable|string|max:500',
        ]);

        if ($application->status !== 'offering' || ! $application->hiring) {
            return back()->with('error', 'Tawaran sudah pernah Anda respon atau tidak tersedia.');
        }

        $hiring = $application->hiring;
        if ($hiring->status !== 'pending') {
            return back()->with('error', 'Tawaran sudah direspon sebelumnya.');
        }

        // Cek deadline
        if ($hiring->offering_expires && \Carbon\Carbon::parse($hiring->offering_expires)->isPast()) {
            return back()->with('error', 'Tawaran sudah melewati batas konfirmasi.');
        }

        if ($request->response === 'accepted') {
            $hiring->update(['status' => 'accepted', 'notes' => $request->notes]);
            $application->updateStatus('offering_accepted', 'Kandidat MENERIMA tawaran (via halaman lamaran)');
            return back()->with('success', '🎉 Anda telah MENERIMA tawaran kerja. Tim HRD akan menghubungi Anda untuk penerbitan kontrak.');
        }

        $hiring->update(['status' => 'rejected', 'notes' => $request->notes]);
        $application->updateStatus('withdrawn', 'Kandidat MENOLAK tawaran (via halaman lamaran)' . ($request->notes ? ' — ' . $request->notes : ''));
        return back()->with('success', 'Respon penolakan tawaran tercatat. Terima kasih atas waktu Anda.');
    }
}
