@extends('layouts.app')
@section('title','Screening Kandidat')
@section('page-title','Screening Kandidat')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header"><i class="bi bi-funnel me-2 text-primary"></i>Kandidat Menunggu Screening ({{ $applications->total() }})</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Pelamar</th><th>Posisi</th><th>Pendidikan</th><th>Pengalaman</th><th>Tgl Lamar</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse($applications as $app)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar">{{ substr($app->user->name,0,1) }}</div>
                                    <div><div style="font-size:13.5px;font-weight:600;">{{ $app->user->name }}</div><div style="font-size:11px;color:#64748B;">NIK: {{ $app->user->nik }}</div></div>
                                </div>
                            </td>
                            <td><div style="font-size:13.5px;font-weight:600;">{{ $app->job->title??'-' }}</div><div style="font-size:11px;color:#64748B;">{{ $app->job->department->name??'-' }}</div></td>
                            <td style="font-size:13px;">{{ $app->user->education->count() > 0 ? $app->user->education->first()->education_level.' - '.$app->user->education->first()->institution_name : '-' }}</td>
                            <td style="font-size:13px;">{{ $app->user->experiences->count() }} pengalaman</td>
                            <td style="font-size:13px;color:#64748B;">{{ $app->created_at->format('d M Y') }}</td>
                            <td><a href="{{ route('hrd.screening.show',$app) }}" class="btn btn-primary btn-sm" style="border-radius:8px;font-size:12px;">Review</a></td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-5"><i class="bi bi-check-circle" style="font-size:36px;color:#10B981;"></i><div style="color:#64748B;margin-top:8px;">Tidak ada kandidat yang perlu di-screening</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $applications->links() }}</div>
        </div>
    </div>
</div>
@endsection
