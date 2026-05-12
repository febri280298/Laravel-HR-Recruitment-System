<?php
namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\PsikotestPackage;
use App\Models\PsikotestSession;
use App\Models\Application;
use Illuminate\Http\Request;

class PsikotestController extends Controller
{
    public function index() {
        $sessions  = PsikotestSession::with(['application.user','application.job','package'])
            ->latest()->paginate(20);
        $packages  = PsikotestPackage::where('is_active',true)->get();
        $readyApps = Application::with(['user','job'])
            ->where('status','interview')   // sudah lulus semua interview
            ->whereHas('interviews', fn($q) =>
                $q->where('interview_type','user')->where('status','completed')
                  ->whereHas('results', fn($r) => $r->where('recommendation','pass'))
            )
            ->whereDoesntHave('psikotestSessions')
            ->get();
        return view('hrd.psikotest.index', compact('sessions','packages','readyApps'));
    }

    // Assign test ke kandidat
    public function assign(Request $request) {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'package_id'     => 'required|exists:psikotest_packages,id',
            'expires_at'     => 'required|date|after:now',
        ]);

        PsikotestSession::create([
            'application_id' => $request->application_id,
            'package_id'     => $request->package_id,
            'assigned_by'    => auth()->id(),
            'status'         => 'pending',
            'expires_at'     => $request->expires_at,
        ]);

        return back()->with('success', 'Psikotest berhasil di-assign ke kandidat!');
    }

    // Input hasil manual (untuk essay / review)
    public function updateResult(Request $request, PsikotestSession $session) {
        $request->validate([
            'score'  => 'required|integer|min:0|max:100',
            'result' => 'required|in:pass,fail',
            'notes'  => 'nullable|string',
        ]);

        $pass = $session->package->passing_score;
        $session->update([
            'score'  => $request->score,
            'result' => $request->result,
            'notes'  => $request->notes,
            'status' => 'completed',
        ]);

        if ($request->result === 'pass') {
            $session->application->updateStatus('assessment', 'Lulus psikotest CBT (skor: '.$request->score.')');
        } elseif ($request->result === 'fail') {
            $session->application->updateStatus('rejected', 'Tidak lulus psikotest CBT (skor: '.$request->score.')');
        }

        return back()->with('success', 'Hasil psikotest disimpan!');
    }

    // Detail sesi + jawaban
    public function show(PsikotestSession $session) {
        $session->load(['application.user','package','answers.question']);
        return view('hrd.psikotest.show', compact('session'));
    }
}
