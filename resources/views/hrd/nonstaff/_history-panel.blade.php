{{-- ═══════════════════════════════════════════════════════
     _history-panel.blade.php — Rekapan Lolos & Tidak Lolos per Tahap
     + Filter Tanggal (default: hari ini)

     Dari controller kirim: $history, $failed, $dateFrom, $dateTo,
     Di @include kirim: $stageLabel, $stageType
═══════════════════════════════════════════════════════ --}}

@php
    $stageLabel   = $stageLabel ?? 'Tahap Ini';
    $stageType    = $stageType  ?? 'screening';
    $totalHistory = $history->count() ?? 0;
    $totalFailed  = $failed->count()  ?? 0;
    $dfFrom       = isset($dateFrom) ? $dateFrom->format('Y-m-d') : now()->startOfMonth()->format('Y-m-d');
    $dfTo         = isset($dateTo)   ? $dateTo->format('Y-m-d')   : now()->format('Y-m-d');
    $isFiltered   = $dfFrom !== now()->startOfMonth()->format('Y-m-d') || $dfTo !== now()->format('Y-m-d');
    $periodLabel  = \Carbon\Carbon::parse($dfFrom)->locale('id')->isoFormat('D MMM') . ' – ' . \Carbon\Carbon::parse($dfTo)->locale('id')->isoFormat('D MMM YYYY');

    // Email kumpulan di rekapan HANYA untuk Screening Dokumen.
    // Untuk Pre Interview & Interview User, fitur email pindah ke tabel "Jadwal" (lihat 2-pre-interview & 3-interview-user).
    $emailStageKey = match ($stageType) {
        'screening' => 'doc_screening',
        default     => null,
    };
    $emailEnabled = $emailStageKey !== null;
    $emailEventKey = match ($emailStageKey) {
        'doc_screening' => 'ns_doc_screening_passed',
        default         => null,
    };
    $defaultSubject = match ($emailStageKey) {
        'doc_screening' => '🎉 Selamat — Anda Lolos Screening Dokumen',
        default         => 'Pemberitahuan Status Lamaran',
    };

    // Body default dari WaNotificationTemplate (kelola via Admin → WA Blast → Template)
    $defaultBody = '';
    $templateName = '';
    if ($emailEventKey) {
        $tpl = \App\Models\WaNotificationTemplate::where('event', $emailEventKey)->first();
        $defaultBody  = $tpl?->body ?? '';
        $templateName = $tpl?->name ?? '';
    }

    // ═══ Build AG Grid data — flatten history & failed ═══
    $companyColors = [
        'BTC' => ['#1D4ED8','#DBEAFE'],   // blue
        'BTP' => ['#059669','#D1FAE5'],   // green
        'RIM' => ['#7C3AED','#EDE9FE'],   // purple
        'BTI' => ['#EA580C','#FED7AA'],   // orange
        'BMI' => ['#0891B2','#CFFAFE'],   // cyan
        'BMS' => ['#DB2777','#FCE7F3'],   // pink
    ];
    $statusColors = [
        'doc_screening_passed'  => ['#D1FAE5','#059669','Lulus → Pre Interview'],
        'pre_interview_passed'  => ['#D1FAE5','#059669','Lulus → Interview User'],
        'interview_user_passed' => ['#D1FAE5','#059669','Lulus → Psikotest'],
        'psikotest_passed'      => ['#D1FAE5','#059669','Lulus → Interview HR'],
        'interview_passed'      => ['#D1FAE5','#059669','Lulus → MCU'],
        'medical_passed'        => ['#D1FAE5','#059669','Lulus → Kontrak'],
        'doc_screening'         => ['#FEF3C7','#D97706','Hold'],
        'rejected'              => ['#FEE2E2','#DC2626','Ditolak'],
        'hired'                 => ['#D1FAE5','#059669','Diterima'],
    ];

    $stageDetail = function($app) use ($stageType) {
        return match($stageType) {
            'screening'      => $app->screenings->first(),
            'interview'      => $app->interviews->where('interview_type','pre_screening')->first(),
            'interview_user' => $app->interviews->where('interview_type','user')->first(),
            'interview_hr'   => $app->interviews->where('interview_type','hr')->first(),
            'psikotest'      => $app->psikotestSessions->first(),
            'medical'        => $app->medicalCheckup,
            default          => null,
        };
    };

    $historyData = $history->map(function($app) use ($stageType, $emailEnabled, $companyColors, $statusColors, $stageDetail) {
        $detail = $stageDetail($app);
        $coCode = $app->job?->company?->code;
        $coCol  = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
        $sc     = $statusColors[$app->status] ?? ['#F1F5F9','#64748B', ucfirst(str_replace('_',' ', $app->status))];

        // Email status (cuma untuk stage dgn email feature)
        $emailSentAt = null; $emailSentTo = null;
        if ($emailEnabled) {
            if ($stageType === 'screening' && $detail) {
                $emailSentAt = $detail->pass_email_sent_at ?? null;
                $emailSentTo = $detail->pass_email_sent_to ?? null;
            } elseif (in_array($stageType, ['interview','interview_hr']) && $detail) {
                $res = $detail->results?->first();
                $emailSentAt = $res?->pass_email_sent_at ?? null;
                $emailSentTo = $res?->pass_email_sent_to ?? null;
            }
        }

        $row = [
            'id'            => $app->id,
            'name'          => $app->user->name,
            'email'         => $app->user->email ?? '',
            'nik'           => $app->user->nik ?? '-',
            'initial'       => mb_substr($app->user->name, 0, 1),
            'job_title'     => $app->job?->title ?? '-',
            'job_company'   => $app->job?->company?->name ?? '',
            'company_code'  => $coCode,
            'company_fg'    => $coCol[0],
            'company_bg'    => $coCol[1],
            'status_text'   => $sc[2],
            'status_bg'     => $sc[0],
            'status_fg'     => $sc[1],
            'processed_date'=> $app->updated_at->format('d M Y'),
            'processed_iso' => $app->updated_at->toIso8601String(),
            'email_sent_at' => $emailSentAt ? \Carbon\Carbon::parse($emailSentAt)->format('d M Y H:i') : null,
            'email_sent_to' => $emailSentTo,
        ];

        // Stage-specific fields
        if ($stageType === 'screening') {
            $row['detail_result'] = $detail?->result;
            $row['detail_score']  = $detail?->score ?? '-';
            $row['detail_notes']  = Str::limit($detail?->notes ?? '-', 60);
        } elseif (in_array($stageType, ['interview','interview_user','interview_hr'])) {
            $row['detail_scheduled'] = $detail?->scheduled_at ? \Carbon\Carbon::parse($detail->scheduled_at)->format('d M Y H:i') : '-';
            $row['detail_result']    = $detail?->results?->first()?->recommendation;
            $row['detail_score']     = $detail?->results?->first()?->total_score ?? '-';
            $row['detail_notes']     = Str::limit($detail?->results?->first()?->notes ?? '-', 55);
        } elseif ($stageType === 'psikotest') {
            $row['detail_package'] = $detail?->package?->title ?? '-';
            $row['detail_result']  = $detail?->result;
            $row['detail_score']   = $detail?->score ?? '-';
        } elseif ($stageType === 'medical') {
            $row['detail_clinic']    = $detail?->clinic_name ?? '-';
            $row['detail_scheduled'] = $detail?->scheduled_date ? \Carbon\Carbon::parse($detail->scheduled_date)->format('d M Y') : '-';
            $row['detail_result']    = $detail?->result;
        }

        return $row;
    })->values();

    $failedData = $failed->map(function($app) use ($stageType, $companyColors, $stageDetail) {
        $fd = $stageDetail($app);
        $coCode = $app->job?->company?->code;
        $coCol  = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];

        $row = [
            'id'           => $app->id,
            'name'         => $app->user->name,
            'email'        => $app->user->email ?? '',
            'nik'          => $app->user->nik ?? '-',
            'initial'      => mb_substr($app->user->name, 0, 1),
            'job_title'    => $app->job?->title ?? '-',
            'company_code' => $coCode,
            'company_fg'   => $coCol[0],
            'company_bg'   => $coCol[1],
        ];

        if ($stageType === 'screening') {
            $row['fail_notes'] = Str::limit($fd?->notes ?? '-', 80);
            $row['fail_date']  = $fd?->created_at?->format('d M Y') ?? '-';
        } elseif (in_array($stageType, ['interview','interview_user','interview_hr'])) {
            $row['fail_scheduled'] = $fd?->scheduled_at ? \Carbon\Carbon::parse($fd->scheduled_at)->format('d M Y H:i') : '-';
            $row['fail_score']     = $fd?->results?->first()?->total_score ?? '-';
            $row['fail_notes']     = Str::limit($fd?->results?->first()?->notes ?? '-', 60);
        } elseif ($stageType === 'psikotest') {
            $row['fail_package'] = $fd?->package?->title ?? '-';
            $row['fail_score']   = $fd?->score ?? '-';
            $row['fail_date']    = $fd?->updated_at?->format('d M Y') ?? '-';
        } elseif ($stageType === 'medical') {
            $row['fail_clinic']    = $fd?->clinic_name ?? '-';
            $row['fail_scheduled'] = $fd?->scheduled_date ? \Carbon\Carbon::parse($fd->scheduled_date)->format('d M Y') : '-';
            $row['fail_notes']     = Str::limit($fd?->result_notes ?? '-', 60);
        }

        return $row;
    })->values();
@endphp

