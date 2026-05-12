<?php

namespace App\Http\Controllers;

use App\Models\PsikotestSession;
use App\Models\ProctorSnapshot;
use App\Models\ProctorActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProctorController extends Controller
{
    // ── Kandidat: simpan snapshot webcam ──────────────────────
    public function storeSnapshot(Request $request, PsikotestSession $session)
    {
        $this->authorizeCandidate($session);

        $request->validate(['image' => 'required|string|max:200000']);

        $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->image));
        if (! $imageData) {
            return response()->json(['error' => 'Invalid image'], 422);
        }

        $dir  = "proctor-snapshots/{$session->id}";
        $name = now()->format('Ymd_His') . '_' . uniqid() . '.jpg';
        Storage::disk('public')->put("{$dir}/{$name}", $imageData);

        $snap = ProctorSnapshot::create([
            'session_id'    => $session->id,
            'image_path'    => "{$dir}/{$name}",
            'face_detected' => null,
        ]);

        return response()->json(['ok' => true, 'id' => $snap->id]);
    }

    // ── Kandidat: log aktivitas (tab switch, dll) ────────────
    public function storeActivity(Request $request, PsikotestSession $session)
    {
        $this->authorizeCandidate($session);

        $request->validate([
            'event_type' => 'required|string|max:30',
            'metadata'   => 'nullable|array',
        ]);

        $log = ProctorActivityLog::create([
            'session_id' => $session->id,
            'event_type' => $request->event_type,
            'metadata'   => $request->metadata,
        ]);

        $violations = [
            'tab_hidden', 'window_blur', 'copy_attempt',
            'paste_attempt', 'devtools_open', 'screenshot_attempt',
        ];
        if (in_array($request->event_type, $violations)) {
            DB::table('psikotest_sessions')
                ->where('id', $session->id)
                ->increment('violation_count');
        }

        return response()->json(['ok' => true, 'id' => $log->id]);
    }

    // ── Kandidat: consent kamera ─────────────────────────────
    public function grantConsent(Request $request, PsikotestSession $session)
    {
        $this->authorizeCandidate($session);

        $session->update([
            'camera_consent'    => true,
            'camera_consent_at' => now(),
        ]);

        ProctorActivityLog::create([
            'session_id' => $session->id,
            'event_type' => 'exam_started',
            'metadata'   => ['consent' => true, 'user_agent' => $request->userAgent()],
        ]);

        return response()->json(['ok' => true]);
    }

    // ── HRD: Dashboard monitor ───────────────────────────────
    public function monitorDashboard()
    {
        $this->authorizeHRD();

        // Hanya sesi yg BENAR-BENAR sedang berjalan:
        // - status = in_progress (kandidat sedang mengerjakan)
        // - belum expired
        $activeSessions = PsikotestSession::with(['application.user.profile', 'application.job.company', 'package'])
            ->where('status', 'in_progress')
            ->where(fn($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()))
            ->latest('started_at')
            ->get()
            ->map(function ($s) {
                $latestSnap = $s->snapshots()->latest('created_at')->first();
                $posType    = $s->application?->job?->position_type;
                return [
                    'session'         => $s,
                    'user'            => $s->application->user,
                    'job'             => $s->application->job,
                    'package'         => $s->package,
                    'is_staff'        => $posType === 'staff',
                    'position_type'   => $posType,
                    'latest_snapshot' => $latestSnap ? asset('storage/' . $latestSnap->image_path) : null,
                    'snapshot_count'  => $s->snapshots()->count(),
                    'violation_count' => $s->violation_count,
                    'started_at'      => $s->started_at,
                    'expires_at'      => $s->expires_at,
                    'camera_consent'  => $s->camera_consent,
                ];
            });

        // Stats untuk header
        $stats = [
            'total'     => $activeSessions->count(),
            'staff'     => $activeSessions->where('is_staff', true)->count(),
            'non_staff' => $activeSessions->where('is_staff', false)->count(),
        ];

        return view('hrd.psikotest.monitor', compact('activeSessions', 'stats'));
    }

    // ── HRD: JSON data untuk auto-refresh ────────────────────
    public function monitorActiveJson()
    {
        $this->authorizeHRD();

        $data = PsikotestSession::with(['application.user', 'application.job'])
            ->where('status', 'in_progress')
            ->where(fn($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()))
            ->get()
            ->map(function ($s) {
                $snap = $s->snapshots()->latest('created_at')->first();
                return [
                    'session_id'      => $s->id,
                    'name'            => $s->application->user->name,
                    'job'             => $s->application->job->title ?? '-',
                    'is_staff'        => ($s->application?->job?->position_type === 'staff'),
                    'status'          => $s->status,
                    'violation_count' => $s->violation_count,
                    'snapshot_url'    => $snap ? asset('storage/' . $snap->image_path) : null,
                    'snapshot_count'  => $s->snapshots()->count(),
                    'camera_consent'  => $s->camera_consent,
                    'started_at'     => $s->started_at?->format('H:i'),
                    'expires_at'     => $s->expires_at?->format('H:i'),
                ];
            });

        return response()->json($data);
    }

    // ── HRD: Timeline detail per session ─────────────────────
    public function sessionTimeline(PsikotestSession $session)
    {
        $this->authorizeHRD();

        $snapshots = $session->snapshots()
            ->orderBy('created_at')
            ->get()
            ->map(fn ($s) => [
                'id'    => $s->id,
                'url'   => asset('storage/' . $s->image_path),
                'time'  => $s->created_at->format('H:i:s'),
                'face'  => $s->face_detected,
            ]);

        $logs = $session->activityLogs()
            ->orderBy('created_at')
            ->get()
            ->map(fn ($l) => [
                'id'         => $l->id,
                'event'      => $l->event_type,
                'time'       => $l->created_at->format('H:i:s'),
                'violation'  => $l->isViolation(),
                'metadata'   => $l->metadata,
            ]);

        return response()->json([
            'session_id'      => $session->id,
            'violation_count' => $session->violation_count,
            'snapshots'       => $snapshots,
            'logs'            => $logs,
        ]);
    }

    // ── Authorization helpers ────────────────────────────────

    private function authorizeCandidate(PsikotestSession $session): void
    {
        abort_unless(
            $session->application && $session->application->user_id === auth()->id(),
            403, 'Sesi psikotest ini bukan milik Anda.'
        );
    }

    private function authorizeHRD(): void
    {
        $role = auth()->user()->role->slug ?? '';
        abort_unless(in_array($role, ['hrd', 'admin', 'super_admin']), 403);
    }
}
