@extends('layouts.app')
@section('title','Psikotes Opsional')
@section('page-title','Non-Staff — Tahap 2: Psikotes (Opsional)')

@php
    $companyColors = ['BTC'=>['#1D4ED8','#DBEAFE'],'BTP'=>['#059669','#D1FAE5'],'RIM'=>['#7C3AED','#EDE9FE'],'BTI'=>['#EA580C','#FED7AA'],'BMI'=>['#0891B2','#CFFAFE'],'BMS'=>['#DB2777','#FCE7F3']];
    $readyGridData = $ready->map(function($app) use ($companyColors) {
        $coCode = $app->job?->company?->code;
        $coCol  = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
        return [
            'app_id'        => $app->id,
            'name'          => $app->user->name,
            'initial'       => mb_substr($app->user->name, 0, 1),
            'email'         => $app->user->email ?? '',
            'job_title'     => $app->job?->title ?? '-',
            'dept_name'     => $app->job?->department?->name ?? '-',
            'company_code'  => $coCode,
            'company_fg'    => $coCol[0],
            'company_bg'    => $coCol[1],
            'applied_date'  => $app->created_at->format('d M Y'),
            'applied_iso'   => $app->created_at->toIso8601String(),
        ];
    })->values();

    $sessionsGridData = $sessions->map(function($app) use ($companyColors) {
        // Pick session yang relevan: prioritas in-flight (pending/in_progress) →
        // completed-but-not-released → latest fallback.
        $session = $app->psikotestSessions->whereIn('status',['pending','in_progress'])->first()
                ?? $app->psikotestSessions->where('status','completed')->whereNull('result_released_at')->first()
                ?? $app->psikotestSessions->first();
        $coCode = $app->job?->company?->code;
        $coCol  = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
        // Status badge label per state (termasuk completed dengan pass/fail)
        $st = $session?->status ?? 'pending';
        $stColors = match(true) {
            $st === 'pending'     => ['#FEF3C7','#D97706','⏳ Menunggu'],
            $st === 'in_progress' => ['#DBEAFE','#2563EB','🔄 Dikerjakan'],
            $st === 'completed' && $session?->result === 'pass' => ['#D1FAE5','#065F46','✅ Lulus — Perlu Release'],
            $st === 'completed' && $session?->result === 'fail' => ['#FEE2E2','#991B1B','❌ Tidak Lulus — Perlu Review'],
            $st === 'completed'   => ['#E0E7FF','#3730A3','✅ Selesai — Perlu Review'],
            default               => ['#F1F5F9','#475569', ucfirst($st)],
        };
        return [
            'app_id'             => $app->id,
            'session_id'         => $session?->id,
            'session_status'     => $st,
            'result'             => $session?->result,            // 'pass' | 'fail' | 'pending'
            'is_released'        => $session?->result_released_at ? true : false,
            'passing_score'      => $session?->package?->passing_score ?? 60,
            'name'               => $app->user->name,
            'initial'            => mb_substr($app->user->name, 0, 1),
            'email'              => $app->user->email ?? '',
            'job_title'          => $app->job?->title ?? '-',
            'job_company'        => $app->job?->company?->name ?? '',
            'company_code'       => $coCode,
            'company_fg'         => $coCol[0],
            'company_bg'         => $coCol[1],
            'package'            => $session?->package?->title ?? '-',
            'expires_fmt'        => $session?->expires_at?->format('d M Y · H:i') ?? '-',
            'expires_at_sub'     => $session?->expires_at ? \Carbon\Carbon::parse($session->expires_at)->format('Y-m-d H:i:s') : '',
            'invitation_sent_at' => $session?->invitation_sent_at ? \Carbon\Carbon::parse($session->invitation_sent_at)->format('d M Y H:i') : null,
            'invitation_sent_to' => $session?->invitation_sent_to,
            'status_bg'          => $stColors[0],
            'status_fg'          => $stColors[1],
            'status_label'       => $stColors[2],
            'score'              => $session?->score !== null ? $session->score : null,
            'session_link'       => $session ? url('/applicant/psikotest/'.$session->id) : '',
            'release_url'        => $session ? route('hrd.nonstaff.psikotest.release', $session) : '',
            'override_pass_url'  => $session ? route('hrd.nonstaff.psikotest.override-pass', $session) : '',
            'csrf'               => csrf_token(),
        ];
    })->values();
@endphp

@section('content')
@php $currentStep = 1; @endphp
@include('hrd.nonstaff._flow')
@include('hrd.nonstaff._modals')
@include('hrd.nonstaff._modal-skip')

@include('hrd.nonstaff._company-filter')

{{-- ═══ STATISTIK ═══ --}}
@include('hrd.partials._stage-stats', ['stats' => $stats])