<div x-data="{ tab: 'lolos' }" class="card mt-2" style="border-radius:16px;overflow:hidden;border:1.5px solid #E5E9F0;">

    {{-- ── Header: Label + Period + Counter (style match staff) ── --}}
    <div style="background:#F8FAFC;border-bottom:1.5px solid #E5E9F0;padding:12px 18px;">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1.3px;color:#94A3B8;display:flex;align-items:center;gap:6px;">
                <i class="bi bi-clock-history"></i> Rekap {{ $stageLabel }}
                &nbsp;·&nbsp;
                <span style="color:#374151;font-size:12px;font-weight:600;text-transform:none;letter-spacing:0;">{{ $periodLabel }}</span>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span style="background:#EFF6FF;color:#2563EB;border:1.5px solid #BFDBFE;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;display:flex;align-items:center;gap:5px;">
                    <i class="bi bi-check-circle-fill" style="font-size:11px;"></i>
                    {{ $totalHistory }} lulus
                </span>
                <span style="background:#FEF2F2;color:#DC2626;border:1.5px solid #FECACA;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;display:flex;align-items:center;gap:5px;">
                    <i class="bi bi-x-circle-fill" style="font-size:11px;"></i>
                    {{ $totalFailed }} tidak lulus
                </span>
            </div>
        </div>
    </div>

    {{-- ── Tabs Lolos / Tidak Lolos — style sama persis dengan staff ── --}}
    <div style="display:flex;align-items:stretch;justify-content:space-between;border-bottom:1.5px solid #E5E9F0;background:#fff;padding:0 4px;flex-wrap:wrap;">

        {{-- Tabs --}}
        <div style="display:flex;">
            <button @click="tab='lolos'"
                :style="tab==='lolos' ? 'border-bottom:3px solid #059669;color:#059669;' : 'border-bottom:3px solid transparent;color:#94A3B8;'"
                style="display:flex;align-items:center;gap:6px;padding:11px 20px;font-size:13px;font-weight:700;background:transparent;border-top:none;border-left:none;border-right:none;cursor:pointer;transition:all .2s;white-space:nowrap;">
                <i class="bi bi-check-circle-fill" style="font-size:12px;"></i> Lulus
                <span :style="tab==='lolos' ? 'background:#D1FAE5;color:#065F46;' : 'background:#F1F5F9;color:#94A3B8;'"
                      style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">{{ $totalHistory }}</span>
            </button>
            <button @click="tab='failed'"
                :style="tab==='failed' ? 'border-bottom:3px solid #DC2626;color:#DC2626;' : 'border-bottom:3px solid transparent;color:#94A3B8;'"
                style="display:flex;align-items:center;gap:6px;padding:11px 20px;font-size:13px;font-weight:700;background:transparent;border-top:none;border-left:none;border-right:none;cursor:pointer;transition:all .2s;white-space:nowrap;">
                <i class="bi bi-x-circle-fill" style="font-size:12px;"></i> Tidak Lulus
                <span :style="tab==='failed' ? 'background:#FEE2E2;color:#DC2626;' : 'background:#F1F5F9;color:#94A3B8;'"
                      style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">{{ $totalFailed }}</span>
            </button>
        </div>

        {{-- ── Custom Date Range Picker ── --}}
        <div x-data="dateRangePicker('{{ $dfFrom }}', '{{ $dfTo }}')"
             style="display:flex;align-items:center;gap:8px;padding:7px 14px;flex-wrap:wrap;position:relative;">

            {{-- Label chip --}}
            <div style="display:flex;align-items:center;gap:5px;background:#EFF6FF;border:1px solid #BFDBFE;border-radius:8px;padding:5px 10px;font-size:11.5px;font-weight:700;color:#1D4ED8;">
                <i class="bi bi-calendar3" style="font-size:12px;"></i>
                Filter Tanggal
            </div>

            {{-- FROM trigger --}}
            <div style="position:relative;">
                <button type="button" @click="openPicker='from'; buildCalendar()"
                    :style="openPicker==='from' ? 'border-color:#2563EB;box-shadow:0 0 0 3px rgba(37,99,235,.15);background:#EFF6FF;' : 'border-color:#CBD5E1;background:#fff;'"
                    style="display:flex;align-items:center;gap:6px;padding:5px 12px;border:1.5px solid #CBD5E1;border-radius:8px;cursor:pointer;font-size:12.5px;font-weight:600;color:#1E293B;transition:all .15s;outline:none;min-width:130px;">
                    <i class="bi bi-calendar-date" style="font-size:13px;color:#2563EB;"></i>
                    <span x-text="displayDate(fromDate)"></span>
                </button>

                {{-- Calendar FROM --}}
                <div x-show="openPicker==='from'" x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                     @click.outside="openPicker=null"
                     style="position:absolute;top:calc(100% + 6px);left:0;z-index:9999;background:#fff;border-radius:14px;box-shadow:0 10px 40px rgba(0,0,0,.15),0 2px 8px rgba(0,0,0,.08);padding:16px;width:276px;border:1px solid #E2E8F0;">
                    <template x-if="openPicker==='from'">
                        <div>
                            {{-- Nav header --}}
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                                <button type="button" @click="prevMonth()" style="width:30px;height:30px;border-radius:8px;border:1px solid #E2E8F0;background:#F8FAFC;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#64748B;transition:background .12s;" onmouseover="this.style.background='#E2E8F0'" onmouseout="this.style.background='#F8FAFC'">
                                    <i class="bi bi-chevron-left" style="font-size:11px;"></i>
                                </button>
                                <div style="font-size:13px;font-weight:700;color:#1E293B;display:flex;align-items:center;gap:6px;">
                                    <span x-text="monthNames[viewMonth]"></span>
                                    <span x-text="viewYear" style="color:#2563EB;"></span>
                                </div>
                                <button type="button" @click="nextMonth()" style="width:30px;height:30px;border-radius:8px;border:1px solid #E2E8F0;background:#F8FAFC;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#64748B;transition:background .12s;" onmouseover="this.style.background='#E2E8F0'" onmouseout="this.style.background='#F8FAFC'">
                                    <i class="bi bi-chevron-right" style="font-size:11px;"></i>
                                </button>
                            </div>

                            {{-- Day labels --}}
                            <div style="display:grid;grid-template-columns:repeat(7,1fr);margin-bottom:6px;">
                                <template x-for="d in ['Min','Sen','Sel','Rab','Kam','Jum','Sab']">
                                    <div style="text-align:center;font-size:10.5px;font-weight:700;color:#94A3B8;padding:2px 0;" x-text="d"></div>
                                </template>
                            </div>

                            {{-- Days grid --}}
                            <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:2px;">
                                <template x-for="(day,i) in calDays" :key="i">
                                    <button type="button"
                                        @click="day.date && selectFrom(day.date)"
                                        :disabled="!day.date"
                                        :style="dayStyle(day.date, 'from')"
                                        style="width:100%;aspect-ratio:1;border-radius:8px;border:none;cursor:pointer;font-size:12.5px;font-weight:500;transition:all .12s;outline:none;"
                                        x-text="day.label">
                                    </button>
                                </template>
                            </div>

                            {{-- Footer --}}
                            <div style="margin-top:12px;padding-top:10px;border-top:1px solid #F1F5F9;display:flex;justify-content:space-between;align-items:center;">
                                <button type="button" @click="goThisMonth('from')" style="font-size:11.5px;font-weight:700;color:#2563EB;background:none;border:none;cursor:pointer;padding:4px 8px;border-radius:6px;transition:background .12s;" onmouseover="this.style.background='#EFF6FF'" onmouseout="this.style.background='none'">
                                    <i class="bi bi-calendar-check me-1"></i>Bulan Ini
                                </button>
                                <span style="font-size:11px;color:#94A3B8;" x-text="'Dipilih: ' + displayDate(fromDate)"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Separator --}}
            <div style="display:flex;align-items:center;gap:3px;">
                <div style="width:12px;height:1.5px;background:#CBD5E1;border-radius:2px;"></div>
                <i class="bi bi-arrow-right" style="font-size:10px;color:#94A3B8;"></i>
                <div style="width:12px;height:1.5px;background:#CBD5E1;border-radius:2px;"></div>
            </div>

            {{-- TO trigger --}}
            <div style="position:relative;">
                <button type="button" @click="openPicker='to'; buildCalendar()"
                    :style="openPicker==='to' ? 'border-color:#2563EB;box-shadow:0 0 0 3px rgba(37,99,235,.15);background:#EFF6FF;' : 'border-color:#CBD5E1;background:#fff;'"
                    style="display:flex;align-items:center;gap:6px;padding:5px 12px;border:1.5px solid #CBD5E1;border-radius:8px;cursor:pointer;font-size:12.5px;font-weight:600;color:#1E293B;transition:all .15s;outline:none;min-width:130px;">
                    <i class="bi bi-calendar-date" style="font-size:13px;color:#2563EB;"></i>
                    <span x-text="displayDate(toDate)"></span>
                </button>

                {{-- Calendar TO --}}
                <div x-show="openPicker==='to'" x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                     @click.outside="openPicker=null"
                     style="position:absolute;top:calc(100% + 6px);right:0;z-index:9999;background:#fff;border-radius:14px;box-shadow:0 10px 40px rgba(0,0,0,.15),0 2px 8px rgba(0,0,0,.08);padding:16px;width:276px;border:1px solid #E2E8F0;">
                    <template x-if="openPicker==='to'">
                        <div>
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                                <button type="button" @click="prevMonth()" style="width:30px;height:30px;border-radius:8px;border:1px solid #E2E8F0;background:#F8FAFC;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#64748B;" onmouseover="this.style.background='#E2E8F0'" onmouseout="this.style.background='#F8FAFC'">
                                    <i class="bi bi-chevron-left" style="font-size:11px;"></i>
                                </button>
                                <div style="font-size:13px;font-weight:700;color:#1E293B;display:flex;align-items:center;gap:6px;">
                                    <span x-text="monthNames[viewMonth]"></span>
                                    <span x-text="viewYear" style="color:#2563EB;"></span>
                                </div>
                                <button type="button" @click="nextMonth()" style="width:30px;height:30px;border-radius:8px;border:1px solid #E2E8F0;background:#F8FAFC;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#64748B;" onmouseover="this.style.background='#E2E8F0'" onmouseout="this.style.background='#F8FAFC'">
                                    <i class="bi bi-chevron-right" style="font-size:11px;"></i>
                                </button>
                            </div>
                            <div style="display:grid;grid-template-columns:repeat(7,1fr);margin-bottom:6px;">
                                <template x-for="d in ['Min','Sen','Sel','Rab','Kam','Jum','Sab']">
                                    <div style="text-align:center;font-size:10.5px;font-weight:700;color:#94A3B8;padding:2px 0;" x-text="d"></div>
                                </template>
                            </div>
                            <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:2px;">
                                <template x-for="(day,i) in calDays" :key="i">
                                    <button type="button"
                                        @click="day.date && selectTo(day.date)"
                                        :disabled="!day.date"
                                        :style="dayStyle(day.date, 'to')"
                                        style="width:100%;aspect-ratio:1;border-radius:8px;border:none;cursor:pointer;font-size:12.5px;font-weight:500;transition:all .12s;outline:none;"
                                        x-text="day.label">
                                    </button>
                                </template>
                            </div>
                            <div style="margin-top:12px;padding-top:10px;border-top:1px solid #F1F5F9;display:flex;justify-content:space-between;align-items:center;">
                                <button type="button" @click="goThisMonth('to')" style="font-size:11.5px;font-weight:700;color:#2563EB;background:none;border:none;cursor:pointer;padding:4px 8px;border-radius:6px;" onmouseover="this.style.background='#EFF6FF'" onmouseout="this.style.background='none'">
                                    <i class="bi bi-calendar-check me-1"></i>Bulan Ini
                                </button>
                                <span style="font-size:11px;color:#94A3B8;" x-text="'Dipilih: ' + displayDate(toDate)"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Hidden inputs untuk submit --}}
            <input type="hidden" name="date_from" :value="fromDate">
            <input type="hidden" name="date_to"   :value="toDate">

            {{-- Extra params --}}
            @foreach(request()->except(['date_from','date_to','history_page','failed_page']) as $k => $v)
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endforeach

            {{-- Apply btn --}}
            <button type="button" @click="applyFilter()"
                style="display:flex;align-items:center;gap:5px;padding:5px 14px;background:linear-gradient(135deg,#2563EB,#1D4ED8);color:#fff;border:none;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;transition:opacity .15s;box-shadow:0 2px 8px rgba(37,99,235,.3);"
                onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'">
                <i class="bi bi-funnel-fill" style="font-size:11px;"></i> Terapkan
            </button>

            {{-- Reset / Bulan Ini badge --}}
            @if($isFiltered)
                <a href="{{ request()->fullUrlWithQuery(['date_from'=>now()->format('Y-m-d'),'date_to'=>now()->format('Y-m-d')]) }}"
                    style="display:inline-flex;align-items:center;gap:4px;font-size:11.5px;font-weight:700;padding:5px 12px;border-radius:8px;background:#FEF9C3;color:#A16207;text-decoration:none;border:1.5px solid #FDE68A;"
                    onmouseover="this.style.background='#FEF08A'" onmouseout="this.style.background='#FEF9C3'">
                    <i class="bi bi-arrow-counterclockwise" style="font-size:12px;"></i> Reset
                </a>
            @else
                <span style="display:inline-flex;align-items:center;gap:4px;font-size:11.5px;font-weight:700;padding:5px 12px;border-radius:8px;background:#DCFCE7;color:#166534;border:1.5px solid #BBF7D0;">
                    <i class="bi bi-check2-circle" style="font-size:12px;"></i> Bulan Ini
                </span>
            @endif
        </div>
        {{-- Form hidden untuk submit filter --}}
        <form id="dateFilterForm" method="GET" action="" style="display:none;">
            <input type="hidden" id="dfFromInput" name="date_from">
            <input type="hidden" id="dfToInput"   name="date_to">
            @foreach(request()->except(['date_from','date_to','history_page','failed_page']) as $k => $v)
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endforeach
        </form>
    </div>

    {{-- Info bar tanggal aktif --}}
    <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-top:none;padding:6px 16px;display:flex;align-items:center;justify-content:space-between;font-size:12px;color:#64748B;">
        <i class="bi bi-funnel-fill" style="color:#2563EB;font-size:11px;"></i>
        Menampilkan:
        <strong style="color:#1E293B;">
            @if($dfFrom === $dfTo)
                {{ \Carbon\Carbon::parse($dfFrom)->translatedFormat('d F Y') }}
            @else
                {{ \Carbon\Carbon::parse($dfFrom)->translatedFormat('d F Y') }} — {{ \Carbon\Carbon::parse($dfTo)->translatedFormat('d F Y') }}
            @endif
        </strong>
        <span style="margin-left:auto;">
            <span style="background:#DBEAFE;color:#1D4ED8;padding:1px 8px;border-radius:20px;font-weight:700;font-size:11px;">{{ $totalHistory }} lolos</span>
            &nbsp;
            <span style="background:#FEE2E2;color:#DC2626;padding:1px 8px;border-radius:20px;font-weight:700;font-size:11px;">{{ $totalFailed }} tidak lolos</span>
        </span>
    </div>

    {{-- ══ TAB: LOLOS ══ --}}
    <div x-show="tab==='lolos'" style="border-top:none;">

        @if($emailEnabled)
        {{-- ══ UNIFIED TOOLBAR: Select All + Sort Filter + Bulk Email ══ --}}
        <div style="display:flex;align-items:center;justify-content:space-between;gap:14px;padding:11px 16px;background:#F8FAFC;border-bottom:1.5px solid #E2E8F0;flex-wrap:wrap;">

            {{-- Left: Select All + Sort --}}
            <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
                <label for="emailCheckAll-{{ $stageType }}" style="display:flex;align-items:center;gap:8px;cursor:pointer;background:#fff;border:1.5px solid #E2E8F0;border-radius:9px;padding:6px 12px;margin:0;transition:all .15s;"
                    onmouseover="this.style.borderColor='#2563EB';this.style.background='#EFF6FF'"
                    onmouseout="this.style.borderColor='#E2E8F0';this.style.background='#fff'">
                    <input type="checkbox" id="emailCheckAll-{{ $stageType }}" onclick="emailToggleAll_{{ $stageType }}(this)" style="width:16px;height:16px;cursor:pointer;accent-color:#2563EB;margin:0;">
                    <span style="font-size:12.5px;font-weight:700;color:#1E293B;">Pilih semua</span>
                    <span style="background:#DBEAFE;color:#1D4ED8;font-size:10.5px;font-weight:800;padding:1px 8px;border-radius:20px;">{{ $totalHistory }}</span>
                </label>

                <div style="display:flex;align-items:center;gap:7px;background:#fff;border:1.5px solid #E2E8F0;border-radius:9px;padding:5px 11px;">
                    <i class="bi bi-sort-alpha-down" style="color:#2563EB;font-size:13px;"></i>
                    <span style="font-size:11.5px;font-weight:600;color:#64748B;">Urutkan:</span>
                    <select id="historySortBy-{{ $stageType }}" onchange="historyApplySort_{{ $stageType }}(this.value)"
                        style="border:none;background:transparent;font-size:12.5px;font-weight:700;color:#1E293B;outline:none;cursor:pointer;padding:2px 4px;">
                        <option value="name-asc">Nama (A → Z)</option>
                        <option value="name-desc">Nama (Z → A)</option>
                        <option value="date-desc">Tanggal Diproses (Terbaru)</option>
                        <option value="date-asc">Tanggal Diproses (Terlama)</option>
                    </select>
                </div>
            </div>

            {{-- Right: Bulk Email button (visible saat ada centang) --}}
            <div id="emailBulkBar-{{ $stageType }}" style="display:none;align-items:center;gap:10px;">
                <span style="background:#2563EB;color:#fff;font-size:11px;font-weight:800;padding:3px 11px;border-radius:20px;"><span id="emailBulkCount-{{ $stageType }}">0</span> dipilih</span>
                <button type="button" onclick="emailBulkClear_{{ $stageType }}()" style="background:transparent;border:none;color:#1E40AF;font-size:11px;font-weight:600;cursor:pointer;text-decoration:underline;">Batal</button>
                <button type="button" onclick="openEmailBulk_{{ $stageType }}()" style="background:linear-gradient(135deg,#1D4ED8,#2563EB);color:#fff;border:none;padding:7px 14px;border-radius:9px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(37,99,235,.3);">
                    <i class="bi bi-envelope-paper-fill"></i> Kirim Email Kumpulan
                </button>
            </div>
        </div>
        @endif

        <div class="card-body p-0">
            <div id="historyGrid-{{ $stageType }}" class="ag-theme-quartz hp-grid" style="width:100%;height:520px;"></div>
            <script>window['_historyData_{{ $stageType }}'] = @json($historyData);</script>
        </div>
        {{-- legacy table removed; data sudah ada di window._historyData_{{ $stageType }} --}}
        @php $_skipLegacyHistory = true; @endphp
        @if(false)
            @foreach($history as $app)
                    @php
                        $detail = match($stageType) {
                            'screening'      => $app->screenings->first(),
                            'interview'      => $app->interviews->where('interview_type','pre_screening')->first(),
                            'interview_user' => $app->interviews->where('interview_type','user')->first(),
                            'interview_hr'   => $app->interviews->where('interview_type','hr')->first(),
                            'psikotest'      => $app->psikotestSessions->first(),
                            'medical'        => $app->medicalCheckup,
                            default          => null,
                        };

                        // Status email per stage
                        $emailSentAt = null;
                        $emailSentTo = null;
                        if ($emailEnabled) {
                            if ($stageType === 'screening' && $detail) {
                                $emailSentAt = $detail->pass_email_sent_at ?? null;
                                $emailSentTo = $detail->pass_email_sent_to ?? null;
                            } elseif (in_array($stageType, ['interview','interview_hr']) && $detail) {
                                $res = $detail->results?->first();
                                $emailSentAt = $res?->pass_email_sent_at ?? null;
                                $emailSentTo = $res?->pass_email_sent_to ?? null;
                            }
                        }

                        $statusColors = [
                            'doc_screening_passed'  => ['#D1FAE5','#059669','Lulus → Pre Interview'],
                            'pre_interview_passed'  => ['#D1FAE5','#059669','Lulus → Interview User'],
                            'interview_user_passed' => ['#D1FAE5','#059669','Lulus → Psikotest'],
                            'psikotest_passed'      => ['#D1FAE5','#059669','Lulus → Interview HR'],
                            'interview_passed'      => ['#D1FAE5','#059669','Lulus → MCU'],
                            'medical_passed'        => ['#D1FAE5','#059669','Lulus → Kontrak'],
                            'doc_screening'         => ['#FEF3C7','#D97706','Hold'],
                            'rejected'              => ['#FEE2E2','#DC2626','Ditolak'],
                            'hired'                 => ['#D1FAE5','#059669','Diterima'],
                        ];
                        $sc = $statusColors[$app->status] ?? ['#F1F5F9','#64748B', ucfirst($app->status)];
                    @endphp
                    <tr>
                        @if($emailEnabled)
                        <td style="padding:12px 12px;">
                            <input type="checkbox" class="email-cb-{{ $stageType }}" value="{{ $app->id }}"
                                   data-name="{{ $app->user->name }}"
                                   data-email="{{ $app->user->email ?? '' }}"
                                   data-job="{{ $app->job->title ?? '' }}"
                                   data-company="{{ $app->job->company->name ?? '' }}"
                                   onclick="emailBulkUpdate_{{ $stageType }}()"
                                   style="width:16px;height:16px;cursor:pointer;accent-color:#2563EB;">
                        </td>
                        @endif
                        <td style="padding:12px 16px;" data-order="{{ strtolower($app->user->name) }}">
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#059669,#065F46);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                                <div>
                                    <div style="font-size:13px;font-weight:600;color:#111827;">{{ $app->user->name }}</div>
                                    <div style="font-size:11px;color:#94A3B8;">{{ $app->user->email ?? $app->user->nik }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:12.5px;color:#374151;">{{ $app->job->title ?? '-' }}</td>
                        <td>@include('hrd.nonstaff._company-badge',['company'=>$app->job->company ?? null])</td>

                        @if($stageType==='screening')
                            <td>
                                @if($detail) @php $r=$detail->result; @endphp
                                    <span style="font-size:11px;font-weight:700;padding:3px 9px;border-radius:20px;background:{{ $r==='passed'?'#D1FAE5':($r==='on_hold'?'#FEF3C7':'#FEE2E2') }};color:{{ $r==='passed'?'#059669':($r==='on_hold'?'#D97706':'#DC2626') }};">{{ $r==='passed'?'✅ Lulus':($r==='on_hold'?'⏸ Hold':'❌ Ditolak') }}</span>
                                @else — @endif
                            </td>
                            <td style="font-size:12.5px;">{{ $detail?->score ?? '-' }}</td>
                            <td style="font-size:12px;color:#64748B;max-width:180px;">{{ Str::limit($detail?->notes??'-',60) }}</td>

                        @elseif(in_array($stageType,['interview','interview_user','interview_hr']))
                            <td style="font-size:12px;color:#64748B;">{{ $detail?->scheduled_at ? \Carbon\Carbon::parse($detail->scheduled_at)->format('d M Y H:i') : '-' }}</td>
                            <td>
                                @php $rec=$detail?->results?->first()?->recommendation; @endphp
                                @if($rec)
                                    <span style="font-size:11px;font-weight:700;padding:3px 9px;border-radius:20px;background:{{ $rec==='pass'?'#D1FAE5':'#FEE2E2' }};color:{{ $rec==='pass'?'#059669':'#DC2626' }};">{{ $rec==='pass'?'✅ Lulus':'❌ Gagal' }}</span>
                                @else <span style="font-size:11px;color:#94A3B8;">Belum ada</span> @endif
                            </td>
                            <td style="font-size:12.5px;">{{ $detail?->results?->first()?->total_score ?? '-' }}</td>
                            <td style="font-size:12px;color:#64748B;max-width:160px;">{{ Str::limit($detail?->results?->first()?->notes??'-',55) }}</td>

                        @elseif($stageType==='psikotest')
                            <td style="font-size:12.5px;">{{ $detail?->package?->title ?? '-' }}</td>
                            <td>
                                @php $res=$detail?->result; @endphp
                                @if($res)
                                    <span style="font-size:11px;font-weight:700;padding:3px 9px;border-radius:20px;background:{{ $res==='pass'?'#D1FAE5':'#FEE2E2' }};color:{{ $res==='pass'?'#059669':'#DC2626' }};">{{ $res==='pass'?'✅ Lulus':'❌ Gagal' }}</span>
                                @else <span style="font-size:11px;color:#94A3B8;">Pending</span> @endif
                            </td>
                            <td style="font-size:12.5px;">{{ $detail?->score ?? '-' }}</td>

                        @elseif($stageType==='medical')
                            <td style="font-size:12.5px;">{{ $detail?->clinic_name ?? '-' }}</td>
                            <td style="font-size:12px;color:#64748B;">{{ $detail?->scheduled_date ? \Carbon\Carbon::parse($detail->scheduled_date)->format('d M Y') : '-' }}</td>
                            <td>
                                @php $mres=$detail?->result; @endphp
                                @if($mres && $mres!=='pending')
                                    <span style="font-size:11px;font-weight:700;padding:3px 9px;border-radius:20px;background:{{ in_array($mres,['fit','fit_with_notes'])?'#D1FAE5':'#FEE2E2' }};color:{{ in_array($mres,['fit','fit_with_notes'])?'#059669':'#DC2626' }};">{{ $mres==='fit'?'✅ Fit':($mres==='fit_with_notes'?'⚠️ Fit+Catatan':'❌ Unfit') }}</span>
                                @else <span style="font-size:11px;color:#94A3B8;">Menunggu hasil</span> @endif
                            </td>
                        @endif

                        <td><span style="font-size:11px;font-weight:700;padding:3px 9px;border-radius:20px;background:{{ $sc[0] }};color:{{ $sc[1] }};">{{ $sc[2] }}</span></td>
                        <td style="font-size:11.5px;color:#94A3B8;" data-order="{{ $app->updated_at->timestamp }}">{{ $app->updated_at->format('d M Y') }}</td>

                        @if($emailEnabled)
                        <td>
                            @if($emailSentAt)
                                <span style="font-size:11px;font-weight:700;padding:3px 9px;border-radius:6px;background:#D1FAE5;color:#065F46;">Sudah dikirim</span>
                                <div style="font-size:10.5px;color:#94A3B8;margin-top:2px;">{{ \Carbon\Carbon::parse($emailSentAt)->format('d M Y H:i') }}</div>
                                @if($emailSentTo)
                                <div style="font-size:10.5px;color:#94A3B8;">{{ $emailSentTo }}</div>
                                @endif
                            @else
                                <span style="font-size:11px;font-weight:700;padding:3px 9px;border-radius:6px;background:#FEF3C7;color:#92400E;">Belum dikirim</span>
                            @endif
                        </td>
                        <td style="text-align:center;">
                            <button type="button"
                                onclick="openEmailSingle_{{ $stageType }}({{ $app->id }}, '{{ addslashes($app->user->name) }}', '{{ addslashes($app->user->email ?? '') }}', '{{ addslashes($app->job->title ?? '') }}', '{{ addslashes($app->job->company->name ?? '') }}')"
                                style="background:{{ $emailSentAt ? '#F8FAFC' : '#EFF6FF' }};color:{{ $emailSentAt ? '#64748B' : '#1D4ED8' }};border:1.5px solid {{ $emailSentAt ? '#E2E8F0' : '#BFDBFE' }};padding:5px 11px;border-radius:8px;font-size:11px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:5px;">
                                <i class="bi bi-{{ $emailSentAt ? 'envelope-arrow-up' : 'envelope' }}"></i>
                                {{ $emailSentAt ? 'Kirim ulang' : 'Kirim email' }}
                            </button>
                        </td>
                        @endif
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif {{-- close @if(false) wrapper untuk legacy block --}}
    </div>

    @if($emailEnabled)
    {{-- ══ MODAL: KIRIM EMAIL (single + bulk shared markup) ══ --}}
    <div id="emModalBd-{{ $stageType }}" onclick="closeEmailModal_{{ $stageType }}()"
         style="display:none;position:fixed;inset:0;z-index:10100;background:rgba(8,12,30,.65);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s;"></div>
    <div id="emModalPn-{{ $stageType }}"
         style="display:none;position:fixed;z-index:10110;top:50%;left:50%;transform:translate(-50%,-54%) scale(.93);width:min(720px,96vw);max-height:92vh;background:#fff;border-radius:22px;box-shadow:0 32px 80px rgba(0,0,0,.2);opacity:0;overflow:hidden;flex-direction:column;">

        <div style="padding:18px 22px 16px;background:linear-gradient(135deg,#1E40AF,#2563EB,#0891B2);position:relative;overflow:hidden;flex-shrink:0;">
            <div style="position:absolute;top:-25px;right:-25px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.08);"></div>
            <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;">
                <div>
                    <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Notifikasi · {{ $stageLabel }}</div>
                    <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;font-family:'Plus Jakarta Sans',sans-serif;" id="emModalTitle-{{ $stageType }}">📧 Kirim Email Lulus</h4>
                    <div style="font-size:12.5px;color:rgba(255,255,255,.75);margin-top:3px;" id="emModalSub-{{ $stageType }}"></div>
                </div>
                <button onclick="closeEmailModal_{{ $stageType }}()" style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;">✕</button>
            </div>
        </div>

        <form id="emForm-{{ $stageType }}" method="POST">
            @csrf
            <div id="emHiddenIds-{{ $stageType }}"></div>

            <div style="padding:18px 22px;overflow-y:auto;flex:1;max-height:calc(92vh - 200px);">
                {{-- Daftar penerima (chips) --}}
                <div style="font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:8px;">Penerima (<span id="emCountText-{{ $stageType }}">0</span>)</div>
                <div id="emChips-{{ $stageType }}" style="display:flex;flex-wrap:wrap;gap:6px;padding:10px;background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:12px;max-height:140px;overflow-y:auto;margin-bottom:14px;"></div>

                {{-- Template source info --}}
                @if($templateName)
                <div style="display:flex;align-items:center;gap:8px;padding:8px 12px;background:#F0F9FF;border:1.5px solid #BAE6FD;border-radius:9px;font-size:11.5px;color:#0369A1;margin-bottom:12px;">
                    <i class="bi bi-collection-fill" style="font-size:14px;"></i>
                    <div>
                        <strong>Template aktif:</strong> {{ $templateName }}
                        <span style="color:#0EA5E9;">— sumber: WA Blast template (event <code style="background:#E0F2FE;padding:1px 6px;border-radius:4px;font-size:10.5px;">{{ $emailEventKey }}</code>). Edit di <a href="{{ route('admin.wa-blast.templates') }}" target="_blank" style="color:#1D4ED8;text-decoration:underline;">Admin → WA Blast → Template</a>.</span>
                    </div>
                </div>
                @endif

                {{-- Subject --}}
                <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;display:block;margin-bottom:6px;">Subject *</label>
                <input type="text" name="subject" id="emSubject-{{ $stageType }}" required
                    value="{{ $defaultSubject }}"
                    oninput="emRefreshPreview_{{ $stageType }}()"
                    style="width:100%;padding:10px 12px;border-radius:10px;border:1.5px solid #E2E8F0;font-size:13px;font-family:inherit;outline:none;margin-bottom:14px;box-sizing:border-box;">

                {{-- Body --}}
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                    <label style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#94A3B8;margin:0;">Isi Pesan *</label>
                    <div style="display:flex;gap:5px;flex-wrap:wrap;">
                        <span title="Klik untuk insert placeholder" style="cursor:default;font-size:10.5px;color:#94A3B8;">Placeholder:</span>
                        @foreach(['{nama}','{posisi}','{perusahaan}','{tanggal}','{waktu}','{lokasi}'] as $ph)
                        <button type="button" onclick="emInsertPlaceholder_{{ $stageType }}('{{ $ph }}')"
                            style="background:#F1F5F9;border:1px solid #E2E8F0;color:#475569;padding:1px 7px;border-radius:5px;font-size:10.5px;font-family:'Courier New',monospace;cursor:pointer;font-weight:600;">{{ $ph }}</button>
                        @endforeach
                    </div>
                </div>
                <textarea name="body" id="emBody-{{ $stageType }}" required rows="8" oninput="emRefreshPreview_{{ $stageType }}()"
                    style="width:100%;padding:11px 13px;border-radius:11px;border:1.5px solid #E2E8F0;font-size:13px;font-family:inherit;line-height:1.6;outline:none;resize:vertical;box-sizing:border-box;">{{ $defaultBody }}</textarea>
                <div style="font-size:11px;color:#94A3B8;margin-top:5px;line-height:1.5;">
                    💡 Placeholder otomatis diganti per kandidat saat kirim. Preview di bawah pakai data kandidat pertama.
                </div>

                {{-- Preview --}}
                <div style="font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin:14px 0 6px;display:flex;align-items:center;gap:6px;"><i class="bi bi-eye"></i> Preview Email</div>
                <div id="emPreview-{{ $stageType }}" style="border:1.5px solid #E2E8F0;border-radius:12px;background:#F8FAFC;overflow:hidden;">
                    <div style="padding:14px 18px;background:linear-gradient(135deg,#1E40AF,#2563EB,#0891B2);">
                        <div style="font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,.7);margin-bottom:4px;" id="emPrevCo-{{ $stageType }}">Tim Rekrutmen</div>
                        <div style="font-size:15px;font-weight:800;color:#fff;" id="emPrevSubject-{{ $stageType }}"></div>
                    </div>
                    <div style="padding:16px 18px;font-size:13px;background:#fff;">
                        <div style="margin-bottom:10px;color:#374151;">Yth. <strong id="emPrevName-{{ $stageType }}">[Nama]</strong>,</div>
                        <div style="background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:8px;padding:10px 12px;margin-bottom:12px;">
                            <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#065F46;margin-bottom:2px;">Status Lamaran</div>
                            <div style="font-size:13px;font-weight:700;color:#047857;">✅ Lulus tahap "{{ $stageLabel }}"</div>
                        </div>
                        <div id="emPrevBody-{{ $stageType }}" style="white-space:pre-line;line-height:1.65;color:#374151;font-size:12.5px;"></div>
                        <div style="margin-top:12px;padding:10px 12px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;font-size:12px;color:#475569;">
                            Posisi: <strong id="emPrevJob-{{ $stageType }}">[Posisi]</strong> · Tahap berikutnya: <strong style="color:#2563EB;">{{ match($emailStageKey){'doc_screening'=>'Psikotest','pre_interview'=>'Psikotest','psikotest'=>'Interview User','interview_user'=>'Interview HR','interview_hr'=>'Medical Check Up','medical'=>'Offering Letter',default=>'-'} }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div style="padding:14px 22px 20px;display:flex;gap:10px;border-top:1px solid #F1F5F9;flex-shrink:0;">
                <button type="button" onclick="closeEmailModal_{{ $stageType }}()" style="flex:1;padding:11px;border-radius:11px;border:1.5px solid #E2E8F0;background:#fff;font-size:13.5px;font-weight:700;color:#64748B;cursor:pointer;">Batal</button>
                <button type="submit" id="emSubmit-{{ $stageType }}" style="flex:2;padding:11px;border-radius:11px;border:none;color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;background:linear-gradient(135deg,#1D4ED8,#2563EB);box-shadow:0 4px 14px rgba(37,99,235,.35);">
                    <i class="bi bi-send-fill"></i> Kirim Email
                </button>
            </div>
        </form>
    </div>
    @endif

    {{-- ══ TAB: TIDAK LOLOS ══ --}}
    <div x-show="tab==='failed'" style="border-top:none;">
        <div class="card-body p-0">
            <div id="failedGrid-{{ $stageType }}" class="ag-theme-quartz hp-grid" style="width:100%;height:520px;"></div>
            <script>window['_failedData_{{ $stageType }}'] = @json($failedData);</script>
        </div>
        {{-- legacy table removed; data sudah ada di window._failedData_{{ $stageType }} --}}
        @if(false)
            <table>
                <tbody>
                @foreach($failed as $app)
                    @php
                        $fd = match($stageType) {
                            'screening'      => $app->screenings->first(),
                            'interview'      => $app->interviews->where('interview_type','pre_screening')->first(),
                            'interview_user' => $app->interviews->where('interview_type','user')->first(),
                            'interview_hr'   => $app->interviews->where('interview_type','hr')->first(),
                            'psikotest'      => $app->psikotestSessions->first(),
                            'medical'        => $app->medicalCheckup,
                            default          => null,
                        };
                    @endphp
                    <tr style="border-bottom:1px solid #F1F5F9;">
                        <td style="padding:11px 16px;">
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#DC2626,#7F1D1D);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                                <div>
                                    <div style="font-size:13px;font-weight:600;color:#111827;">{{ $app->user->name }}</div>
                                    <div style="font-size:11px;color:#94A3B8;">{{ $app->user->email ?? $app->user->nik }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:12.5px;color:#374151;">{{ $app->job->title ?? '-' }}</td>
                        <td>
                            @include('hrd.nonstaff._company-badge',['company'=>$app->job->company ?? null])
                        </td>

                        @if($stageType==='screening')
                            <td style="font-size:12px;color:#64748B;max-width:220px;">{{ Str::limit($fd?->notes??'-',80) }}</td>
                            <td style="font-size:11.5px;color:#94A3B8;">{{ $fd?->created_at?->format('d M Y') ?? '-' }}</td>

                        @elseif(in_array($stageType,['interview','interview_user','interview_hr']))
                            <td style="font-size:12px;color:#64748B;">{{ $fd?->scheduled_at ? \Carbon\Carbon::parse($fd->scheduled_at)->format('d M Y H:i') : '-' }}</td>
                            <td style="font-size:12.5px;">{{ $fd?->results?->first()?->total_score ?? '-' }}</td>
                            <td style="font-size:12px;color:#64748B;max-width:180px;">{{ Str::limit($fd?->results?->first()?->notes??'-',60) }}</td>

                        @elseif($stageType==='psikotest')
                            <td style="font-size:12.5px;">{{ $fd?->package?->title ?? '-' }}</td>
                            <td style="font-size:12.5px;font-weight:700;color:#DC2626;">{{ $fd?->score ?? '-' }}</td>
                            <td style="font-size:11.5px;color:#94A3B8;">{{ $fd?->updated_at?->format('d M Y') ?? '-' }}</td>

                        @elseif($stageType==='medical')
                            <td style="font-size:12.5px;">{{ $fd?->clinic_name ?? '-' }}</td>
                            <td style="font-size:12px;color:#64748B;">{{ $fd?->scheduled_date ? \Carbon\Carbon::parse($fd->scheduled_date)->format('d M Y') : '-' }}</td>
                            <td style="font-size:12px;color:#64748B;max-width:180px;">{{ Str::limit($fd?->result_notes??'-',60) }}</td>
                        @endif
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif {{-- close @if(false) wrapper untuk legacy failed --}}
    </div>

</div>

@if($emailEnabled)
@push('scripts')
<script>
(function(){
    const ST = '{{ $stageType }}';
    const STAGE_KEY = '{{ $emailStageKey }}';
    const URL_BULK   = '{{ route("hrd.nonstaff.pass-email.bulk", ['stage' => $emailStageKey]) }}';
    const URL_SINGLE = '/hrd/nonstaff/pass-email/' + STAGE_KEY + '/';
    const STAGE_LABEL = '{{ $stageLabel }}';

    function $(id) { return document.getElementById(id + '-' + ST); }
    function gridApi() { return (window._historyGridApi || {})[ST] || null; }

    function update() {
        const api = gridApi();
        const total = api ? api.getSelectedRows().length : 0;
        $('emailBulkCount').textContent = total;
        $('emailBulkBar').style.display = total > 0 ? 'flex' : 'none';

        // Sync "Pilih semua" checkbox (header) ke state grid selection
        const head = $('emailCheckAll');
        if (head && api) {
            const rowCount = api.getDisplayedRowCount();
            head.checked = total > 0 && total === rowCount;
            head.indeterminate = total > 0 && total < rowCount;
        }
    }
    function toggleAll(cb) {
        const api = gridApi();
        if (!api) return;
        if (cb.checked) api.selectAll(); else api.deselectAll();
        update();
    }
    function clear() {
        const api = gridApi();
        if (api) api.deselectAll();
        const head = $('emailCheckAll'); if (head) { head.checked = false; head.indeterminate = false; }
        update();
    }

    // Data kandidat untuk preview (di-set saat openSingle/openBulk)
    let _previewCtx = { name: '[Nama]', job: '[Posisi]', company: '[Perusahaan]' };

    function _resolve(text) {
        return text
            .replaceAll('{nama}',       _previewCtx.name)
            .replaceAll('{posisi}',     _previewCtx.job)
            .replaceAll('{perusahaan}', _previewCtx.company)
            .replaceAll('{tanggal}',    '[akan diinformasikan]')
            .replaceAll('{waktu}',      '[akan diinformasikan]')
            .replaceAll('{lokasi}',     '[akan diinformasikan]')
            .replaceAll('{deadline}',   '-')
            .replaceAll('{link}',       '-');
    }

    function refreshPreview() {
        const body = $('emBody').value;
        const subj = $('emSubject').value;
        $('emPrevSubject').textContent = _resolve(subj);
        $('emPrevBody').textContent    = _resolve(body);
    }

    // Insert placeholder ke posisi cursor di textarea
    window['emInsertPlaceholder_' + ST] = function(ph) {
        const ta = $('emBody');
        const start = ta.selectionStart;
        const end   = ta.selectionEnd;
        ta.value = ta.value.substring(0, start) + ph + ta.value.substring(end);
        ta.focus();
        ta.setSelectionRange(start + ph.length, start + ph.length);
        refreshPreview();
    };

    function openModal() {
        $('emModalBd').style.display = 'block';
        $('emModalPn').style.display = 'flex';
        requestAnimationFrame(() => requestAnimationFrame(() => {
            $('emModalBd').style.opacity = '1';
            $('emModalPn').style.opacity = '1';
            $('emModalPn').style.transform = 'translate(-50%,-50%) scale(1)';
            $('emModalPn').style.transition = 'opacity .35s, transform .4s cubic-bezier(.16,1,.3,1)';
        }));
        document.body.style.overflow = 'hidden';
        refreshPreview();
    }
    function closeModal() {
        $('emModalBd').style.opacity = '0';
        $('emModalPn').style.opacity = '0';
        $('emModalPn').style.transform = 'translate(-50%,-56%) scale(.93)';
        setTimeout(() => {
            $('emModalBd').style.display = 'none';
            $('emModalPn').style.display = 'none';
            $('emModalPn').style.transition = '';
            document.body.style.overflow = '';
        }, 300);
    }

    function buildChips(items) {
        // items: [{id, name, email, job}]
        const chips = items.map(it => {
            const initial = (it.name || '?').charAt(0).toUpperCase();
            const noEmail = !it.email || it.email.trim() === '';
            const bg = noEmail ? '#FEF2F2' : '#fff';
            const bd = noEmail ? '#FECACA' : '#E2E8F0';
            const warn = noEmail ? `<span title="Tidak ada email" style="color:#DC2626;font-size:10px;">⚠</span>` : '';
            return `<span style="display:inline-flex;align-items:center;gap:7px;padding:5px 11px;background:${bg};border:1.5px solid ${bd};border-radius:20px;font-size:12px;font-weight:600;color:#1E293B;" title="${it.email || 'no email'}">
                <span style="width:20px;height:20px;border-radius:50%;background:linear-gradient(135deg,#1D4ED8,#2563EB);color:#fff;font-size:10px;font-weight:800;display:flex;align-items:center;justify-content:center;">${initial}</span>
                ${it.name}${warn}
            </span>`;
        }).join('');
        $('emChips').innerHTML = chips || '<span style="color:#94A3B8;font-size:12px;">Tidak ada penerima</span>';
        $('emCountText').textContent = items.length;
    }

    // ── Bulk Open ──
    window['openEmailBulk_' + ST] = function() {
        const api = gridApi();
        const rows = api ? api.getSelectedRows() : [];
        if (rows.length === 0) return;

        const items = rows.map(r => ({
            id: String(r.id),
            name: r.name || '',
            email: r.email || '',
            job: r.job_title || '',
            company: r.job_company || '',
        }));
        buildChips(items);

        $('emHiddenIds').innerHTML = items.map(i => `<input type="hidden" name="application_ids[]" value="${i.id}">`).join('');
        $('emForm').action = URL_BULK;

        $('emModalTitle').textContent = '📧 Kirim Email Lulus — Kumpulan';
        $('emModalSub').textContent   = `${items.length} kandidat akan menerima email pemberitahuan lulus ${STAGE_LABEL}`;

        const first = items[0] || {};
        _previewCtx = {
            name:    first.name    || '[Nama]',
            job:     first.job     || '[Posisi]',
            company: first.company || '[Perusahaan]',
        };
        $('emPrevName').textContent = _previewCtx.name;
        $('emPrevJob').textContent  = _previewCtx.job;
        $('emPrevCo').textContent   = _previewCtx.company || 'Tim Rekrutmen';

        $('emSubmit').innerHTML = `<i class="bi bi-send-fill"></i> Kirim ke ${items.length} Kandidat`;
        openModal();
    };

    // ── Single Open ──
    window['openEmailSingle_' + ST] = function(appId, name, email, job, company) {
        buildChips([{ id: appId, name, email, job, company }]);
        $('emHiddenIds').innerHTML = '';
        $('emForm').action = URL_SINGLE + appId;

        $('emModalTitle').textContent = '📧 Kirim Email Lulus';
        $('emModalSub').textContent   = `Pemberitahuan untuk: ${name}`;

        _previewCtx = {
            name:    name    || '[Nama]',
            job:     job     || '[Posisi]',
            company: company || '[Perusahaan]',
        };
        $('emPrevName').textContent = _previewCtx.name;
        $('emPrevJob').textContent  = _previewCtx.job;
        $('emPrevCo').textContent   = _previewCtx.company || 'Tim Rekrutmen';

        $('emSubmit').innerHTML = `<i class="bi bi-send-fill"></i> Kirim Email`;
        openModal();
    };

    window['emailToggleAll_' + ST]   = toggleAll;
    window['emailBulkClear_' + ST]   = clear;
    window['emailBulkUpdate_' + ST]  = update;
    window['closeEmailModal_' + ST]  = closeModal;
    window['emRefreshPreview_' + ST] = refreshPreview;

    // ── Sort handler — pakai AG Grid API ──
    window['historyApplySort_' + ST] = function(value) {
        const api = gridApi();
        if (!api) return;
        const mapping = {
            'name-asc':  { colId: 'name', sort: 'asc'  },
            'name-desc': { colId: 'name', sort: 'desc' },
            'date-desc': { colId: 'processed_date', sort: 'desc' },
            'date-asc':  { colId: 'processed_date', sort: 'asc'  },
        };
        const s = mapping[value];
        if (!s) return;
        api.applyColumnState({
            state: [{ colId: s.colId, sort: s.sort }],
            defaultState: { sort: null },
        });
    };

    // Validasi sebelum submit
    document.addEventListener('DOMContentLoaded', function() {
        const form = $('emForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const subj = $('emSubject').value.trim();
                const body = $('emBody').value.trim();
                if (!subj || !body) {
                    e.preventDefault();
                    alert('Subject dan isi pesan wajib diisi.');
                    return;
                }
                $('emSubmit').disabled = true;
                $('emSubmit').innerHTML = '<i class="bi bi-hourglass-split"></i> Mengirim...';
            });
        }
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && $('emModalPn')?.style.display === 'flex') closeModal();
    });
})();
</script>
@endpush
@endif

