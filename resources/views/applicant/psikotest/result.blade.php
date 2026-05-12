@extends('layouts.app')
@section('title','Hasil Psikotest')
@section('page-title','Hasil Psikotest')
@section('content')
@php
    $isStaff   = ($session->application?->job?->position_type ?? null) === 'staff';
    $stageName = $isStaff ? 'Assessment' : 'Psikotest';
    $isReleased = !is_null($session->result_released_at);
@endphp
<div class="row justify-content-center"><div class="col-xl-8">

@if(!$isReleased)
    {{-- ── State 1: SUDAH SUBMIT, BELUM RELEASE — kandidat tidak boleh lihat skor ── --}}
    <div class="card text-center" style="border-radius:20px;overflow:hidden;">
        <div style="padding:48px 32px;background:linear-gradient(135deg,#1E3A8A,#2563EB,#0891B2);">
            <div style="font-size:64px;">⏳</div>
            <div style="color:#fff;font-size:24px;font-weight:800;margin-top:12px;">Jawaban Anda Sudah Diterima</div>
            <div style="color:rgba(255,255,255,.7);font-size:14px;margin-top:6px;">{{ $session->package->title }}</div>
            <div style="display:inline-block;background:rgba(255,255,255,.18);padding:6px 16px;border-radius:20px;margin-top:14px;color:#fff;font-size:12.5px;font-weight:700;">
                <i class="bi bi-clock-history me-1"></i> Menunggu Review HRD
            </div>
        </div>
        <div class="card-body p-4">
            <div style="background:#EFF6FF;border:1.5px solid #BFDBFE;border-radius:14px;padding:20px;margin-bottom:18px;text-align:left;">
                <div style="font-size:13px;font-weight:800;color:#1E40AF;margin-bottom:10px;display:flex;align-items:center;gap:6px;">
                    <i class="bi bi-info-circle-fill"></i> Apa yang akan terjadi selanjutnya?
                </div>
                <ol style="margin:0;padding-left:20px;font-size:13px;color:#1E3A8A;line-height:1.8;">
                    <li>Tim HRD akan <strong>meninjau</strong> jawaban Anda terlebih dahulu</li>
                    <li>Hasil resmi akan <strong>dikirim ke email</strong> ({{ $session->application->user->email }})</li>
                    <li>Anda dapat memantau status lamaran di halaman <strong>Lamaran Saya</strong></li>
                </ol>
            </div>
            <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
                <a href="{{ route('applicant.dashboard') }}" class="btn fw-bold px-4" style="background:#2563EB;color:#fff;border-radius:12px;">
                    <i class="bi bi-house me-2"></i>Kembali ke Dashboard
                </a>
                <a href="{{ route('applicant.applications') }}" class="btn fw-bold px-4" style="background:#fff;color:#2563EB;border:1.5px solid #2563EB;border-radius:12px;">
                    <i class="bi bi-list-check me-2"></i>Lamaran Saya
                </a>
            </div>
            <div style="margin-top:18px;font-size:12px;color:#94A3B8;">
                Submitted: {{ $session->completed_at ? \Carbon\Carbon::parse($session->completed_at)->translatedFormat('d F Y, H:i') : '-' }}
            </div>
        </div>
    </div>

@else
    {{-- ── State 2: HRD SUDAH RELEASE — tampilkan hasil lengkap ── --}}
    <div class="card text-center" style="border-radius:20px;overflow:hidden;">
        <div style="padding:48px 32px;background:{{ $session->result==='pass' ? 'linear-gradient(135deg,#064E3B,#059669)' : ($session->result==='fail' ? 'linear-gradient(135deg,#7F1D1D,#DC2626)' : 'linear-gradient(135deg,#1E3A8A,#2563EB)') }};">
            <div style="font-size:64px;">{{ $session->result==='pass' ? '🎉' : ($session->result==='fail' ? '😔' : '⏳') }}</div>
            <div style="color:#fff;font-size:24px;font-weight:800;margin-top:12px;">
                {{ $session->result==='pass' ? 'Selamat! Anda Lulus' : ($session->result==='fail' ? 'Belum Lulus' : 'Menunggu Review') }}
            </div>
            <div style="color:rgba(255,255,255,.7);font-size:14px;margin-top:6px;">{{ $session->package->title }}</div>
            @if($session->score !== null)
            <div style="color:#fff;font-size:52px;font-weight:900;margin-top:16px;">{{ $session->score }}%</div>
            <div style="color:rgba(255,255,255,.6);font-size:13px;">Nilai minimum lulus: {{ $session->package->passing_score }}%</div>
            @endif
        </div>
        <div class="card-body p-4">
            @if($session->total_questions)
            <div class="row g-3 mb-4">
                <div class="col-4"><div style="background:#D1FAE5;border-radius:12px;padding:16px;"><div style="font-size:24px;font-weight:800;color:#059669;">{{ $session->total_correct }}</div><div style="font-size:12px;color:#065F46;">Benar</div></div></div>
                <div class="col-4"><div style="background:#FEE2E2;border-radius:12px;padding:16px;"><div style="font-size:24px;font-weight:800;color:#DC2626;">{{ $session->total_questions - $session->total_correct }}</div><div style="font-size:12px;color:#991B1B;">Salah</div></div></div>
                <div class="col-4"><div style="background:#DBEAFE;border-radius:12px;padding:16px;"><div style="font-size:24px;font-weight:800;color:#2563EB;">{{ $session->total_questions }}</div><div style="font-size:12px;color:#1D4ED8;">Total Soal</div></div></div>
            </div>
            @endif
            @if($session->notes)<div class="p-3 rounded-3 mb-3" style="background:#FFFBEB;border:1px solid #FDE68A;font-size:13px;color:#92400E;"><i class="bi bi-info-circle me-2"></i>{{ $session->notes }}</div>@endif
            <a href="{{ route('applicant.dashboard') }}" class="btn fw-bold px-5" style="background:#2563EB;color:#fff;border-radius:12px;">
                <i class="bi bi-house me-2"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>
@endif

</div></div>
@endsection
