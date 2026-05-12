@extends('layouts.app')
@section('title','Laporan Rekrutmen')
@section('page-title','Laporan & Analytics')

@section('content')
<div class="row g-4">
    <!-- Stats -->
    @foreach([['Total Pelamar','total_applicants','#DBEAFE','#2563EB','bi-people'],['Total Lamaran','total_applications','#EDE9FE','#7C3AED','bi-send'],['Kandidat Diterima','total_hired','#D1FAE5','#059669','bi-check-circle'],['Kandidat Ditolak','total_rejected','#FEE2E2','#DC2626','bi-x-circle']] as $s)
    <div class="col-6 col-md-3">
        <div class="stat-card text-center">
            <div class="icon-box mx-auto" style="background:{{ $s[2] }};color:{{ $s[3] }};"><i class="bi {{ $s[4] }}"></i></div>
            <div class="value" style="color:{{ $s[3] }};">{{ $stats[$s[1]]??0 }}</div>
            <div class="label">{{ $s[0] }}</div>
        </div>
    </div>
    @endforeach

    <!-- Export Options -->
    <div class="col-12">
        <div class="card">
            <div class="card-header"><i class="bi bi-download me-2 text-primary"></i>Export Laporan</div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach([
                        ['Data Pelamar','applicants','bi-people','Semua data pelamar terdaftar'],
                        ['Statistik Rekrutmen','statistics','bi-bar-chart-line','Statistik lengkap proses rekrutmen'],
                        ['Kandidat Diterima','hired','bi-check-circle','Daftar kandidat yang diterima'],
                        ['Lamaran per Departemen','by_department','bi-building','Breakdown lamaran per departemen'],
                        ['Ranking Kandidat','ranking','bi-trophy','Ranking lengkap semua kandidat'],
                    ] as $r)
                    <div class="col-md-4">
                        <div class="p-4 rounded-3 border" style="height:100%;">
                            <i class="bi {{ $r[2] }} text-primary" style="font-size:24px;"></i>
                            <h6 style="font-weight:700;margin:10px 0 4px;">{{ $r[0] }}</h6>
                            <p style="font-size:12.5px;color:#64748B;margin-bottom:16px;">{{ $r[3] }}</p>
                            <div class="d-flex gap-2 flex-wrap">
                                @foreach(['excel'=>['Excel','#D1FAE5','#065F46'],'pdf'=>['PDF','#FEE2E2','#991B1B'],'csv'=>['CSV','#FEF3C7','#92400E']] as $fmt => $fv)
                                <a href="{{ route('admin.reports.export',['type'=>$r[1],'format'=>$fmt]) }}" class="btn btn-sm" style="background:{{ $fv[1] }};color:{{ $fv[2] }};border:none;border-radius:6px;font-size:12px;font-weight:600;padding:4px 12px;">{{ $fv[0] }}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- By Department -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-building me-2 text-primary"></i>Lamaran per Departemen</div>
            <div class="card-body">
                @foreach($applicationsByDept as $dept => $count)
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span style="font-size:13.5px;font-weight:500;color:#374151;">{{ $dept }}</span>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:120px;height:6px;border-radius:3px;background:#E2E8F0;overflow:hidden;">
                            <div style="height:100%;width:{{ $applicationsByDept->max() > 0 ? ($count/$applicationsByDept->max()*100) : 0 }}%;background:linear-gradient(90deg,#2563EB,#7C3AED);border-radius:3px;"></div>
                        </div>
                        <span style="font-size:13px;font-weight:700;color:#2563EB;min-width:24px;text-align:right;">{{ $count }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- By Status -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-pie-chart me-2 text-primary"></i>Lamaran per Status</div>
            <div class="card-body">
                @php $colors=['applied'=>'#3B82F6','screening'=>'#8B5CF6','interview'=>'#F59E0B','assessment'=>'#EC4899','offered'=>'#10B981','hired'=>'#059669','rejected'=>'#EF4444','withdrawn'=>'#94A3B8']; @endphp
                @foreach($applicationsByStatus as $status => $count)
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:10px;height:10px;border-radius:50%;background:{{ $colors[$status]??'#94A3B8' }};flex-shrink:0;"></div>
                        <span style="font-size:13.5px;font-weight:500;color:#374151;">{{ ucfirst($status) }}</span>
                    </div>
                    <span style="font-size:13px;font-weight:700;color:{{ $colors[$status]??'#94A3B8' }};">{{ $count }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
