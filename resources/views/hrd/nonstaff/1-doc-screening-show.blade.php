@extends('layouts.app')
@section('title','Review Dokumen Kandidat')
@section('page-title','Non-Staff — Review Dokumen Kandidat')
@section('content')
@php $currentStep = 0; @endphp
@include('hrd.nonstaff._flow')

<div class="row g-4">
    {{-- LEFT: Profil + Skor --}}
    <div class="col-lg-4">
        {{-- Card Profil --}}
        <div class="card mb-4">
            <div class="card-body text-center py-4">
                <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#2563EB,#1D4ED8);color:#fff;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:700;margin:0 auto 12px;">{{ substr($application->user->name,0,1) }}</div>
                <h5 style="font-weight:700;margin-bottom:4px;">{{ $application->user->name }}</h5>
                <div style="font-size:13px;color:#64748B;">NIK: {{ $application->user->nik }}</div>
                @if($application->user->profile?->phone)
                <div style="font-size:13px;color:#64748B;margin-top:2px;"><i class="bi bi-phone me-1"></i>{{ $application->user->profile->phone }}</div>
                @endif
                @if($application->user->profile?->birth_date)
                <div style="font-size:13px;color:#64748B;"><i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($application->user->profile->birth_date)->format('d M Y') }}</div>
                @endif
                <span style="background:#DBEAFE;color:#1D4ED8;font-size:11px;font-weight:700;padding:3px 12px;border-radius:20px;display:inline-block;margin-top:8px;">👤 Non-Staff</span>
            </div>
        </div>

        {{-- Skor --}}
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-graph-up me-2 text-primary"></i>Skor Ranking</div>
            <div class="card-body">
                @foreach([
                    ['Pendidikan','education_score','#7C3AED',20],
                    ['Pengalaman','experience_score','#2563EB',25],
                    ['Assessment','assessment_score','#F59E0B',25],
                    ['Interview','interview_score','#059669',30],
                ] as [$label,$key,$color,$weight])
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:12.5px;font-weight:600;color:#374151;">{{ $label }} ({{ $weight }}%)</span>
                        <span style="font-size:13px;font-weight:700;color:{{ $color }};">{{ $scoreBreakdown[$key] ?? 0 }}</span>
                    </div>
                    <div class="score-bar"><div class="score-fill" style="width:{{ $scoreBreakdown[$key] ?? 0 }}%;background:{{ $color }};"></div></div>
                </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <span style="font-size:14px;font-weight:700;">Total Skor</span>
                    <span style="font-family:'Sora',sans-serif;font-size:1.6rem;font-weight:800;color:#0F172A;">{{ $scoreBreakdown['total_score'] ?? 0 }}</span>
                </div>
            </div>
        </div>

        {{-- Dokumen --}}
        <div class="card">
            <div class="card-header"><i class="bi bi-paperclip me-2 text-primary"></i>Dokumen Terlampir</div>
            <div class="card-body p-0">
                @forelse($application->user->documents as $doc)
                <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-text text-primary" style="font-size:16px;"></i>
                        <span style="font-size:13px;">{{ $doc->document_name ?? $doc->document_type }}</span>
                    </div>
                    @if($doc->file_path)
                    <a href="{{ route('applicant.profile.document.download', $doc) }}" target="_blank" class="btn btn-sm btn-outline-primary" style="font-size:11px;border-radius:7px;padding:2px 10px;">Lihat</a>
                    @endif
                </div>
                @empty
                <div class="p-3 text-center" style="font-size:13px;color:#94A3B8;"><i class="bi bi-folder-x" style="font-size:24px;display:block;margin-bottom:6px;"></i>Belum ada dokumen</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- RIGHT: Detail + Form --}}
    <div class="col-lg-8">
        {{-- Posisi Dilamar --}}
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-briefcase me-2 text-primary"></i>Posisi yang Dilamar</div>
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <h5 style="font-weight:700;margin-bottom:4px;">{{ $application->job->title ?? '-' }}</h5>
                        <div style="font-size:13px;color:#64748B;">{{ $application->job->department->name ?? '-' }} · {{ $application->job->location ?? '-' }}</div>
                        <div style="font-size:13px;color:#64748B;margin-top:2px;">
                            Gaji: Rp {{ number_format($application->job->salary_min,0,',','.') }} – Rp {{ number_format($application->job->salary_max,0,',','.') }}
                        </div>
                    </div>
                    <span style="background:#DBEAFE;color:#1D4ED8;font-size:11px;font-weight:700;padding:3px 12px;border-radius:20px;white-space:nowrap;">Non-Staff</span>
                </div>
                @if($application->cover_letter)
                <div class="mt-3 p-3 rounded-3" style="background:#F8FAFC;border:1px solid #E2E8F0;">
                    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#94A3B8;margin-bottom:6px;">Cover Letter</div>
                    <p style="font-size:13.5px;color:#374151;line-height:1.7;margin:0;">{{ $application->cover_letter }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Pendidikan --}}
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-mortarboard me-2 text-primary"></i>Riwayat Pendidikan</div>
            <div class="card-body p-0">
                @forelse($application->user->education->sortByDesc('graduation_year') as $edu)
                <div class="d-flex justify-content-between align-items-start p-3 border-bottom">
                    <div>
                        <div style="font-size:14px;font-weight:600;">{{ $edu->institution_name }}</div>
                        <div style="font-size:13px;color:#64748B;">{{ strtoupper($edu->education_level) }} — {{ $edu->field_of_study }}</div>
                    </div>
                    <div class="text-end flex-shrink-0">
                        <div style="font-size:12.5px;color:#64748B;">Lulus {{ $edu->graduation_year ?? '-' }}</div>
                        @if($edu->gpa)<div style="font-size:12px;font-weight:600;color:#059669;">IPK {{ $edu->gpa }}</div>@endif
                    </div>
                </div>
                @empty
                <div class="p-3 text-center" style="font-size:13px;color:#94A3B8;">Belum ada data pendidikan</div>
                @endforelse
            </div>
        </div>

        {{-- Pengalaman --}}
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-building me-2 text-primary"></i>Pengalaman Kerja</div>
            <div class="card-body p-0">
                @forelse($application->user->experiences->sortByDesc('start_date') as $exp)
                <div class="p-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div style="font-size:14px;font-weight:600;">{{ $exp->position_title }}</div>
                            <div style="font-size:13px;color:#2563EB;font-weight:500;">{{ $exp->company_name }}</div>
                        </div>
                        <div style="font-size:12px;color:#64748B;text-align:right;flex-shrink:0;">
                            {{ \Carbon\Carbon::parse($exp->start_date)->format('M Y') }} —
                            {{ $exp->is_current ? 'Sekarang' : \Carbon\Carbon::parse($exp->end_date)->format('M Y') }}
                        </div>
                    </div>
                    @if($exp->description)<p style="font-size:13px;color:#374151;margin:6px 0 0;">{{ Str::limit($exp->description, 160) }}</p>@endif
                </div>
                @empty
                <div class="p-3 text-center" style="font-size:13px;color:#94A3B8;">Belum ada pengalaman kerja</div>
                @endforelse
            </div>
        </div>

        {{-- Skill --}}
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-tools me-2 text-primary"></i>Skill</div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @forelse($application->user->skills as $skill)
                    <span style="background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;padding:5px 14px;border-radius:20px;font-size:13px;font-weight:500;">{{ $skill->skill_name }}</span>
                    @empty
                    <div style="color:#64748B;font-size:13px;">Belum ada skill tercatat</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Form Hasil Screening --}}
        <div class="card" style="border:2px solid #BFDBFE;">
            <div class="card-header d-flex align-items-center gap-2" style="background:linear-gradient(135deg,#1D4ED8,#2563EB);">
                <i class="bi bi-check2-square text-white" style="font-size:16px;"></i>
                <span class="fw-bold text-white">Hasil Screening Dokumen</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('hrd.nonstaff.doc-screening.submit', $application) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Hasil Review Dokumen <span class="text-danger">*</span></label>
                            <div class="row g-2">
                                @foreach([
                                    ['passed','Lulus ✅','Dokumen lengkap, lanjut Pre Interview','#D1FAE5','#059669'],
                                    ['on_hold','Hold ⏸️','Dokumen kurang, perlu dilengkapi','#FEF3C7','#D97706'],
                                    ['failed','Ditolak ❌','Tidak memenuhi syarat dokumen','#FEE2E2','#DC2626'],
                                ] as [$val,$label,$hint,$bg,$color])
                                <div class="col-4">
                                    <label class="d-block text-center p-3 rounded-3 h-100" style="border:2px solid #E5E7EB;cursor:pointer;transition:all .15s;" id="opt_{{ $val }}"
                                        onclick="pilih('{{ $val }}','{{ $bg }}','{{ $color }}')">
                                        <input type="radio" name="result" value="{{ $val }}" style="display:none;" {{ old('result')==$val ? 'checked' : '' }}>
                                        <div style="font-size:13px;font-weight:700;color:{{ $color }};">{{ $label }}</div>
                                        <div style="font-size:10.5px;color:#94A3B8;margin-top:4px;">{{ $hint }}</div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Skor Dokumen (0–100)</label>
                            <input type="number" name="score" class="form-control" min="0" max="100" placeholder="Opsional" value="{{ old('score') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Catatan Screening</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Tulis catatan hasil review dokumen (opsional)...">{{ old('notes') }}</textarea>
                        </div>
                        <div class="col-12 d-flex justify-content-between">
                            <a href="{{ route('hrd.nonstaff.doc-screening') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Kembali
                            </a>
                            <button type="submit" class="btn fw-bold px-4" style="background:#2563EB;color:#fff;border-radius:10px;">
                                <i class="bi bi-check2 me-2"></i>Simpan Hasil Screening
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function pilih(v, bg, c) {
    ['passed','on_hold','failed'].forEach(x => {
        const el = document.getElementById('opt_' + x);
        if (el) { el.style.borderColor = '#E5E7EB'; el.style.background = '#fff'; el.querySelector('input').checked = false; }
    });
    const sel = document.getElementById('opt_' + v);
    if (sel) { sel.style.borderColor = c; sel.style.background = bg; sel.querySelector('input').checked = true; }
}
@if(old('result'))
pilih('{{ old("result") }}',
    '{{ old("result")=="passed" ? "#D1FAE5" : (old("result")=="on_hold" ? "#FEF3C7" : "#FEE2E2") }}',
    '{{ old("result")=="passed" ? "#059669" : (old("result")=="on_hold" ? "#D97706" : "#DC2626") }}'
);
@endif
</script>
@endpush
@endsection
