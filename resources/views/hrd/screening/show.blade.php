@extends('layouts.app')
@section('title','Detail Kandidat')
@section('page-title','Detail Kandidat')

@section('content')
<div class="row g-4">
    <!-- Candidate Info -->
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-body text-center py-4">
                <div class="avatar mx-auto mb-3" style="width:70px;height:70px;font-size:28px;">{{ substr($application->user->name,0,1) }}</div>
                <h5 style="font-weight:700;margin-bottom:4px;">{{ $application->user->name }}</h5>
                <div style="font-size:13px;color:#64748B;">NIK: {{ $application->user->nik }}</div>
                @if($application->user->profile?->phone)<div style="font-size:13px;color:#64748B;"><i class="bi bi-phone me-1"></i>{{ $application->user->profile->phone }}</div>@endif
            </div>
        </div>

        <!-- Score Breakdown -->
        <div class="card">
            <div class="card-header"><i class="bi bi-graph-up me-2 text-primary"></i>Skor Ranking</div>
            <div class="card-body">
                @foreach([
                    ['Pendidikan','education_score','#7C3AED',20],
                    ['Pengalaman','experience_score','#2563EB',25],
                    ['Assessment','assessment_score','#F59E0B',25],
                    ['Interview','interview_score','#059669',30],
                ] as $sc)
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:12.5px;font-weight:600;color:#374151;">{{ $sc[0] }} ({{ $sc[3] }}%)</span>
                        <span style="font-size:13px;font-weight:700;color:{{ $sc[2] }};">{{ $scoreBreakdown[$sc[1]]??0 }}</span>
                    </div>
                    <div class="score-bar"><div class="score-fill" style="width:{{ $scoreBreakdown[$sc[1]]??0 }}%;background:{{ $sc[2] }};"></div></div>
                </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <span style="font-size:14px;font-weight:700;">Total Skor</span>
                    <span style="font-family:'Sora',sans-serif;font-size:1.5rem;font-weight:800;color:#0F172A;">{{ $scoreBreakdown['total_score']??0 }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Job Applied -->
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-briefcase me-2 text-primary"></i>Posisi yang Dilamar</div>
            <div class="card-body">
                <h5 style="font-weight:700;">{{ $application->job->title??'-' }}</h5>
                <div style="font-size:13.5px;color:#64748B;">{{ $application->job->department->name??'-' }}</div>
                @if($application->cover_letter)
                <div class="mt-3"><div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#94A3B8;margin-bottom:8px;">Cover Letter</div><p style="font-size:13.5px;color:#374151;line-height:1.7;">{{ $application->cover_letter }}</p></div>
                @endif
            </div>
        </div>

        <!-- Education -->
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-mortarboard me-2 text-primary"></i>Pendidikan</div>
            <div class="card-body p-0">
                @forelse($application->user->education->sortByDesc('graduation_year') as $edu)
                <div class="d-flex justify-content-between align-items-start p-3 border-bottom">
                    <div><div style="font-size:14px;font-weight:600;">{{ $edu->institution_name }}</div><div style="font-size:13px;color:#64748B;">{{ strtoupper($edu->education_level) }} — {{ $edu->field_of_study }}</div></div>
                    <div class="text-end"><div style="font-size:12.5px;color:#64748B;">Lulus {{ $edu->graduation_year??'-' }}</div>@if($edu->gpa)<div style="font-size:12px;font-weight:600;color:#059669;">IPK {{ $edu->gpa }}</div>@endif</div>
                </div>
                @empty
                <div class="p-3 text-center" style="color:#64748B;font-size:13px;">Belum ada data pendidikan</div>
                @endforelse
            </div>
        </div>

        <!-- Experience -->
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-building me-2 text-primary"></i>Pengalaman Kerja</div>
            <div class="card-body p-0">
                @forelse($application->user->experiences->sortByDesc('start_date') as $exp)
                <div class="p-3 border-bottom">
                    <div style="font-size:14px;font-weight:600;">{{ $exp->position_title }}</div>
                    <div style="font-size:13px;color:#2563EB;font-weight:500;">{{ $exp->company_name }}</div>
                    <div style="font-size:12px;color:#64748B;">{{ $exp->start_date?->format('M Y') }} — {{ $exp->is_current ? 'Sekarang' : $exp->end_date?->format('M Y') }}</div>
                    @if($exp->description)<div style="font-size:13px;color:#374151;margin-top:6px;">{{ Str::limit($exp->description,150) }}</div>@endif
                </div>
                @empty
                <div class="p-3 text-center" style="color:#64748B;font-size:13px;">Belum ada pengalaman kerja</div>
                @endforelse
            </div>
        </div>

        <!-- Skills -->
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-tools me-2 text-primary"></i>Skill</div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @forelse($application->user->skills as $skill)
                    <span style="background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;padding:5px 14px;border-radius:20px;font-size:13px;font-weight:500;">{{ $skill->skill_name }}</span>
                    @empty
                    <div style="color:#64748B;font-size:13px;">Belum ada skill</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Screening Form -->
        <div class="card">
            <div class="card-header"><i class="bi bi-check2-square me-2 text-primary"></i>Hasil Screening</div>
            <div class="card-body">
                <form method="POST" action="{{ route('hrd.screening.submit',$application) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Hasil Screening</label>
                            <select name="result" class="form-select" required>
                                <option value="">Pilih hasil</option>
                                <option value="passed">✅ Lulus — Lanjut ke Interview</option>
                                <option value="on_hold">⏳ Hold — Pertimbangkan Nanti</option>
                                <option value="failed">❌ Tidak Lulus</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Skor (0-100)</label>
                            <input type="number" name="score" class="form-control" min="0" max="100" placeholder="Opsional">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Catatan Screening</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Tulis catatan screening (opsional)..."></textarea>
                        </div>
                        <div class="col-12 d-flex justify-content-between">
                            <a href="{{ route('hrd.screening') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-2"></i>Simpan Hasil Screening</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
