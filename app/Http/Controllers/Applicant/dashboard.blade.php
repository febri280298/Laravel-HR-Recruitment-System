@extends('layouts.app')
@section('title','Dashboard Pelamar')
@section('page-title','Dashboard')

@section('content')
@php $user = auth()->user(); $profile = $user->profile; @endphp

<!-- Welcome Banner -->
<div class="p-4 mb-4 rounded-3" style="background:linear-gradient(135deg,#1e3a8a,#2563EB,#7C3AED);color:#fff;">
    <div class="row align-items-center">
        <div class="col">
            <h4 style="font-family:'Sora',sans-serif;font-weight:800;margin-bottom:4px;">Selamat datang, {{ Str::words($user->name,2,'') }}! 👋</h4>
            <p style="color:rgba(255,255,255,.75);font-size:14px;margin:0;">Pantau status lamaran dan temukan peluang karier terbaik di sini.</p>
        </div>
        <div class="col-auto d-none d-md-block">
            <div style="background:rgba(255,255,255,.1);border-radius:14px;padding:16px 20px;text-align:center;">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,.6);margin-bottom:4px;">Kelengkapan Profil</div>
                <div style="font-family:'Sora',sans-serif;font-size:2rem;font-weight:800;">{{ $profileCompletion ?? 0 }}%</div>
            </div>
        </div>
    </div>
</div>

@if(($profileCompletion ?? 0) < 80)
<div class="alert border-0 rounded-3 mb-4 d-flex align-items-center gap-3" style="background:#FEF3C7;color:#92400E;">
    <i class="bi bi-exclamation-triangle-fill" style="font-size:20px;"></i>
    <div>
        <strong>Profil Anda belum lengkap ({{ $profileCompletion ?? 0 }}%)</strong>
        <div style="font-size:13px;margin-top:2px;">Lengkapi profil Anda untuk meningkatkan peluang diterima kerja. <a href="{{ route('applicant.profile') }}" class="text-warning fw-bold">Lengkapi Sekarang →</a></div>
    </div>
</div>
@endif

