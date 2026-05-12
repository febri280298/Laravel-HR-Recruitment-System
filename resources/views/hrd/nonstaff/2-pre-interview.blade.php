@extends('layouts.app')
@section('title','Pre Interview')
@section('page-title','Non-Staff — Tahap 2: Pre Interview HR')

@php
    // Build flat data untuk AG Grid (table jadwal pre interview)
    $companyColors = ['BTC'=>['#1D4ED8','#DBEAFE'],'BTP'=>['#059669','#D1FAE5'],'RIM'=>['#7C3AED','#EDE9FE'],'BTI'=>['#EA580C','#FED7AA'],'BMI'=>['#0891B2','#CFFAFE'],'BMS'=>['#DB2777','#FCE7F3']];
    $schedGridData = $scheduled->map(function($app) use ($companyColors) {
        $iv  = $app->interviews->where('interview_type','pre_screening')->first();
        $res = $iv?->results?->first();
        $coCode = $app->job?->company?->code;
        $coCol  = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
        return [
            'app_id'             => $app->id,
            'iv_id'              => $iv?->id,
            'name'               => $app->user->name,
            'initial'            => mb_substr($app->user->name, 0, 1),
            'email'              => $app->user->email ?? '',
            'job_title'          => $app->job->title ?? '-',
            'job_company'        => $app->job?->company?->name ?? '',
            'company_code'       => $coCode,
            'company_fg'         => $coCol[0],
            'company_bg'         => $coCol[1],
            'scheduled_date'     => $iv?->scheduled_at?->format('d M Y') ?? '-',
            'scheduled_time'     => $iv?->scheduled_at?->format('H:i') ?? '',
            'scheduled_at_iso'   => $iv?->scheduled_at?->toIso8601String(),
            'scheduled_at_sub'   => $iv?->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('Y-m-d H:i:s') : '',
            'location'           => $iv?->location ? \Str::limit($iv->location, 22) : '-',
            'location_full'      => $iv?->location ?? '',
            'invitation_sent_at' => $iv?->invitation_sent_at ? \Carbon\Carbon::parse($iv->invitation_sent_at)->format('d M Y H:i') : null,
            'invitation_sent_to' => $iv?->invitation_sent_to,
            'has_result'         => $res !== null,
            'result_rec'         => $res?->recommendation,
            'cancel_url'         => $iv ? route('hrd.nonstaff.interview.cancel', $iv->id) : '',
        ];
    })->values();
@endphp

@section('content')
@php $currentStep = 1; @endphp {{-- Pre Interview HR sekarang dianggap sub-step Interview User --}}
@include('hrd.nonstaff._flow')
@include('hrd.nonstaff._modals')
@include('hrd.nonstaff._modal-skip')

@include('hrd.nonstaff._company-filter')

{{-- ═══ STATISTIK ═══ --}}
@include('hrd.partials._stage-stats', ['stats' => $stats])

