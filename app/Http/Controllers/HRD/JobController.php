<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\JobPosition;
use App\Models\Department;
use App\Models\JobCategory;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = JobPosition::with(['department','category','company','requirements'])
            ->withCount('applications');

        // ── Search ──
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) =>
                $q->where('title','like',"%$s%")
                  ->orWhere('code','like',"%$s%")
                  ->orWhere('location','like',"%$s%")
            );
        }

        // ── Filters ──
        if ($request->filled('status'))        $query->where('status',        $request->status);
        if ($request->filled('department_id')) $query->where('department_id', $request->department_id);
        if ($request->filled('position_type')) $query->where('position_type', $request->position_type);
        if ($request->filled('company_id'))    $query->where('company_id',    $request->company_id);

        // ── Sort default — AG Grid handle sort client-side, jadi ini cuma initial order ──
        $query->latest();

        // AG Grid handle pagination client-side. Volume normal lowongan <500 → get() aman.
        // Filter URL (search/status/dept) tetap di-honor untuk back-compat & deep linking.
        $jobs        = $query->get();
        $departments = Department::active()->get();
        $categories  = JobCategory::all();
        $companies   = Company::where('is_active', true)->orderBy('code')->get();

        // Stats global
        $stats = [
            'total'   => JobPosition::count(),
            'active'  => JobPosition::where('status','active')->count(),
            'draft'   => JobPosition::where('status','draft')->count(),
            'pelamar' => JobPosition::withCount('applications')->get()->sum('applications_count'),
        ];

        return view('hrd.jobs.index', compact('jobs','departments','categories','companies','stats'));
    }

    public function create()
    {
        $departments = Department::active()->get();
        $categories  = JobCategory::all();
        $companies   = Company::where('is_active', true)->orderBy('code')->get();
        return view('hrd.jobs.create', compact('departments','categories','companies'));
    }

    public function store(Request $request)
    {
        // License checkpoint — block bikin lowongan kalau trial habis.
        \App\Support\LicenseGuard::enforce('Buat Lowongan Baru');
        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'code'            => 'required|string|max:50|unique:job_positions,code',
            'position_type'   => 'nullable|in:staff,non_staff',
            'company_id'      => 'required|exists:companies,id',
            'department_id'   => 'required|exists:departments,id',
            'category_id'     => 'required|exists:job_categories,id',
            'description'     => 'nullable|string',
            'employment_type' => 'nullable|string|max:50',
            'work_type'       => 'nullable|string|max:50',
            'location'        => 'nullable|string|max:255',
            'salary_min'      => 'nullable|numeric|min:0',
            'salary_max'      => 'nullable|numeric|min:0',
            'quota'           => 'nullable|integer|min:0',
            'open_date'       => 'nullable|date',
            'close_date'      => 'nullable|date|after_or_equal:open_date',
            'status'          => 'nullable|in:draft,active,paused,closed',
            'requirements'    => 'nullable|string', // multiline textarea, 1 baris = 1 requirement
        ]);
        $requirementsRaw = $validated['requirements'] ?? '';
        unset($validated['requirements']);
        $validated['created_by'] = auth()->id();
        $job = JobPosition::create($validated);
        $this->syncRequirements($job, $requirementsRaw);
        return redirect()->route('hrd.jobs')->with('success','Lowongan berhasil dibuat!');
    }

    /**
     * Sync requirements dari textarea (1 baris = 1 requirement).
     * Replace strategy — hapus semua existing lalu insert baru. Sederhana karena
     * volume requirements per job kecil (<20) dan tidak ada relasi child lain.
     */
    protected function syncRequirements(JobPosition $job, ?string $raw): void
    {
        $lines = collect(preg_split('/\r?\n/', (string) $raw))
            ->map(fn($l) => trim($l))
            ->filter(fn($l) => $l !== '')
            ->values();
        $job->requirements()->delete();
        foreach ($lines as $line) {
            \App\Models\JobRequirement::create([
                'job_position_id'  => $job->id,
                'requirement_type' => 'general',
                'description'      => $line,
                'is_mandatory'     => true,
            ]);
        }
    }

    public function edit(JobPosition $job)
    {
        $departments = Department::active()->get();
        $categories  = JobCategory::all();
        $companies   = Company::where('is_active', true)->orderBy('code')->get();
        return view('hrd.jobs.edit', compact('job','departments','categories','companies'));
    }

    public function update(Request $request, JobPosition $job)
    {
        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'position_type'   => 'nullable|in:staff,non_staff',
            'company_id'      => 'required|exists:companies,id',
            'department_id'   => 'required|exists:departments,id',
            'category_id'     => 'required|exists:job_categories,id',
            'description'     => 'nullable|string',
            'employment_type' => 'nullable|string|max:50',
            'work_type'       => 'nullable|string|max:50',
            'location'        => 'nullable|string|max:255',
            'salary_min'      => 'nullable|numeric|min:0',
            'salary_max'      => 'nullable|numeric|min:0',
            'quota'           => 'nullable|integer|min:0',
            'open_date'       => 'nullable|date',
            'close_date'      => 'nullable|date|after_or_equal:open_date',
            'status'          => 'nullable|in:draft,active,paused,closed',
            'requirements'    => 'nullable|string',
        ]);
        $requirementsRaw = $validated['requirements'] ?? '';
        unset($validated['requirements']);
        // Tidak ikutkan: code (immutable), created_by (tidak boleh diubah dari form)
        $job->update($validated);
        $this->syncRequirements($job, $requirementsRaw);
        return redirect()->route('hrd.jobs')->with('success','Lowongan berhasil diperbarui!');
    }

    public function destroy(JobPosition $job)
    {
        $job->delete();
        return back()->with('success','Lowongan berhasil dihapus!');
    }

    // ── Toggle Status (AJAX) ──
    public function toggleStatus(Request $request, JobPosition $job)
    {
        $map = ['active'=>'paused','paused'=>'active','draft'=>'active','closed'=>'active'];
        $newStatus = $map[$job->status] ?? 'active';
        $job->update(['status' => $newStatus]);

        return response()->json([
            'status'  => $job->status,
            'message' => 'Status diubah ke '.ucfirst($job->status),
        ]);
    }

    // ── Export CSV ──
    public function export(Request $request)
    {
        $query = JobPosition::with(['department','category','company'])->withCount('applications');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('title','like',"%$s%")->orWhere('code','like',"%$s%"));
        }
        if ($request->filled('status'))        $query->where('status',        $request->status);
        if ($request->filled('department_id')) $query->where('department_id', $request->department_id);
        if ($request->filled('position_type')) $query->where('position_type', $request->position_type);

        $jobs    = $query->latest()->get();
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="lowongan_'.date('Ymd_His').'.csv"',
        ];

        $callback = function() use ($jobs) {
            $h = fopen('php://output','w');
            fprintf($h, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8
            fputcsv($h, ['No','Kode','Judul Posisi','Perusahaan','Departemen','Tipe Kerja','Tipe Posisi','Kuota','Pelamar','Lokasi','Gaji Min','Gaji Max','Tgl Buka','Tgl Tutup','Status']);
            foreach ($jobs as $i => $job) {
                fputcsv($h, [
                    $i + 1,
                    $job->code,
                    $job->title,
                    $job->company->name ?? '-',
                    $job->department->name ?? '-',
                    $job->employment_type,
                    $job->position_type ?? '-',
                    $job->quota,
                    $job->applications_count,
                    $job->location ?? '-',
                    $job->salary_min ?? '-',
                    $job->salary_max ?? '-',
                    $job->open_date?->format('d/m/Y') ?? '-',
                    $job->close_date?->format('d/m/Y') ?? '-',
                    $job->status,
                ]);
            }
            fclose($h);
        };

        return Response::stream($callback, 200, $headers);
    }
}
