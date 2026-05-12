@extends('layouts.app')

@php
// Detect theme dari position_type kandidat: staff (oranye-amber) vs non-staff (biru-navy default)
$isStaffExam = ($session->application?->job?->position_type ?? null) === 'staff';
$themeClass  = $isStaffExam ? 'staff-theme' : 'nonstaff-theme';
$stageLabel  = $isStaffExam ? 'Assessment Staff' : 'Psikotest CBT';
$stageBadgeBg    = $isStaffExam ? '#FED7AA' : '#DBEAFE';
$stageBadgeColor = $isStaffExam ? '#9A3412' : '#1E40AF';
$stageBadgeIcon  = $isStaffExam ? '💼' : '👤';
@endphp

@section('title', $stageLabel)
@section('page-title', $stageLabel)

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap');

:root {
    --navy:#1E3A5F; --navy2:#2563EB; --orange:#F97316;
    --orange2:#FB923C; --cyan:#0891B2; --light:#F0F7FF;
}

/* ── STAFF THEME — palette oranye/amber agar beda visual dari non-staff ── */
.exam-page.staff-theme {
    --navy:#7C2D12;       /* deep amber utk teks judul */
    --navy2:#D97706;      /* primary orange utk highlight */
    --orange:#FB923C;     /* lighter orange utk accent */
    --orange2:#FCD34D;    /* yellow utk hover/secondary */
    --cyan:#9A3412;       /* deep amber pengganti cyan */
    --light:#FFFBEB;      /* cream background */
    background:linear-gradient(160deg,#FFFBEB 0%,#FEF3C7 40%,#FFEDD5 100%) !important;
}
.exam-page.staff-theme::before {
    background-image:linear-gradient(rgba(217,119,6,.05) 1px,transparent 1px),
                     linear-gradient(90deg,rgba(217,119,6,.05) 1px,transparent 1px) !important;
}
.exam-page.staff-theme .blob-1 { background:rgba(217,119,6,.08) !important; }
.exam-page.staff-theme .blob-2 { background:rgba(251,191,36,.08) !important; }
.exam-page.staff-theme .blob-3 { background:rgba(124,45,18,.05) !important; }
.exam-page.staff-theme .exam-header { background:rgba(255,251,235,.92) !important; border-bottom-color:rgba(217,119,6,.18) !important; }
.exam-page.staff-theme .exam-pkg-icon { background:linear-gradient(135deg,#7C2D12,#D97706) !important; }
.exam-page.staff-theme .timer-box { border-color:rgba(217,119,6,.25) !important; }
.exam-page.staff-theme .prog-track { background:rgba(217,119,6,.12) !important; }
.exam-page.staff-theme .prog-fill { background:linear-gradient(90deg,#7C2D12,#D97706,#FB923C) !important; }
.exam-page.staff-theme .answered-badge { border-color:rgba(217,119,6,.25) !important; }

/* Stage type badge (di header — beda warna staff vs non-staff) */
.stage-type-badge {
    display:inline-flex;align-items:center;gap:6px;
    padding:5px 12px;border-radius:20px;
    font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;
}

/* ── Page background — sama dengan login ── */
.exam-page {
    font-family:'Inter',sans-serif;
    min-height:100vh;
    background:linear-gradient(160deg,#F0F7FF 0%,#E8F4FD 40%,#FFF7F0 100%);
    position:relative; overflow:hidden;
    margin:-24px -24px 0; padding:0 0 80px;
}

/* Grid dots */
.exam-page::before {
    content:''; position:absolute; inset:0; pointer-events:none;
    background-image:linear-gradient(rgba(8,145,178,.05) 1px,transparent 1px),
                     linear-gradient(90deg,rgba(8,145,178,.05) 1px,transparent 1px);
    background-size:44px 44px;
}

/* Blobs */
.blob { position:absolute; border-radius:50%; pointer-events:none; filter:blur(80px); }
.blob-1 { width:500px;height:500px;background:rgba(8,145,178,.07);top:-150px;right:-100px; }
.blob-2 { width:400px;height:400px;background:rgba(249,115,22,.06);bottom:-100px;left:-80px; }
.blob-3 { width:300px;height:300px;background:rgba(37,99,235,.05);top:40%;left:40%; }

/* Particles */
.particle { position:absolute; border-radius:50%; animation:floatUp linear infinite; pointer-events:none; }
@keyframes floatUp {
    0%   { transform:translateY(100vh) rotate(0deg); opacity:0; }
    10%  { opacity:1; }
    90%  { opacity:.5; }
    100% { transform:translateY(-80px) rotate(360deg); opacity:0; }
}

/* ── Sticky header ── */
.exam-header {
    position:sticky; top:0; z-index:100;
    background:rgba(240,247,255,.92);
    backdrop-filter:blur(20px);
    border-bottom:1px solid rgba(8,145,178,.12);
    padding:12px 24px;
    box-shadow:0 2px 16px rgba(30,58,95,.08);
}
.exam-header-inner {
    max-width:900px; margin:0 auto;
    display:flex; align-items:center; gap:14px; flex-wrap:wrap;
}
.exam-pkg-icon {
    width:40px;height:40px;border-radius:12px;flex-shrink:0;
    background:linear-gradient(135deg,var(--navy),var(--navy2));
    display:flex;align-items:center;justify-content:center;font-size:18px;
}
.exam-title { font-size:15px;font-weight:800;color:var(--navy); font-family:'Poppins',sans-serif; }
.exam-sub   { font-size:11.5px;color:#64748B;margin-top:1px; }

/* Timer */
.timer-box {
    display:flex;align-items:center;gap:10px;
    background:#fff;border:1.5px solid rgba(8,145,178,.2);
    border-radius:14px;padding:8px 16px;
    box-shadow:0 2px 10px rgba(30,58,95,.08);
    transition:all .3s;
}
.timer-box.warning { border-color:#F97316;background:#FFF7ED; }
.timer-box.danger  { border-color:#EF4444;background:#FEF2F2;animation:timerShake .5s ease infinite; }
@keyframes timerShake { 0%,100%{transform:scale(1)} 50%{transform:scale(1.03)} }
.timer-num {
    font-family:'Poppins',sans-serif;
    font-size:26px;font-weight:900;color:var(--navy);
    letter-spacing:2px;line-height:1;
}
.timer-box.warning .timer-num { color:var(--orange); }
.timer-box.danger  .timer-num { color:#EF4444; }
.timer-lbl { font-size:9.5px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94A3B8; }

/* Progress bar */
.prog-wrap { max-width:900px;margin:10px auto 0;padding:0 24px; }
.prog-track { height:5px;border-radius:20px;background:rgba(8,145,178,.1);overflow:hidden; }
.prog-fill  {
    height:100%;border-radius:20px;
    background:linear-gradient(90deg,var(--navy2),var(--cyan),var(--orange));
    background-size:200%;
    animation:progShimmer 2s linear infinite;
    transition:width .5s cubic-bezier(.16,1,.3,1);
}
@keyframes progShimmer { 0%{background-position:0%} 100%{background-position:200%} }
.prog-info { display:flex;justify-content:space-between;margin-top:5px;font-size:11px;color:#94A3B8; }

/* Answered badge */
.answered-badge {
    background:#fff;border:1.5px solid rgba(37,99,235,.2);border-radius:14px;
    padding:8px 16px;text-align:center;box-shadow:0 2px 10px rgba(30,58,95,.08);
}
.answered-num {
    font-family:'Poppins',sans-serif;font-size:20px;font-weight:900;color:var(--navy2);line-height:1;
}

/* ── Question Navigator ── */
.qnav { max-width:900px;margin:14px auto;padding:0 24px;display:flex;gap:6px;flex-wrap:wrap; }
.qnav-dot {
    width:34px;height:34px;border-radius:9px;
    border:2px solid #E2E8F0;background:#fff;
    color:#94A3B8;font-size:11.5px;font-weight:700;cursor:pointer;
    display:flex;align-items:center;justify-content:center;
    transition:all .2s;box-shadow:0 1px 4px rgba(30,58,95,.06);
}
.qnav-dot:hover    { border-color:var(--navy2);color:var(--navy2);transform:translateY(-2px); }
.qnav-dot.answered { background:#EFF6FF;border-color:var(--navy2);color:var(--navy2); }
.qnav-dot.current  {
    background:linear-gradient(135deg,var(--navy),var(--navy2));
    border-color:transparent;color:#fff;
    box-shadow:0 4px 14px rgba(37,99,235,.35);transform:translateY(-2px);
}

/* ── Question Card ── */
.q-wrap { max-width:900px;margin:12px auto;padding:0 24px; }
.q-card {
    background:#fff;border-radius:18px;
    border:1.5px solid #E8F0FE;
    box-shadow:0 2px 12px rgba(30,58,95,.06);
    overflow:hidden;
    animation:qFadeUp .4s cubic-bezier(.16,1,.3,1) both;
    transition:border-color .3s;
}
.q-card.answered { border-color:rgba(8,145,178,.35); }
@keyframes qFadeUp { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:none} }
.q-header {
    padding:18px 20px 14px;
    border-bottom:1px solid #F1F5F9;
    display:flex;align-items:flex-start;gap:12px;
}
.q-num {
    width:34px;height:34px;border-radius:10px;flex-shrink:0;
    background:linear-gradient(135deg,#EFF6FF,#DBEAFE);
    color:var(--navy2);font-size:13px;font-weight:800;
    display:flex;align-items:center;justify-content:center;
}
.q-text { font-size:14.5px;font-weight:600;color:#1E293B;line-height:1.65; }
.q-pts  { font-size:11px;color:#94A3B8;margin-top:5px; }

/* Options */
.opt-grid { display:grid;grid-template-columns:1fr 1fr;gap:9px;padding:14px 20px 18px; }
@media(max-width:600px){ .opt-grid { grid-template-columns:1fr; } }
.opt-item {
    display:flex;align-items:center;gap:10px;
    padding:11px 13px;border-radius:11px;
    border:1.5px solid #E2E8F0;background:#FAFAFA;
    cursor:pointer;transition:all .18s;
}
.opt-item:hover { border-color:var(--cyan);background:#F0FAFF;transform:translateY(-1px); }
.opt-item.selected { border-color:var(--navy2);background:#EFF6FF;box-shadow:0 3px 12px rgba(37,99,235,.15); }
.opt-key {
    width:28px;height:28px;border-radius:8px;flex-shrink:0;
    background:#F1F5F9;color:#64748B;
    font-size:11.5px;font-weight:800;
    display:flex;align-items:center;justify-content:center;
    transition:all .18s;
}
.opt-item.selected .opt-key { background:var(--navy2);color:#fff; }
.opt-val { font-size:13.5px;color:#374151;flex:1;line-height:1.4; }
.opt-item.selected .opt-val { color:var(--navy);font-weight:600; }

/* Essay */
.essay-wrap { padding:14px 20px 18px; }
.essay-area {
    width:100%;border:1.5px solid #E2E8F0;border-radius:12px;
    padding:12px 14px;font-size:13.5px;font-family:'Inter',sans-serif;
    color:#1E293B;background:#FAFAFA;resize:vertical;min-height:110px;
    outline:none;transition:border-color .2s,box-shadow .2s;
}
.essay-area:focus { border-color:var(--navy2);box-shadow:0 0 0 3px rgba(37,99,235,.12);background:#fff; }

/* ── Submit ── */
.submit-wrap { max-width:900px;margin:20px auto 0;padding:0 24px; }
.submit-card {
    background:#fff;border-radius:18px;
    border:1.5px solid #E8F0FE;
    box-shadow:0 2px 12px rgba(30,58,95,.06);
    padding:24px;text-align:center;
}
.submit-info { font-size:13px;color:#64748B;margin-bottom:14px; }
.submit-status { font-size:13px;font-weight:600;margin-bottom:16px;min-height:20px; }
.submit-btn {
    display:inline-flex;align-items:center;gap:8px;
    padding:13px 40px;font-size:14.5px;font-weight:800;
    background:linear-gradient(135deg,var(--navy),var(--navy2));
    color:#fff;border:none;border-radius:14px;cursor:pointer;
    font-family:'Poppins',sans-serif;
    box-shadow:0 6px 24px rgba(30,58,95,.25);
    transition:all .2s;
}
.submit-btn:hover { transform:translateY(-2px);box-shadow:0 10px 32px rgba(30,58,95,.3); }
.submit-btn:active { transform:none; }

/* Accent line animate */
@keyframes accentIn { from{width:0;opacity:0} to{width:100%;opacity:1} }

/* ── Custom Confirm Modal ── */
.confirm-overlay {
    position:fixed;inset:0;z-index:9999;
    background:rgba(15,23,42,.45);backdrop-filter:blur(8px);
    display:flex;align-items:center;justify-content:center;padding:20px;
    opacity:0;transition:opacity .25s ease;pointer-events:none;
}
.confirm-overlay.show { opacity:1;pointer-events:all; }
.confirm-box {
    background:#fff;border-radius:24px;
    box-shadow:0 32px 80px rgba(30,58,95,.2),0 8px 24px rgba(30,58,95,.1);
    width:min(420px,100%);overflow:hidden;
    transform:scale(.88) translateY(20px);
    transition:transform .35s cubic-bezier(.16,1,.3,1),opacity .25s ease;
    opacity:0;border:1px solid rgba(8,145,178,.12);
}
.confirm-overlay.show .confirm-box { transform:scale(1) translateY(0);opacity:1; }
.confirm-top {
    background:linear-gradient(160deg,#F0F7FF,#E8F4FD);
    padding:28px 28px 20px;text-align:center;
    border-bottom:1px solid rgba(8,145,178,.1);
    position:relative;overflow:hidden;
}
.confirm-top::before {
    content:'';position:absolute;width:200px;height:200px;border-radius:50%;
    background:rgba(8,145,178,.06);top:-60px;right:-40px;filter:blur(40px);
}
.confirm-icon-wrap {
    width:64px;height:64px;border-radius:20px;margin:0 auto 14px;
    background:linear-gradient(135deg,#1E3A5F,#2563EB);
    display:flex;align-items:center;justify-content:center;
    box-shadow:0 8px 24px rgba(37,99,235,.3);
    font-size:28px;
}
.confirm-title { font-family:'Poppins',sans-serif;font-size:18px;font-weight:800;color:#1E3A5F;margin-bottom:6px; }
.confirm-msg   { font-size:13.5px;color:#64748B;line-height:1.65; }
.confirm-stats {
    display:flex;gap:10px;justify-content:center;margin-top:14px;
}
.confirm-stat {
    padding:6px 16px;border-radius:20px;font-size:12px;font-weight:700;
}
.confirm-actions {
    padding:20px 24px;display:flex;gap:10px;
}
.btn-cancel {
    flex:1;padding:12px;border-radius:12px;
    border:1.5px solid #E2E8F0;background:#fff;
    font-size:14px;font-weight:700;color:#64748B;cursor:pointer;
    font-family:'Poppins',sans-serif;transition:all .2s;
}
.btn-cancel:hover { background:#F8FAFC;border-color:#CBD5E1; }
.btn-confirm-ok {
    flex:2;padding:12px;border-radius:12px;border:none;
    background:linear-gradient(135deg,#1E3A5F,#2563EB);
    color:#fff;font-size:14px;font-weight:800;cursor:pointer;
    font-family:'Poppins',sans-serif;
    box-shadow:0 6px 20px rgba(37,99,235,.3);
    transition:all .2s;display:flex;align-items:center;justify-content:center;gap:7px;
}
.btn-confirm-ok:hover { transform:translateY(-1px);box-shadow:0 10px 28px rgba(37,99,235,.35); }
.btn-confirm-ok.danger {
    background:linear-gradient(135deg,#7F1D1D,#DC2626);
    box-shadow:0 6px 20px rgba(220,38,38,.3);
}
</style>

<div class="exam-page {{ $themeClass }}">
    {{-- Blobs --}}
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    {{-- Particles (JS injected) --}}
    <div id="particles"></div>

    {{-- ── Sticky Header ── --}}
    <div class="exam-header">
        <div class="exam-header-inner">
            <div class="exam-pkg-icon">{{ $isStaffExam ? '💼' : '📋' }}</div>
            <div style="flex:1;min-width:0;">
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:2px;">
                    <span class="stage-type-badge" style="background:{{ $stageBadgeBg }};color:{{ $stageBadgeColor }};">
                        {{ $stageBadgeIcon }} {{ $isStaffExam ? 'Staff Assessment' : 'Non-Staff Psikotest' }}
                    </span>
                </div>
                <div class="exam-title">{{ $session->package->name ?? $session->package->title ?? 'Psikotest' }}</div>
                <div class="exam-sub">{{ $questions->count() }} soal · {{ $session->package->duration_minutes ?? 60 }} menit</div>
            </div>

            {{-- Timer --}}
            <div class="timer-box" id="timerBox">
                <span style="font-size:20px;">⏱</span>
                <div>
                    <div class="timer-lbl">Sisa Waktu</div>
                    <div class="timer-num" id="timerDisplay">--:--</div>
                </div>
            </div>

            {{-- Answered badge --}}
            <div class="answered-badge">
                <div class="timer-lbl">Dijawab</div>
                <div class="answered-num">
                    <span id="answeredCount">0</span><span style="font-size:14px;color:#94A3B8;"> / {{ $questions->count() }}</span>
                </div>
            </div>

            {{-- Proctor camera indicator --}}
            @if($session->proctor_enabled)
            <div id="proctorBadge" style="display:flex;align-items:center;gap:6px;padding:6px 12px;border-radius:10px;background:#F0FDF4;border:1px solid #BBF7D0;cursor:default;" title="Kamera pengawasan aktif">
                <div id="proctorDot" style="width:8px;height:8px;border-radius:50%;background:#10B981;animation:proctorPulse 2s infinite;"></div>
                <span style="font-size:11px;font-weight:600;color:#059669;">Kamera Aktif</span>
                <span id="proctorViolations" style="display:none;background:#FEE2E2;color:#DC2626;font-size:10px;font-weight:700;padding:1px 6px;border-radius:10px;"></span>
            </div>
            <style>
            @keyframes proctorPulse { 0%,100%{opacity:1;} 50%{opacity:.4;} }
            </style>
            @endif
        </div>

        <div class="prog-wrap">
            <div class="prog-track"><div class="prog-fill" id="progFill" style="width:0%"></div></div>
            <div class="prog-info">
                <span id="progPct">0% selesai</span>
                <span>{{ $session->package->duration_minutes ?? 60 }} menit</span>
            </div>
        </div>
    </div>

    {{-- ── Navigator ── --}}
    <div class="qnav" id="qnav">
        @foreach($questions as $i => $q)
        <div class="qnav-dot {{ $i===0?'current':'' }} {{ isset($answered[$q->id])?'answered':'' }}"
             id="nav_{{ $q->id }}" onclick="scrollToQ('{{ $q->id }}')">{{ $i+1 }}</div>
        @endforeach
    </div>

    {{-- ── Form ── --}}
    <form method="POST" action="{{ route('applicant.psikotest.submit', $session) }}" id="examForm">
    @csrf

    @foreach($questions as $i => $q)
    <div class="q-wrap" id="soal_{{ $q->id }}" style="animation-delay:{{ $i*0.05 }}s">
        <div class="q-card {{ isset($answered[$q->id])?'answered':'' }}" id="card_{{ $q->id }}">
            <div class="q-header">
                <div class="q-num">{{ $i+1 }}</div>
                <div>
                    <div class="q-text">{{ $q->question }}</div>
                    <div class="q-pts"><i class="bi bi-star me-1"></i>{{ $q->points ?? 1 }} poin</div>
                </div>
            </div>

            @if($q->type === 'multiple_choice' && $q->options)
            <div class="opt-grid">
                @foreach($q->options as $key => $val)
                <div class="opt-item {{ ($answered[$q->id]??null)===$key?'selected':'' }}"
                     id="opt_{{ $q->id }}_{{ $key }}"
                     onclick="pilih('{{ $q->id }}','{{ $key }}')">
                    <input type="radio" name="answers[{{ $q->id }}]" value="{{ $key }}"
                        {{ ($answered[$q->id]??null)===$key?'checked':'' }} style="display:none">
                    <div class="opt-key">{{ $key }}</div>
                    <div class="opt-val">{{ $val }}</div>
                </div>
                @endforeach
            </div>

            @elseif($q->type === 'true_false')
            <div class="opt-grid" style="grid-template-columns:1fr 1fr;max-width:400px;">
                @foreach(['Benar'=>'✅','Salah'=>'❌'] as $opt => $ico)
                <div class="opt-item {{ ($answered[$q->id]??null)===$opt?'selected':'' }}"
                     id="opt_{{ $q->id }}_{{ $opt }}"
                     onclick="pilih('{{ $q->id }}','{{ $opt }}')"
                     style="justify-content:center;flex-direction:column;text-align:center;padding:16px 12px;">
                    <input type="radio" name="answers[{{ $q->id }}]" value="{{ $opt }}"
                        {{ ($answered[$q->id]??null)===$opt?'checked':'' }} style="display:none">
                    <span style="font-size:28px;margin-bottom:4px;">{{ $ico }}</span>
                    <div class="opt-val" style="font-weight:700;font-size:14px;">{{ $opt }}</div>
                </div>
                @endforeach
            </div>

            @else
            <div class="essay-wrap">
                <textarea name="answers[{{ $q->id }}]" class="essay-area"
                    rows="4" placeholder="Tulis jawaban Anda di sini..."
                    onkeyup="updateProgress()">{{ $answered[$q->id]??'' }}</textarea>
            </div>
            @endif
        </div>
    </div>
    @endforeach

    {{-- Submit --}}
    <div class="submit-wrap">
        <div class="submit-card">
            <div class="submit-info">Pastikan semua soal telah dijawab. Jawaban <strong>tidak dapat diubah</strong> setelah submit.</div>
            <div class="submit-status" id="submitStatus"></div>
            <button type="button" class="submit-btn" onclick="konfirmasi()">
                <i class="bi bi-send-check-fill"></i> Submit Jawaban
            </button>
        </div>
    </div>
    </form>
</div>

{{-- ── Custom Confirm Modal ── --}}
<div class="confirm-overlay" id="confirmOverlay">
    <div class="confirm-box" id="confirmBox">
        <div class="confirm-top">
            <div class="confirm-icon-wrap" id="confirmIcon">📤</div>
            <div class="confirm-title" id="confirmTitle">Submit Jawaban</div>
            <div class="confirm-msg"   id="confirmMsg"></div>
            <div class="confirm-stats" id="confirmStats"></div>
        </div>
        <div class="confirm-actions">
            <button class="btn-cancel" onclick="closeConfirm()">
                <i class="bi bi-x-lg me-1"></i>Kembali
            </button>
            <button class="btn-confirm-ok" id="confirmOkBtn" onclick="doSubmit()">
                <i class="bi bi-send-check-fill"></i>Ya, Submit Sekarang
            </button>
        </div>
    </div>
</div>

{{-- ══ PROCTOR CONSENT MODAL ══════════════════════════════ --}}
@if($session->proctor_enabled && !$session->camera_consent)
<div id="proctorConsent" style="position:fixed;inset:0;z-index:99999;background:rgba(8,12,30,.85);backdrop-filter:blur(12px);display:flex;align-items:center;justify-content:center;padding:20px;">
    <div style="background:#fff;border-radius:24px;width:min(480px,96vw);box-shadow:0 32px 80px rgba(0,0,0,.25);overflow:hidden;">
        <div style="padding:28px 28px 18px;background:linear-gradient(135deg,#1E3A5F,#2563EB);text-align:center;">
            <div style="font-size:48px;margin-bottom:8px;">📹</div>
            <h3 style="color:#fff;font-size:20px;font-weight:800;margin:0;">Pengawasan Ujian</h3>
            <p style="color:rgba(255,255,255,.7);font-size:13px;margin:8px 0 0;">Kamera akan aktif selama Anda mengerjakan soal</p>
        </div>
        <div style="padding:20px 28px;">
            <div style="font-size:13px;color:#475569;line-height:1.7;">
                <p style="margin:0 0 12px;"><strong>Untuk menjaga integritas ujian, sistem akan:</strong></p>
                <div style="display:flex;align-items:start;gap:8px;margin-bottom:8px;">
                    <span style="color:#2563EB;font-size:16px;flex-shrink:0;">📸</span>
                    <span>Mengambil foto otomatis setiap 30 detik melalui kamera</span>
                </div>
                <div style="display:flex;align-items:start;gap:8px;margin-bottom:8px;">
                    <span style="color:#2563EB;font-size:16px;flex-shrink:0;">🔍</span>
                    <span>Mendeteksi jika Anda berpindah tab atau membuka aplikasi lain</span>
                </div>
                <div style="display:flex;align-items:start;gap:8px;margin-bottom:8px;">
                    <span style="color:#2563EB;font-size:16px;flex-shrink:0;">🚫</span>
                    <span>Mencatat percobaan copy-paste atau screenshot</span>
                </div>
                <div style="display:flex;align-items:start;gap:8px;">
                    <span style="color:#DC2626;font-size:16px;flex-shrink:0;">⚠️</span>
                    <span><strong>Semua pelanggaran tercatat dan dilaporkan ke HRD</strong></span>
                </div>
            </div>
            <div style="margin-top:16px;padding:12px;background:#FEF2F2;border-radius:10px;border:1px solid #FECACA;">
                <label style="display:flex;align-items:start;gap:8px;cursor:pointer;font-size:12.5px;color:#7F1D1D;">
                    <input type="checkbox" id="proctorAgree" style="margin-top:2px;accent-color:#DC2626;">
                    Saya memahami dan menyetujui bahwa kamera akan aktif selama ujian berlangsung untuk tujuan pengawasan.
                </label>
            </div>
        </div>
        <div style="padding:0 28px 24px;display:flex;gap:10px;">
            <a href="{{ route('applicant.dashboard') }}" style="flex:1;padding:12px;border-radius:12px;border:1.5px solid #E2E8F0;background:#fff;font-size:13px;font-weight:600;color:#64748B;cursor:pointer;text-align:center;text-decoration:none;">Kembali</a>
            <button id="proctorStartBtn" disabled onclick="startProctor()" style="flex:2;padding:12px;border-radius:12px;border:none;background:#CBD5E1;color:#fff;font-size:13px;font-weight:700;cursor:not-allowed;transition:all .2s;">
                <i class="bi bi-camera-video me-1"></i>Mulai Ujian
            </button>
        </div>
    </div>
</div>
<script>
document.getElementById('proctorAgree')?.addEventListener('change', function() {
    const btn = document.getElementById('proctorStartBtn');
    if (this.checked) {
        btn.disabled = false;
        btn.style.background = 'linear-gradient(135deg,#1E3A5F,#2563EB)';
        btn.style.cursor = 'pointer';
    } else {
        btn.disabled = true;
        btn.style.background = '#CBD5E1';
        btn.style.cursor = 'not-allowed';
    }
});
</script>
@endif

@push('scripts')
<script>
// ── Particles — sama style dengan login ──────────────────
(function(){
    const wrap = document.getElementById('particles');
    const colors = ['rgba(8,145,178,.35)','rgba(249,115,22,.3)','rgba(37,99,235,.3)','rgba(8,145,178,.2)'];
    for (let i=0;i<18;i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        const sz = Math.random()*6+4;
        p.style.cssText = `
            width:${sz}px;height:${sz}px;
            background:${colors[Math.floor(Math.random()*colors.length)]};
            left:${Math.random()*100}%;
            animation-duration:${Math.random()*12+8}s;
            animation-delay:${Math.random()*10}s;
        `;
        wrap.appendChild(p);
    }
})();

// ── Timer ────────────────────────────────────────────────
@php
    $remaining = 0;
    if ($session->started_at && $session->package->duration_minutes) {
        $endTime   = $session->started_at->copy()->addMinutes($session->package->duration_minutes);
        $remaining = max(0, now()->diffInSeconds($endTime, false));
        if ($session->expires_at) {
            $expRem = max(0, now()->diffInSeconds($session->expires_at, false));
            $remaining = min($remaining, $expRem);
        }
    } elseif ($session->expires_at) {
        $remaining = max(0, now()->diffInSeconds($session->expires_at, false));
    }
@endphp

let timeLeft = {{ (int)$remaining }};
const totalSoal = {{ $questions->count() }};

function pad(n){ return String(Math.floor(n)).padStart(2,'0'); }

function tick() {
    if (timeLeft <= 0) {
        document.getElementById('timerDisplay').textContent = '00:00';
        document.getElementById('examForm').submit();
        return;
    }
    const m = Math.floor(timeLeft / 60);
    const s = timeLeft % 60;
    document.getElementById('timerDisplay').textContent = pad(m) + ':' + pad(s);

    const box = document.getElementById('timerBox');
    if      (timeLeft <= 60)  box.className = 'timer-box danger';
    else if (timeLeft <= 300) box.className = 'timer-box warning';
    else                      box.className = 'timer-box';

    timeLeft--;
}
setInterval(tick, 1000);
tick();

// ── Pilih jawaban ────────────────────────────────────────
function pilih(qid, val) {
    document.querySelectorAll(`[id^="opt_${qid}_"]`).forEach(el => el.classList.remove('selected'));
    const sel = document.getElementById(`opt_${qid}_${val}`);
    if (sel) { sel.classList.add('selected'); sel.querySelector('input').checked = true; }
    document.getElementById(`card_${qid}`)?.classList.add('answered');
    document.getElementById(`nav_${qid}`)?.classList.add('answered');
    updateProgress();
}

function updateProgress() {
    const radios = {};
    document.querySelectorAll('input[type="radio"]:checked').forEach(el => {
        const m = el.name.match(/answers\[(\d+)\]/); if(m) radios[m[1]]=true;
    });
    let essays=0;
    document.querySelectorAll('textarea[name^="answers"]').forEach(el=>{ if(el.value.trim()) essays++; });
    const total = Object.keys(radios).length + essays;
    const pct   = Math.round((total/totalSoal)*100);

    document.getElementById('answeredCount').textContent = total;
    document.getElementById('progFill').style.width = pct+'%';
    document.getElementById('progPct').textContent  = pct+'% selesai';

    const rem = totalSoal - total;
    const st  = document.getElementById('submitStatus');
    st.textContent = rem>0 ? `⚠️ ${rem} soal belum dijawab` : '✅ Semua soal sudah dijawab!';
    st.style.color = rem>0 ? '#D97706' : '#059669';
}

function scrollToQ(qid) {
    document.getElementById('soal_'+qid)?.scrollIntoView({behavior:'smooth',block:'center'});
    document.querySelectorAll('.qnav-dot').forEach(d=>d.classList.remove('current'));
    document.getElementById('nav_'+qid)?.classList.add('current');
}

// IntersectionObserver untuk highlight nav
const obs = new IntersectionObserver(entries=>{
    entries.forEach(e=>{
        if(e.isIntersecting){
            const id=e.target.id.replace('soal_','');
            document.querySelectorAll('.qnav-dot').forEach(d=>d.classList.remove('current'));
            document.getElementById('nav_'+id)?.classList.add('current');
        }
    });
},{threshold:.5});
document.querySelectorAll('[id^="soal_"]').forEach(el=>obs.observe(el));

// Restore answered state
@if($answered->count())
@foreach($answered as $qid => $ans)
setTimeout(()=>{
    document.getElementById('opt_{{ $qid }}_{{ $ans }}')?.classList.add('selected');
    document.getElementById('card_{{ $qid }}')?.classList.add('answered');
    document.getElementById('nav_{{ $qid }}')?.classList.add('answered');
},150);
@endforeach
@endif

function konfirmasi() {
    const radios={};
    document.querySelectorAll('input[type="radio"]:checked').forEach(el=>{
        const m=el.name.match(/answers\[(\d+)\]/); if(m) radios[m[1]]=true;
    });
    let essays=0;
    document.querySelectorAll('textarea[name^="answers"]').forEach(el=>{ if(el.value.trim()) essays++; });
    const total=Object.keys(radios).length+essays;
    const rem=totalSoal-total;
    const allDone = rem === 0;

    document.getElementById('confirmIcon').textContent  = allDone ? '🎯' : '⚠️';
    document.getElementById('confirmTitle').textContent = allDone ? 'Siap Submit!' : 'Ada Soal Belum Dijawab';
    document.getElementById('confirmMsg').textContent   = allDone
        ? 'Semua soal sudah Anda jawab. Yakin ingin mengumpulkan jawaban sekarang?'
        : `Anda baru menjawab ${total} dari ${totalSoal} soal. ${rem} soal masih kosong. Yakin ingin submit?`;

    document.getElementById('confirmStats').innerHTML = `
        <span class="confirm-stat" style="background:#DBEAFE;color:#1D4ED8;">✅ Dijawab: ${total}</span>
        ${rem>0?`<span class="confirm-stat" style="background:#FEF3C7;color:#92400E;">⚠️ Belum: ${rem}</span>`:''}
        <span class="confirm-stat" style="background:#F1F5F9;color:#475569;">📋 Total: ${totalSoal}</span>
    `;

    const okBtn = document.getElementById('confirmOkBtn');
    if (rem > 0) okBtn.classList.add('danger'); else okBtn.classList.remove('danger');

    const overlay = document.getElementById('confirmOverlay');
    overlay.style.display = 'flex';
    requestAnimationFrame(()=>requestAnimationFrame(()=>overlay.classList.add('show')));
    document.body.style.overflow = 'hidden';
}

function closeConfirm() {
    const overlay = document.getElementById('confirmOverlay');
    overlay.classList.remove('show');
    setTimeout(()=>{ overlay.style.display='none'; document.body.style.overflow=''; },260);
}

function doSubmit() {
    document.getElementById('confirmOkBtn').innerHTML = '<i class="bi bi-hourglass-split"></i>Mengumpulkan...';
    document.getElementById('confirmOkBtn').disabled = true;
    document.getElementById('examForm').submit();
}

document.getElementById('confirmOverlay').addEventListener('click', function(e){
    if(e.target===this) closeConfirm();
});
document.addEventListener('keydown', e=>{ if(e.key==='Escape') closeConfirm(); });

updateProgress();

// ══════════════════════════════════════════════════════════
// PROCTOR — Camera + Activity Monitor
// ══════════════════════════════════════════════════════════
@if($session->proctor_enabled)
(function(){
    const SESSION_ID = {{ $session->id }};
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;
    const SNAP_INTERVAL = 30000; // 30 detik
    let stream = null;
    let video  = null;
    let canvas = null;
    let snapTimer = null;
    let violationCount = 0;

    function postProctor(endpoint, body) {
        return fetch('/applicant/proctor/' + SESSION_ID + '/' + endpoint, {
            method: 'POST',
            headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept':'application/json' },
            body: JSON.stringify(body),
        }).catch(()=>{});
    }

    function updateBadge() {
        const el = document.getElementById('proctorViolations');
        if (!el) return;
        if (violationCount > 0) {
            el.style.display = 'inline';
            el.textContent = violationCount + ' pelanggaran';
        }
        if (violationCount >= 3) {
            const badge = document.getElementById('proctorBadge');
            if (badge) { badge.style.background = '#FEF2F2'; badge.style.borderColor = '#FECACA'; }
        }
    }

    function logViolation(type, meta) {
        violationCount++;
        updateBadge();
        postProctor('activity', { event_type: type, metadata: meta || {} });
    }

    function takeSnapshot() {
        if (!video || !canvas) return;
        const ctx = canvas.getContext('2d');
        canvas.width  = 640;
        canvas.height = 480;
        ctx.drawImage(video, 0, 0, 640, 480);
        const dataUrl = canvas.toDataURL('image/jpeg', 0.5);
        postProctor('snapshot', { image: dataUrl });
    }

    // ── Start camera ────────────────────────────────────
    window.startProctor = function() {
        // Grant consent via API
        postProctor('consent', {}).then(()=>{
            // Remove consent overlay
            const overlay = document.getElementById('proctorConsent');
            if (overlay) overlay.remove();
        });

        // Create hidden video + canvas
        video  = document.createElement('video');
        canvas = document.createElement('canvas');
        video.setAttribute('autoplay','');
        video.setAttribute('playsinline','');
        video.style.cssText = 'position:fixed;bottom:12px;right:12px;width:120px;height:90px;border-radius:10px;z-index:9999;object-fit:cover;border:2px solid #10B981;box-shadow:0 4px 20px rgba(0,0,0,.2);opacity:.85;';
        document.body.appendChild(video);

        navigator.mediaDevices.getUserMedia({ video: { width:640, height:480, facingMode:'user' }, audio: false })
            .then(function(s) {
                stream = s;
                video.srcObject = s;
                // Snapshot pertama setelah 3 detik (kasih waktu kamera warmup)
                setTimeout(takeSnapshot, 3000);
                snapTimer = setInterval(takeSnapshot, SNAP_INTERVAL);
            })
            .catch(function(err) {
                postProctor('activity', { event_type: 'camera_denied', metadata: { error: err.name } });
                // Tampilkan warning tapi tetap boleh lanjut
                const badge = document.getElementById('proctorBadge');
                if (badge) {
                    badge.style.background = '#FEF2F2';
                    badge.style.borderColor = '#FECACA';
                    badge.querySelector('span:nth-child(2)').textContent = 'Kamera Gagal';
                    badge.querySelector('span:nth-child(2)').style.color = '#DC2626';
                    document.getElementById('proctorDot').style.background = '#DC2626';
                }
            });
    };

    @if($session->camera_consent)
    // Consent sudah diberikan sebelumnya — langsung start
    document.addEventListener('DOMContentLoaded', function() { startProctor(); });
    @endif

    // ── Activity Listeners ──────────────────────────────
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            logViolation('tab_hidden', { timestamp: Date.now() });
        } else {
            postProctor('activity', { event_type: 'tab_visible', metadata: {} });
        }
    });

    window.addEventListener('blur', function() {
        if (!document.hidden) {
            logViolation('window_blur', { timestamp: Date.now() });
        }
    });

    // Block copy/paste
    document.addEventListener('copy', function(e) {
        e.preventDefault();
        logViolation('copy_attempt', {});
    });
    document.addEventListener('paste', function(e) {
        e.preventDefault();
        logViolation('paste_attempt', {});
    });
    document.addEventListener('cut', function(e) {
        e.preventDefault();
        logViolation('copy_attempt', { type: 'cut' });
    });

    // Block right-click
    document.addEventListener('contextmenu', function(e) { e.preventDefault(); });

    // Detect devtools (F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U)
    document.addEventListener('keydown', function(e) {
        if (e.key === 'F12' ||
            (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J' || e.key === 'C')) ||
            (e.ctrlKey && e.key === 'u') ||
            (e.key === 'PrintScreen')) {
            e.preventDefault();
            logViolation('devtools_open', { key: e.key });
        }
    });

    // Log exam submit
    const origDoSubmit = window.doSubmit;
    window.doSubmit = function() {
        postProctor('activity', { event_type: 'exam_submitted', metadata: { violation_count: violationCount } });
        if (snapTimer) clearInterval(snapTimer);
        if (stream) stream.getTracks().forEach(t => t.stop());
        if (origDoSubmit) origDoSubmit();
    };
})();
@endif
</script>
@endpush
@endsection