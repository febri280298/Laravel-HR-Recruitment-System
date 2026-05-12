@extends('layouts.app')
@section('title','Ranking Kandidat')
@section('page-title','Ranking Kandidat')

@section('content')
<div class="row g-4">
    <!-- Filter -->
    <div class="col-12">
        <div class="card">
            <div class="card-body py-3">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label mb-1">Filter Posisi</label>
                        <select name="job_id" class="form-select form-select-sm">
                            <option value="">Semua Posisi</option>
                            @foreach($jobs ?? [] as $j)
                            <option value="{{ $j->id }}" @selected(request('job_id')==$j->id)>{{ $j->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label mb-1">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="applied">Applied</option>
                            <option value="screening">Screening</option>
                            <option value="interview">Interview</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                    </div>
                    <div class="col-md-3 text-end">
                        <form method="POST" action="{{ route('hrd.ranking.recalculate') }}" class="d-inline">
                            @csrf
                            @if(request('job_id'))<input type="hidden" name="job_id" value="{{ request('job_id') }}">@endif
                            <button type="submit" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-arrow-clockwise me-1"></i>Recalculate
                            </button>
                        </form>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Top 3 Podium -->
    @if(($rankings ?? collect())->count() >= 3)
    <div class="col-12">
        <div class="row g-3 justify-content-center">
            @foreach([1,0,2] as $pos)
            @php $a = $rankings[$pos] ?? null; @endphp
            @if($a)
            <div class="col-md-3">
                <div class="card text-center p-4" style="{{ $pos==0 ? 'border:2px solid #F59E0B;background:linear-gradient(145deg,#FFFBEB,#FEF3C7);' : 'background:#fff;' }}">
                    <div class="rank-badge rank-{{ $pos+1 }} mx-auto mb-3" style="width:44px;height:44px;font-size:18px;">{{ $pos+1 }}</div>
                    <div class="avatar mx-auto mb-2" style="width:52px;height:52px;font-size:20px;">{{ substr($a->user->name,0,1) }}</div>
                    <div style="font-weight:700;font-size:14.5px;color:#0F172A;">{{ $a->user->name }}</div>
                    <div style="font-size:12px;color:#64748B;">{{ $a->job->title ?? '-' }}</div>
                    <div style="font-family:'Sora',sans-serif;font-size:2rem;font-weight:800;color:{{ ['#F59E0B','#94A3B8','#EF4444'][$pos] }};margin:8px 0;">{{ $a->ranking_score }}</div>
                    <div class="score-bar"><div class="score-fill" style="width:{{ $a->ranking_score }}%;"></div></div>
                </div>
            </div>
            @endif
            @endforeach
        </div>
    </div>
    @endif

    <!-- Full Ranking Table -->
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-list-ol me-2 text-primary"></i>Semua Kandidat ({{ ($rankings ?? collect())->count() }})</span>
                <a href="{{ route('admin.reports.export', ['type'=>'ranking']) }}" class="btn btn-sm btn-outline-success" style="font-size:12px;border-radius:6px;">
                    <i class="bi bi-download me-1"></i>Export
                </a>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Rank</th><th>Kandidat</th><th>Posisi</th>
                            <th>Pendidikan</th><th>Pengalaman</th><th>Assessment</th><th>Interview</th>
                            <th>Skill Match</th><th>Total Skor</th><th>Status</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rankings ?? [] as $i => $app)
                        <tr>
                            <td><span class="rank-badge rank-{{ $i < 3 ? $i+1 : 'n' }}">{{ $i+1 }}</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar">{{ substr($app->user->name,0,1) }}</div>
                                    <div>
                                        <div style="font-size:13.5px;font-weight:600;">{{ $app->user->name }}</div>
                                        <div style="font-size:11px;color:#64748B;">{{ $app->user->profile->phone ?? $app->user->nik }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:13px;">{{ $app->job->title ?? '-' }}</td>
                            @php $breakdown = $scoreBreakdowns[$app->id] ?? []; @endphp
                            <td><span style="font-size:12.5px;font-weight:600;color:#7C3AED;">{{ $breakdown['education_score'] ?? '-' }}</span></td>
                            <td><span style="font-size:12.5px;font-weight:600;color:#2563EB;">{{ $breakdown['experience_score'] ?? '-' }}</span></td>
                            <td><span style="font-size:12.5px;font-weight:600;color:#F59E0B;">{{ $breakdown['assessment_score'] ?? '-' }}</span></td>
                            <td><span style="font-size:12.5px;font-weight:600;color:#059669;">{{ $breakdown['interview_score'] ?? '-' }}</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    <div class="score-bar flex-grow-1" style="min-width:40px;height:6px;"><div class="score-fill" style="width:{{ $breakdown['skill_match_score'] ?? 0 }}%;height:6px;"></div></div>
                                    <span style="font-size:11px;color:#64748B;">{{ $breakdown['skill_match_score'] ?? 0 }}%</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="score-bar flex-grow-1" style="min-width:60px;"><div class="score-fill" style="width:{{ $app->ranking_score }}%;"></div></div>
                                    <span style="font-size:14px;font-weight:800;color:#0F172A;">{{ $app->ranking_score }}</span>
                                </div>
                            </td>
                            <td>
                                @php $sc=['applied'=>['#DBEAFE','#1D4ED8'],'screening'=>['#EDE9FE','#6D28D9'],'interview'=>['#FEF3C7','#92400E'],'offered'=>['#D1FAE5','#065F46'],'hired'=>['#DCFCE7','#166534'],'rejected'=>['#FEE2E2','#991B1B']]; $c=$sc[$app->status]??['#F1F5F9','#475569']; @endphp
                                <span style="background:{{ $c[0] }};color:{{ $c[1] }};font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;">{{ ucfirst($app->status) }}</span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('hrd.screening.show',$app) }}" class="btn btn-sm btn-outline-primary" style="font-size:11px;border-radius:6px;padding:4px 10px;">Detail</a>
                                    @if($app->status === 'interview')
                                    <a href="{{ route('hrd.interview') }}" class="btn btn-sm btn-outline-warning" style="font-size:11px;border-radius:6px;padding:4px 10px;">Interview</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="11" class="text-center py-5">
                            <i class="bi bi-people" style="font-size:36px;color:#CBD5E1;"></i>
                            <div style="font-size:14px;color:#64748B;margin-top:8px;">Belum ada kandidat yang diranking</div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
