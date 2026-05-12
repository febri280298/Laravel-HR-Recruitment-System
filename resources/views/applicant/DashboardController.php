<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Interview;
use App\Models\MedicalCheckup;
use App\Models\Application;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $applications = $user->applications()
            ->with(['job.department','interviews.results','medicalCheckup'])
            ->latest()->take(10)->get();

        $stats = [
            'total_applications' => $user->applications()->count(),
            'pending'   => $user->applications()->whereIn('status',['applied','screening'])->count(),
            'interview' => $user->applications()->where('status','interview')->count(),
            'accepted'  => $user->applications()->whereIn('status',['offered','hired'])->count(),
        ];

        $upcomingInterviews = Interview::whereHas('application', fn($q) => $q->where('user_id', $user->id))
            ->where('scheduled_at', '>', now())
            ->orderBy('scheduled_at')
            ->take(3)
            ->with('application.job')
            ->get();

        $mcuSchedules = MedicalCheckup::whereHas('application', fn($q) => $q->where('user_id', $user->id))
            ->whereIn('status', ['scheduled','in_progress','completed'])
            ->with('application.job')
            ->orderBy('scheduled_date', 'desc')
            ->get();

        // Bangun data progress tracker per lamaran aktif
        $trackerData = $this->buildTrackerData($applications);

        $profileCompletion = $this->calculateCompletion($user);

        return view('applicant.dashboard', compact(
            'applications','stats','upcomingInterviews',
            'profileCompletion','mcuSchedules','trackerData'
        ));
    }

    private function buildTrackerData($applications): array
    {
        $result = [];
        foreach ($applications as $app) {
            if (in_array($app->status, ['withdrawn','rejected'])) continue;

            // Tentukan step aktif berdasarkan status + data nyata
            $steps = $this->resolveSteps($app);
            $result[] = [
                'application' => $app,
                'steps'       => $steps,
            ];
        }
        return $result;
    }

    private function resolveSteps($app): array
    {
        $status = $app->status;

        // HR Interview
        $hrInterview   = $app->interviews->where('interview_type','hr')->first();
        $hrDone        = $hrInterview && $hrInterview->status === 'completed';
        $hrPass        = $hrDone && optional($hrInterview->results->first())->recommendation === 'pass';
        $hrScheduled   = $hrInterview && $hrInterview->status === 'scheduled';

        // User Interview
        $userInterview = $app->interviews->where('interview_type','user')->first();
        $userDone      = $userInterview && $userInterview->status === 'completed';
        $userPass      = $userDone && optional($userInterview->results->first())->recommendation === 'pass';
        $userScheduled = $userInterview && $userInterview->status === 'scheduled';
        $hasUserIV     = $userInterview !== null;

        // MCU
        $mcu           = $app->medicalCheckup;
        $mcuScheduled  = $mcu && $mcu->status === 'scheduled';
        $mcuDone       = $mcu && $mcu->status === 'completed';
        $mcuPass       = $mcuDone && in_array($mcu->result, ['fit','fit_with_notes']);

        return [
            [
                'key'     => 'screening',
                'label'   => 'Screening',
                'icon'    => '📋',
                'state'   => in_array($status, ['applied']) ? 'active' :
                             ($status === 'screening' ? 'active' : 'done'),
                'detail'  => $status === 'applied' ? 'Menunggu review' :
                             ($status === 'screening' ? 'Sedang diseleksi' : 'Lolos ✓'),
            ],
            [
                'key'     => 'hr_interview',
                'label'   => 'HR Interview',
                'icon'    => '🧑‍💼',
                'state'   => !in_array($status, ['interview','assessment','offered','hired','mcu']) && !$hrInterview ? 'waiting' :
                             ($hrScheduled ? 'active' :
                             ($hrPass ? 'done' :
                             ($hrDone && !$hrPass ? 'fail' : 'active'))),
                'detail'  => !$hrInterview ? 'Menunggu jadwal' :
                             ($hrScheduled ? '📅 ' . \Carbon\Carbon::parse($hrInterview->scheduled_at)->format('d M Y, H:i') . ' WIB' :
                             ($hrPass ? 'Lulus ✓' :
                             ($hrDone ? 'Tidak lulus' : 'Dijadwalkan'))),
            ],
            [
                'key'     => 'user_interview',
                'label'   => 'User Interview',
                'icon'    => '👥',
                'state'   => !$hrPass ? 'waiting' :
                             (!$userInterview ? 'active' :
                             ($userScheduled ? 'active' :
                             ($userPass ? 'done' :
                             ($userDone ? 'fail' : 'active')))),
                'detail'  => !$hrPass ? 'Setelah HR lulus' :
                             (!$userInterview ? 'Menunggu penjadwalan' :
                             ($userScheduled ? '📅 ' . \Carbon\Carbon::parse($userInterview->scheduled_at)->format('d M Y, H:i') . ' WIB' :
                             ($userPass ? 'Lulus ✓' :
                             ($userDone ? 'Tidak lulus' : 'Dijadwalkan')))),
                'skip'    => !$hasUserIV && $hrPass && in_array($status,['assessment','offered','hired']),
            ],
            [
                'key'     => 'mcu',
                'label'   => 'Medical Check Up',
                'icon'    => '🏥',
                'state'   => !$hrPass ? 'waiting' :
                             (!$mcu ? 'active' :
                             ($mcuScheduled ? 'active' :
                             ($mcuPass ? 'done' :
                             ($mcuDone ? 'fail' : 'active')))),
                'detail'  => !$hrPass ? 'Setelah interview lulus' :
                             (!$mcu ? 'Menunggu jadwal' :
                             ($mcuScheduled ? '📅 ' . \Carbon\Carbon::parse($mcu->scheduled_date)->format('d M Y') . ' — ' . ($mcu->clinic_name ?? '') :
                             ($mcuPass ? 'Lulus ✓ — ' . ($mcu->clinic_name ?? '') :
                             ($mcuDone ? 'Tidak lulus MCU' : 'Dijadwalkan')))),
                'mcu_id'  => $mcu?->id,
                'can_download' => $mcu && in_array($mcu->status, ['scheduled','in_progress','completed']),
            ],
            [
                'key'     => 'assessment',
                'label'   => 'Assessment',
                'icon'    => '📊',
                'state'   => !$mcuPass ? 'waiting' :
                             ($status === 'assessment' ? 'active' :
                             (in_array($status,['offered','hired']) ? 'done' : 'waiting')),
                'detail'  => !$mcuPass ? 'Setelah MCU lulus' :
                             ($status === 'assessment' ? 'Sedang berlangsung' :
                             (in_array($status,['offered','hired']) ? 'Selesai ✓' : 'Menunggu')),
            ],
        ];
    }

    private function calculateCompletion($user): int {
        $items = [
            (bool)$user->nik,
            (bool)($user->profile->phone ?? null),
            (bool)($user->profile->birth_date ?? null),
            $user->education->count() > 0,
            $user->experiences->count() > 0,
            $user->skills->count() > 0,
            $user->documents->where('document_type','cv')->count() > 0,
        ];
        return round((collect($items)->filter()->count() / count($items)) * 100);
    }
}
