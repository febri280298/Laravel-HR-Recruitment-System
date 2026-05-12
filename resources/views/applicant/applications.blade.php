@extends('layouts.app')
@section('title','Lamaran Saya')
@section('page-title','Lamaran Saya')

@push('styles')
<style>
    .ap-stats { display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px; }
    @media (max-width:768px) { .ap-stats { grid-template-columns:repeat(2,1fr); } }
    .ap-stat { background:#fff;border-radius:14px;padding:18px 20px;border:1px solid #E5E7EB;display:flex;align-items:center;gap:14px;transition:transform .2s,box-shadow .2s; }
    .ap-stat:hover { transform:translateY(-2px);box-shadow:0 8px 20px rgba(0,0,0,.06); }
    .ap-stat-icon { width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0; }
    .ap-stat-n { font-size:24px;font-weight:800;color:#0F172A;line-height:1; }
    .ap-stat-l { font-size:11.5px;color:#64748B;font-weight:600;text-transform:uppercase;letter-spacing:.6px;margin-top:3px; }

    .ap-filter { display:flex;gap:8px;margin-bottom:18px;flex-wrap:wrap; }
    .ap-tab { padding:7px 16px;border-radius:20px;border:1.5px solid #E5E7EB;background:#fff;font-size:12.5px;font-weight:600;color:#64748B;cursor:pointer;transition:all .2s; }
    .ap-tab:hover { border-color:#CBD5E1;color:#374151; }
    .ap-tab.active { background:#0F172A;color:#fff;border-color:#0F172A; }
    .ap-tab .cnt { background:rgba(255,255,255,.2);padding:1px 7px;border-radius:10px;font-size:10.5px;margin-left:4px; }
    .ap-tab:not(.active) .cnt { background:#F1F5F9;color:#64748B; }

    .ap-card { background:#fff;border-radius:14px;border:1.5px solid #E5E7EB;margin-bottom:14px;overflow:hidden;transition:all .25s;cursor:pointer; }
    .ap-card:hover { transform:translateY(-2px);box-shadow:0 12px 30px rgba(0,0,0,.07);border-color:#CBD5E1; }
    .ap-card-body { padding:18px 20px;display:flex;align-items:center;gap:18px; }
    .ap-logo { width:54px;height:54px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:800;color:#fff;flex-shrink:0; }
    .ap-info { flex:1;min-width:0; }
    .ap-info-title { font-size:15px;font-weight:700;color:#0F172A;margin-bottom:3px;display:flex;align-items:center;gap:8px;flex-wrap:wrap; }
    .ap-info-meta { font-size:12.5px;color:#64748B;display:flex;align-items:center;gap:10px;flex-wrap:wrap; }
    .ap-info-meta i { color:#94A3B8; }
    .ap-status { font-size:11px;font-weight:700;padding:5px 12px;border-radius:20px;white-space:nowrap;text-transform:uppercase;letter-spacing:.4px; }
    .ap-arrow { color:#CBD5E1;font-size:18px;flex-shrink:0; }
    .ap-card:hover .ap-arrow { color:#2563EB;transform:translateX(3px); }

    .ap-empty { text-align:center;padding:60px 20px;background:#fff;border-radius:16px;border:1.5px dashed #E5E7EB; }

    .ap-progress { display:flex;align-items:center;gap:6px;font-size:11px;color:#94A3B8;margin-top:6px;font-weight:600; }
    .ap-progress-bar { flex:1;height:4px;background:#F1F5F9;border-radius:2px;overflow:hidden;max-width:140px; }
    .ap-progress-bar-fill { height:100%;border-radius:2px;transition:width .5s; }
</style>
@endpush

@section('content')
@php
    // Hitung stats
    $allApps = auth()->user()->applications;
    $cntActive = $allApps->whereNotIn('status', ['hired','rejected','withdrawn'])->count();
    $cntHired  = $allApps->where('status','hired')->count();
    $cntRejected = $allApps->whereIn('status', ['rejected','withdrawn'])->count();
    $cntTotal = $allApps->count();

    // Status badge map (sama untuk listing & detail)
    $statusMap = [
        'applied'             => ['Terkirim',          '#DBEAFE','#1D4ED8','bi-send'],
        'screening'           => ['Screening',         '#EDE9FE','#6D28D9','bi-funnel'],
        'screening_passed'    => ['Lulus Screening',   '#E0E7FF','#3730A3','bi-check2-circle'],
        'interview_hr_invite' => ['Undangan HR',       '#FEF3C7','#92400E','bi-envelope'],
        'interview_hr'        => ['Interview HR',      '#FEF3C7','#92400E','bi-camera-video'],
        'interview_hr_passed' => ['Lulus HR',          '#FEF3C7','#92400E','bi-check2-circle'],
        'interview_user_invite'=> ['Undangan User',    '#DDD6FE','#5B21B6','bi-envelope'],
        'interview_user'      => ['Interview User',    '#DDD6FE','#5B21B6','bi-camera-video'],
        'interview'           => ['Interview',         '#FEF3C7','#92400E','bi-camera-video'],
        'assessment_invite'   => ['Undangan Tes',      '#FCE7F3','#9D174D','bi-envelope'],
        'assessment'          => ['Assessment/Tes',    '#FCE7F3','#9D174D','bi-clipboard-check'],
        'assessment_passed'   => ['Lulus Assessment',  '#FCE7F3','#9D174D','bi-check2-circle'],
        'psikotest'           => ['Psikotes',          '#FCE7F3','#9D174D','bi-clipboard-check'],
        'mcu_invite'          => ['Undangan MCU',      '#CFFAFE','#0E7490','bi-envelope'],
        'staff_medical'       => ['Medical Check Up',  '#CFFAFE','#0E7490','bi-clipboard-pulse'],
        'staff_medical_passed'=> ['Lulus MCU',         '#CFFAFE','#0E7490','bi-check2-circle'],
        'offering_invite'     => ['Offering Disiapkan','#DDD6FE','#5B21B6','bi-envelope'],
        'offering'            => ['Penawaran',         '#FEF3C7','#92400E','bi-envelope-check'],
        'offering_accepted'   => ['Tawaran Diterima',  '#D1FAE5','#065F46','bi-check2-circle'],
        'staff_contract'      => ['Tanda Tangan Kontrak','#FED7AA','#9A3412','bi-pen'],
        'hired'               => ['Diterima Kerja',    '#DCFCE7','#166534','bi-check-circle'],
        'rejected'            => ['Tidak Diterima',    '#FEE2E2','#991B1B','bi-x-circle'],
        'withdrawn'           => ['Ditarik',           '#F1F5F9','#475569','bi-dash-circle'],
    ];

    // Logo gradient per company code
    $logoBgs = [
        'BTC' => 'linear-gradient(135deg,#1E3A8A,#2563EB)',
        'BTP' => 'linear-gradient(135deg,#064E3B,#059669)',
        'RIM' => 'linear-gradient(135deg,#4C1D95,#7C3AED)',
    ];
@endphp

{{-- ─── STATS ─── --}}
<div class="ap-stats">
    <div class="ap-stat">
        <div class="ap-stat-icon" style="background:#DBEAFE;color:#1D4ED8;"><i class="bi bi-folder2"></i></div>
        <div><div class="ap-stat-n">{{ $cntTotal }}</div><div class="ap-stat-l">Total Lamaran</div></div>
    </div>
    <div class="ap-stat">
        <div class="ap-stat-icon" style="background:#FEF3C7;color:#92400E;"><i class="bi bi-hourglass-split"></i></div>
        <div><div class="ap-stat-n">{{ $cntActive }}</div><div class="ap-stat-l">Sedang Berjalan</div></div>
    </div>
    <div class="ap-stat">
        <div class="ap-stat-icon" style="background:#DCFCE7;color:#166534;"><i class="bi bi-check2-circle"></i></div>
        <div><div class="ap-stat-n">{{ $cntHired }}</div><div class="ap-stat-l">Diterima</div></div>
    </div>
    <div class="ap-stat">
        <div class="ap-stat-icon" style="background:#FEE2E2;color:#991B1B;"><i class="bi bi-x-circle"></i></div>
        <div><div class="ap-stat-n">{{ $cntRejected }}</div><div class="ap-stat-l">Tidak Lanjut</div></div>
    </div>
</div>

{{-- ─── FILTER TABS ─── --}}
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div class="ap-filter">
        <button class="ap-tab active" data-filter="all">Semua <span class="cnt">{{ $cntTotal }}</span></button>
        <button class="ap-tab" data-filter="active">Berjalan <span class="cnt">{{ $cntActive }}</span></button>
        <button class="ap-tab" data-filter="hired">Diterima <span class="cnt">{{ $cntHired }}</span></button>
        <button class="ap-tab" data-filter="rejected">Tidak Lanjut <span class="cnt">{{ $cntRejected }}</span></button>
    </div>
    <a href="{{ route('applicant.jobs') }}" class="btn btn-primary btn-sm" style="border-radius:8px;font-weight:600;">
        <i class="bi bi-search me-1"></i>Cari Lowongan Baru
    </a>
</div>

{{-- ─── APPLICATION CARDS ─── --}}
<div id="ap-list">
    @forelse($applications as $app)
    @php
        $code = $app->job?->company?->code ?? 'BTC';
        $bg   = $logoBgs[$code] ?? '#0F172A';
        $logoText = strtoupper(substr($app->job?->title ?? 'X', 0, 1));
        $s = $statusMap[$app->status] ?? ['Unknown', '#F1F5F9', '#475569', 'bi-question-circle'];

        // Estimasi progress 0-100 dari status
        $stageOrder = [
            'applied' => 10, 'screening' => 15, 'screening_passed' => 20,
            'interview_hr_invite' => 25, 'interview_hr' => 30, 'interview_hr_passed' => 40,
            'interview_user_invite' => 42, 'interview_user' => 45, 'interview' => 35,
            'assessment_invite' => 50, 'assessment' => 55, 'assessment_passed' => 65, 'psikotest' => 50,
            'mcu_invite' => 70, 'staff_medical' => 75, 'staff_medical_passed' => 80,
            'offering_invite' => 82, 'offering' => 85, 'offering_accepted' => 90,
            'staff_contract' => 95, 'hired' => 100,
            'rejected' => 100, 'withdrawn' => 100,
        ];
        $progress = $stageOrder[$app->status] ?? 10;
        $isFinal = in_array($app->status, ['hired','rejected','withdrawn']);
        $progColor = match(true) {
            $app->status === 'hired'                       => '#10B981',
            in_array($app->status, ['rejected','withdrawn']) => '#EF4444',
            default                                         => '#3B82F6',
        };

        $filterClass = match(true) {
            $app->status === 'hired'                          => 'fc-hired',
            in_array($app->status, ['rejected','withdrawn'])  => 'fc-rejected',
            default                                            => 'fc-active',
        };
    @endphp
    <a href="{{ route('applicant.applications.show', $app) }}" class="ap-card-link {{ $filterClass }}" style="text-decoration:none;display:block;">
        <div class="ap-card">
            <div class="ap-card-body">
                <div class="ap-logo" style="background:{{ $bg }};">
                    @if($app->job?->company?->logo)
                        <img src="{{ asset('storage/'.$app->job->company->logo) }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:12px;">
                    @else
                        {{ $logoText }}
                    @endif
                </div>
                <div class="ap-info">
                    <div class="ap-info-title">
                        {{ $app->job?->title ?? '-' }}
                        @if($app->job?->position_type === 'staff')
                            <span style="background:#FEF3C7;color:#92400E;font-size:9.5px;font-weight:700;padding:2px 7px;border-radius:6px;text-transform:uppercase;">Staff</span>
                        @else
                            <span style="background:#E0E7FF;color:#3730A3;font-size:9.5px;font-weight:700;padding:2px 7px;border-radius:6px;text-transform:uppercase;">Non-Staff</span>
                        @endif
                    </div>
                    <div class="ap-info-meta">
                        <span><i class="bi bi-building me-1"></i>{{ $app->job?->company?->name ?? '-' }}</span>
                        @if($app->job?->department)<span><i class="bi bi-diagram-3 me-1"></i>{{ $app->job->department->name }}</span>@endif
                        @if($app->job?->location)<span><i class="bi bi-geo-alt me-1"></i>{{ $app->job->location }}</span>@endif
                        <span><i class="bi bi-calendar3 me-1"></i>{{ $app->created_at->translatedFormat('d M Y') }}</span>
                    </div>
                    <div class="ap-progress">
                        <span style="color:{{ $progColor }};">{{ $progress }}%</span>
                        <div class="ap-progress-bar"><div class="ap-progress-bar-fill" style="width:{{ $progress }}%;background:{{ $progColor }};"></div></div>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;align-items:flex-end;gap:8px;flex-shrink:0;">
                    <span class="ap-status" style="background:{{ $s[1] }};color:{{ $s[2] }};">
                        <i class="bi {{ $s[3] }} me-1"></i>{{ $s[0] }}
                    </span>
                </div>
                <i class="bi bi-chevron-right ap-arrow" style="transition:all .2s;"></i>
            </div>
        </div>
    </a>
    @empty
    <div class="ap-empty">
        <i class="bi bi-folder2-open" style="font-size:56px;color:#CBD5E1;"></i>
        <h6 style="margin-top:14px;font-weight:700;color:#1E293B;">Belum ada lamaran</h6>
        <p style="color:#64748B;font-size:13px;margin-bottom:16px;">Yuk mulai cari lowongan yang sesuai dengan minatmu</p>
        <a href="{{ route('applicant.jobs') }}" class="btn btn-primary" style="border-radius:8px;"><i class="bi bi-search me-1"></i>Cari Lowongan</a>
    </div>
    @endforelse
</div>

@if($applications->hasPages())
<div class="d-flex justify-content-center mt-3">{{ $applications->links() }}</div>
@endif

@push('scripts')
<script>
document.querySelectorAll('.ap-tab').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.ap-tab').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const f = btn.dataset.filter;
        document.querySelectorAll('.ap-card-link').forEach(card => {
            const show = f === 'all'
                || (f === 'active' && card.classList.contains('fc-active'))
                || (f === 'hired' && card.classList.contains('fc-hired'))
                || (f === 'rejected' && card.classList.contains('fc-rejected'));
            card.style.display = show ? 'block' : 'none';
        });
    });
});
</script>
@endpush
@endsection