<!-- Stats -->
<div class="row g-3 mb-4">
    @foreach([
        ['Total Lamaran','total_applications','bi-send','#DBEAFE','#2563EB'],
        ['Menunggu Review','pending','bi-hourglass','#FEF3C7','#D97706'],
        ['Tahap Interview','interview','bi-camera-video','#EDE9FE','#7C3AED'],
        ['Diterima','accepted','bi-check-circle','#D1FAE5','#059669'],
    ] as $s)
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="icon-box" style="background:{{ $s[3] }};color:{{ $s[4] }};"><i class="bi {{ $s[0] }}"></i></div>
            <div class="value" style="color:{{ $s[4] }};">{{ $stats[$s[1]] ?? 0 }}</div>
            <div class="label">{{ $s[0] }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4">
    <!-- Applications + Tracker -->
    <div class="col-lg-8">

        {{-- ═══ PROGRESS TRACKER PER LAMARAN ═══ --}}
        @forelse($trackerData ?? [] as $tracker)
        @php $app = $tracker['application']; $steps = $tracker['steps']; @endphp
        <div class="card mb-4" style="border-radius:16px;overflow:hidden;">
            {{-- Header card --}}
            <div style="background:linear-gradient(135deg,#0F172A,#1E3A8A);padding:16px 20px;display:flex;align-items:center;justify-content:space-between;">
                <div>
                    <div style="color:#fff;font-size:15px;font-weight:700;">{{ $app->job->title ?? '-' }}</div>
                    <div style="color:rgba(255,255,255,.6);font-size:12px;margin-top:2px;">
                        {{ $app->job->department->name ?? '-' }} &nbsp;·&nbsp; Lamar: {{ $app->created_at->format('d M Y') }}
                    </div>
                </div>
                @php
                $statusMap=['applied'=>['Terkirim','#DBEAFE','#1D4ED8'],'screening'=>['Screening','#EDE9FE','#6D28D9'],'interview'=>['Interview','#FEF3C7','#92400E'],'assessment'=>['Assessment','#FCE7F3','#9D174D'],'offered'=>['Penawaran','#D1FAE5','#065F46'],'hired'=>['Diterima ✓','#DCFCE7','#166534'],'rejected'=>['Ditolak','#FEE2E2','#991B1B'],'withdrawn'=>['Ditarik','#F1F5F9','#475569']];
                $sm=$statusMap[$app->status]??['—','#F1F5F9','#475569'];
                @endphp
                <span style="background:{{ $sm[1] }};color:{{ $sm[2] }};font-size:12px;font-weight:700;padding:5px 14px;border-radius:20px;white-space:nowrap;">{{ $sm[0] }}</span>
            </div>

            {{-- Flow Steps --}}
            <div style="padding:20px 20px 8px;background:#fff;">
                <div style="display:flex;align-items:flex-start;gap:0;position:relative;">
                    @foreach($steps as $i => $step)
                    @php
                        $isLast  = $i === count($steps)-1;
                        $isDone  = $step['state'] === 'done';
                        $isActive= $step['state'] === 'active';
                        $isFail  = $step['state'] === 'fail';
                        $isWait  = $step['state'] === 'waiting';
                        $isSkip  = $step['skip'] ?? false;

                        // Colors
                        if ($isDone)        { $bg='#059669'; $border='#059669'; $textC='#fff'; $lineBg='#059669'; }
                        elseif ($isActive)  { $bg='#2563EB'; $border='#2563EB'; $textC='#fff'; $lineBg='#E2E8F0'; }
                        elseif ($isFail)    { $bg='#DC2626'; $border='#DC2626'; $textC='#fff'; $lineBg='#E2E8F0'; }
                        elseif ($isSkip)    { $bg='#94A3B8'; $border='#94A3B8'; $textC='#fff'; $lineBg='#059669'; }
                        else                { $bg='#F1F5F9'; $border='#CBD5E1'; $textC='#94A3B8'; $lineBg='#E2E8F0'; }
                    @endphp
                    <div style="flex:1;text-align:center;position:relative;">
                        {{-- Connector line --}}
                        @if(!$isLast)
                        <div style="position:absolute;top:20px;left:50%;right:-50%;height:3px;background:{{ $lineBg }};z-index:0;"></div>
                        @endif
                        {{-- Circle --}}
                        <div style="width:42px;height:42px;border-radius:50%;background:{{ $bg }};border:2px solid {{ $border }};display:flex;align-items:center;justify-content:center;margin:0 auto 8px;position:relative;z-index:1;font-size:18px;
                            @if($isActive) box-shadow:0 0 0 4px rgba(37,99,235,.2); @endif">
                            @if($isDone)
                                <i class="bi bi-check-lg" style="color:#fff;font-size:18px;font-weight:900;"></i>
                            @elseif($isFail)
                                <i class="bi bi-x-lg" style="color:#fff;font-size:16px;"></i>
                            @elseif($isSkip)
                                <i class="bi bi-arrow-right" style="color:#fff;font-size:14px;"></i>
                            @else
                                <span>{{ $step['icon'] }}</span>
                            @endif
                        </div>
                        {{-- Label --}}
                        <div style="font-size:11.5px;font-weight:{{ $isActive ? '700' : '600' }};color:{{ $isActive ? '#0F172A' : ($isDone ? '#059669' : ($isFail ? '#DC2626' : '#94A3B8')) }};">
                            {{ $step['label'] }}
                        </div>
                        {{-- Detail --}}
                        <div style="font-size:10.5px;color:{{ $isActive ? '#2563EB' : ($isDone ? '#059669' : ($isFail ? '#DC2626' : '#CBD5E1')) }};margin-top:2px;padding:0 4px;line-height:1.4;">
                            {{ $step['detail'] }}
                        </div>
                        {{-- Download MCU button --}}
                        @if(($step['key'] ?? '') === 'mcu' && ($step['can_download'] ?? false))
                        <a href="{{ route('applicant.mcu.download', $step['mcu_id']) }}"
                           style="display:inline-block;margin-top:6px;background:#0F766E;color:#fff;font-size:10px;font-weight:700;padding:4px 10px;border-radius:20px;text-decoration:none;">
                            <i class="bi bi-download me-1"></i>Surat MCU
                        </a>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Active step highlight --}}
            @foreach($steps as $step)
            @if($step['state'] === 'active' || $step['state'] === 'fail')
            <div style="margin:0 20px 16px;padding:10px 14px;border-radius:10px;background:{{ $step['state']==='fail' ? '#FEF2F2' : '#EFF6FF' }};border:1px solid {{ $step['state']==='fail' ? '#FECACA' : '#BFDBFE' }};">
                <div style="font-size:12.5px;font-weight:600;color:{{ $step['state']==='fail' ? '#DC2626' : '#1D4ED8' }};">
                    @if($step['state'] === 'fail')
                        ❌ Tidak lulus tahap <strong>{{ $step['label'] }}</strong>. Proses seleksi selesai.
                    @else
                        📍 Tahap aktif: <strong>{{ $step['label'] }}</strong> — {{ $step['detail'] }}
                    @endif
                </div>
            </div>
            @break
            @endif
            @endforeach
        </div>
        @empty
        <div class="card mb-4">
            <div class="card-body text-center py-5">
                <i class="bi bi-briefcase" style="font-size:36px;color:#CBD5E1;"></i>
                <div style="font-size:14px;color:#64748B;margin-top:8px;">Belum ada lamaran</div>
                <a href="{{ route('applicant.jobs') }}" class="btn btn-primary btn-sm mt-2">Cari Lowongan</a>
            </div>
        </div>
        @endforelse

        {{-- Lamaran ditolak / ditarik --}}
        @php $rejectedApps = ($applications??collect())->whereIn('status',['rejected','withdrawn']); @endphp
        @if($rejectedApps->count() > 0)
        <div class="card">
            <div class="card-header" style="font-size:13px;color:#94A3B8;">
                <i class="bi bi-archive me-2"></i>Riwayat Lamaran (Ditolak / Ditarik)
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Posisi</th><th>Departemen</th><th>Tgl Lamar</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($rejectedApps as $app)
                        <tr>
                            <td><div style="font-size:13.5px;font-weight:600;">{{ $app->job->title??'-' }}</div></td>
                            <td style="font-size:13px;color:#64748B;">{{ $app->job->department->name??'-' }}</td>
                            <td style="font-size:13px;color:#64748B;">{{ $app->created_at->format('d M Y') }}</td>
                            <td>
                                @php $sm = $app->status==='rejected' ? ['Ditolak','#FEE2E2','#991B1B'] : ['Ditarik','#F1F5F9','#475569']; @endphp
                                <span style="background:{{ $sm[1] }};color:{{ $sm[2] }};font-size:11.5px;font-weight:600;padding:4px 12px;border-radius:20px;">{{ $sm[0] }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Profile Completion -->
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-person-check me-2 text-primary"></i>Kelengkapan Profil</div>
            <div class="card-body">
                @php
                $items = [
                    ['Data KTP', (bool)$user->nik],
                    ['Foto Profil', (bool)($profile->photo ?? false)],
                    ['Data Pribadi', (bool)($profile->phone ?? false)],
                    ['Pendidikan', $user->education->count() > 0],
                    ['Pengalaman', $user->experiences->count() > 0],
                    ['Skill', $user->skills->count() > 0],
                    ['Upload CV', $user->documents->where('document_type','cv')->count() > 0],
                ];
                $done = collect($items)->filter(fn($i) => $i[1])->count();
                $percent = round(($done / count($items)) * 100);
                @endphp
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span style="font-size:13px;font-weight:600;">Progress</span>
                    <span style="font-size:14px;font-weight:700;color:#2563EB;">{{ $percent }}%</span>
                </div>
                <div style="height:8px;border-radius:4px;background:#E2E8F0;overflow:hidden;margin-bottom:16px;">
                    <div style="height:100%;width:{{ $percent }}%;background:linear-gradient(90deg,#2563EB,#7C3AED);border-radius:4px;transition:.5s;"></div>
                </div>
                @foreach($items as $item)
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span style="font-size:13px;color:#374151;">{{ $item[0] }}</span>
                    <i class="bi bi-{{ $item[1] ? 'check-circle-fill text-success' : 'circle text-muted' }}" style="font-size:16px;"></i>
                </div>
                @endforeach
                <a href="{{ route('applicant.profile') }}" class="btn btn-primary btn-sm w-100 mt-2">Lengkapi Profil</a>
            </div>
        </div>

        <!-- MCU Card -->
        @if(isset($mcuSchedules) && $mcuSchedules->count() > 0)
        @foreach($mcuSchedules as $mcu)
        <div class="card mb-4" style="border:2px solid #99F6E4;border-radius:14px;overflow:hidden;">
            {{-- Header --}}
            <div style="background:linear-gradient(135deg,#134E4A,#0F766E);padding:14px 18px;display:flex;align-items:center;justify-content:space-between;">
                <div class="d-flex align-items-center gap-2">
                    <span style="font-size:22px;">🏥</span>
                    <div>
                        <div style="color:#fff;font-size:14px;font-weight:700;">Medical Check Up</div>
                        <div style="color:rgba(255,255,255,.7);font-size:11px;">{{ $mcu->application->job->title ?? '-' }}</div>
                    </div>
                </div>
                @php
                    $sc=['scheduled'=>['#FEF3C7','#92400E','⏳ Terjadwal'],'in_progress'=>['#DBEAFE','#1D4ED8','🔄 Proses'],'completed'=>['#D1FAE5','#065F46','✅ Selesai']];
                    $c=$sc[$mcu->status]??['#F1F5F9','#475569','—'];
                @endphp
                <span style="background:{{ $c[0] }};color:{{ $c[1] }};font-size:11px;font-weight:700;padding:4px 12px;border-radius:20px;">{{ $c[2] }}</span>
            </div>
            {{-- Body --}}
            <div class="card-body py-3 px-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-calendar-date" style="color:#0F766E;font-size:15px;"></i>
                    <span style="font-size:13px;font-weight:600;color:#0F172A;">
                        {{ \Carbon\Carbon::parse($mcu->scheduled_date)->locale('id')->isoFormat('dddd, D MMMM Y') }}
                    </span>
                </div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-hospital" style="color:#0F766E;font-size:15px;"></i>
                    <span style="font-size:13px;color:#374151;">{{ $mcu->clinic_name ?? '-' }}</span>
                </div>
                @if($mcu->clinic_address)
                <div class="d-flex align-items-start gap-2 mb-2">
                    <i class="bi bi-geo-alt" style="color:#0F766E;font-size:15px;margin-top:1px;"></i>
                    <span style="font-size:12.5px;color:#64748B;">{{ $mcu->clinic_address }}</span>
                </div>
                @endif
                @if($mcu->candidate_notes)
                <div class="mt-2 p-2 rounded-2" style="background:#FFFBEB;border:1px solid #FDE68A;font-size:12px;color:#92400E;">
                    <i class="bi bi-info-circle me-1"></i>{{ $mcu->candidate_notes }}
                </div>
                @endif

                {{-- Hasil MCU jika sudah selesai --}}
                @if($mcu->status === 'completed' && $mcu->result !== 'pending')
                @php $rc=['fit'=>['#D1FAE5','#065F46','✅ Fit / Sehat'],'fit_with_notes'=>['#FEF3C7','#92400E','⚠️ Fit dengan Catatan'],'unfit'=>['#FEE2E2','#991B1B','❌ Tidak Fit']]; $r=$rc[$mcu->result]??['#F1F5F9','#475569','—']; @endphp
                <div class="d-flex align-items-center gap-2 mt-3 p-2 rounded-2" style="background:{{ $r[0] }};border:1px solid {{ $r[0] }};">
                    <span style="font-size:13px;font-weight:700;color:{{ $r[1] }};">Hasil: {{ $r[2] }}</span>
                    @if($mcu->result_notes)
                    <span style="font-size:12px;color:{{ $r[1] }};">— {{ $mcu->result_notes }}</span>
                    @endif
                </div>
                @endif
            </div>
            {{-- Footer: Tombol Download --}}
            <div style="background:#F0FDFA;border-top:1px solid #99F6E4;padding:12px 18px;">
                <a href="{{ route('applicant.mcu.download', $mcu) }}"
                   class="btn w-100 fw-bold" style="background:linear-gradient(135deg,#0F766E,#0891B2);color:#fff;border-radius:10px;font-size:13.5px;padding:10px;">
                    <i class="bi bi-file-earmark-arrow-down me-2" style="font-size:16px;"></i>
                    Download Surat Pengantar MCU
                </a>
            </div>
        </div>
        @endforeach
        @endif

        <!-- Upcoming Interviews -->
        <div class="card">
            <div class="card-header"><i class="bi bi-calendar-event me-2 text-primary"></i>Interview Mendatang</div>
            <div class="card-body">
                @forelse($upcomingInterviews ?? [] as $iv)
                <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
                    <div style="background:#EFF6FF;border-radius:10px;padding:8px 12px;text-align:center;min-width:48px;">
                        <div style="font-size:10px;font-weight:700;color:#2563EB;text-transform:uppercase;">{{ \Carbon\Carbon::parse($iv->scheduled_at)->format('M') }}</div>
                        <div style="font-size:20px;font-weight:800;color:#0F172A;line-height:1;">{{ \Carbon\Carbon::parse($iv->scheduled_at)->format('d') }}</div>
                    </div>
                    <div>
                        <div style="font-size:13.5px;font-weight:600;">{{ $iv->application->job->title ?? '-' }}</div>
                        <div style="font-size:12px;color:#64748B;">{{ \Carbon\Carbon::parse($iv->scheduled_at)->format('H:i') }} WIB</div>
                        <div style="font-size:12px;color:#2563EB;font-weight:500;">{{ ucfirst($iv->interview_type) }}</div>
                    </div>
                </div>
                @empty
                <div class="text-center py-3">
                    <i class="bi bi-calendar-x" style="font-size:28px;color:#CBD5E1;"></i>
                    <div style="font-size:13px;color:#94A3B8;margin-top:8px;">Tidak ada interview mendatang</div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
