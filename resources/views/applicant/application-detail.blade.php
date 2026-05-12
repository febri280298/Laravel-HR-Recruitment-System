@extends('layouts.app')
@section('title','Detail Lamaran')
@section('page-title','Detail Lamaran')

@push('styles')
<style>
    /* ─── Hero ─── */
    .det-hero {
        background:linear-gradient(135deg,#0F172A 0%,#1E293B 100%);
        border-radius:18px;
        padding:28px 28px 24px;
        margin-bottom:22px;
        position:relative;
        overflow:hidden;
        color:#fff;
    }
    .det-hero::before { content:'';position:absolute;top:-100px;right:-50px;width:300px;height:300px;background:radial-gradient(circle,rgba(37,99,235,.25) 0%,transparent 65%);pointer-events:none; }
    .det-hero::after  { content:'';position:absolute;bottom:-80px;left:20%;width:240px;height:240px;background:radial-gradient(circle,rgba(245,158,11,.15) 0%,transparent 65%);pointer-events:none; }
    .det-hero-row { display:flex;align-items:flex-start;gap:18px;position:relative;z-index:1; }
    .det-hero-logo { width:64px;height:64px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:800;color:#fff;flex-shrink:0;border:2px solid rgba(255,255,255,.15); }
    .det-hero-title { font-size:22px;font-weight:800;letter-spacing:-.4px;line-height:1.2;margin-bottom:6px; }
    .det-hero-meta { font-size:13px;color:rgba(255,255,255,.65);display:flex;flex-wrap:wrap;gap:14px;align-items:center; }
    .det-hero-back { display:inline-flex;align-items:center;gap:6px;font-size:12px;color:rgba(255,255,255,.7);text-decoration:none;margin-bottom:14px;font-weight:600; }
    .det-hero-back:hover { color:#fff; }
    .det-hero-status { display:inline-flex;align-items:center;gap:7px;padding:7px 16px;border-radius:30px;font-size:13px;font-weight:700;margin-top:14px; }

    /* ─── Card umum ─── */
    .det-card { background:#fff;border-radius:14px;border:1px solid #E5E7EB;margin-bottom:18px;overflow:hidden; }
    .det-card-head { padding:16px 20px;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;gap:8px;font-size:14px;font-weight:700;color:#0F172A; }
    .det-card-head i { color:#3B82F6; }
    .det-card-body { padding:20px; }

    /* ─── Timeline (besar, kanan, vertikal) ─── */
    .tl { position:relative;padding-left:0; }
    .tl-step { position:relative;display:flex;gap:18px;padding-bottom:24px; }
    .tl-step:last-child { padding-bottom:0; }
    .tl-step::before {
        content:'';
        position:absolute;
        left:18px;
        top:38px;
        bottom:-10px;
        width:2px;
        background:#E2E8F0;
    }
    .tl-step:last-child::before { display:none; }
    .tl-step.done::before { background:#10B981; }
    .tl-step.current::before { background:linear-gradient(to bottom, #3B82F6 0%, #3B82F6 50%, #E2E8F0 50%, #E2E8F0 100%); }

    .tl-icon {
        width:38px;height:38px;border-radius:50%;
        background:#fff;border:2.5px solid #E2E8F0;
        display:flex;align-items:center;justify-content:center;
        font-size:14px;color:#94A3B8;
        flex-shrink:0;z-index:1;
        transition:all .3s;
    }
    .tl-step.done .tl-icon { background:#10B981;border-color:#10B981;color:#fff; }
    .tl-step.current .tl-icon {
        background:#3B82F6;border-color:#3B82F6;color:#fff;
        box-shadow:0 0 0 4px rgba(59,130,246,.2);
        animation:tlPulse 2s ease-in-out infinite;
    }
    .tl-step.failed .tl-icon { background:#EF4444;border-color:#EF4444;color:#fff; }
    @keyframes tlPulse {
        0%,100% { box-shadow:0 0 0 4px rgba(59,130,246,.2); }
        50%     { box-shadow:0 0 0 9px rgba(59,130,246,.05); }
    }

    .tl-content { flex:1;min-width:0;padding-top:5px; }
    .tl-label { font-size:13.5px;font-weight:700;color:#94A3B8; }
    .tl-step.done .tl-label    { color:#0F172A; }
    .tl-step.current .tl-label { color:#1D4ED8; }
    .tl-step.failed .tl-label  { color:#991B1B; }
    .tl-time { font-size:11.5px;color:#94A3B8;margin-top:2px; }
    .tl-desc { font-size:12.5px;color:#64748B;margin-top:4px;line-height:1.55; }
    .tl-step.current .tl-desc { color:#1E40AF; }

    .tl-stage-badge { display:inline-block;font-size:10px;font-weight:700;padding:2px 8px;border-radius:6px;margin-left:6px;text-transform:uppercase;letter-spacing:.4px; }

    /* ─── Detail row ─── */
    .det-row { display:grid;grid-template-columns:repeat(2,1fr);gap:14px;font-size:13.5px; }
    @media (max-width:640px) { .det-row { grid-template-columns:1fr; } }
    .det-row-label { font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:#94A3B8;margin-bottom:3px; }
    .det-row-val { font-size:14px;font-weight:600;color:#1E293B; }

    /* ─── Activity log (riwayat detail) ─── */
    .act { padding:14px 0;border-bottom:1px solid #F1F5F9;display:flex;gap:12px; }
    .act:last-child { border-bottom:none;padding-bottom:0; }
    .act-dot { width:8px;height:8px;border-radius:50%;background:#3B82F6;flex-shrink:0;margin-top:6px; }
    .act-content { flex:1; }
    .act-title { font-size:13px;font-weight:600;color:#1E293B; }
    .act-time { font-size:11px;color:#94A3B8;margin-top:2px; }
    .act-note { font-size:12.5px;color:#64748B;margin-top:4px;line-height:1.5;background:#F8FAFC;padding:8px 12px;border-radius:8px;border-left:3px solid #3B82F6; }

    /* ─── Interview / Event card ─── */
    .ev-card { padding:14px 16px;border:1.5px solid #E5E7EB;border-radius:12px;margin-bottom:10px;background:#fff;transition:all .2s; }
    .ev-card:hover { border-color:#CBD5E1; }
    .ev-card.upcoming { border-color:#BFDBFE;background:linear-gradient(135deg,#fff,#EFF6FF); }
    .ev-card.completed { opacity:.75; }
    .ev-card-head { display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px;flex-wrap:wrap; }
    .ev-card-title { font-size:13.5px;font-weight:700;color:#0F172A; }
    .ev-card-time { font-size:12.5px;color:#2563EB;font-weight:600;display:flex;align-items:center;gap:4px;margin-bottom:6px; }
</style>
@endpush

@section('content')
@php
    $isStaff = $application->job?->position_type === 'staff';
    $code    = $application->job?->company?->code ?? 'BTC';
    $logoBgs = [
        'BTC' => 'linear-gradient(135deg,#1E3A8A,#2563EB)',
        'BTP' => 'linear-gradient(135deg,#064E3B,#059669)',
        'RIM' => 'linear-gradient(135deg,#4C1D95,#7C3AED)',
    ];
    $logoBg = $logoBgs[$code] ?? '#0F172A';

    // ─── Timeline stages ───────────────────────────────────────
    // Setiap stage punya status_keys yang menandakan stage tsb DONE/CURRENT
    $stagesNonStaff = [
        ['key'=>'apply',      'label'=>'Lamaran Terkirim',   'icon'=>'bi-send-fill',          'on'=>['applied','screening','screening_passed','psikotest','interview','interview_hr_invite','interview_hr','interview_hr_passed','staff_medical','staff_medical_passed','offering','offering_accepted','staff_contract','hired']],
        ['key'=>'screening',  'label'=>'Pre Screening',      'icon'=>'bi-funnel-fill',        'on'=>['screening','screening_passed','psikotest','interview','interview_hr_invite','interview_hr','interview_hr_passed','staff_medical','staff_medical_passed','offering','offering_accepted','staff_contract','hired']],
        ['key'=>'psikotest',  'label'=>'Psikotes',           'icon'=>'bi-clipboard-check-fill','on'=>['psikotest','interview','interview_hr_invite','interview_hr','interview_hr_passed','staff_medical','staff_medical_passed','offering','offering_accepted','staff_contract','hired']],
        ['key'=>'interview',  'label'=>'Interview',          'icon'=>'bi-camera-video-fill',  'on'=>['interview','interview_hr_invite','interview_hr','interview_hr_passed','staff_medical','staff_medical_passed','offering','offering_accepted','staff_contract','hired']],
        ['key'=>'mcu',        'label'=>'Medical Check-up',   'icon'=>'bi-clipboard-pulse',    'on'=>['staff_medical','staff_medical_passed','offering','offering_accepted','staff_contract','hired']],
        ['key'=>'offering',   'label'=>'Offering Letter',    'icon'=>'bi-envelope-paper-fill','on'=>['offering','offering_accepted','staff_contract','hired']],
        ['key'=>'hired',      'label'=>'Diterima Kerja',     'icon'=>'bi-trophy-fill',        'on'=>['hired']],
    ];

    $stagesStaff = [
        ['key'=>'apply',         'label'=>'Lamaran Terkirim',   'icon'=>'bi-send-fill',          'on'=>['applied','screening','screening_passed','interview_hr_invite','interview_hr','interview_hr_passed','interview_user_invite','interview_user','assessment_invite','assessment','assessment_passed','mcu_invite','staff_medical','staff_medical_passed','offering_invite','offering','offering_accepted','staff_contract','hired']],
        ['key'=>'screening',     'label'=>'Pre Screening',      'icon'=>'bi-funnel-fill',        'on'=>['screening','screening_passed','interview_hr_invite','interview_hr','interview_hr_passed','interview_user_invite','interview_user','assessment_invite','assessment','assessment_passed','mcu_invite','staff_medical','staff_medical_passed','offering_invite','offering','offering_accepted','staff_contract','hired']],
        ['key'=>'interview_hr',  'label'=>'Interview HR',       'icon'=>'bi-mic-fill',           'on'=>['interview_hr_invite','interview_hr','interview_hr_passed','interview_user_invite','interview_user','assessment_invite','assessment','assessment_passed','mcu_invite','staff_medical','staff_medical_passed','offering_invite','offering','offering_accepted','staff_contract','hired']],
        ['key'=>'interview_user','label'=>'Interview User',     'icon'=>'bi-people-fill',        'on'=>['interview_user_invite','interview_user','assessment_invite','assessment','assessment_passed','mcu_invite','staff_medical','staff_medical_passed','offering_invite','offering','offering_accepted','staff_contract','hired']],
        ['key'=>'assessment',    'label'=>'Assessment',         'icon'=>'bi-clipboard-check-fill','on'=>['assessment_invite','assessment','assessment_passed','mcu_invite','staff_medical','staff_medical_passed','offering_invite','offering','offering_accepted','staff_contract','hired']],
        ['key'=>'mcu',           'label'=>'Medical Check-up',   'icon'=>'bi-clipboard-pulse',    'on'=>['mcu_invite','staff_medical','staff_medical_passed','offering_invite','offering','offering_accepted','staff_contract','hired']],
        ['key'=>'offering',      'label'=>'Offering Letter',    'icon'=>'bi-envelope-paper-fill','on'=>['offering_invite','offering','offering_accepted','staff_contract','hired']],
        ['key'=>'contract',      'label'=>'Tanda Tangan Kontrak','icon'=>'bi-pen-fill',          'on'=>['staff_contract','hired']],
        ['key'=>'hired',         'label'=>'Resmi Bergabung',    'icon'=>'bi-trophy-fill',        'on'=>['hired']],
    ];

    $stages = $isStaff ? $stagesStaff : $stagesNonStaff;
    $isFailed = in_array($application->status, ['rejected','withdrawn']);

    // Map status → "current" stage key
    $currentStageKey = match($application->status) {
        'applied'                => 'screening', // baru lamar, nunggu screening
        'screening'              => 'screening',
        'screening_passed'       => $isStaff ? 'interview_hr' : 'psikotest',
        'psikotest'              => 'psikotest',
        'interview_hr_invite','interview_hr','interview_hr_passed' => 'interview_hr',
        'interview_user_invite','interview_user' => 'interview_user',
        'interview'              => 'interview',
        'assessment_invite','assessment','assessment_passed' => 'assessment',
        'mcu_invite','staff_medical','staff_medical_passed' => 'mcu',
        'offering_invite','offering','offering_accepted' => 'offering',
        'staff_contract'         => 'contract',
        'hired'                  => 'hired',
        default                  => 'screening',
    };

    $statusBadgeMap = [
        'applied'             => ['Terkirim',          '#DBEAFE','#1D4ED8','bi-send'],
        'screening'           => ['Sedang Discreening','#EDE9FE','#6D28D9','bi-funnel'],
        'screening_passed'    => ['Lulus Pre Screening','#E0E7FF','#3730A3','bi-check2-circle'],
        'interview_hr_invite' => ['Undangan Interview HR', '#FEF3C7','#92400E','bi-envelope'],
        'interview_hr'        => ['Tahap Interview HR',    '#FEF3C7','#92400E','bi-camera-video'],
        'interview_hr_passed' => ['Lulus Interview HR',    '#FEF3C7','#92400E','bi-check2-circle'],
        'interview_user_invite'=> ['Undangan Interview User','#DDD6FE','#5B21B6','bi-envelope'],
        'interview_user'      => ['Tahap Interview User',  '#DDD6FE','#5B21B6','bi-camera-video'],
        'interview'           => ['Tahap Interview',       '#FEF3C7','#92400E','bi-camera-video'],
        'assessment_invite'   => ['Undangan Assessment',   '#FCE7F3','#9D174D','bi-envelope'],
        'assessment'          => ['Tahap Assessment',      '#FCE7F3','#9D174D','bi-clipboard-check'],
        'assessment_passed'   => ['Lulus Assessment',      '#FCE7F3','#9D174D','bi-check2-circle'],
        'psikotest'           => ['Tahap Psikotes',        '#FCE7F3','#9D174D','bi-clipboard-check'],
        'mcu_invite'          => ['Undangan MCU',          '#CFFAFE','#0E7490','bi-envelope'],
        'staff_medical'       => ['Tahap Medical Check Up','#CFFAFE','#0E7490','bi-clipboard-pulse'],
        'staff_medical_passed'=> ['Lulus Medical',         '#CFFAFE','#0E7490','bi-check2-circle'],
        'offering_invite'     => ['Offering Disiapkan',    '#DDD6FE','#5B21B6','bi-envelope'],
        'offering'            => ['Mendapat Penawaran',    '#FEF3C7','#92400E','bi-envelope-check'],
        'offering_accepted'   => ['Tawaran Diterima',      '#D1FAE5','#065F46','bi-check2-circle'],
        'staff_contract'      => ['Menunggu Tanda Tangan', '#FED7AA','#9A3412','bi-pen'],
        'hired'               => ['Diterima Bekerja!',     '#DCFCE7','#166534','bi-check-circle-fill'],
        'rejected'            => ['Tidak Diterima',        '#FEE2E2','#991B1B','bi-x-circle-fill'],
        'withdrawn'           => ['Lamaran Ditarik',       '#F1F5F9','#475569','bi-dash-circle-fill'],
    ];
    $st = $statusBadgeMap[$application->status] ?? ['Unknown','#F1F5F9','#475569','bi-question-circle'];
@endphp

{{-- ═══ HERO ═══ --}}
<a href="{{ route('applicant.applications') }}" class="det-hero-back">
    <i class="bi bi-arrow-left"></i> Kembali ke Lamaran Saya
</a>

<div class="det-hero">
    <div class="det-hero-row">
        <div class="det-hero-logo" style="background:{{ $logoBg }};">
            @if($application->job?->company?->logo)
                <img src="{{ asset('storage/'.$application->job->company->logo) }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:12px;">
            @else
                {{ strtoupper(substr($application->job?->title ?? 'X', 0, 1)) }}
            @endif
        </div>
        <div style="flex:1;min-width:0;">
            <div class="det-hero-title">{{ $application->job?->title ?? '-' }}</div>
            <div class="det-hero-meta">
                <span><i class="bi bi-building me-1"></i>{{ $application->job?->company?->name ?? '-' }}</span>
                @if($application->job?->department)<span><i class="bi bi-diagram-3 me-1"></i>{{ $application->job->department->name }}</span>@endif
                @if($application->job?->location)<span><i class="bi bi-geo-alt me-1"></i>{{ $application->job->location }}</span>@endif
                <span><i class="bi bi-calendar3 me-1"></i>Dilamar {{ $application->created_at->translatedFormat('d M Y, H:i') }}</span>
            </div>
            <span class="det-hero-status" style="background:{{ $st[1] }};color:{{ $st[2] }};">
                <i class="bi {{ $st[3] }}"></i> {{ $st[0] }}
            </span>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- ═══ KIRI: TIMELINE ═══ --}}
    <div class="col-lg-7">
        <div class="det-card">
            <div class="det-card-head"><i class="bi bi-list-check"></i>Progress Lamaran</div>
            <div class="det-card-body">
                <div class="tl">
                    @foreach($stages as $stage)
                    @php
                        $isDone    = !$isFailed && in_array($application->status, $stage['on']) && $stage['key'] !== $currentStageKey;
                        $isCurrent = !$isFailed && $stage['key'] === $currentStageKey;
                        $stageClass = $isDone ? 'done' : ($isCurrent ? 'current' : 'pending');
                        if ($isFailed && $stage['key'] === $currentStageKey) $stageClass = 'failed';
                    @endphp
                    <div class="tl-step {{ $stageClass }}">
                        <div class="tl-icon">
                            @if($isDone)
                                <i class="bi bi-check-lg"></i>
                            @elseif($isFailed && $stage['key'] === $currentStageKey)
                                <i class="bi bi-x-lg"></i>
                            @else
                                <i class="bi {{ $stage['icon'] }}"></i>
                            @endif
                        </div>
                        <div class="tl-content">
                            <div class="tl-label">
                                {{ $stage['label'] }}
                                @if($isCurrent && !$isFailed)
                                    <span class="tl-stage-badge" style="background:#DBEAFE;color:#1D4ED8;">Sedang Berjalan</span>
                                @elseif($isDone)
                                    <span class="tl-stage-badge" style="background:#D1FAE5;color:#065F46;">Selesai</span>
                                @endif
                            </div>
                            @if($isCurrent && !$isFailed)
                                <div class="tl-desc">
                                    @switch($stage['key'])
                                        @case('screening')      Tim HRD sedang meninjau dokumen lamaran Anda. Mohon ditunggu. @break
                                        @case('psikotest')      Anda mendapat undangan psikotes. Cek email/dashboard untuk link tes. @break
                                        @case('interview_hr')   Bersiap untuk interview dengan tim HR. @break
                                        @case('interview_user') Interview dengan calon atasan/user. @break
                                        @case('interview')      Bersiap untuk sesi interview. @break
                                        @case('assessment')     Anda diundang mengikuti assessment/tes lanjutan. @break
                                        @case('mcu')            Lakukan medical check-up sesuai jadwal. @break
                                        @case('offering')       Selamat! Anda mendapat penawaran kerja. Silakan respon di bawah. @break
                                        @case('contract')       Tanda tangani kontrak kerja yang dikirim ke email Anda. @break
                                        @case('hired')          🎉 Selamat bergabung! @break
                                        @default Sedang dalam proses. @break
                                    @endswitch
                                </div>
                            @endif
                        </div>
                    </div>
                    @endforeach

                    @if($isFailed)
                    <div class="tl-step failed" style="margin-top:8px;">
                        <div class="tl-icon"><i class="bi bi-x-lg"></i></div>
                        <div class="tl-content">
                            <div class="tl-label" style="color:#991B1B;">{{ $application->status === 'withdrawn' ? 'Lamaran Ditarik' : 'Tidak Lolos' }}</div>
                            <div class="tl-desc" style="color:#7F1D1D;">
                                @if($application->status === 'withdrawn')
                                    Lamaran ini sudah Anda tarik dari proses rekrutmen.
                                @else
                                    Sayang sekali, Anda belum lolos di tahap ini. Tetap semangat — banyak peluang lain menunggu!
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Cover letter --}}
        @if($application->cover_letter)
        <div class="det-card">
            <div class="det-card-head"><i class="bi bi-chat-square-quote"></i>Cover Letter Anda</div>
            <div class="det-card-body">
                <p style="font-size:13.5px;color:#475569;line-height:1.7;margin:0;">{{ $application->cover_letter }}</p>
            </div>
        </div>
        @endif

        {{-- Activity log riwayat detail --}}
        <div class="det-card">
            <div class="det-card-head"><i class="bi bi-clock-history"></i>Riwayat Aktivitas</div>
            <div class="det-card-body">
                @forelse($application->statusLogs->sortByDesc('created_at') as $log)
                <div class="act">
                    <div class="act-dot"></div>
                    <div class="act-content">
                        <div class="act-title">
                            {{ $log->to_status ? ($statusBadgeMap[$log->to_status][0] ?? ucfirst(str_replace('_',' ',$log->to_status))) : '-' }}
                        </div>
                        <div class="act-time"><i class="bi bi-clock me-1"></i>{{ $log->created_at->translatedFormat('d F Y, H:i') }} · {{ $log->created_at->diffForHumans() }}</div>
                        @if($log->notes)<div class="act-note">{{ $log->notes }}</div>@endif
                    </div>
                </div>
                @empty
                <div style="text-align:center;padding:24px 0;color:#94A3B8;font-size:13px;">Belum ada riwayat aktivitas</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ═══ KANAN: SIDEBAR ═══ --}}
    <div class="col-lg-5">

        {{-- ─── Offering Letter (kalau ada) ─── --}}
        @if($application->hiring && in_array($application->status, ['offering','offering_accepted','staff_contract','hired']))
        @php
            $hiring     = $application->hiring;
            $isPending  = $application->status === 'offering';
            $headerBg   = $isPending ? 'linear-gradient(135deg,#4C1D95,#7C3AED)' : 'linear-gradient(135deg,#065F46,#059669)';
            $headerLabel= $isPending ? '💼 Penawaran Kerja — Butuh Konfirmasi' : '✅ Penawaran Kerja';
            $expired    = $hiring->offering_expires && \Carbon\Carbon::parse($hiring->offering_expires)->isPast();
        @endphp
        <div class="det-card" style="border:2px solid {{ $isPending ? '#DDD6FE' : '#A7F3D0' }};">
            <div style="padding:16px 20px;background:{{ $headerBg }};color:#fff;">
                <div style="font-weight:800;font-size:14px;">{{ $headerLabel }}</div>
                <div style="font-size:11.5px;color:rgba(255,255,255,.8);margin-top:2px;">{{ $application->job?->title ?? '-' }} · {{ $application->job?->company?->name ?? '-' }}</div>
            </div>
            <div class="det-card-body">
                <div class="det-row">
                    <div>
                        <div class="det-row-label">Gaji Ditawarkan</div>
                        <div class="det-row-val" style="color:#059669;">{{ $hiring->offered_salary ? 'Rp '.number_format($hiring->offered_salary,0,',','.') : '-' }}</div>
                    </div>
                    <div>
                        <div class="det-row-label">Mulai Kerja</div>
                        <div class="det-row-val">{{ $hiring->start_date ? $hiring->start_date->locale('id')->isoFormat('D MMM Y') : '-' }}</div>
                    </div>
                    @if($hiring->position)
                    <div>
                        <div class="det-row-label">Posisi</div>
                        <div class="det-row-val">{{ $hiring->position }}</div>
                    </div>
                    @endif
                    @if($hiring->offering_expires)
                    <div>
                        <div class="det-row-label">Batas Konfirmasi</div>
                        <div class="det-row-val" style="color:{{ $isPending ? '#DC2626' : '#64748B' }};">{{ \Carbon\Carbon::parse($hiring->offering_expires)->locale('id')->isoFormat('D MMM Y') }}</div>
                    </div>
                    @endif
                </div>

                @if($hiring->offering_notes)
                <div style="background:#F8FAFC;border-radius:10px;padding:12px;margin-top:14px;font-size:12.5px;color:#475569;">
                    <strong style="color:#1E293B;">Catatan HRD:</strong> {{ $hiring->offering_notes }}
                </div>
                @endif

                {{-- Tombol selalu muncul: backend auto-generate PDF kalau file belum di-upload HRD --}}
                <a href="{{ route('offering.preview-file', $hiring) }}" target="_blank"
                   class="btn fw-bold mt-3" style="background:linear-gradient(135deg,#2563EB,#1D4ED8);color:#fff;border-radius:10px;font-size:13px;padding:10px 18px;width:100%;">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Lihat Offering Letter (PDF)
                </a>

                @if($isPending && !$expired)
                <div style="margin-top:14px;padding:14px;background:#FFFBEB;border:1.5px solid #FDE68A;border-radius:12px;">
                    <div style="font-size:13px;font-weight:700;color:#78350F;margin-bottom:8px;"><i class="bi bi-question-circle-fill"></i> Apakah Anda menerima tawaran ini?</div>
                    <div style="font-size:11.5px;color:#92400E;margin-bottom:12px;line-height:1.6;">Konfirmasi paling lambat <strong>{{ \Carbon\Carbon::parse($hiring->offering_expires)->locale('id')->isoFormat('D MMM Y') }}</strong>. Tindakan ini tidak dapat dibatalkan.</div>
                    <div style="display:flex;gap:8px;">
                        <form method="POST" action="{{ route('applicant.applications.respond-offering', $application) }}" style="flex:2;"
                              onsubmit="return confirm('Konfirmasi: Anda MENERIMA tawaran kerja sebagai {{ addslashes($hiring->position ?? $application->job->title) }}?');">
                            @csrf
                            <input type="hidden" name="response" value="accepted">
                            <button type="submit" style="width:100%;padding:10px;border:none;border-radius:10px;background:linear-gradient(135deg,#047857,#10B981);color:#fff;font-size:13px;font-weight:700;cursor:pointer;">
                                <i class="bi bi-check2-circle me-1"></i>Terima
                            </button>
                        </form>
                        <button type="button" onclick="document.getElementById('rejectOfferingPanel').style.display='block'"
                            style="flex:1;padding:10px;border:1.5px solid #FECACA;border-radius:10px;background:#fff;color:#DC2626;font-size:12.5px;font-weight:700;cursor:pointer;">
                            <i class="bi bi-x-circle me-1"></i>Tolak
                        </button>
                    </div>
                    <div id="rejectOfferingPanel" style="display:none;margin-top:10px;padding:10px;background:#FEF2F2;border-radius:10px;">
                        <form method="POST" action="{{ route('applicant.applications.respond-offering', $application) }}"
                              onsubmit="return confirm('Konfirmasi: Anda MENOLAK tawaran ini?');">
                            @csrf
                            <input type="hidden" name="response" value="rejected">
                            <textarea name="notes" rows="2" placeholder="Alasan menolak (opsional)" style="width:100%;padding:8px 10px;border:1.5px solid #FECACA;border-radius:8px;font-size:12.5px;outline:none;"></textarea>
                            <button type="submit" style="width:100%;margin-top:8px;padding:8px;border:none;border-radius:8px;background:#DC2626;color:#fff;font-size:12px;font-weight:700;cursor:pointer;">
                                <i class="bi bi-x-circle me-1"></i>Konfirmasi Tolak
                            </button>
                        </form>
                    </div>
                </div>
                @elseif($expired)
                <div style="margin-top:12px;padding:10px 12px;background:#FEE2E2;border:1px solid #FECACA;border-radius:10px;font-size:12px;color:#991B1B;">
                    <i class="bi bi-clock-fill me-1"></i> Tawaran sudah lewat batas konfirmasi.
                </div>
                @elseif($application->status === 'offering_accepted')
                <div style="margin-top:12px;padding:10px 12px;background:#D1FAE5;border:1px solid #A7F3D0;border-radius:10px;font-size:12px;color:#065F46;">
                    <i class="bi bi-check-circle-fill me-1"></i> Tawaran sudah Anda <strong>terima</strong>.
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- ─── Interview Schedule ─── --}}
        @php
            $visibleInterviews = $application->interviews
                ->whereNotIn('status', ['cancelled'])
                ->sortBy(fn($iv) => $iv->status === 'scheduled' ? 0 : ($iv->status === 'completed' ? 1 : 2));
            $typeLabels = [
                'pre_screening' => 'Pre Interview HR',
                'user' => 'Interview User',
                'hr' => 'Interview HR',
                'technical' => 'Technical Interview',
                'final' => 'Final Interview',
                'panel' => 'Panel Interview',
            ];
        @endphp
        @if($visibleInterviews->count())
        <div class="det-card">
            <div class="det-card-head"><i class="bi bi-camera-video"></i>Jadwal Interview</div>
            <div class="det-card-body">
                @foreach($visibleInterviews as $iv)
                @php
                    $isOnline = $iv->location && preg_match('/https?:\/\//i', $iv->location);
                    $isPast   = $iv->scheduled_at && \Carbon\Carbon::parse($iv->scheduled_at)->isPast();
                    $cardClass = $iv->status === 'scheduled' && !$isPast ? 'upcoming' : ($iv->status === 'completed' ? 'completed' : '');
                    $badge = match($iv->status) {
                        'scheduled' => $isPast ? ['#FEF3C7','#92400E','⏳ Menunggu hasil'] : ['#DBEAFE','#1D4ED8','📅 Akan datang'],
                        'completed' => ['#D1FAE5','#065F46','✅ Selesai'],
                        default     => ['#F1F5F9','#475569', ucfirst($iv->status)],
                    };
                @endphp
                <div class="ev-card {{ $cardClass }}">
                    <div class="ev-card-head">
                        <div class="ev-card-title">{{ $typeLabels[$iv->interview_type] ?? ucfirst($iv->interview_type) }}</div>
                        <span style="background:{{ $badge[0] }};color:{{ $badge[1] }};font-size:10.5px;font-weight:700;padding:3px 9px;border-radius:20px;">{{ $badge[2] }}</span>
                    </div>
                    <div class="ev-card-time">
                        <i class="bi bi-calendar-event"></i>
                        {{ \Carbon\Carbon::parse($iv->scheduled_at)->translatedFormat('l, d F Y') }} · {{ \Carbon\Carbon::parse($iv->scheduled_at)->format('H:i') }} WIB
                    </div>
                    @if($iv->location)
                        @if($isOnline)
                        <a href="{{ $iv->location }}" target="_blank"
                            style="display:inline-flex;align-items:center;gap:6px;padding:7px 14px;background:linear-gradient(135deg,#2563EB,#1D4ED8);color:#fff;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;margin-top:4px;">
                            <i class="bi bi-camera-video-fill"></i> Buka Link Meeting
                        </a>
                        @else
                        <div style="font-size:12px;color:#475569;margin-top:4px;"><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $iv->location }}</div>
                        @endif
                    @endif
                    @if($iv->notes)
                    <div style="font-size:12px;color:#64748B;margin-top:8px;background:#F8FAFC;padding:8px 10px;border-radius:8px;border-left:3px solid #2563EB;">{{ $iv->notes }}</div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- ─── Job summary ─── --}}
        <div class="det-card">
            <div class="det-card-head"><i class="bi bi-info-circle"></i>Detail Lowongan</div>
            <div class="det-card-body">
                <div class="det-row">
                    @if($application->job?->employment_type)
                    <div>
                        <div class="det-row-label">Tipe</div>
                        <div class="det-row-val">{{ ucwords(str_replace('_',' ', $application->job->employment_type)) }}</div>
                    </div>
                    @endif
                    @if($application->job?->work_type)
                    <div>
                        <div class="det-row-label">Sistem</div>
                        <div class="det-row-val">{{ ucfirst($application->job->work_type) }}</div>
                    </div>
                    @endif
                    @if($application->job?->salary_min && $application->job?->salary_max)
                    <div style="grid-column:1/-1;">
                        <div class="det-row-label">Range Gaji</div>
                        <div class="det-row-val" style="color:#059669;">
                            Rp {{ number_format($application->job->salary_min,0,',','.') }} — Rp {{ number_format($application->job->salary_max,0,',','.') }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
