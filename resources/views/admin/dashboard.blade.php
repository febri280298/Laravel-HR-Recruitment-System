@extends('layouts.app')
@section('title','Dashboard Admin')
@section('page-title','Dashboard Super Admin')

@section('content')
<div class="row g-4">
    @foreach([
        ['Total User','total_users','bi-people-fill','#DBEAFE','#2563EB'],
        ['Total HRD','total_hrd','bi-person-badge-fill','#EDE9FE','#7C3AED'],
        ['Total Pelamar','total_applicants','bi-person-lines-fill','#D1FAE5','#059669'],
        ['Total Lowongan','total_jobs','bi-briefcase-fill','#FEF3C7','#D97706'],
        ['Lamaran Masuk','total_applications','bi-envelope-fill','#FCE7F3','#DB2777'],
        ['Kandidat Diterima','total_hired','bi-check-circle-fill','#DCFCE7','#16A34A'],
    ] as $s)
    <div class="col-6 col-lg-2">
        <div class="stat-card text-center">
            <div class="icon-box mx-auto" style="background:{{ $s[3] }};color:{{ $s[4] }};"><i class="bi {{ $s[0] }}"></i></div>
            <div class="value" style="color:{{ $s[4] }};">{{ $stats[$s[1]] ?? 0 }}</div>
            <div class="label">{{ $s[0] }}</div>
        </div>
    </div>
    @endforeach

    <!-- User Growth Chart -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-graph-up me-2 text-primary"></i>Pertumbuhan User & Lamaran</div>
            <div class="card-body"><div style="height:250px;"><canvas id="growthChart"></canvas></div></div>
        </div>
    </div>

    <!-- Role Distribution -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart me-2 text-primary"></i>Distribusi Role</div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="roleChart" style="max-height:200px;"></canvas>
            </div>
        </div>
    </div>

    <!-- System Info -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-server me-2 text-primary"></i>Info Sistem</div>
            <div class="card-body p-0">
                @foreach([
                    ['PHP Version', PHP_VERSION],
                    ['Laravel Version', app()->version()],
                    ['Environment', config('app.env')],
                    ['Database', config('database.default')],
                    ['Cache Driver', config('cache.default')],
                    ['Queue Driver', config('queue.default')],
                    ['OCR Engine', config('app.ocr_engine','tesseract')],
                    ['Timezone', config('app.timezone')],
                ] as $info)
                <div class="d-flex align-items-center justify-content-between px-4 py-2 border-bottom">
                    <span style="font-size:13px;color:#64748B;">{{ $info[0] }}</span>
                    <span style="font-size:13px;font-weight:600;color:#0F172A;">{{ $info[1] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Users -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-person-plus me-2 text-primary"></i>User Terbaru</span>
                <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-primary" style="font-size:12px;border-radius:6px;">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>User</th><th>Role</th><th>Status</th><th>Tgl Daftar</th></tr></thead>
                    <tbody>
                        @forelse($recentUsers ?? [] as $u)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar">{{ substr($u->name,0,1) }}</div>
                                    <div>
                                        <div style="font-size:13.5px;font-weight:600;">{{ $u->name }}</div>
                                        <div style="font-size:11px;color:#64748B;">{{ $u->email ?? $u->nik }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php $rc=['admin'=>['#EDE9FE','#6D28D9'],'hrd'=>['#DBEAFE','#1D4ED8'],'applicant'=>['#D1FAE5','#065F46']]; $rc=$rc[$u->role->slug??'']??['#F1F5F9','#475569']; @endphp
                                <span style="background:{{ $rc[0] }};color:{{ $rc[1] }};font-size:11.5px;font-weight:600;padding:3px 10px;border-radius:20px;">{{ $u->role->display_name ?? '-' }}</span>
                            </td>
                            <td>
                                <span style="background:{{ $u->status==='active'?'#D1FAE5':'#FEE2E2' }};color:{{ $u->status==='active'?'#065F46':'#991B1B' }};font-size:11.5px;font-weight:600;padding:3px 10px;border-radius:20px;">{{ ucfirst($u->status) }}</span>
                            </td>
                            <td style="font-size:13px;color:#64748B;">{{ $u->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-4" style="color:#64748B;font-size:13px;">Belum ada user</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-12">
        <div class="card">
            <div class="card-header"><i class="bi bi-lightning me-2 text-warning"></i>Aksi Cepat</div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach([
                        ['bi-person-plus','Tambah User','admin.users.create','#DBEAFE','#2563EB'],
                        ['bi-people','Kelola HRD','admin.users','#EDE9FE','#7C3AED'],
                        ['bi-building','Departemen','admin.departments.index','#D1FAE5','#059669'],
                        ['bi-file-earmark-bar-graph','Laporan','admin.reports','#FEF3C7','#D97706'],
                        ['bi-gear','Pengaturan','admin.settings','#FCE7F3','#DB2777'],
                        ['bi-database-fill-down','Backup DB','admin.settings.backup','#F0FDF4','#16A34A'],
                    ] as $a)
                    <div class="col-6 col-md-2">
                        <a href="{{ route($a[2]) }}" class="d-flex flex-column align-items-center gap-2 p-3 rounded-3 text-decoration-none" style="background:{{ $a[3] }};transition:.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                            <i class="bi {{ $a[0] }}" style="font-size:24px;color:{{ $a[4] }};"></i>
                            <span style="font-size:13px;font-weight:600;color:#374151;text-align:center;">{{ $a[1] }}</span>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('growthChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($monthLabels ?? ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']) !!},
        datasets: [
            { label:'User Baru', data: {!! json_encode($userGrowth ?? array_fill(0,12,0)) !!}, borderColor:'#2563EB', backgroundColor:'rgba(37,99,235,.08)', tension:.4, fill:true, borderWidth:2, pointBackgroundColor:'#2563EB' },
            { label:'Lamaran', data: {!! json_encode($applicationGrowth ?? array_fill(0,12,0)) !!}, borderColor:'#7C3AED', backgroundColor:'rgba(124,58,237,.08)', tension:.4, fill:true, borderWidth:2, pointBackgroundColor:'#7C3AED' }
        ]
    },
    options: { responsive:true, maintainAspectRatio:false, plugins:{ legend:{ position:'top' } }, scales:{ y:{ beginAtZero:true, grid:{ color:'#F1F5F9' } }, x:{ grid:{ display:false } } } }
});

new Chart(document.getElementById('roleChart'), {
    type: 'doughnut',
    data: {
        labels: ['Admin','HRD','Pelamar'],
        datasets: [{ data: [{{ $stats['total_admin']??1 }},{{ $stats['total_hrd']??0 }},{{ $stats['total_applicants']??0 }}], backgroundColor:['#7C3AED','#2563EB','#10B981'], borderWidth:3, borderColor:'#fff' }]
    },
    options: { responsive:true, maintainAspectRatio:false, plugins:{ legend:{ position:'bottom', labels:{ font:{ family:'Plus Jakarta Sans', size:12 } } } } }
});
</script>
@endpush
