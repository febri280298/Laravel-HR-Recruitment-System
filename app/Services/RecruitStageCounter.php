<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Hitung jumlah aplikasi yang "belum diproses" (pending) di tiap tahap
 * untuk top-bar menu Proses Rekrutmen.
 *
 * Hasil di-cache 30 detik agar tidak hit DB tiap page-load.
 */
class RecruitStageCounter
{
    /**
     * Return array dengan key yang sama dengan route name tiap step:
     *   ['hrd.nonstaff.doc-screening' => 12, 'hrd.staff.screening-new' => 5, ...]
     *
     * Plus 'total_nonstaff', 'total_staff', 'total' agar bisa pasang badge di tombol parent.
     */
    public static function counts(): array
    {
        return Cache::remember('recruit_stage_pending_counts', 30, fn() => self::compute());
    }

    /**
     * Bersihkan cache — panggil setelah perubahan status aplikasi.
     */
    public static function flush(): void
    {
        Cache::forget('recruit_stage_pending_counts');
    }

    private static function compute(): array
    {
        // Single query: count applications grouped by (position_type, status)
        $rows = DB::table('applications')
            ->join('job_positions', 'applications.job_position_id', '=', 'job_positions.id')
            ->selectRaw('job_positions.position_type as ptype, applications.status as status, COUNT(*) as total')
            ->groupBy('job_positions.position_type', 'applications.status')
            ->get();

        // Bucket per (ptype, status)
        $by = [];
        foreach ($rows as $r) {
            $by[$r->ptype][$r->status] = (int) $r->total;
        }

        // Helper untuk sum status set
        $sum = function (string $ptype, array $statuses) use ($by): int {
            $sum = 0;
            foreach ($statuses as $s) $sum += $by[$ptype][$s] ?? 0;
            return $sum;
        };

        // ── NON-STAFF stages ──
        $nonStaff = [
            'hrd.nonstaff.doc-screening'  => $sum('non_staff', ['applied','doc_screening']),
            'hrd.nonstaff.psikotest'      => $sum('non_staff', ['psikotest']),
            'hrd.nonstaff.interview-user' => $sum('non_staff', ['pre_interview_passed','interview_user']),
            'hrd.nonstaff.interview'      => $sum('non_staff', ['interview_user_passed','pre_interview','interview_hr']),
            'hrd.nonstaff.medical'        => $sum('non_staff', ['medical']),
            'hrd.nonstaff.contract'       => $sum('non_staff', ['medical_passed','offering','offered']),
        ];

        // ── STAFF stages ──
        $staff = [
            'hrd.staff.screening-new' => $sum('staff', ['applied','screening']),
            'hrd.staff.interview'     => $sum('staff', ['screening_passed','interview_user','interview_hr']),
            'hrd.staff.assessment'    => $sum('staff', ['assessment']),
            // assessment_passed = sudah lulus assessment, siap dijadwalkan MCU → masuk badge medical
            'hrd.staff.medical'       => $sum('staff', ['assessment_passed','staff_medical']),
            // offering page hanya tampilkan staff_medical_passed (lihat offeringIndex)
            'hrd.staff.offering'      => $sum('staff', ['staff_medical_passed']),
            'hrd.staff.contract'      => $sum('staff', ['offering','offering_accepted','staff_contract']),
        ];

        $totalNon  = array_sum($nonStaff);
        $totalSta  = array_sum($staff);

        return array_merge(
            $nonStaff,
            $staff,
            [
                'total_nonstaff' => $totalNon,
                'total_staff'    => $totalSta,
                'total'          => $totalNon + $totalSta,
            ]
        );
    }
}
