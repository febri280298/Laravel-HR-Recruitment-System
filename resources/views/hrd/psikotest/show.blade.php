@extends('layouts.app')
@section('title','Detail Psikotest')
@section('page-title','Detail Sesi Psikotest')
@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('hrd.psikotest') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    <div>
        <div style="font-size:15px;font-weight:700;">{{ $session->application->user->name ?? '-' }}</div>
        <div style="font-size:12px;color:#64748B;">{{ $session->package->title }} · Skor: <strong>{{ $session->score ?? '—' }}%</strong></div>
    </div>
</div>
<div class="card">
    <div class="card-body p-0">
        @forelse($session->answers as $i => $ans)
        @php $q = $ans->question; $isOk = $ans->is_correct; @endphp
        <div class="px-4 py-4 border-bottom d-flex gap-3">
            <div style="width:32px;height:32px;border-radius:50%;background:{{ $isOk===true?'#D1FAE5':($isOk===false?'#FEE2E2':'#F1F5F9') }};display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;flex-shrink:0;">
                {{ $isOk===true ? '✓' : ($isOk===false ? '✗' : $i+1) }}
            </div>
            <div class="flex-fill">
                <div style="font-size:13.5px;font-weight:600;margin-bottom:6px;">{{ $q->question ?? '-' }}</div>
                <div style="font-size:12.5px;"><strong>Jawaban:</strong> {{ $ans->answer ?? '—' }}</div>
                @if($q && $q->correct_answer)<div style="font-size:12px;color:#059669;"><strong>Kunci:</strong> {{ $q->correct_answer }}</div>@endif
                <div style="font-size:11.5px;color:#94A3B8;margin-top:2px;">+{{ $ans->points_earned }} / {{ $q->points ?? 1 }} poin</div>
            </div>
        </div>
        @empty
        <div class="text-center py-5"><div style="font-size:13px;color:#94A3B8;">Belum ada jawaban</div></div>
        @endforelse
    </div>
</div>
@endsection