<style>
.ps-bulk-bar { display:none; align-items:center; justify-content:space-between; gap:10px; padding:10px 16px; }
.ps-bulk-bar.amber { background:linear-gradient(135deg,#FEF3C7,#FDE68A); border-bottom:1.5px solid #FCD34D; }
.ps-bulk-bar.cyan  { background:linear-gradient(135deg,#CFFAFE,#A5F3FC); border-bottom:1.5px solid #67E8F9; }
.ps-bulk-pill { color:#fff; font-size:11px; font-weight:800; padding:3px 11px; border-radius:20px; }
.ps-bulk-btn { border:none; cursor:pointer; padding:7px 14px; border-radius:9px; font-size:12px; font-weight:700; display:inline-flex; align-items:center; gap:6px; color:#fff; box-shadow:0 2px 8px rgba(0,0,0,.08); }
.ps-bulk-btn:hover { transform:translateY(-1px); }
.ps-bulk-btn.amber { background:linear-gradient(135deg,#92400E,#D97706); }
.ps-bulk-btn.cyan  { background:linear-gradient(135deg,#0E7490,#0891B2); }
.ps-cb { width:16px; height:16px; cursor:pointer; }
.ps-cb.amber { accent-color:#D97706; }
.ps-cb.cyan  { accent-color:#0891B2; }

/* Bulk Assign Modal */
.psb-overlay { position:fixed; inset:0; z-index:10100; background:rgba(8,12,30,.65); backdrop-filter:blur(6px); opacity:0; transition:opacity .3s; display:none; }
.psb-overlay.show { display:block; opacity:1; }
.psb-panel { position:fixed; z-index:10110; top:50%; left:50%; transform:translate(-50%,-54%) scale(.93); width:min(560px,96vw); max-height:90vh; background:#fff; border-radius:22px; box-shadow:0 32px 80px rgba(0,0,0,.2); opacity:0; overflow:hidden; display:none; flex-direction:column; }
.psb-panel.show { display:flex; opacity:1; transform:translate(-50%,-50%) scale(1); transition:opacity .35s, transform .4s cubic-bezier(.16,1,.3,1); }
.psb-header { padding:18px 22px 16px; position:relative; overflow:hidden; }
.psb-header::before { content:''; position:absolute; top:-25px; right:-25px; width:120px; height:120px; border-radius:50%; background:rgba(255,255,255,.08); }
.psb-body { padding:18px 22px; overflow-y:auto; flex:1; }
.psb-footer { padding:14px 22px 20px; display:flex; gap:10px; border-top:1px solid #F1F5F9; }
.psb-input { width:100%; padding:10px 12px; border-radius:11px; border:1.5px solid #E2E8F0; font-size:13px; outline:none; box-sizing:border-box; font-family:inherit; }
.psb-input:focus { border-color:#D97706; box-shadow:0 0 0 3px rgba(217,119,6,.12); }
.psb-label { font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:1px; color:#94A3B8; display:block; margin-bottom:6px; }
.psb-name-list { display:flex; flex-wrap:wrap; gap:6px; padding:10px; background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:12px; max-height:160px; overflow-y:auto; margin-bottom:14px; }
.psb-chip { display:inline-flex; align-items:center; gap:7px; padding:5px 11px; background:#fff; border:1.5px solid #E2E8F0; border-radius:20px; font-size:12px; font-weight:600; color:#1E293B; }
.psb-chip-av { width:20px; height:20px; border-radius:50%; background:linear-gradient(135deg,#92400E,#D97706); color:#fff; font-size:10px; font-weight:800; display:flex; align-items:center; justify-content:center; }
</style>

<div class="alert border-0 mb-4" style="background:linear-gradient(135deg,#FFFBEB,#FEF3C7);border:1.5px solid #FDE68A !important;border-radius:12px;">
    <div class="d-flex align-items-start gap-3">
        <div style="font-size:22px;">💡</div>
        <div><div style="font-size:14px;font-weight:700;color:#92400E;">Tahap Psikotest Bersifat Opsional</div>
        <div style="font-size:13px;color:#78350F;margin-top:2px;">HRD dapat memberikan psikotest, atau klik <strong>Lewati</strong> untuk langsung ke Interview HR.</div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12">
    {{-- Siap Diproses - Table --}}
    <div class="card" style="border:2px solid #FDE68A;">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2" style="background:#FFFBEB;padding:12px 16px;">
            <div class="d-flex align-items-center gap-2">
                <div style="width:30px;height:30px;border-radius:8px;background:#D97706;display:flex;align-items:center;justify-content:center;"><i class="bi bi-journal-check text-white" style="font-size:13px;"></i></div>
                <div>
                    <div style="font-size:13px;font-weight:700;color:#78350F;">Siap Diproses Psikotest</div>
                    <div style="font-size:11px;color:#D97706;">Lulus interview user — menunggu psikotest atau lewati langsung ke Interview HR</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span style="background:#D97706;color:#fff;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $ready->count() }} kandidat</span>
            </div>
        </div>

        {{-- ══ BULK ACTION BAR — Beri Psikotest Kumpulan ══ --}}
        <div id="readyBulkBar" class="ps-bulk-bar amber">
            <div style="display:flex;align-items:center;gap:8px;">
                <span class="ps-bulk-pill" style="background:#92400E;"><span id="readyBulkCount">0</span> dipilih</span>
                <button type="button" onclick="readyBulkClear()" style="background:transparent;border:none;color:#78350F;font-size:11px;font-weight:600;cursor:pointer;text-decoration:underline;">Batal</button>
            </div>
            <button type="button" class="ps-bulk-btn amber" onclick="openPsikoBulkAssign()">
                <i class="bi bi-journal-plus"></i> Beri Psikotest Kumpulan
            </button>
        </div>

        <div class="card-body p-0">
            <div id="agPsikoReadyGrid" class="ag-theme-quartz hp-grid" style="width:100%;height:480px;"></div>
            <script>window._psikoReadyData = @json($readyGridData);</script>
        </div>

@if(false)
                <table>
                    <tbody>
                    @foreach($ready as $app)
                    <tr style="border-bottom:1px solid #FEF9C3;transition:background .15s;" onmouseover="this.style.background='#FFFBEB'" onmouseout="this.style.background=''">
                        <td style="padding:12px 12px;">
                            <input type="checkbox" class="ps-cb amber ready-cb" value="{{ $app->id }}"
                                   data-display-name="{{ $app->user->name }}"
                                   data-job="{{ $app->job->title ?? '' }}"
                                   onclick="readyBulkUpdate()">
                        </td>
                        <td style="padding:12px 16px;">
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#D97706,#92400E);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                                <div>
                                    <div style="font-size:13.5px;font-weight:700;color:#1E293B;">{{ $app->user->name }}</div>
                                    <div style="font-size:11.5px;color:#94A3B8;">{{ $app->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:13px;font-weight:500;color:#374151;">{{ $app->job->title ?? '-' }}<br><span style="font-size:11px;color:#94A3B8;">{{ $app->job->department->name ?? '-' }}</span></td>
                        <td>@include('hrd.nonstaff._company-badge',['company'=>$app->job->company??null])</td>
                        <td style="font-size:12px;color:#64748B;">{{ $app->created_at->format('d M Y') }}</td>
                        <td style="text-align:center;">
                            <div class="d-flex gap-1 justify-content-center flex-wrap">
                                <button class="btn btn-sm fw-bold" style="background:#D97706;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;white-space:nowrap;"
                                    onclick="openPsiko({{ $app->id }},'{{ addslashes($app->user->name) }}')">
                                    <i class="bi bi-journal-plus me-1"></i>Beri Psikotest
                                </button>
                                <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;white-space:nowrap;"
                                    onclick="openPsikoSkip({{ $app->id }},'{{ addslashes($app->user->name) }}')">
                                    <i class="bi bi-skip-forward me-1"></i>Lewati
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
@endif {{-- close ready legacy --}}
    </div>
    </div>{{-- end col-12 siap diproses --}}

    <div class="col-12">
    {{-- Sesi Psikotest Berjalan - full width --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2" style="padding:10px 14px;">
                <div><i class="bi bi-clipboard-data me-2 text-primary"></i><span style="font-weight:600;">Sesi Psikotest Berjalan</span>
                <span style="background:#DBEAFE;color:#1D4ED8;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;margin-left:6px;">{{ $sessions->count() }}</span></div>
            </div>

            {{-- ══ BULK ACTION BAR — Email Undangan ══ --}}
            <div id="schedBulkBar" class="ps-bulk-bar cyan">
                <div style="display:flex;align-items:center;gap:8px;">
                    <span class="ps-bulk-pill" style="background:#0E7490;"><span id="schedBulkCount">0</span> dipilih</span>
                    <button type="button" onclick="schedBulkClear()" style="background:transparent;border:none;color:#0E7490;font-size:11px;font-weight:600;cursor:pointer;text-decoration:underline;">Batal</button>
                </div>
                <button type="button" class="ps-bulk-btn cyan" onclick="openInviteEmailBulk_pk()">
                    <i class="bi bi-envelope-paper-fill"></i> Kirim Email Undangan
                </button>
            </div>

            <div class="card-body p-0">
                <div id="agPsikoSessGrid" class="ag-theme-quartz hp-grid" style="width:100%;height:520px;"></div>
                <script>window._psikoSessData = @json($sessionsGridData);</script>
            </div>

@if(false)
                <table>
                    <tbody>
                    @foreach($sessions as $app)
                    @php
                        $session = $app->psikotestSessions->whereIn('status',['pending','in_progress'])->first() ?? $app->psikotestSessions->first();
                        $stMap = ['pending'=>['#FEF3C7','#D97706','⏳ Menunggu'],'in_progress'=>['#DBEAFE','#2563EB','🔄 Dikerjakan'],'completed'=>['#D1FAE5','#059669','✅ Selesai']];
                        $st = $session?->status ?? 'pending';
                        $invSentAt = $session?->invitation_sent_at;
                        $invSentTo = $session?->invitation_sent_to;
                    @endphp
                    <tr style="border-bottom:1px solid #F1F5F9;transition:background .15s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background=''">
                        <td style="padding:11px 12px;">
                            @if($session && in_array($session->status, ['pending','in_progress']))
                                <input type="checkbox" class="ps-cb cyan sched-cb" value="{{ $session->id }}"
                                       data-app-id="{{ $app->id }}"
                                       data-display-name="{{ $app->user->name }}"
                                       data-email="{{ $app->user->email ?? '' }}"
                                       data-job="{{ $app->job->title ?? '' }}"
                                       data-company="{{ $app->job->company->name ?? '' }}"
                                       data-deadline="{{ $session->expires_at ? \Carbon\Carbon::parse($session->expires_at)->format('Y-m-d H:i:s') : '' }}"
                                       data-link="{{ url('/applicant/psikotest/'.$session->id) }}"
                                       onclick="schedBulkUpdate()">
                            @endif
                        </td>
                        <td style="padding:11px 16px;">
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#2563EB,#1D4ED8);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                                <div>
                                    <div style="font-size:13px;font-weight:600;color:#1E293B;">{{ $app->user->name }}</div>
                                    <div style="font-size:11px;color:#94A3B8;">{{ $app->job->title }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:12.5px;padding:11px 16px;font-weight:600;">{{ $session?->package?->title ?? '-' }}</td>
                        <td style="font-size:12px;color:#DC2626;font-weight:600;padding:11px 16px;">{{ $session?->expires_at?->format('d M Y · H:i') ?? '-' }}</td>
                        <td style="padding:11px 16px;">
                            @if($invSentAt)
                                <span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;">Sudah dikirim</span>
                                <div style="font-size:10.5px;color:#94A3B8;margin-top:2px;">{{ \Carbon\Carbon::parse($invSentAt)->format('d M Y H:i') }}</div>
                                @if($invSentTo)<div style="font-size:10.5px;color:#94A3B8;">{{ $invSentTo }}</div>@endif
                            @else
                                <span style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;">Belum dikirim</span>
                            @endif
                        </td>
                        <td style="padding:11px 16px;"><span style="background:{{ $stMap[$st][0] ?? '#F1F5F9' }};color:{{ $stMap[$st][1] ?? '#475569' }};font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $stMap[$st][2] ?? ucfirst($st) }}</span></td>
                        <td style="font-size:14px;font-weight:800;color:#1E293B;padding:11px 16px;">{{ $session?->score!==null ? $session->score : '—' }}</td>
                        <td style="text-align:center;padding:11px 16px;">
                            @if($session && in_array($session->status, ['pending','in_progress']))
                            <button type="button" class="btn btn-sm fw-bold"
                                style="background:{{ $invSentAt ? '#F8FAFC' : '#CFFAFE' }};color:{{ $invSentAt ? '#64748B' : '#0E7490' }};border:1.5px solid {{ $invSentAt ? '#E2E8F0' : '#67E8F9' }};border-radius:8px;font-size:11px;padding:5px 11px;"
                                onclick="openInviteEmailSingle_pk({{ $app->id }}, '{{ addslashes($app->user->name) }}', '{{ addslashes($app->user->email ?? '') }}', '{{ addslashes($app->job->title ?? '') }}', '{{ addslashes($app->job->company->name ?? '') }}', '{{ $session->expires_at ? \Carbon\Carbon::parse($session->expires_at)->format('Y-m-d H:i:s') : '' }}', '{{ url('/applicant/psikotest/'.$session->id) }}')">
                                <i class="bi bi-envelope{{ $invSentAt ? '-arrow-up' : '' }}"></i> {{ $invSentAt ? 'Resend' : 'Email' }}
                            </button>
                            @else
                                <span style="color:#CBD5E1;font-size:12px;">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
@endif {{-- close sessions legacy --}}
    </div>{{-- end card sesi psikotest --}}
    </div>{{-- end col-12 sesi psikotest --}}
</div>{{-- end row --}}

{{-- ══ MODAL: BULK ASSIGN PSIKOTEST ══ --}}
<div id="psbAssignOverlay" class="psb-overlay" onclick="closePsikoBulkAssign()"></div>
<div id="psbAssignPanel" class="psb-panel">
    <div class="psb-header" style="background:linear-gradient(135deg,#78350F,#D97706,#F59E0B);">
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;">
            <div>
                <div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.6px;color:rgba(255,255,255,.6);margin-bottom:4px;">Non-Staff · Tahap 4 · Bulk</div>
                <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0;font-family:'Plus Jakarta Sans',sans-serif;">📋 Beri Psikotest Kumpulan</h4>
                <div style="font-size:12.5px;color:rgba(255,255,255,.75);margin-top:3px;">Paket & deadline yang sama untuk <strong id="psbCount">0</strong> kandidat</div>
            </div>
            <button onclick="closePsikoBulkAssign()" style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.18);border:none;color:#fff;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.psikotest.bulk-assign') }}" id="psbAssignForm">
        @csrf
        <div id="psbAssignIds"></div>
        <div class="psb-body">
            <label class="psb-label">Daftar Kandidat (<span id="psbCountText">0</span>)</label>
            <div id="psbNames" class="psb-name-list"></div>

            <label class="psb-label">Paket Psikotest *</label>
            <select name="package_id" class="psb-input" required style="margin-bottom:12px;">
                <option value="">— Pilih paket —</option>
                @foreach($packages as $p)
                <option value="{{ $p->id }}">{{ $p->title }} · {{ $p->duration_minutes }} menit · passing {{ $p->passing_score }}</option>
                @endforeach
            </select>

            <label class="psb-label">Deadline Pengerjaan *</label>
            <input type="datetime-local" name="expires_at" class="psb-input" required min="{{ now()->addHour()->format('Y-m-d\TH:i') }}">
            <div style="font-size:11px;color:#94A3B8;margin-top:5px;">Setelah deadline, sesi otomatis kadaluarsa. Disarankan beri waktu min. 24 jam.</div>
        </div>
        <div class="psb-footer">
            <button type="button" class="psb-input" style="flex:1;background:#fff;color:#64748B;font-weight:700;cursor:pointer;border:1.5px solid #E2E8F0;" onclick="closePsikoBulkAssign()">Batal</button>
            <button type="submit" style="flex:2;padding:11px;border-radius:11px;border:none;background:linear-gradient(135deg,#92400E,#D97706);color:#fff;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 4px 14px rgba(217,119,6,.35);">
                <i class="bi bi-journal-plus"></i> Assign ke Semua
            </button>
        </div>
    </form>
</div>

{{-- ══ MODAL: KIRIM EMAIL UNDANGAN PSIKOTEST (single + bulk) ══ --}}
@include('hrd.nonstaff._email-invite-modal', [
    'idx'       => 'pk',
    'stageKey'  => 'psikotest_invite',
    'stageName' => 'Psikotest CBT',
    'eventKey'  => 'ns_psikotest_assigned',
])

{{-- ══ HISTORY & GAGAL ══ --}}
<div class="mt-4">
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:8px;display:flex;align-items:center;gap:8px;">
        <i class="bi bi-bar-chart-line-fill"></i> Rekapan Psikotest
    </div>
    @include('hrd.nonstaff._history-panel', [
        'stageLabel' => 'Psikotest',
        'stageType'  => 'psikotest',
    ])
</div>

@push('scripts')
<script>
// ══════════════════════════════════════════════════════════════
// BULK 1 — ASSIGN PSIKOTEST KUMPULAN — AG Grid backed
// ══════════════════════════════════════════════════════════════
let _agPsikoReadyApi = null;

function readyBulkUpdate() {
    const rows = _agPsikoReadyApi ? _agPsikoReadyApi.getSelectedRows() : [];
    document.getElementById('readyBulkCount').textContent = rows.length;
    document.getElementById('readyBulkBar').style.display = rows.length > 0 ? 'flex' : 'none';
}
function readyBulkClear() {
    if (_agPsikoReadyApi) _agPsikoReadyApi.deselectAll();
    readyBulkUpdate();
}

function openPsikoBulkAssign() {
    const rows = _agPsikoReadyApi ? _agPsikoReadyApi.getSelectedRows() : [];
    if (rows.length === 0) return;

    const namesEl = document.getElementById('psbNames');
    const idsEl   = document.getElementById('psbAssignIds');
    namesEl.innerHTML = '';
    idsEl.innerHTML   = '';

    rows.forEach(r => {
        const name = r.name || '?';
        const job  = r.job_title || '';
        const initial = name.charAt(0).toUpperCase();
        namesEl.insertAdjacentHTML('beforeend',
            `<span class="psb-chip" title="${job}"><span class="psb-chip-av">${initial}</span>${name}</span>`);
        idsEl.insertAdjacentHTML('beforeend',
            `<input type="hidden" name="application_ids[]" value="${r.app_id}">`);
    });

    document.getElementById('psbCount').textContent     = rows.length;
    document.getElementById('psbCountText').textContent = rows.length;

    const bd = document.getElementById('psbAssignOverlay');
    const pn = document.getElementById('psbAssignPanel');
    bd.style.display = 'block'; pn.style.display = 'flex';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        bd.classList.add('show'); pn.classList.add('show');
    }));
    document.body.style.overflow = 'hidden';
    if (window.fpRebind) setTimeout(() => window.fpRebind(pn), 50);
}
function closePsikoBulkAssign() {
    const bd = document.getElementById('psbAssignOverlay');
    const pn = document.getElementById('psbAssignPanel');
    bd.classList.remove('show'); pn.classList.remove('show');
    setTimeout(() => { bd.style.display = 'none'; pn.style.display = 'none'; document.body.style.overflow = ''; }, 300);
}

// ══════════════════════════════════════════════════════════════
// BULK 2 — Email select-all untuk sesi psikotest — AG Grid backed
// ══════════════════════════════════════════════════════════════
let _agPsikoSessApi = null;

function _psikoSessSelectableRows() {
    if (!_agPsikoSessApi) return [];
    return _agPsikoSessApi.getSelectedRows().filter(r => r.session_id && ['pending','in_progress'].includes(r.session_status));
}
function schedBulkUpdate() {
    const rows = _psikoSessSelectableRows();
    document.getElementById('schedBulkCount').textContent = rows.length;
    document.getElementById('schedBulkBar').style.display = rows.length > 0 ? 'flex' : 'none';
}
function schedBulkClear() {
    if (_agPsikoSessApi) _agPsikoSessApi.deselectAll();
    schedBulkUpdate();
}

window._invBulkProvider_pk = function() {
    return _psikoSessSelectableRows().map(r => ({
        id:       String(r.app_id),
        name:     r.name || '',
        email:    r.email || '',
        job:      r.job_title || '',
        company:  r.job_company || '',
        deadline: r.expires_at_sub || '',
        link:     r.session_link || '',
    }));
};

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closePsikoBulkAssign();
        if (window.closeInviteModal_pk) window.closeInviteModal_pk();
    }
});
</script>

{{-- ═══ AG GRID INIT — Tabel Ready (Siap Diproses) & Sessions (Sesi Berjalan) ═══ --}}
<script>
(function() {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    // ── READY GRID renderers ──
    const readyCandidateRenderer = (params) => {
        const r = params.data;
        return `<div class="hp-cand"><div class="av" style="background:linear-gradient(135deg,#D97706,#92400E);">${esc(r.initial)}</div><div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.email)}</div></div></div>`;
    };
    const positionRenderer = (params) => {
        const r = params.data;
        return `<div style="line-height:1.4;"><div style="font-size:13px;color:#374151;">${esc(r.job_title)}</div><div style="font-size:11px;color:#94A3B8;">${esc(r.dept_name)}</div></div>`;
    };
    const companyRenderer = (params) => {
        const r = params.data;
        if (!r.company_code) return '';
        return `<span class="hp-co"><span class="b" style="background:${escAttr(r.company_bg)};color:${escAttr(r.company_fg)};">${esc(r.company_code)}</span></span>`;
    };
    const dateRenderer = (params) => `<span class="hp-muted">${esc(params.value)}</span>`;
    const readyActionRenderer = (params) => {
        const r = params.data;
        const safeName = escAttr(r.name).replace(/'/g, "\\'");
        return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
            <button class="btn btn-sm fw-bold" style="background:#D97706;color:#fff;border:none;border-radius:8px;font-size:11px;padding:5px 11px;cursor:pointer;white-space:nowrap;" onclick="openPsiko(${r.app_id},'${safeName}')"><i class="bi bi-journal-plus me-1"></i>Beri Psikotest</button>
            <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;cursor:pointer;white-space:nowrap;" onclick="openPsikoSkip(${r.app_id},'${safeName}')"><i class="bi bi-skip-forward me-1"></i>Lewati</button>
        </div>`;
    };

    const readyCols = [
        { headerCheckboxSelection: true, checkboxSelection: true, width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' } },
        { headerName: 'Kandidat', field: 'name', minWidth: 240, flex: 1.4, cellRenderer: readyCandidateRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear'],debounceMs:200}, valueGetter: p => `${p.data.name} ${p.data.email}` },
        { headerName: 'Posisi', field: 'job_title', minWidth: 180, flex: 1, cellRenderer: positionRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Perusahaan', field: 'company_code', minWidth: 110, cellRenderer: companyRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Tgl Lamar', field: 'applied_date', minWidth: 120, cellRenderer: dateRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']}, comparator:(a,b,nA,nB)=> new Date(nA.data.applied_iso) - new Date(nB.data.applied_iso) },
        { headerName: 'Aksi', minWidth: 240, cellRenderer: readyActionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    // ── SESSIONS GRID renderers ──
    const sessCandidateRenderer = (params) => {
        const r = params.data;
        return `<div class="hp-cand"><div class="av" style="background:linear-gradient(135deg,#2563EB,#1D4ED8);">${esc(r.initial)}</div><div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.job_title)}</div></div></div>`;
    };
    const packageRenderer = (params) => `<span style="font-size:12.5px;font-weight:600;color:#374151;">${esc(params.value)}</span>`;
    const deadlineRenderer = (params) => `<span style="font-size:12px;color:#DC2626;font-weight:600;">${esc(params.value)}</span>`;
    const invitationRenderer = (params) => {
        const r = params.data;
        if (r.invitation_sent_at) {
            return `<div class="hp-email"><span class="b sent">Sudah dikirim</span><div class="t">${esc(r.invitation_sent_at)}</div>${r.invitation_sent_to ? `<div class="t">${esc(r.invitation_sent_to)}</div>` : ''}</div>`;
        }
        return `<div class="hp-email"><span class="b unsent">Belum dikirim</span></div>`;
    };
    const sessStatusRenderer = (params) => {
        const r = params.data;
        return `<span class="hp-result"><span class="b" style="background:${escAttr(r.status_bg)};color:${escAttr(r.status_fg)};">${esc(r.status_label)}</span></span>`;
    };
    const scoreRenderer = (params) => `<span style="font-size:14px;font-weight:800;color:#1E293B;">${params.value !== null ? esc(params.value) : '—'}</span>`;
    const sessActionRenderer = (params) => {
        const r = params.data;
        if (!r.session_id) return '<span style="color:#CBD5E1;font-size:12px;">—</span>';
        const safeName    = escAttr(r.name).replace(/'/g, "\\'");
        const safeEmail   = escAttr(r.email).replace(/'/g, "\\'");
        const safeJob     = escAttr(r.job_title).replace(/'/g, "\\'");
        const safeCompany = escAttr(r.job_company).replace(/'/g, "\\'");
        const safeLink    = escAttr(r.session_link).replace(/'/g, "\\'");

        // CASE 1: pending/in_progress → tombol Email/Resend invitation
        if (['pending','in_progress'].includes(r.session_status)) {
            const invIc    = r.invitation_sent_at ? 'envelope-arrow-up' : 'envelope';
            const invLb    = r.invitation_sent_at ? 'Resend' : 'Email';
            const invStyle = r.invitation_sent_at
                ? 'background:#F8FAFC;color:#64748B;border:1.5px solid #E2E8F0;'
                : 'background:#CFFAFE;color:#0E7490;border:1.5px solid #67E8F9;';
            return `<button class="btn btn-sm fw-bold" style="${invStyle}border-radius:8px;font-size:11px;padding:5px 11px;cursor:pointer;" onclick="openInviteEmailSingle_pk(${r.app_id},'${safeName}','${safeEmail}','${safeJob}','${safeCompany}','${r.expires_at_sub}','${safeLink}')"><i class="bi bi-${invIc}"></i> ${invLb}</button>`;
        }

        // CASE 2: completed → tombol Release + Override-Pass (kalau fail)
        if (r.session_status === 'completed' && !r.is_released) {
            const score = r.score ?? 0;
            const isFail = r.result === 'fail';
            const releaseBtn = `
                <form method="POST" action="${escAttr(r.release_url)}" style="display:inline;margin:0;" onsubmit="return confirm('Release hasil ke ${safeName}?\\nSkor: ${score}% — ${isFail ? 'TIDAK LULUS' : 'LULUS'}\\n\\nKandidat akan menerima email pemberitahuan.')">
                    <input type="hidden" name="_token" value="${escAttr(r.csrf)}">
                    <button type="submit" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#065F46,#059669);color:#fff;border-radius:7px;font-size:11px;padding:5px 11px;border:none;cursor:pointer;box-shadow:0 2px 6px rgba(5,150,105,.25);" title="Release hasil ${isFail ? 'TIDAK LULUS' : 'LULUS'} (skor ${score}%)">
                        <i class="bi bi-send-check-fill me-1"></i>Release
                    </button>
                </form>`;
            // Tombol Loloskan hanya untuk yang FAIL — override result jadi pass lalu release
            const overrideBtn = isFail ? `
                <form method="POST" action="${escAttr(r.override_pass_url)}" style="display:inline;margin:0;" onsubmit="return confirm('LOLOSKAN ${safeName}?\\nSkor: ${score}% (di bawah passing ${r.passing_score}%)\\n\\nKandidat akan dianggap LULUS dan masuk ke tahap berikutnya. Email pemberitahuan kelulusan akan dikirim.')">
                    <input type="hidden" name="_token" value="${escAttr(r.csrf)}">
                    <button type="submit" class="btn btn-sm fw-bold" style="background:linear-gradient(135deg,#D97706,#F59E0B);color:#fff;border-radius:7px;font-size:11px;padding:5px 11px;border:none;cursor:pointer;box-shadow:0 2px 6px rgba(217,119,6,.25);" title="Override — paksa LULUS meskipun skor di bawah passing">
                        <i class="bi bi-shield-check me-1"></i>Loloskan
                    </button>
                </form>` : '';
            return `<div style="display:flex;gap:5px;flex-wrap:wrap;justify-content:flex-start;">${releaseBtn}${overrideBtn}</div>`;
        }

        // CASE 3: completed & already released (defensive — biasanya tidak muncul di list ini)
        if (r.is_released) {
            return `<span style="background:#E0E7FF;color:#3730A3;font-size:10px;font-weight:700;padding:3px 9px;border-radius:20px;"><i class="bi bi-eye-fill me-1"></i>Sudah Released</span>`;
        }
        return '<span style="color:#CBD5E1;font-size:12px;">—</span>';
    };

    const sessCols = [
        { headerCheckboxSelection: true, checkboxSelection: (p) => !!p.data.session_id && ['pending','in_progress'].includes(p.data.session_status), width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '', sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true, cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' } },
        { headerName: 'Kandidat', field: 'name', minWidth: 220, flex: 1.3, cellRenderer: sessCandidateRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear'],debounceMs:200}, valueGetter: p => `${p.data.name} ${p.data.email}` },
        { headerName: 'Paket', field: 'package', minWidth: 160, cellRenderer: packageRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Batas Waktu', field: 'expires_fmt', minWidth: 150, cellRenderer: deadlineRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Email Undangan', field: 'invitation_sent_at', minWidth: 160, cellRenderer: invitationRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Status', field: 'session_status', minWidth: 130, cellRenderer: sessStatusRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Skor', field: 'score', minWidth: 80, cellRenderer: scoreRenderer, filter: 'agNumberColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Aksi', minWidth: 210, cellRenderer: sessActionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    const defaultColDef = { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true };
    const commonOpts = {
        defaultColDef,
        suppressRowClickSelection: true,
        animateRows: true,
        pagination: true, paginationPageSize: 25, paginationPageSizeSelector: [10, 25, 50, 100],
        rowHeight: 62, headerHeight: 42, floatingFiltersHeight: 38,
    };

    function go() {
        const readyDiv = document.getElementById('agPsikoReadyGrid');
        if (readyDiv && window.agGrid) {
            agGrid.createGrid(readyDiv, Object.assign({}, commonOpts, {
                columnDefs: readyCols, rowData: window._psikoReadyData || [],
                rowSelection: 'multiple',
                getRowId: p => 'pr-' + p.data.app_id,
                onSelectionChanged: () => readyBulkUpdate(),
                onGridReady: (p) => { _agPsikoReadyApi = p.api; p.api.sizeColumnsToFit(); },
                overlayNoRowsTemplate: '<div style="padding:40px;text-align:center;color:#94A3B8;"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="opacity:.4;margin-bottom:8px;"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/></svg><div>Tidak ada kandidat siap diproses</div></div>',
            }));
        }
        const sessDiv = document.getElementById('agPsikoSessGrid');
        if (sessDiv && window.agGrid) {
            agGrid.createGrid(sessDiv, Object.assign({}, commonOpts, {
                columnDefs: sessCols, rowData: window._psikoSessData || [],
                rowSelection: 'multiple',
                getRowId: p => 'ps-' + p.data.app_id,
                onSelectionChanged: () => schedBulkUpdate(),
                onGridReady: (p) => { _agPsikoSessApi = p.api; p.api.sizeColumnsToFit(); },
                overlayNoRowsTemplate: '<div style="padding:40px;text-align:center;color:#94A3B8;"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="opacity:.4;margin-bottom:8px;"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/></svg><div>Belum ada sesi psikotest berjalan</div></div>',
            }));
        }
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
    else go();
})();
</script>
@endpush
@endsection