<style>
.pi-bulk-bar { display:none; align-items:center; justify-content:space-between; gap:10px; padding:10px 16px; background:linear-gradient(135deg,#F5F3FF,#EDE9FE); border-bottom:1.5px solid #DDD6FE; }
.pi-bulk-pill { background:#7C3AED; color:#fff; font-size:11px; font-weight:800; padding:3px 11px; border-radius:20px; }
.pi-bulk-btn { border:none; cursor:pointer; padding:7px 14px; border-radius:9px; font-size:12px; font-weight:700; display:inline-flex; align-items:center; gap:6px; color:#fff; box-shadow:0 2px 8px rgba(0,0,0,.08); transition:transform .15s; }
.pi-bulk-btn:hover { transform:translateY(-1px); }
.pi-bulk-btn.purple { background:linear-gradient(135deg,#4C1D95,#7C3AED); box-shadow:0 2px 8px rgba(124,58,237,.3); }
.pi-bulk-btn.green  { background:linear-gradient(135deg,#059669,#10B981); box-shadow:0 2px 8px rgba(5,150,105,.3); }
.pi-cb { width:16px; height:16px; cursor:pointer; accent-color:#7C3AED; }

/* Modal bulk */
.pib-overlay { position:fixed; inset:0; z-index:10100; background:rgba(8,12,30,.65); backdrop-filter:blur(6px); opacity:0; transition:opacity .3s; display:none; }
.pib-overlay.show { display:block; opacity:1; }
.pib-panel { position:fixed; z-index:10110; top:50%; left:50%; transform:translate(-50%,-54%) scale(.93); width:min(560px,96vw); max-height:90vh; background:#fff; border-radius:22px; box-shadow:0 32px 80px rgba(0,0,0,.2); opacity:0; overflow:hidden; display:none; flex-direction:column; }
.pib-panel.show { display:flex; opacity:1; transform:translate(-50%,-50%) scale(1); transition:opacity .35s, transform .4s cubic-bezier(.16,1,.3,1); }
.pib-header { padding:18px 22px 16px; position:relative; overflow:hidden; }
.pib-header::before { content:''; position:absolute; top:-25px; right:-25px; width:120px; height:120px; border-radius:50%; background:rgba(255,255,255,.08); }
.pib-step-tag { font-size:9.5px; font-weight:800; text-transform:uppercase; letter-spacing:1.6px; color:rgba(255,255,255,.6); margin-bottom:4px; }
.pib-title { font-size:17px; font-weight:800; color:#fff; margin:0; font-family:'Plus Jakarta Sans',sans-serif; }
.pib-subtitle { font-size:12.5px; color:rgba(255,255,255,.75); margin-top:3px; }
.pib-close { width:32px; height:32px; border-radius:50%; background:rgba(255,255,255,.18); border:none; color:#fff; font-size:15px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all .2s; }
.pib-close:hover { background:rgba(255,255,255,.28); transform:rotate(90deg); }
.pib-body { padding:18px 22px; overflow-y:auto; flex:1; }
.pib-section-label { font-size:10.5px; font-weight:800; text-transform:uppercase; letter-spacing:1.2px; color:#94A3B8; margin-bottom:8px; }
.pib-name-list { display:flex; flex-wrap:wrap; gap:6px; padding:10px; background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:12px; max-height:160px; overflow-y:auto; }
.pib-chip { display:inline-flex; align-items:center; gap:7px; padding:5px 11px; background:#fff; border:1.5px solid #E2E8F0; border-radius:20px; font-size:12px; font-weight:600; color:#1E293B; }
.pib-chip-av { width:20px; height:20px; border-radius:50%; background:linear-gradient(135deg,#4C1D95,#7C3AED); color:#fff; font-size:10px; font-weight:800; display:flex; align-items:center; justify-content:center; }
.pib-input { width:100%; padding:10px 12px; border-radius:11px; border:1.5px solid #E2E8F0; font-size:13px; outline:none; transition:border-color .2s, box-shadow .2s; font-family:inherit; box-sizing:border-box; }
.pib-input:focus { border-color:#7C3AED; box-shadow:0 0 0 3px rgba(124,58,237,.12); }
.pib-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px; }
.pib-label { font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:1px; color:#94A3B8; display:block; margin-bottom:6px; }
.pib-options { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:14px; }
.pib-option { cursor:pointer; padding:14px 12px; border-radius:14px; border:2px solid #E5E7EB; background:#FAFAFA; display:flex; flex-direction:column; align-items:center; transition:all .15s; }
.pib-option:hover { border-color:#7C3AED; background:#F5F3FF; }
.pib-option.picked-pass { border-color:#86EFAC; background:#D1FAE5; box-shadow:0 4px 14px rgba(5,150,105,.25); }
.pib-option.picked-fail { border-color:#FCA5A5; background:#FEE2E2; box-shadow:0 4px 14px rgba(220,38,38,.25); }
.pib-footer { padding:14px 22px 20px; display:flex; gap:10px; border-top:1px solid #F1F5F9; }
.pib-btn-cancel { flex:1; padding:11px; border-radius:11px; border:1.5px solid #E2E8F0; background:#fff; font-size:13.5px; font-weight:700; color:#64748B; cursor:pointer; font-family:inherit; }
.pib-btn-submit { flex:2; padding:11px; border-radius:11px; border:none; color:#fff; font-size:13.5px; font-weight:800; cursor:pointer; font-family:inherit; display:flex; align-items:center; justify-content:center; gap:7px; }
</style>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card" style="border:2px solid #DDD6FE;">
            <div class="card-header d-flex align-items-center justify-content-between" style="background:#F5F3FF;">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:30px;height:30px;border-radius:8px;background:#7C3AED;display:flex;align-items:center;justify-content:center;"><i class="bi bi-calendar-plus text-white" style="font-size:13px;"></i></div>
                    <div><div style="font-size:13px;font-weight:700;color:#4C1D95;">Siap Dijadwalkan</div><div style="font-size:11px;color:#7C3AED;">Lulus screening dokumen</div></div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div style="position:relative;">
                        <i class="bi bi-search" style="position:absolute;left:8px;top:50%;transform:translateY(-50%);color:#94A3B8;font-size:12px;pointer-events:none;"></i>
                        <input type="text" id="search-ready" placeholder="Cari nama..."
                            style="padding:5px 10px 5px 26px;border:1.5px solid #DDD6FE;border-radius:8px;font-size:12px;outline:none;width:140px;transition:border .2s;"
                            onfocus="this.style.borderColor='#7C3AED'" onblur="this.style.borderColor='#DDD6FE'">
                    </div>
                    <span style="background:#7C3AED;color:#fff;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $readyToSchedule->count() }}</span>
                </div>
            </div>

            {{-- ══ BULK ACTION BAR — Jadwal Kumpulan ══ --}}
            <div id="readyBulkBar" class="pi-bulk-bar">
                <div style="display:flex;align-items:center;gap:8px;">
                    <span class="pi-bulk-pill"><span id="readyBulkCount">0</span> dipilih</span>
                    <button type="button" onclick="readyBulkClear()" style="background:transparent;border:none;color:#4C1D95;font-size:11px;font-weight:600;cursor:pointer;text-decoration:underline;">Batal</button>
                </div>
                <button type="button" class="pi-bulk-btn purple" onclick="openPIJadwalKumpulan()">
                    <i class="bi bi-calendar-plus"></i> Jadwal Kumpulan
                </button>
            </div>

            {{-- Header check-all --}}
            @if($readyToSchedule->count() > 0)
            <div style="padding:8px 16px;border-bottom:1px solid #F1F5F9;background:#FAFAFA;display:flex;align-items:center;gap:9px;">
                <input type="checkbox" id="readyCheckAll" class="pi-cb" onclick="readyToggleAll(this)">
                <label for="readyCheckAll" style="font-size:11.5px;font-weight:600;color:#64748B;cursor:pointer;margin:0;">Pilih semua untuk jadwal kumpulan</label>
            </div>
            @endif

            <div class="card-body p-0" id="ready-list" style="max-height:480px;overflow-y:auto;">
                @forelse($readyToSchedule as $app)
                <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between gap-2 ready-item"
                     data-name="{{ strtolower($app->user->name) }}"
                     data-job-lc="{{ strtolower($app->job->title ?? '') }}"
                     data-company-lc="{{ strtolower($app->job->company->name ?? '') }}"
                     data-display-name="{{ $app->user->name }}"
                     data-app-id="{{ $app->id }}"
                     data-job="{{ $app->job->title ?? '' }}">
                    <div style="display:flex;align-items:center;gap:10px;flex:1;min-width:0;">
                        <input type="checkbox" class="pi-cb ready-cb" value="{{ $app->id }}" onclick="readyBulkUpdate()">
                        <div style="min-width:0;">
                            <div style="font-size:13px;font-weight:600;">{{ $app->user->name }}</div>
                            <div style="font-size:11.5px;color:#7C3AED;">{{ $app->job->title ?? '-' }}</div>
                            @include('hrd.nonstaff._company-badge', ['company' => $app->job->company ?? null])
                        </div>
                    </div>
                    <div class="d-flex gap-1">
                        <button class="btn btn-sm fw-bold" style="background:#7C3AED;color:#fff;border-radius:8px;font-size:11px;padding:5px 12px;"
                            onclick="openPIJadwal({{ $app->id }},'{{ addslashes($app->user->name) }}')">
                            <i class="bi bi-calendar-plus me-1"></i>Jadwalkan
                        </button>
                        <button class="btn btn-sm" style="background:#FEF3C7;color:#D97706;border:1px solid #FDE68A;border-radius:8px;font-size:11px;padding:5px 10px;"
                            onclick="openSkip({{ $app->id }},'{{ addslashes($app->user->name) }}','pre_interview','Pre Interview HR')">
                            <i class="bi bi-skip-forward"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div class="text-center py-4 ready-empty"><div style="font-size:28px;">✅</div><div style="font-size:12px;color:#64748B;margin-top:6px;">Semua sudah dijadwalkan</div></div>
                @endforelse
                <div id="ready-empty-search" style="display:none;text-align:center;padding:24px 12px;color:#94A3B8;font-size:13px;">
                    <div style="font-size:28px;">🔍</div>
                    <div class="mt-2">Tidak ada kandidat yang cocok dengan pencarian.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div><i class="bi bi-calendar-check me-2 text-primary"></i>Jadwal Pre Interview</div>
                <span style="background:#DBEAFE;color:#1D4ED8;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px;">{{ $scheduled->count() }}</span>
            </div>

            {{-- ══ BULK ACTION BAR — Hasil + Email Undangan ══ --}}
            <div id="schedBulkBar" class="pi-bulk-bar" style="background:linear-gradient(135deg,#DBEAFE,#BFDBFE);border-bottom-color:#93C5FD;">
                <div style="display:flex;align-items:center;gap:8px;">
                    <span class="pi-bulk-pill" style="background:#1D4ED8;"><span id="schedBulkCount">0</span> dipilih</span>
                    <button type="button" onclick="schedBulkClear()" style="background:transparent;border:none;color:#1E40AF;font-size:11px;font-weight:600;cursor:pointer;text-decoration:underline;">Batal</button>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <button type="button" class="pi-bulk-btn" style="background:linear-gradient(135deg,#0891B2,#0EA5E9);color:#fff;box-shadow:0 2px 8px rgba(8,145,178,.3);" onclick="openInviteEmailBulk_pi()">
                        <i class="bi bi-envelope-paper-fill"></i> Kirim Email Undangan
                    </button>
                    <button type="button" class="pi-bulk-btn green" onclick="openPIHasilKumpulan()">
                        <i class="bi bi-check2-square"></i> Input Hasil Kumpulan
                    </button>
                </div>
            </div>

            <div class="card-body p-0">
                <div id="agSchedGrid" class="ag-theme-quartz hp-grid" style="width:100%;height:520px;"></div>
                <script>window._schedGridData = @json($schedGridData);</script>
            </div>
        </div>
    </div>
</div>

{{-- legacy table skipped --}}
@if(false)
                <table>
                    <tbody>
                    @foreach($scheduled as $app)
                    @php
                        $iv  = $app->interviews->where('interview_type','pre_screening')->first();
                        $res = $iv?->results?->first();
                        $invSentAt = $iv?->invitation_sent_at;
                        $invSentTo = $iv?->invitation_sent_to;
                    @endphp
                    <tr>
                        <td style="padding:10px 14px;">
                            @if($iv && !$res)
                                <input type="checkbox" class="pi-cb sched-cb" value="{{ $iv->id }}"
                                       data-app-id="{{ $app->id }}"
                                       data-display-name="{{ $app->user->name }}"
                                       data-email="{{ $app->user->email ?? '' }}"
                                       data-job="{{ $app->job->title ?? '' }}"
                                       data-company="{{ $app->job->company->name ?? '' }}"
                                       data-scheduled-at="{{ $iv->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('Y-m-d H:i:s') : '' }}"
                                       data-location="{{ $iv->location ?? '' }}"
                                       onclick="schedBulkUpdate()">
                            @endif
                        </td>
                        <td>
                            <div style="font-size:13px;font-weight:600;">{{ $app->user->name }}</div>
                            <div style="font-size:11px;color:#94A3B8;">{{ $app->job->title }}</div>
                        </td>
                        <td style="font-size:12px;color:#64748B;">{{ $iv?->scheduled_at?->format('d M Y') }}<br>{{ $iv?->scheduled_at?->format('H:i') }}</td>
                        <td style="font-size:12px;color:#64748B;">{{ Str::limit($iv?->location ?? '-', 18) }}</td>
                        <td>
                            @if($invSentAt)
                                <span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;">Sudah dikirim</span>
                                <div style="font-size:10.5px;color:#94A3B8;margin-top:2px;">{{ \Carbon\Carbon::parse($invSentAt)->format('d M Y H:i') }}</div>
                                @if($invSentTo)<div style="font-size:10.5px;color:#94A3B8;">{{ $invSentTo }}</div>@endif
                            @else
                                <span style="background:#FEF3C7;color:#92400E;font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;">Belum dikirim</span>
                            @endif
                        </td>
                        <td>
                            @if($res)
                                @if($res->recommendation==='pass')
                                    <span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">✓ Lulus</span>
                                @else
                                    <span style="background:#FEE2E2;color:#DC2626;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">✗ Gagal</span>
                                @endif
                            @elseif($iv)
                                <span style="background:#FEF3C7;color:#D97706;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">Dijadwal</span>
                            @endif
                        </td>
                        <td style="text-align:center;">
                            @if($iv && !$res)
                            <div class="d-flex gap-1 justify-content-center flex-wrap">
                                <button type="button" class="btn btn-sm fw-bold"
                                    style="background:{{ $invSentAt ? '#F8FAFC' : '#E0F2FE' }};color:{{ $invSentAt ? '#64748B' : '#0369A1' }};border:1.5px solid {{ $invSentAt ? '#E2E8F0' : '#7DD3FC' }};border-radius:8px;font-size:11px;padding:4px 10px;"
                                    onclick="openInviteEmailSingle_pi({{ $app->id }}, '{{ addslashes($app->user->name) }}', '{{ addslashes($app->user->email ?? '') }}', '{{ addslashes($app->job->title ?? '') }}', '{{ addslashes($app->job->company->name ?? '') }}', '{{ $iv->scheduled_at ? \Carbon\Carbon::parse($iv->scheduled_at)->format('Y-m-d H:i:s') : '' }}', '{{ addslashes($iv->location ?? '') }}')">
                                    <i class="bi bi-envelope{{ $invSentAt ? '-arrow-up' : '' }}"></i> {{ $invSentAt ? 'Resend' : 'Email' }}
                                </button>
                                <button class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border-radius:8px;font-size:11px;padding:4px 10px;"
                                    onclick="openPIHasil({{ $iv->id }})">Hasil</button>
                                <form method="POST" action="{{ route('hrd.nonstaff.interview.cancel', $iv) }}" class="d-inline"
                                      onsubmit="return confirm('Batalkan jadwal pre interview untuk {{ addslashes($app->user->name) }}?\n\nKandidat akan kembali ke daftar siap dijadwalkan.');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm" title="Batalkan jadwal"
                                        style="background:#FEE2E2;color:#DC2626;border:1px solid #FECACA;border-radius:8px;font-size:11px;padding:4px 8px;">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </form>
                            </div>
                            @else
                                <span style="color:#CBD5E1;font-size:12px;">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
@endif {{-- close @if(false) wrapper legacy --}}

{{-- ══ MODAL: KIRIM EMAIL UNDANGAN PRE INTERVIEW (single + bulk) ══ --}}
@include('hrd.nonstaff._email-invite-modal', [
    'idx'       => 'pi',
    'stageKey'  => 'pre_interview_invite',
    'stageName' => 'Pre Interview HR',
    'eventKey'  => 'ns_pre_interview_scheduled',
])

{{-- ══ MODAL: JADWAL KUMPULAN ══ --}}
<div id="pibJadwalOverlay" class="pib-overlay" onclick="closePIJadwalKumpulan()"></div>
<div id="pibJadwalPanel" class="pib-panel">
    <div class="pib-header" style="background:linear-gradient(135deg,#4C1D95,#7C3AED,#8B5CF6);">
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;">
            <div>
                <div class="pib-step-tag">Non-Staff · Tahap 2 · Bulk</div>
                <h4 class="pib-title">🗓️ Jadwal Pre Interview Kumpulan</h4>
                <div class="pib-subtitle">Tanggal & lokasi yang sama untuk <strong id="pibJadwalCount">0</strong> kandidat</div>
            </div>
            <button class="pib-close" onclick="closePIJadwalKumpulan()">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.pre-interview.bulk-schedule') }}" id="pibJadwalForm">
        @csrf
        <div id="pibJadwalIds"></div>
        <div class="pib-body">
            <div class="pib-section-label">Daftar Kandidat (<span id="pibJadwalCountText">0</span>)</div>
            <div id="pibJadwalNames" class="pib-name-list" style="margin-bottom:14px;"></div>

            <div style="margin-bottom:12px;">
                <label class="pib-label">Tanggal & Waktu *</label>
                <input type="datetime-local" name="scheduled_at" class="pib-input" required min="{{ now()->addHour()->format('Y-m-d\TH:i') }}">
            </div>
            @include('hrd.nonstaff._location-picker', ['idx' => 'pi-bulk'])
            <label class="pib-label" style="margin-top:14px;">Catatan untuk Semua Kandidat</label>
            <textarea name="notes" rows="2" class="pib-input" style="resize:vertical;" placeholder="Persiapan, dokumen yang dibawa..."></textarea>
        </div>
        <div class="pib-footer">
            <button type="button" class="pib-btn-cancel" onclick="closePIJadwalKumpulan()">Batal</button>
            <button type="submit" class="pib-btn-submit" style="background:linear-gradient(135deg,#4C1D95,#7C3AED);box-shadow:0 4px 14px rgba(124,58,237,.35);">
                <i class="bi bi-calendar-plus"></i> Simpan Jadwal Kumpulan
            </button>
        </div>
    </form>
</div>

{{-- ══ MODAL: HASIL KUMPULAN ══ --}}
<div id="pibHasilOverlay" class="pib-overlay" onclick="closePIHasilKumpulan()"></div>
<div id="pibHasilPanel" class="pib-panel">
    <div class="pib-header" style="background:linear-gradient(135deg,#1D4ED8,#7C3AED);">
        <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;">
            <div>
                <div class="pib-step-tag">Non-Staff · Tahap 2 · Bulk</div>
                <h4 class="pib-title">📝 Input Hasil Kumpulan</h4>
                <div class="pib-subtitle">Hasil sama untuk <strong id="pibHasilCount">0</strong> kandidat</div>
            </div>
            <button class="pib-close" onclick="closePIHasilKumpulan()">✕</button>
        </div>
    </div>
    <form method="POST" action="{{ route('hrd.nonstaff.pre-interview.bulk-result') }}" id="pibHasilForm">
        @csrf
        <div id="pibHasilIds"></div>
        <div class="pib-body">
            <div class="pib-section-label">Daftar Kandidat (<span id="pibHasilCountText">0</span>)</div>
            <div id="pibHasilNames" class="pib-name-list" style="margin-bottom:14px;"></div>

            <label class="pib-label">Rekomendasi *</label>
            <div class="pib-options">
                <label class="pib-option" id="pibOptPass" onclick="pibPickResult('pass')">
                    <input type="radio" name="recommendation" value="pass" style="display:none;">
                    <span style="font-size:28px;margin-bottom:6px;">✅</span>
                    <span style="font-size:13.5px;font-weight:800;color:#059669;">Lulus</span>
                    <span style="font-size:10.5px;color:#94A3B8;text-align:center;margin-top:3px;line-height:1.4;">Lanjut ke Interview User</span>
                </label>
                <label class="pib-option" id="pibOptFail" onclick="pibPickResult('fail')">
                    <input type="radio" name="recommendation" value="fail" style="display:none;">
                    <span style="font-size:28px;margin-bottom:6px;">❌</span>
                    <span style="font-size:13.5px;font-weight:800;color:#DC2626;">Tidak Lulus</span>
                    <span style="font-size:10.5px;color:#94A3B8;text-align:center;margin-top:3px;line-height:1.4;">Proses dihentikan</span>
                </label>
            </div>

            <label class="pib-label">Skor Penilaian <span style="font-weight:400;color:#94A3B8;text-transform:none;letter-spacing:0;">(0–100, opsional, sama untuk semua)</span></label>
            <input type="number" name="total_score" class="pib-input" min="0" max="100" step="1" placeholder="Contoh: 78" style="margin-bottom:12px;">

            <label class="pib-label">Catatan (sama untuk semua)</label>
            <textarea name="notes" rows="2" class="pib-input" style="resize:vertical;" placeholder="Catatan hasil wawancara..."></textarea>
        </div>
        <div class="pib-footer">
            <button type="button" class="pib-btn-cancel" onclick="closePIHasilKumpulan()">Batal</button>
            <button type="submit" id="pibHasilSubmit" class="pib-btn-submit" style="background:linear-gradient(135deg,#1D4ED8,#7C3AED);box-shadow:0 4px 14px rgba(37,99,235,.35);">
                <i class="bi bi-check2-square"></i> Simpan Hasil Kumpulan
            </button>
        </div>
    </form>
</div>

{{-- ══ HISTORY & GAGAL ══ --}}
<div class="mt-4">
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:#94A3B8;margin-bottom:8px;display:flex;align-items:center;gap:8px;">
        <i class="bi bi-bar-chart-line-fill"></i> Rekapan Pre Interview HR
    </div>
    @include('hrd.nonstaff._history-panel', [
        'stageLabel' => 'Pre Interview HR',
        'stageType'  => 'interview',
    ])
</div>

@push('scripts')
<script>
// ── Search ready list — match nama, posisi, company ────────
function _filterReady() {
    const inp = document.getElementById('search-ready');
    if (!inp) return;
    const q = inp.value.toLowerCase().trim();
    let shown = 0;
    document.querySelectorAll('#ready-list .ready-item').forEach(el => {
        const name = (el.dataset.name || '').toLowerCase();
        const job  = (el.dataset.jobLc || '').toLowerCase();
        const co   = (el.dataset.companyLc || '').toLowerCase();
        const match = !q || name.includes(q) || job.includes(q) || co.includes(q);
        el.style.display = match ? 'flex' : 'none';
        if (match) shown++;
    });
    const empty = document.getElementById('ready-empty-search');
    if (empty) empty.style.display = (shown === 0 && q) ? 'block' : 'none';
}
document.getElementById('search-ready')?.addEventListener('input', _filterReady);

// ══════════════════════════════════════════════════════════════
// BULK 1 — JADWAL KUMPULAN (kandidat siap dijadwalkan)
// ══════════════════════════════════════════════════════════════
function readyBulkUpdate() {
    const checked = document.querySelectorAll('.ready-cb:checked');
    const all     = document.querySelectorAll('.ready-cb');
    document.getElementById('readyBulkCount').textContent = checked.length;
    document.getElementById('readyBulkBar').style.display = checked.length > 0 ? 'flex' : 'none';

    const head = document.getElementById('readyCheckAll');
    if (head) {
        head.checked = (checked.length > 0 && checked.length === all.length);
        head.indeterminate = (checked.length > 0 && checked.length < all.length);
    }
}
function readyToggleAll(cb) {
    document.querySelectorAll('.ready-cb').forEach(c => {
        // hanya toggle yang visible (kalau ada filter search aktif)
        const row = c.closest('.ready-item');
        if (row && row.style.display !== 'none') c.checked = cb.checked;
    });
    readyBulkUpdate();
}
function readyBulkClear() {
    document.querySelectorAll('.ready-cb').forEach(c => c.checked = false);
    const head = document.getElementById('readyCheckAll');
    if (head) { head.checked = false; head.indeterminate = false; }
    readyBulkUpdate();
}

function openPIJadwalKumpulan() {
    const checked = Array.from(document.querySelectorAll('.ready-cb:checked'));
    if (checked.length === 0) return;

    // Build daftar nama + hidden inputs
    const namesEl = document.getElementById('pibJadwalNames');
    const idsEl   = document.getElementById('pibJadwalIds');
    namesEl.innerHTML = '';
    idsEl.innerHTML   = '';

    checked.forEach(cb => {
        const row  = cb.closest('.ready-item');
        const name = row?.dataset.displayName || '?';
        const job  = row?.dataset.job || '';
        const initial = name.charAt(0).toUpperCase();

        namesEl.insertAdjacentHTML('beforeend',
            `<span class="pib-chip" title="${job}"><span class="pib-chip-av">${initial}</span>${name}</span>`);
        idsEl.insertAdjacentHTML('beforeend',
            `<input type="hidden" name="application_ids[]" value="${cb.value}">`);
    });

    document.getElementById('pibJadwalCount').textContent     = checked.length;
    document.getElementById('pibJadwalCountText').textContent = checked.length;

    const bd = document.getElementById('pibJadwalOverlay');
    const pn = document.getElementById('pibJadwalPanel');
    bd.style.display = 'block'; pn.style.display = 'flex';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        bd.classList.add('show'); pn.classList.add('show');
    }));
    document.body.style.overflow = 'hidden';
    if (window.fpRebind) setTimeout(() => window.fpRebind(pn), 50);
}
function closePIJadwalKumpulan() {
    const bd = document.getElementById('pibJadwalOverlay');
    const pn = document.getElementById('pibJadwalPanel');
    bd.classList.remove('show'); pn.classList.remove('show');
    setTimeout(() => { bd.style.display = 'none'; pn.style.display = 'none'; document.body.style.overflow = ''; }, 300);
}

// ══════════════════════════════════════════════════════════════
// BULK 2 — INPUT HASIL KUMPULAN (interview yg sudah dijadwal) — AG Grid backed
// ══════════════════════════════════════════════════════════════
let _agSchedApi = null;

function _schedSelectableRows() {
    // Hanya baris yang ada iv dan BELUM ada result (cocok untuk bulk action)
    if (!_agSchedApi) return [];
    return _agSchedApi.getSelectedRows().filter(r => r.iv_id && !r.has_result);
}

function schedBulkUpdate() {
    const rows = _schedSelectableRows();
    document.getElementById('schedBulkCount').textContent = rows.length;
    document.getElementById('schedBulkBar').style.display = rows.length > 0 ? 'flex' : 'none';
}
function schedBulkClear() {
    if (_agSchedApi) _agSchedApi.deselectAll();
    schedBulkUpdate();
}

// Custom provider untuk email invite modal (override default .sched-cb reader)
window._invBulkProvider_pi = function() {
    return _schedSelectableRows().map(r => ({
        id:          String(r.app_id),
        name:        r.name || '',
        email:       r.email || '',
        job:         r.job_title || '',
        company:     r.job_company || '',
        scheduledAt: r.scheduled_at_sub || '',
        location:    r.location_full || '',
    }));
};

let _pibPickedResult = null;
function pibPickResult(val) {
    _pibPickedResult = val;
    const optPass = document.getElementById('pibOptPass');
    const optFail = document.getElementById('pibOptFail');
    optPass.classList.remove('picked-pass','picked-fail');
    optFail.classList.remove('picked-pass','picked-fail');
    if (val === 'pass') optPass.classList.add('picked-pass');
    else                optFail.classList.add('picked-fail');
    optPass.querySelector('input').checked = (val === 'pass');
    optFail.querySelector('input').checked = (val === 'fail');
}

function openPIHasilKumpulan() {
    const rows = _schedSelectableRows();
    if (rows.length === 0) return;

    const namesEl = document.getElementById('pibHasilNames');
    const idsEl   = document.getElementById('pibHasilIds');
    namesEl.innerHTML = '';
    idsEl.innerHTML   = '';

    rows.forEach(r => {
        const name = r.name || '?';
        const job  = r.job_title || '';
        const initial = name.charAt(0).toUpperCase();

        namesEl.insertAdjacentHTML('beforeend',
            `<span class="pib-chip" title="${job}"><span class="pib-chip-av" style="background:linear-gradient(135deg,#1D4ED8,#7C3AED);">${initial}</span>${name}</span>`);
        idsEl.insertAdjacentHTML('beforeend',
            `<input type="hidden" name="interview_ids[]" value="${r.iv_id}">`);
    });

    document.getElementById('pibHasilCount').textContent     = rows.length;
    document.getElementById('pibHasilCountText').textContent = rows.length;

    // Reset pilihan rekomendasi
    _pibPickedResult = null;
    document.getElementById('pibOptPass').classList.remove('picked-pass','picked-fail');
    document.getElementById('pibOptFail').classList.remove('picked-pass','picked-fail');
    document.querySelectorAll('#pibHasilForm input[name="recommendation"]').forEach(r => r.checked = false);
    document.querySelector('#pibHasilForm input[name="total_score"]').value = '';
    document.querySelector('#pibHasilForm textarea[name="notes"]').value     = '';

    const bd = document.getElementById('pibHasilOverlay');
    const pn = document.getElementById('pibHasilPanel');
    bd.style.display = 'block'; pn.style.display = 'flex';
    requestAnimationFrame(() => requestAnimationFrame(() => {
        bd.classList.add('show'); pn.classList.add('show');
    }));
    document.body.style.overflow = 'hidden';
}
function closePIHasilKumpulan() {
    const bd = document.getElementById('pibHasilOverlay');
    const pn = document.getElementById('pibHasilPanel');
    bd.classList.remove('show'); pn.classList.remove('show');
    setTimeout(() => { bd.style.display = 'none'; pn.style.display = 'none'; document.body.style.overflow = ''; }, 300);
}

// Validasi rekomendasi sebelum submit
document.getElementById('pibHasilForm')?.addEventListener('submit', function(e) {
    if (!_pibPickedResult) {
        e.preventDefault();
        alert('Pilih rekomendasi: Lulus atau Tidak Lulus.');
        return;
    }
});

// ESC untuk close
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closePIJadwalKumpulan();
        closePIHasilKumpulan();
    }
});
</script>

{{-- ═══ AG GRID INIT — Tabel jadwal pre interview ═══ --}}
<script>
(function() {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const escAttr = s => String(s ?? '').replace(/[<>"'&]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    const candidateRenderer = (params) => {
        const r = params.data;
        const co = r.company_code ? `<span class="b" style="background:${escAttr(r.company_bg)};color:${escAttr(r.company_fg)};font-size:9.5px;font-weight:800;padding:2px 7px;border-radius:20px;letter-spacing:.5px;margin-left:6px;">${esc(r.company_code)}</span>` : '';
        return `<div class="hp-cand"><div class="av" style="background:linear-gradient(135deg,#7C3AED,#4C1D95);">${esc(r.initial)}</div><div class="meta"><div class="nm">${esc(r.name)}</div><div class="em">${esc(r.job_title)}${co}</div></div></div>`;
    };
    const scheduleRenderer = (params) => {
        const r = params.data;
        return `<div style="font-size:12px;color:#475569;line-height:1.4;"><div>${esc(r.scheduled_date)}</div><div style="color:#94A3B8;font-size:11px;">${esc(r.scheduled_time)}</div></div>`;
    };
    const locationRenderer = (params) => `<span class="hp-text">${esc(params.value)}</span>`;
    const invitationRenderer = (params) => {
        const r = params.data;
        if (r.invitation_sent_at) {
            return `<div class="hp-email"><span class="b sent">Sudah dikirim</span><div class="t">${esc(r.invitation_sent_at)}</div>${r.invitation_sent_to ? `<div class="t">${esc(r.invitation_sent_to)}</div>` : ''}</div>`;
        }
        return `<div class="hp-email"><span class="b unsent">Belum dikirim</span></div>`;
    };
    const statusRenderer = (params) => {
        const r = params.data;
        if (r.has_result) {
            if (r.result_rec === 'pass') return `<span class="hp-result"><span class="b" style="background:#D1FAE5;color:#065F46;">✓ Lulus</span></span>`;
            return `<span class="hp-result"><span class="b" style="background:#FEE2E2;color:#DC2626;">✗ Gagal</span></span>`;
        }
        if (r.iv_id) return `<span class="hp-result"><span class="b" style="background:#FEF3C7;color:#D97706;">Dijadwal</span></span>`;
        return '';
    };
    const actionRenderer = (params) => {
        const r = params.data;
        if (!r.iv_id || r.has_result) return '<span style="color:#CBD5E1;font-size:12px;">—</span>';
        const safeName    = escAttr(r.name).replace(/'/g, "\\'");
        const safeEmail   = escAttr(r.email).replace(/'/g, "\\'");
        const safeJob     = escAttr(r.job_title).replace(/'/g, "\\'");
        const safeCompany = escAttr(r.job_company).replace(/'/g, "\\'");
        const safeLoc     = escAttr(r.location_full).replace(/'/g, "\\'");
        const invIc       = r.invitation_sent_at ? 'envelope-arrow-up' : 'envelope';
        const invLb       = r.invitation_sent_at ? 'Resend' : 'Email';
        const invStyle    = r.invitation_sent_at
            ? 'background:#F8FAFC;color:#64748B;border:1.5px solid #E2E8F0;'
            : 'background:#E0F2FE;color:#0369A1;border:1.5px solid #7DD3FC;';
        return `<div style="display:flex;gap:5px;justify-content:center;align-items:center;flex-wrap:wrap;">
            <button class="btn btn-sm fw-bold" style="${invStyle}border-radius:8px;font-size:11px;padding:4px 10px;cursor:pointer;"
                onclick="openInviteEmailSingle_pi(${r.app_id},'${safeName}','${safeEmail}','${safeJob}','${safeCompany}','${r.scheduled_at_sub}','${safeLoc}')">
                <i class="bi bi-${invIc}"></i> ${invLb}
            </button>
            <button class="btn btn-sm fw-bold" style="background:#059669;color:#fff;border-radius:8px;font-size:11px;padding:4px 10px;cursor:pointer;border:none;" onclick="openPIHasil(${r.iv_id})">Hasil</button>
            <form method="POST" action="${escAttr(r.cancel_url)}" style="display:inline;margin:0;" onsubmit="return confirm('Batalkan jadwal pre interview untuk ${safeName}?\\n\\nKandidat akan kembali ke daftar siap dijadwalkan.');">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="btn btn-sm" title="Batalkan jadwal" style="background:#FEE2E2;color:#DC2626;border:1px solid #FECACA;border-radius:8px;font-size:11px;padding:4px 8px;cursor:pointer;"><i class="bi bi-x-lg"></i></button>
            </form>
        </div>`;
    };

    const columnDefs = [
        {
            headerCheckboxSelection: true, checkboxSelection: (p) => !!p.data.iv_id && !p.data.has_result,
            width: 56, minWidth: 56, maxWidth: 56, pinned: 'left', headerName: '',
            sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true,
            cellStyle: { padding: '0', display: 'flex', alignItems: 'center', justifyContent: 'center' },
        },
        { headerName: 'Kandidat', field: 'name', minWidth: 240, flex: 1.4, cellRenderer: candidateRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear'],debounceMs:200}, valueGetter: p => `${p.data.name} ${p.data.job_title}` },
        { headerName: 'Jadwal', field: 'scheduled_date', minWidth: 130, cellRenderer: scheduleRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']}, comparator:(a,b,nA,nB)=> new Date(nA.data.scheduled_at_iso) - new Date(nB.data.scheduled_at_iso) },
        { headerName: 'Lokasi', field: 'location', minWidth: 130, cellRenderer: locationRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Email Undangan', field: 'invitation_sent_at', minWidth: 160, cellRenderer: invitationRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Status', field: 'result_rec', minWidth: 110, cellRenderer: statusRenderer, filter: 'agTextColumnFilter', filterParams:{buttons:['clear']} },
        { headerName: 'Aksi', minWidth: 240, cellRenderer: actionRenderer, sortable: false, filter: false, resizable: false, floatingFilter: false, suppressMenu: true },
    ];

    const opts = {
        columnDefs,
        rowData: window._schedGridData || [],
        defaultColDef: { sortable: true, filter: true, floatingFilter: true, resizable: true, suppressMenu: true, suppressHeaderMenuButton: true },
        rowSelection: 'multiple',
        suppressRowClickSelection: true,
        animateRows: true,
        pagination: true,
        paginationPageSize: 25,
        paginationPageSizeSelector: [10, 25, 50, 100],
        rowHeight: 64,
        headerHeight: 42,
        floatingFiltersHeight: 38,
        getRowId: p => 'sched-' + p.data.app_id,
        onSelectionChanged: () => schedBulkUpdate(),
        onGridReady: (params) => {
            _agSchedApi = params.api;
            params.api.sizeColumnsToFit();
        },
        overlayNoRowsTemplate: '<div style="padding:50px;text-align:center;color:#94A3B8;font-size:13px;"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="opacity:.4;margin-bottom:8px;"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M3 9h18" stroke="currentColor" stroke-width="1.5"/></svg><div>Belum ada jadwal pre interview</div></div>',
    };

    function go() {
        const div = document.getElementById('agSchedGrid');
        if (div && window.agGrid) agGrid.createGrid(div, opts);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
    else go();
})();
</script>
@endpush
@endsection
