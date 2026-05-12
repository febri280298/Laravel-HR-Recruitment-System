<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Mail\InterviewScheduled;
use App\Models\Application;
use App\Models\Interview;
use App\Models\InterviewResult;
use App\Models\ActivityLog;
use App\Models\User;
use App\Services\RankingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class InterviewController extends Controller
{
    protected RankingService $rankingService;
    public function __construct(RankingService $rankingService)
    {
        $this->rankingService = $rankingService;
    }

    public function index()
    {
        // Panel KIRI: belum punya HR interview sama sekali
        $readyForHR = Application::with(['user','job'])
            ->where('status','interview')
            ->whereDoesntHave('interviews', fn($q) =>
                $q->where('interview_type','hr')
                  ->whereIn('status',['scheduled','completed'])
            )
            ->get();

        // Panel KANAN: sudah lulus HR interview, belum punya User interview
        $readyForUser = Application::with(['user','job'])
            ->where('status','interview')
            ->whereHas('interviews', fn($q) =>
                $q->where('interview_type','hr')
                  ->where('status','completed')
                  ->whereHas('results', fn($r) =>
                      $r->where('recommendation','pass')
                  )
            )
            ->whereDoesntHave('interviews', fn($q) =>
                $q->where('interview_type','user')
                  ->whereIn('status',['scheduled','completed'])
            )
            ->get();

        // TABEL: semua aplikasi yang sudah punya minimal 1 interview
        // Load kedua interview (HR & User) sekaligus
        $activeApplications = Application::with([
                'user',
                'job.department',
                'interviews' => fn($q) => $q->with('results')->orderBy('interview_type','asc'),
            ])
            ->where('status','interview')
            ->whereHas('interviews')
            ->latest()
            ->get();

        return view('hrd.interview.index', compact(
            'readyForHR',
            'readyForUser',
            'activeApplications'
        ));
    }

    // ── Jadwalkan HR Interview ──
    public function schedule(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'scheduled_at'   => 'required|date|after:now',
            'interview_type' => 'required|in:hr',
            'location'       => 'nullable|string|max:255',
            'send_email'     => 'nullable',
        ]);

        $iv = Interview::create([
            'application_id' => $request->application_id,
            'scheduled_at'   => $request->scheduled_at,
            'interview_type' => 'hr',
            'location'       => $request->location,
            'notes'          => $request->notes,
            'status'         => 'scheduled',
        ]);

        $application = Application::find($request->application_id);

        $emailStatus = '';
        if ($request->boolean('send_email') && $application->user->email) {
            try {
                Mail::to($application->user->email)
                    ->send(new InterviewScheduled($iv->load('application.user','application.job')));
                $emailStatus = ' ✅ Email dikirim ke ' . $application->user->email;
            } catch (\Exception $e) {
                Log::error('Email gagal: ' . $e->getMessage());
                $emailStatus = ' ⚠️ Email gagal.';
            }
        }

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'schedule_interview',
            'description' => 'HR Interview dijadwalkan untuk ' . ($application->user->name ?? '-'),
            'icon'        => 'bi-calendar-check',
        ]);

        return back()->with('success', 'HR Interview berhasil dijadwalkan!' . $emailStatus);
    }

    // ── Jadwalkan User Interview ──
    public function scheduleUser(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'scheduled_at'   => 'required|date|after:now',
            'location'       => 'nullable|string|max:255',
            'send_email'     => 'nullable',
        ]);

        $iv = Interview::create([
            'application_id' => $request->application_id,
            'scheduled_at'   => $request->scheduled_at,
            'interview_type' => 'user',
            'location'       => $request->location,
            'notes'          => $request->notes,
            'status'         => 'scheduled',
        ]);

        $application = Application::find($request->application_id);

        $emailStatus = '';
        if ($request->boolean('send_email') && $application->user->email) {
            try {
                Mail::to($application->user->email)
                    ->send(new InterviewScheduled($iv->load('application.user','application.job')));
                $emailStatus = ' ✅ Email dikirim ke ' . $application->user->email;
            } catch (\Exception $e) {
                $emailStatus = ' ⚠️ Email gagal.';
            }
        }

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'schedule_user_interview',
            'description' => 'User Interview dijadwalkan untuk ' . ($application->user->name ?? '-'),
            'icon'        => 'bi-calendar-check',
        ]);

        return back()->with('success', 'User Interview berhasil dijadwalkan!' . $emailStatus);
    }

    // ── Input Hasil Interview (HR atau User) ──
    public function result(Request $request, Interview $interview)
    {
        $request->validate([
            'recommendation' => 'required|in:pass,fail,hold',
            'total_score'    => 'required|numeric|min:0|max:100',
            'notes'          => 'nullable|string',
        ]);

        // Hapus hasil lama, simpan yang baru
        $interview->results()->delete();

        InterviewResult::create([
            'interview_id'        => $interview->id,
            'interviewer_id'      => auth()->id(),
            'total_score'         => $request->total_score,
            'recommendation'      => $request->recommendation,
            'notes'               => $request->notes,
            'communication_score' => $request->communication_score ?? 0,
            'technical_score'     => $request->technical_score ?? 0,
            'attitude_score'      => $request->attitude_score ?? 0,
        ]);

        $interview->update(['status' => 'completed']);

        $app  = $interview->application;
        $type = $interview->interview_type; // 'hr' | 'user'

        if ($request->recommendation === 'pass') {
            if ($type === 'hr') {
                // Lulus HR → masuk panel User Interview (status tetap 'interview')
                // Tidak ubah status, kandidat akan muncul di panel readyForUser
            } elseif ($type === 'user') {
                // Lulus User → siap MCU (status tetap 'interview', tunggu HRD jadwalkan MCU)
                // Controller MCU yang akan update status saat MCU dijadwalkan
            }
        } elseif ($request->recommendation === 'fail') {
            $app->updateStatus('rejected',
                'Tidak lulus ' . strtoupper($type) . ' Interview (skor: ' . $request->total_score . ')'
            );
        }
        // hold → tidak ubah status

        $this->rankingService->calculateJobRankings($app->job_position_id);

        return back()->with('success',
            'Hasil ' . strtoupper($type) . ' Interview ' . $app->user->name . ' berhasil disimpan!'
        );
    }
}