@once
@push('scripts')
<script>
if (typeof Alpine === 'undefined') {
    const s = document.createElement('script');
    s.src = 'https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js';
    s.defer = true; document.head.appendChild(s);
}

// Re-size AG Grid ketika tab "Tidak Lulus" ditampilkan oleh Alpine (kolom yang
// di-init pada elemen tersembunyi punya width yang miscalculated)
document.addEventListener('click', function (e) {
    const btn = e.target.closest('[\\@click*="tab=\'failed\'"], [\\@click*="tabK=\'withdrawn\'"]');
    if (!btn) return;
    setTimeout(function () {
        Object.values(window._historyGridApi || {}).forEach(api => { try { api.sizeColumnsToFit(); } catch(e){} });
        Object.values(window._failedGridApi  || {}).forEach(api => { try { api.sizeColumnsToFit(); } catch(e){} });
    }, 50);
});

function dateRangePicker(initFrom, initTo) {
    return {
        fromDate: initFrom || today(),
        toDate:   initTo   || today(),
        openPicker: null,
        viewYear:  0,
        viewMonth: 0,
        calDays:   [],

        monthNames: ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'],

        init() {
            const base = this.fromDate ? new Date(this.fromDate) : new Date();
            this.viewYear  = base.getFullYear();
            this.viewMonth = base.getMonth();
            this.buildCalendar();

            // Tutup saat klik luar
            document.addEventListener('click', (e) => {
                if (!this.$el.contains(e.target)) this.openPicker = null;
            });
        },

        today() {
            const d = new Date();
            return this.fmt(d.getFullYear(), d.getMonth(), d.getDate());
        },

        fmt(y, m, d) {
            return `${y}-${String(m+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
        },

        displayDate(val) {
            if (!val) return '— pilih —';
            const [y,m,d] = val.split('-');
            return `${d} ${this.monthNames[parseInt(m)-1].slice(0,3)} ${y}`;
        },

        buildCalendar() {
            const first = new Date(this.viewYear, this.viewMonth, 1);
            const last  = new Date(this.viewYear, this.viewMonth + 1, 0);
            const days  = [];

            // Blank cells sebelum hari pertama (Minggu=0)
            for (let i = 0; i < first.getDay(); i++) days.push({ label:'', date:null });

            for (let d = 1; d <= last.getDate(); d++) {
                days.push({
                    label: d,
                    date: this.fmt(this.viewYear, this.viewMonth, d)
                });
            }
            this.calDays = days;
        },

        prevMonth() {
            if (this.viewMonth === 0) { this.viewMonth = 11; this.viewYear--; }
            else this.viewMonth--;
            this.buildCalendar();
        },

        nextMonth() {
            if (this.viewMonth === 11) { this.viewMonth = 0; this.viewYear++; }
            else this.viewMonth++;
            this.buildCalendar();
        },

        selectFrom(date) {
            this.fromDate = date;
            if (this.toDate && this.toDate < date) this.toDate = date;
            this.openPicker = null;
        },

        selectTo(date) {
            this.toDate = date;
            if (this.fromDate && this.fromDate > date) this.fromDate = date;
            this.openPicker = null;
        },

        goToday(which) {
            const t = this.today();
            if (which === 'from') { this.fromDate = t; if (this.toDate < t) this.toDate = t; }
            else                  { this.toDate   = t; if (this.fromDate > t) this.fromDate = t; }
            this.openPicker = null;
        },

        goThisMonth(which) {
            const now = new Date();
            const firstDay = this.fmt(now.getFullYear(), now.getMonth(), 1);
            const lastDay  = this.today();
            if (which === 'from') { this.fromDate = firstDay; }
            else                  { this.toDate   = lastDay; }
            this.openPicker = null;
        },

        applyFilter() {
            const form = document.getElementById('dateFilterForm');
            document.getElementById('dfFromInput').value = this.fromDate;
            document.getElementById('dfToInput').value   = this.toDate;
            form.submit();
        },

        dayStyle(date, mode) {
            if (!date) return 'background:transparent;color:#D1D5DB;cursor:default;';

            const isFrom    = date === this.fromDate;
            const isTo      = date === this.toDate;
            const inRange   = date > this.fromDate && date < this.toDate;
            const todayStr  = this.today();
            const isToday   = date === todayStr;

            // Disable: date_to tidak boleh < date_from
            const isDisabled = (mode === 'to' && date < this.fromDate) ||
                               (mode === 'from' && date > this.toDate);

            if (isDisabled) return 'background:transparent;color:#D1D5DB;cursor:not-allowed;opacity:.4;';
            if (isFrom || isTo) return 'background:linear-gradient(135deg,#2563EB,#1D4ED8);color:#fff;font-weight:700;box-shadow:0 2px 8px rgba(37,99,235,.4);cursor:pointer;';
            if (inRange)  return 'background:#DBEAFE;color:#1D4ED8;font-weight:600;border-radius:0;cursor:pointer;';
            if (isToday)  return 'background:#F0FDF4;color:#166534;font-weight:700;border:1.5px solid #86EFAC;cursor:pointer;';
            return 'background:transparent;color:#374151;cursor:pointer;';
        },
    }
}

// Registry global untuk AG Grid API per stage
window._historyGridApi = window._historyGridApi || {};
window._failedGridApi  = window._failedGridApi  || {};
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.4/styles/ag-grid.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.4/styles/ag-theme-quartz.css">
<style>
/* ═══ AG Grid — Soft theme untuk history panel ═══ */
.hp-grid.ag-theme-quartz{
    --ag-font-family:'Inter','Plus Jakarta Sans',system-ui,sans-serif;
    --ag-font-size:13px;
    --ag-grid-size:6px;
    --ag-border-radius:8px;
    --ag-borders:solid 1px;
    --ag-border-color:transparent;
    --ag-row-border-width:1px;
    --ag-row-border-color:#F1F5F9;
    --ag-header-background-color:#FAFBFC;
    --ag-header-foreground-color:#64748B;
    --ag-header-cell-hover-background-color:#F1F5F9;
    --ag-header-column-separator-display:none;
    --ag-header-column-resize-handle-display:none;
    --ag-header-height:42px;
    --ag-background-color:#fff;
    --ag-odd-row-background-color:#fff;
    --ag-row-hover-color:#F8FAFC;
    --ag-selected-row-background-color:#EFF6FF;
    --ag-row-height:58px;
    --ag-cell-horizontal-padding:14px;
    --ag-input-border-color:#E2E8F0;
    --ag-input-focus-border-color:#93C5FD;
    --ag-input-focus-box-shadow:0 0 0 3px rgba(147,197,253,.18);
    --ag-checkbox-checked-color:#2563EB;
    --ag-checkbox-unchecked-color:#CBD5E1;
}
.hp-grid .ag-root-wrapper{border:none;}
.hp-grid .ag-header{border-bottom:1px solid #E2E8F0;background:linear-gradient(180deg,#FBFCFD,#F8FAFC);}
.hp-grid .ag-header-cell-text{font-weight:600;font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:.5px;}
.hp-grid .ag-floating-filter{background:#FFFFFF;border-bottom:1px solid #F1F5F9;}
.hp-grid .ag-floating-filter-input input{background:#F8FAFC;border:1px solid transparent;border-radius:7px;font-size:11.5px;padding:5px 9px;}
.hp-grid .ag-floating-filter-input input:hover{background:#F1F5F9;}
.hp-grid .ag-floating-filter-input input:focus{background:#fff;border-color:#93C5FD;box-shadow:0 0 0 3px rgba(147,197,253,.18);outline:none;}
.hp-grid .ag-floating-filter-input input::placeholder{color:#CBD5E1;font-size:11px;}
.hp-grid .ag-floating-filter-button-button{color:#94A3B8;}
.hp-grid .ag-floating-filter-button-button:hover{background:#F1F5F9;color:#475569;}
.hp-grid .ag-row{transition:background .12s;}
.hp-grid .ag-row-selected,
.hp-grid .ag-row-selected.ag-row-hover{background-color:#EFF6FF !important;}
.hp-grid .ag-row-hover{background-color:#F8FAFC !important;}

/* Vertical centering — semua cell content tepat di tengah baris */
.hp-grid .ag-cell{
    display:flex !important;
    align-items:center;
    border-right:none;
}
.hp-grid .ag-cell-wrapper{display:flex;align-items:center;height:100%;}
.hp-grid .ag-cell-focus,
.hp-grid .ag-cell-focus:focus{border:none !important;outline:none;}

/* Checkbox column — lebih jelas dengan padding kiri yang cukup */
.hp-grid .ag-header-cell.ag-column-first,
.hp-grid .ag-cell.ag-cell-first-right-pinned,
.hp-grid .ag-pinned-left-header .ag-header-cell,
.hp-grid .ag-pinned-left-cols-container .ag-cell{
    padding-left:14px !important;
    padding-right:6px !important;
}
.hp-grid .ag-checkbox-input-wrapper{
    border-radius:5px;border:1.5px solid #CBD5E1;
    box-shadow:none;width:17px;height:17px;
    transition:all .15s;
}
.hp-grid .ag-checkbox-input-wrapper:hover{border-color:#2563EB;}
.hp-grid .ag-checkbox-input-wrapper.ag-checked{background:#2563EB;border-color:#2563EB;}
.hp-grid .ag-checkbox-input-wrapper.ag-indeterminate{background:#3B82F6;border-color:#3B82F6;}
.hp-grid .ag-pinned-left-header,
.hp-grid .ag-pinned-left-cols-container{border-right:1px solid #F1F5F9;}

.hp-grid .ag-paging-panel{border-top:1px solid #E2E8F0;color:#64748B;font-size:12px;padding:8px 14px;}

/* Cell renderers — content sudah vertical-centered via .ag-cell {display:flex} */
.hp-cand{display:flex;align-items:center;gap:10px;width:100%;}
.hp-cand .av{
    width:34px;height:34px;border-radius:50%;flex-shrink:0;
    display:flex;align-items:center;justify-content:center;
    font-weight:700;font-size:13px;color:#fff;
    box-shadow:0 1px 2px rgba(15,23,42,.06);
}
.hp-cand .av.green{background:linear-gradient(135deg,#10B981,#047857);}
.hp-cand .av.red{background:linear-gradient(135deg,#EF4444,#7F1D1D);}
.hp-cand .meta{line-height:1.3;min-width:0;flex:1;}
.hp-cand .nm{font-size:13px;font-weight:600;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.hp-cand .em{font-size:11px;color:#94A3B8;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.hp-pos{font-size:13px;color:#374151;}
.hp-co .b{
    font-size:10.5px;font-weight:800;padding:3px 10px;border-radius:20px;
    letter-spacing:.5px;white-space:nowrap;display:inline-block;
}
.hp-status .b,.hp-result .b{
    font-size:11px;font-weight:700;padding:4px 11px;border-radius:20px;
    display:inline-block;white-space:nowrap;
}
.hp-text{font-size:12px;color:#64748B;}
.hp-muted{font-size:11.5px;color:#94A3B8;font-variant-numeric:tabular-nums;}
.hp-email{display:flex;flex-direction:column;justify-content:center;gap:2px;line-height:1.3;}
.hp-email .b{
    font-size:11px;font-weight:700;padding:3px 10px;border-radius:6px;
    display:inline-block;width:fit-content;
}
.hp-email .b.sent{background:#D1FAE5;color:#065F46;}
.hp-email .b.unsent{background:#FEF3C7;color:#92400E;}
.hp-email .t{font-size:10.5px;color:#94A3B8;}
.hp-action{display:flex;justify-content:center;width:100%;}
.hp-action .btn{
    padding:6px 12px;border-radius:8px;font-size:11px;font-weight:700;
    cursor:pointer;display:inline-flex;align-items:center;gap:5px;
    transition:all .15s;
}
.hp-action .btn.unsent{background:#EFF6FF;color:#1D4ED8;border:1.5px solid #BFDBFE;}
.hp-action .btn.unsent:hover{background:#DBEAFE;border-color:#93C5FD;}
.hp-action .btn.sent{background:#F8FAFC;color:#64748B;border:1.5px solid #E2E8F0;}
.hp-action .btn.sent:hover{background:#F1F5F9;}
</style>
@endpush
@endonce

{{-- ═══ AG GRID INIT — per stage (di-push tiap include) ═══ --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/ag-grid-community@31.3.4/dist/ag-grid-community.min.js" id="agGridLib"></script>
<script>
(function() {
    const ST = '{{ $stageType }}';
    const STAGE_TYPE = '{{ $stageType }}';
    const EMAIL_ENABLED = {{ $emailEnabled ? 'true' : 'false' }};

    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    // ── Renderers shared (parent .ag-cell sudah flex+align-center, no need wrapper) ──
    const candidateRenderer = (color) => (params) => {
        const r = params.data;
        return `<div class="hp-cand"><div class="av ${color}">${esc(r.initial)}</div><div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.email || r.nik)}</div></div></div>`;
    };
    const positionRenderer = (params) => `<span class="hp-pos">${esc(params.value)}</span>`;
    const companyRenderer = (params) => {
        const r = params.data;
        if (!r.company_code) return '';
        return `<span class="hp-co"><span class="b" style="background:${escAttr(r.company_bg)};color:${escAttr(r.company_fg)};">${esc(r.company_code)}</span></span>`;
    };
    const textRenderer = (params) => `<span class="hp-text">${esc(params.value ?? '-')}</span>`;
    const mutedRenderer = (params) => `<span class="hp-muted">${esc(params.value ?? '-')}</span>`;
    const statusRenderer = (params) => {
        const r = params.data;
        return `<span class="hp-status"><span class="b" style="background:${escAttr(r.status_bg)};color:${escAttr(r.status_fg)};">${esc(r.status_text)}</span></span>`;
    };
    const screeningResultRenderer = (params) => {
        const v = params.value;
        if (!v) return '<span class="hp-result">—</span>';
        const map = {
            'passed':  ['#D1FAE5','#059669','✅ Lulus'],
            'on_hold': ['#FEF3C7','#D97706','⏸ Hold'],
            'failed':  ['#FEE2E2','#DC2626','❌ Ditolak'],
        };
        const [bg, fg, label] = map[v] || ['#F1F5F9','#64748B', v];
        return `<span class="hp-result"><span class="b" style="background:${bg};color:${fg};">${label}</span></span>`;
    };
    const interviewResultRenderer = (params) => {
        const v = params.value;
        if (!v) return '<span class="hp-result"><span class="b" style="background:#F1F5F9;color:#94A3B8;">Belum ada</span></span>';
        const isPass = v === 'pass';
        return `<span class="hp-result"><span class="b" style="background:${isPass?'#D1FAE5':'#FEE2E2'};color:${isPass?'#059669':'#DC2626'};">${isPass?'✅ Lulus':'❌ Gagal'}</span></span>`;
    };
    const psikoResultRenderer = (params) => {
        const v = params.value;
        if (!v || v === 'pending') return '<span class="hp-result"><span class="b" style="background:#F1F5F9;color:#94A3B8;">Pending</span></span>';
        const isPass = v === 'pass';
        return `<span class="hp-result"><span class="b" style="background:${isPass?'#D1FAE5':'#FEE2E2'};color:${isPass?'#059669':'#DC2626'};">${isPass?'✅ Lulus':'❌ Gagal'}</span></span>`;
    };
    const medicalResultRenderer = (params) => {
        const v = params.value;
        if (!v || v === 'pending') return '<span class="hp-result"><span class="b" style="background:#F1F5F9;color:#94A3B8;">Menunggu hasil</span></span>';
        const fit = (v === 'fit' || v === 'fit_with_notes');
        const label = v === 'fit' ? '✅ Fit' : (v === 'fit_with_notes' ? '⚠️ Fit+Catatan' : '❌ Unfit');
        return `<span class="hp-result"><span class="b" style="background:${fit?'#D1FAE5':'#FEE2E2'};color:${fit?'#059669':'#DC2626'};">${label}</span></span>`;
    };
    const emailNotifRenderer = (params) => {
        const r = params.data;
        if (r.email_sent_at) {
            return `<div class="hp-email"><span class="b sent">Sudah dikirim</span><div class="t">${esc(r.email_sent_at)}</div>${r.email_sent_to ? `<div class="t">${esc(r.email_sent_to)}</div>` : ''}</div>`;
        }
        return `<div class="hp-email"><span class="b unsent">Belum dikirim</span></div>`;
    };
    const emailActionRenderer = (params) => {
        const r = params.data;
        const cls = r.email_sent_at ? 'sent' : 'unsent';
        const ic  = r.email_sent_at ? 'envelope-arrow-up' : 'envelope';
        const lb  = r.email_sent_at ? 'Kirim ulang' : 'Kirim email';
        const name = escAttr(r.name).replace(/'/g, "\\'");
        const email = escAttr(r.email).replace(/'/g, "\\'");
        const job  = escAttr(r.job_title).replace(/'/g, "\\'");
        const co   = escAttr(r.job_company).replace(/'/g, "\\'");
        return `<div class="hp-action"><button class="btn ${cls}" onclick="openEmailSingle_${ST}(${r.id},'${name}','${email}','${job}','${co}')"><i class="bi bi-${ic}"></i> ${lb}</button></div>`;
    };

    // ── Column builders (dinamis per stage) ──
    function buildHistoryColumns() {
        const cols = [];
        if (EMAIL_ENABLED) {
            cols.push({
                headerCheckboxSelection: true, checkboxSelection: true,
                width: 60, minWidth: 60, maxWidth: 60, pinned: 'left',
                sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true,
                headerName: '',
                cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' },
                headerClass: 'hp-checkbox-header',
            });
        }
        cols.push({ headerName: 'Kandidat', field: 'name', minWidth: 220, flex: 1.4, cellRenderer: candidateRenderer('green'), filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 }, valueGetter: p => `${p.data.name} ${p.data.email||''} ${p.data.nik||''}` });
        cols.push({ headerName: 'Posisi', field: 'job_title', minWidth: 180, flex: 1.1, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 } });
        cols.push({ headerName: 'Perusahaan', field: 'company_code', minWidth: 110, cellRenderer: companyRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });

        if (STAGE_TYPE === 'screening') {
            cols.push({ headerName: 'Hasil', field: 'detail_result', minWidth: 120, cellRenderer: screeningResultRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
            cols.push({ headerName: 'Skor', field: 'detail_score', minWidth: 90, cellRenderer: textRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
            cols.push({ headerName: 'Catatan', field: 'detail_notes', minWidth: 180, flex: 1.2, cellRenderer: textRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 } });
        } else if (['interview','interview_user','interview_hr'].includes(STAGE_TYPE)) {
            cols.push({ headerName: 'Jadwal', field: 'detail_scheduled', minWidth: 150, cellRenderer: mutedRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
            cols.push({ headerName: 'Hasil', field: 'detail_result', minWidth: 120, cellRenderer: interviewResultRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
            cols.push({ headerName: 'Skor', field: 'detail_score', minWidth: 90, cellRenderer: textRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
            cols.push({ headerName: 'Catatan', field: 'detail_notes', minWidth: 180, flex: 1.2, cellRenderer: textRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 } });
        } else if (STAGE_TYPE === 'psikotest') {
            cols.push({ headerName: 'Paket', field: 'detail_package', minWidth: 140, cellRenderer: textRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
            cols.push({ headerName: 'Hasil', field: 'detail_result', minWidth: 120, cellRenderer: psikoResultRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
            cols.push({ headerName: 'Skor', field: 'detail_score', minWidth: 90, cellRenderer: textRenderer, filter: 'agNumberColumnFilter', filterParams: { buttons:['clear'] } });
        } else if (STAGE_TYPE === 'medical') {
            cols.push({ headerName: 'Klinik', field: 'detail_clinic', minWidth: 140, cellRenderer: textRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
            cols.push({ headerName: 'Tanggal MCU', field: 'detail_scheduled', minWidth: 130, cellRenderer: mutedRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
            cols.push({ headerName: 'Hasil', field: 'detail_result', minWidth: 140, cellRenderer: medicalResultRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
        }

        cols.push({ headerName: 'Status Lanjut', field: 'status_text', minWidth: 160, cellRenderer: statusRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
        cols.push({ headerName: 'Diproses', field: 'processed_date', minWidth: 110, cellRenderer: mutedRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] }, comparator: (a,b,nA,nB) => new Date(nA.data.processed_iso) - new Date(nB.data.processed_iso) });

        if (EMAIL_ENABLED) {
            cols.push({ headerName: 'Email Notif', field: 'email_sent_at', minWidth: 150, cellRenderer: emailNotifRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
            cols.push({ headerName: 'Aksi', minWidth: 140, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellRenderer: emailActionRenderer });
        }
        return cols;
    }

    function buildFailedColumns() {
        const cols = [];
        cols.push({ headerName: 'Kandidat', field: 'name', minWidth: 220, flex: 1.4, cellRenderer: candidateRenderer('red'), filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 }, valueGetter: p => `${p.data.name} ${p.data.email||''} ${p.data.nik||''}` });
        cols.push({ headerName: 'Posisi', field: 'job_title', minWidth: 180, flex: 1.1, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 } });
        cols.push({ headerName: 'Perusahaan', field: 'company_code', minWidth: 110, cellRenderer: companyRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });

        if (STAGE_TYPE === 'screening') {
            cols.push({ headerName: 'Catatan Penolakan', field: 'fail_notes', minWidth: 220, flex: 1.5, cellRenderer: textRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 } });
            cols.push({ headerName: 'Tanggal', field: 'fail_date', minWidth: 110, cellRenderer: mutedRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
        } else if (['interview','interview_user','interview_hr'].includes(STAGE_TYPE)) {
            cols.push({ headerName: 'Tanggal Interview', field: 'fail_scheduled', minWidth: 160, cellRenderer: mutedRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
            cols.push({ headerName: 'Skor', field: 'fail_score', minWidth: 90, cellRenderer: textRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
            cols.push({ headerName: 'Catatan', field: 'fail_notes', minWidth: 180, flex: 1.2, cellRenderer: textRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 } });
        } else if (STAGE_TYPE === 'psikotest') {
            cols.push({ headerName: 'Paket', field: 'fail_package', minWidth: 140, cellRenderer: textRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
            cols.push({ headerName: 'Skor', field: 'fail_score', minWidth: 90, cellRenderer: (p) => `<div class="hp-text" style="color:#DC2626;font-weight:700;">${esc(p.value||'-')}</div>`, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
            cols.push({ headerName: 'Tanggal', field: 'fail_date', minWidth: 110, cellRenderer: mutedRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
        } else if (STAGE_TYPE === 'medical') {
            cols.push({ headerName: 'Klinik', field: 'fail_clinic', minWidth: 140, cellRenderer: textRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
            cols.push({ headerName: 'Tanggal MCU', field: 'fail_scheduled', minWidth: 130, cellRenderer: mutedRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'] } });
            cols.push({ headerName: 'Catatan', field: 'fail_notes', minWidth: 180, flex: 1.2, cellRenderer: textRenderer, filter: 'agTextColumnFilter', filterParams: { buttons:['clear'], debounceMs:200 } });
        }
        return cols;
    }

    const defaultColDef = {
        sortable: true, filter: true, floatingFilter: true, resizable: true,
        suppressMenu: true, suppressHeaderMenuButton: true,
    };

    function initGrid(divId, columnDefs, rowData, isHistory) {
        const div = document.getElementById(divId);
        if (!div || !window.agGrid) return;
        const opts = {
            columnDefs, rowData: rowData || [],
            defaultColDef,
            rowSelection: isHistory && EMAIL_ENABLED ? 'multiple' : null,
            suppressRowClickSelection: true,
            animateRows: true,
            pagination: true,
            paginationPageSize: 25,
            paginationPageSizeSelector: [10, 25, 50, 100],
            rowHeight: 58,
            headerHeight: 42,
            floatingFiltersHeight: 38,
            getRowId: p => String(p.data.id),
            onGridReady: (params) => {
                if (isHistory) window._historyGridApi[ST] = params.api;
                else           window._failedGridApi[ST]  = params.api;
                params.api.sizeColumnsToFit();
            },
            overlayNoRowsTemplate: `<div style="padding:50px 20px;text-align:center;color:#94A3B8;font-size:13px;"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="opacity:.4;margin-bottom:8px;"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M3 9h18" stroke="currentColor" stroke-width="1.5"/></svg><div>Belum ada data ${isHistory ? 'lulus' : 'tidak lulus'} di periode ini</div></div>`,
        };
        if (isHistory && EMAIL_ENABLED) {
            opts.onSelectionChanged = () => {
                if (typeof window['emailBulkUpdate_' + ST] === 'function') {
                    window['emailBulkUpdate_' + ST]();
                }
            };
        }
        agGrid.createGrid(div, opts);
    }

    function go() {
        const histData = window['_historyData_' + ST] || [];
        const failData = window['_failedData_' + ST] || [];
        initGrid('historyGrid-' + ST, buildHistoryColumns(), histData, true);
        initGrid('failedGrid-' + ST, buildFailedColumns(), failData, false);
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
    else go();
})();
</script>
@endpush