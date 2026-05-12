<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\JobPosition;
use App\Models\ReportTemplate;
use App\Services\CandidateProgressReportService;
use App\Services\ReportTemplateRenderer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReportTemplateController extends Controller
{
    public function __construct(private ReportTemplateRenderer $renderer) {}

    public function index(Request $request)
    {
        $type = $request->query('type');

        $templates = ReportTemplate::with(['company', 'creator'])
            ->when($type, fn($q) => $q->where('type', $type))
            ->orderByDesc('is_default')
            ->orderBy('type')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.report-templates.index', [
            'templates' => $templates,
            'types'     => ReportTemplate::types(),
            'filterType'=> $type,
        ]);
    }

    public function create(Request $request)
    {
        $type     = $request->query('type', 'custom');
        $template = new ReportTemplate([
            'type'        => array_key_exists($type, ReportTemplate::types()) ? $type : 'custom',
            'paper_size'  => 'A4',
            'orientation' => 'portrait',
            'is_active'   => true,
            'html'        => $this->starterHtml($type),
            'css'         => $this->starterCss(),
        ]);

        return view('admin.report-templates.editor', [
            'template'  => $template,
            'isNew'     => true,
            'types'     => ReportTemplate::types(),
            'companies' => Company::orderBy('name')->get(),
            'tokens'    => ReportTemplate::tokensFor($template->type),
            'sample'    => $this->renderer->sampleData($template->type),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateRequest($request);
        $data['slug']       = $this->uniqueSlug($data['name']);
        $data['created_by'] = $request->user()?->id;

        if (!empty($data['is_default'])) {
            $this->clearDefault($data['type'], $data['company_id'] ?? null);
        }

        $tpl = ReportTemplate::create($data);

        return redirect()
            ->route('admin.report-templates.edit', $tpl)
            ->with('success', 'Template berhasil dibuat. Sekarang Anda bisa mendesain layout-nya.');
    }

    public function edit(ReportTemplate $reportTemplate)
    {
        return view('admin.report-templates.editor', [
            'template'  => $reportTemplate,
            'isNew'     => false,
            'types'     => ReportTemplate::types(),
            'companies' => Company::orderBy('name')->get(),
            'tokens'    => ReportTemplate::tokensFor($reportTemplate->type),
            'sample'    => $this->renderer->sampleData($reportTemplate->type),
        ]);
    }

    public function update(Request $request, ReportTemplate $reportTemplate)
    {
        $data = $this->validateRequest($request, $reportTemplate->id);

        if (!empty($data['is_default'])) {
            $this->clearDefault($data['type'], $data['company_id'] ?? null, $reportTemplate->id);
        }

        $reportTemplate->update($data);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'updated_at' => $reportTemplate->updated_at->format('d M Y H:i')]);
        }

        return redirect()
            ->route('admin.report-templates.edit', $reportTemplate)
            ->with('success', 'Template tersimpan.');
    }

    public function destroy(ReportTemplate $reportTemplate)
    {
        $reportTemplate->delete();
        return redirect()->route('admin.report-templates.index')
            ->with('success', 'Template dihapus.');
    }

    public function duplicate(ReportTemplate $reportTemplate, Request $request)
    {
        $copy = $reportTemplate->replicate();
        $copy->name       = $reportTemplate->name . ' (Copy)';
        $copy->slug       = $this->uniqueSlug($copy->name);
        $copy->is_default = false;
        $copy->created_by = $request->user()?->id;
        $copy->save();

        return redirect()->route('admin.report-templates.edit', $copy)
            ->with('success', 'Template berhasil diduplikasi.');
    }

    public function toggle(ReportTemplate $reportTemplate)
    {
        $reportTemplate->update(['is_active' => !$reportTemplate->is_active]);
        return back()->with('success', 'Status template diperbarui.');
    }

    /**
     * Preview HTML (untuk iframe di editor) dengan data sample atau data yg dikirim.
     * Mendukung POST dari editor sebelum disimpan: terima html+css mentah.
     */
    public function preview(Request $request, ?ReportTemplate $reportTemplate = null)
    {
        if ($reportTemplate && $reportTemplate->exists) {
            $html = $this->renderer->render($reportTemplate, $this->renderer->sampleData($reportTemplate->type));
            return response($html)->header('Content-Type', 'text/html');
        }

        // Live preview dari editor (belum disimpan)
        $type = $request->input('type', 'custom');
        $tpl  = new ReportTemplate([
            'type'        => $type,
            'name'        => 'Preview',
            'paper_size'  => $request->input('paper_size', 'A4'),
            'orientation' => $request->input('orientation', 'portrait'),
            'html'        => $request->input('html', ''),
            'css'         => $request->input('css', ''),
        ]);

        $html = $this->renderer->render($tpl, $this->renderer->sampleData($type));
        return response($html)->header('Content-Type', 'text/html');
    }

    /**
     * Stream sebagai PDF untuk preview hasil akhir (cek bagaimana DomPDF render).
     */
    public function previewPdf(Request $request, ?ReportTemplate $reportTemplate = null)
    {
        if ($reportTemplate && $reportTemplate->exists) {
            $pdf = $this->renderer->toPdf($reportTemplate, $this->renderer->sampleData($reportTemplate->type));
            return $pdf->stream(Str::slug($reportTemplate->name) . '.pdf');
        }

        $type = $request->input('type', 'custom');
        $tpl  = new ReportTemplate([
            'type'        => $type,
            'name'        => 'Preview',
            'paper_size'  => $request->input('paper_size', 'A4'),
            'orientation' => $request->input('orientation', 'portrait'),
            'html'        => $request->input('html', ''),
            'css'         => $request->input('css', ''),
        ]);

        $pdf = $this->renderer->toPdf($tpl, $this->renderer->sampleData($type));
        return $pdf->stream('preview.pdf');
    }

    // ═══════════════════════════════════════════════════════════════
    //  CANDIDATES LIST PROGRESS REPORT — generate dari data DB
    // ═══════════════════════════════════════════════════════════════

    /** Form filter periode + posisi sebelum generate. */
    public function candidateProgressForm()
    {
        $positions = JobPosition::with('department','company')
            ->orderBy('title')->get();

        return view('admin.report-templates.candidate-progress', [
            'positions' => $positions,
            'periode'   => now()->format('Y-m'),
        ]);
    }

    /** Generate PDF Candidates List Progress Report dari data real. */
    public function candidateProgressGenerate(Request $request, CandidateProgressReportService $service)
    {
        $data = $request->validate([
            'period'        => ['required','regex:/^\d{4}-\d{2}$/'],
            'position_id'   => ['nullable','integer','exists:job_positions,id'],
            'user_pic'      => ['nullable','string','max:200'],
            'qualification' => ['nullable','string','max:2000'],
            'approved'      => ['nullable','string','max:200'],
            'checked'       => ['nullable','string','max:200'],
            'prepared'      => ['nullable','string','max:200'],
            'mode'          => ['nullable','in:pdf,html,excel'],
        ]);

        $payload = $service->build(
            $data['period'],
            $data['position_id'] ?? null,
            ['approved'=>$data['approved']??'', 'checked'=>$data['checked']??'', 'prepared'=>$data['prepared']??''],
            $data['user_pic'] ?? null,
            $data['qualification'] ?? null,
        );

        $mode = $data['mode'] ?? 'pdf';
        $filenameBase = 'candidate-progress-'.$data['period'];

        // Excel export
        if ($mode === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\CandidateProgressExport($payload),
                $filenameBase.'.xlsx'
            );
        }

        // Pakai template kustom jika ada, else fallback blade.
        $tpl = $this->renderer->findActive('report_candidate_progress');
        if ($tpl) {
            if ($mode === 'html') {
                return response($this->renderer->render($tpl, $payload))->header('Content-Type','text/html');
            }
            return $this->renderer->toPdf($tpl, $payload)
                ->setPaper('a4','landscape')
                ->stream($filenameBase.'.pdf');
        }

        if ($mode === 'html') {
            return view('pdf.candidate-progress', $payload);
        }
        return \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.candidate-progress', $payload)
            ->setPaper('a4','landscape')
            ->stream($filenameBase.'.pdf');
    }

    // ─── helpers ─────────────────────────────────────────────────────────

    protected function validateRequest(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'type'        => ['required', 'string', 'max:50'],
            'name'        => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'company_id'  => ['nullable', 'integer', 'exists:companies,id'],
            'paper_size'  => ['required', 'in:A4,A3,Letter,Legal,F4'],
            'orientation' => ['required', 'in:portrait,landscape'],
            'html'        => ['nullable', 'string'],
            'css'         => ['nullable', 'string'],
            'grapes_data' => ['nullable', 'string'],
            'is_active'   => ['nullable', 'boolean'],
            'is_default'  => ['nullable', 'boolean'],
        ]);
    }

    protected function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'template';
        $slug = $base;
        $i    = 1;
        while (ReportTemplate::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    protected function clearDefault(string $type, ?int $companyId, ?int $exceptId = null): void
    {
        ReportTemplate::where('type', $type)
            ->where(function ($q) use ($companyId) {
                $companyId ? $q->where('company_id', $companyId) : $q->whereNull('company_id');
            })
            ->when($exceptId, fn($q) => $q->where('id', '!=', $exceptId))
            ->update(['is_default' => false]);
    }

    protected function starterCss(): string
    {
        return "body{font-family:'DejaVu Sans',Arial,sans-serif;font-size:11.5px;color:#000;line-height:1.5;}\n"
            . ".kop{border-bottom:3px double #000;padding-bottom:8px;margin-bottom:14px;}\n"
            . ".nama-pt{font-size:16px;font-weight:900;text-transform:uppercase;letter-spacing:1.5px;}\n"
            . ".alamat{font-size:10px;color:#333;}\n"
            . "table.data{width:100%;border-collapse:collapse;margin:10px 0;}\n"
            . "table.data td{padding:6px 10px;border:1px solid #ddd;font-size:11.5px;}\n"
            . "table.data td.label{font-weight:700;width:160px;background:#f5f5f5;}\n"
            . ".ttd{margin-top:30px;}\n"
            . ".ttd .nama{font-weight:bold;text-decoration:underline;margin-top:50px;}\n";
    }

    protected function starterHtml(string $type): string
    {
        return match ($type) {
            'offering_letter' => <<<'HTML'
<div class="kop">
  <table style="width:100%"><tr>
    <td style="width:90px;vertical-align:middle;"><img src="{{company.logo_url}}" style="max-width:80px;max-height:50px;" alt=""></td>
    <td style="text-align:center;">
      <div class="nama-pt">{{company.name|upper}}</div>
      <div class="alamat">{{company.address}}</div>
      <div class="alamat">Telp: {{company.phone}} | Email: {{company.email}}</div>
    </td>
  </tr></table>
</div>

<table style="width:100%;margin-bottom:14px;"><tr>
  <td>No. : {{nomor_surat}}</td>
  <td style="text-align:right;">{{company.city}}, {{tanggal_surat}}</td>
</tr></table>

<p>Kepada Yth,<br><strong>{{user.name}}</strong><br>{{profile.address}}</p>

<h3 style="text-decoration:underline;text-align:center;">Surat Penawaran Kerja</h3>

<p>Dengan hormat,</p>
<p>Berdasarkan hasil seleksi yang telah dilaksanakan, dengan senang hati kami dari <strong>{{company.name}}</strong> menawarkan posisi pekerjaan kepada Saudara/i:</p>

<table class="data">
  <tr><td class="label">Posisi</td><td>{{hiring.position}}</td></tr>
  <tr><td class="label">Departemen</td><td>{{job.department.name}}</td></tr>
  <tr><td class="label">Gaji Pokok</td><td><strong>{{hiring.offered_salary}}</strong> / bulan</td></tr>
  <tr><td class="label">Tanggal Bergabung</td><td>{{hiring.start_date}}</td></tr>
  <tr><td class="label">Berlaku Sampai</td><td>{{hiring.offering_expires}}</td></tr>
</table>

<p>{{hiring.offering_notes}}</p>
<p>Demikian surat penawaran ini kami buat. Atas perhatiannya kami ucapkan terima kasih.</p>

<div class="ttd" style="text-align:right;">
  Hormat kami,<br>{{company.name}}
  <div class="nama">{{company.hrd_name}}</div>
  <div><em>{{company.hrd_title}}</em></div>
</div>
HTML,
            'mcu_letter' => <<<'HTML'
<div class="kop">
  <div class="nama-pt">{{company.name|upper}}</div>
  <div class="alamat">{{company.address}}</div>
</div>

<table style="width:100%;margin-bottom:14px;"><tr>
  <td>No. : {{nomor_surat}}</td>
  <td style="text-align:right;">{{tanggal_surat}}</td>
</tr></table>

<h3 style="text-align:center;text-decoration:underline;">Surat Pengantar Medical Check Up</h3>

<p>Yang bertanda tangan di bawah ini, mengirim:</p>

<table class="data">
  <tr><td class="label">Nama</td><td><strong>{{user.name}}</strong></td></tr>
  <tr><td class="label">Tempat, Tgl. Lahir</td><td>{{profile.birth_place}}, {{profile.birth_date}}</td></tr>
  <tr><td class="label">Posisi yang dilamar</td><td>{{job.title}}</td></tr>
  <tr><td class="label">Klinik / RS</td><td>{{mcu.clinic_name}}</td></tr>
  <tr><td class="label">Tanggal MCU</td><td>{{mcu.scheduled_date}}</td></tr>
</table>

<p>Untuk melakukan pemeriksaan kesehatan (Medical Check Up) di <strong>{{mcu.clinic_name}}</strong>.</p>
<p><em>{{mcu.notes}}</em></p>

<div class="ttd" style="text-align:right;">
  Hormat kami,
  <div class="nama">{{company.hrd_name}}</div>
  <div><em>{{company.hrd_title}}</em></div>
</div>
HTML,
            'report_candidate_progress' => <<<'HTML'
<div style="font-family:Arial,sans-serif;font-size:9px;color:#000;">

  {{-- HEADER --}}
  <table style="width:100%;border-collapse:collapse;margin-bottom:6px;">
    <tr>
      <td style="width:80px;vertical-align:middle;">
        <img src="{{company.logo_url}}" style="max-width:75px;max-height:55px;" alt="">
      </td>
      <td style="text-align:center;vertical-align:middle;">
        <div style="font-size:14px;font-weight:bold;">CANDIDATES LIST PROGRESS REPORT</div>
        <div style="font-size:11px;font-weight:bold;">Period : {{period}}</div>
      </td>
      <td style="width:80px;"></td>
    </tr>
  </table>

  {{-- META FORM (kiri) + SIGNATURE BOX (kanan) --}}
  <table style="width:100%;border-collapse:collapse;margin-bottom:8px;font-size:9px;">
    <tr>
      <td style="width:65%;vertical-align:top;">
        <table style="width:100%;border-collapse:collapse;">
          <tr>
            <td style="width:90px;font-weight:bold;padding:2px 4px;">Position</td>
            <td style="border:1px solid #999;padding:3px 6px;background:#FFFFE0;">{{position}}</td>
          </tr>
          <tr>
            <td style="font-weight:bold;padding:2px 4px;vertical-align:top;">Qualification</td>
            <td style="border:1px solid #999;padding:3px 6px;background:#FFFFE0;white-space:pre-line;">{{qualification}}</td>
          </tr>
          <tr>
            <td style="font-weight:bold;padding:2px 4px;">User</td>
            <td style="border:1px solid #999;padding:3px 6px;background:#FFFFE0;">: {{user_pic}}</td>
          </tr>
        </table>
      </td>
      <td style="width:35%;vertical-align:top;padding-left:10px;">
        <table style="width:100%;border-collapse:collapse;text-align:center;">
          <tr><td colspan="3" style="text-align:left;font-size:9px;padding-bottom:2px;">{{city}}, {{report_date}}</td></tr>
          <tr>
            <td style="border:1px solid #999;padding:3px;font-weight:bold;background:#f0f0f0;">Approved</td>
            <td style="border:1px solid #999;padding:3px;font-weight:bold;background:#f0f0f0;">Checked</td>
            <td style="border:1px solid #999;padding:3px;font-weight:bold;background:#f0f0f0;">Prepared</td>
          </tr>
          <tr>
            <td style="border:1px solid #999;height:50px;"></td>
            <td style="border:1px solid #999;height:50px;"></td>
            <td style="border:1px solid #999;height:50px;"></td>
          </tr>
          <tr>
            <td style="border:1px solid #999;padding:3px;font-size:8.5px;">{{signers.approved}}</td>
            <td style="border:1px solid #999;padding:3px;font-size:8.5px;">{{signers.checked}}</td>
            <td style="border:1px solid #999;padding:3px;font-size:8.5px;">{{signers.prepared}}</td>
          </tr>
        </table>
      </td>
    </tr>
  </table>

  <div style="font-size:9px;font-weight:bold;margin:6px 0 4px;">List of Candidate :</div>

  {{-- TABEL KANDIDAT --}}
  <table style="width:100%;border-collapse:collapse;font-size:7.5px;">
    <thead>
      <tr style="background:#DCE6F1;text-align:center;font-weight:bold;">
        <th rowspan="2" style="border:1px solid #555;padding:3px;width:18px;">No.</th>
        <th colspan="12" style="border:1px solid #555;padding:3px;">Profile</th>
        <th rowspan="2" style="border:1px solid #555;padding:3px;width:38px;">Pre - Screening</th>
        <th rowspan="2" style="border:1px solid #555;padding:3px;width:38px;">Interview HRD</th>
        <th rowspan="2" style="border:1px solid #555;padding:3px;width:38px;">Interview User</th>
        <th rowspan="2" style="border:1px solid #555;padding:3px;width:42px;">Interview Management User</th>
        <th rowspan="2" style="border:1px solid #555;padding:3px;width:38px;">Psikotes</th>
        <th rowspan="2" style="border:1px solid #555;padding:3px;width:30px;">MCU</th>
        <th rowspan="2" style="border:1px solid #555;padding:3px;width:50px;">Judgement</th>
        <th rowspan="2" style="border:1px solid #555;padding:3px;width:80px;">Remarks</th>
      </tr>
      <tr style="background:#DCE6F1;text-align:center;font-weight:bold;">
        <th style="border:1px solid #555;padding:3px;">Name</th>
        <th style="border:1px solid #555;padding:3px;">Birth of Place</th>
        <th style="border:1px solid #555;padding:3px;">Born Date</th>
        <th style="border:1px solid #555;padding:3px;width:24px;">Age</th>
        <th style="border:1px solid #555;padding:3px;width:30px;">Gender</th>
        <th style="border:1px solid #555;padding:3px;">Address</th>
        <th style="border:1px solid #555;padding:3px;">School/<br>University</th>
        <th style="border:1px solid #555;padding:3px;">Major</th>
        <th style="border:1px solid #555;padding:3px;">Phone Number</th>
        <th style="border:1px solid #555;padding:3px;">Last Experience</th>
        <th style="border:1px solid #555;padding:3px;">KEAHLIAN</th>
        <th style="border:1px solid #555;padding:3px;">Reference</th>
      </tr>
    </thead>
    <tbody>
      {{#each rows}}
      <tr style="text-align:center;vertical-align:middle;">
        <td style="border:1px solid #555;padding:4px;">{{this.no}}</td>
        <td style="border:1px solid #555;padding:4px;text-align:left;">{{this.name}}</td>
        <td style="border:1px solid #555;padding:4px;">{{this.birth_place}}</td>
        <td style="border:1px solid #555;padding:4px;">{{this.born_date}}</td>
        <td style="border:1px solid #555;padding:4px;">{{this.age}}</td>
        <td style="border:1px solid #555;padding:4px;">{{this.gender}}</td>
        <td style="border:1px solid #555;padding:4px;text-align:left;">{{this.address}}</td>
        <td style="border:1px solid #555;padding:4px;text-align:left;">{{this.school}}</td>
        <td style="border:1px solid #555;padding:4px;text-align:left;">{{this.major}}</td>
        <td style="border:1px solid #555;padding:4px;">{{this.phone}}</td>
        <td style="border:1px solid #555;padding:4px;">{{this.last_experience}}</td>
        <td style="border:1px solid #555;padding:4px;">{{this.skills}}</td>
        <td style="border:1px solid #555;padding:4px;">{{this.reference}}</td>
        <td style="border:1px solid #555;padding:4px;font-weight:bold;">{{this.pre_screening}}</td>
        <td style="border:1px solid #555;padding:4px;font-weight:bold;">{{this.interview_hrd}}</td>
        <td style="border:1px solid #555;padding:4px;font-weight:bold;">{{this.interview_user}}</td>
        <td style="border:1px solid #555;padding:4px;font-weight:bold;">{{this.interview_mgmt}}</td>
        <td style="border:1px solid #555;padding:4px;font-weight:bold;">{{this.psikotes}}</td>
        <td style="border:1px solid #555;padding:4px;font-weight:bold;">{{this.mcu}}</td>
        <td style="border:1px solid #555;padding:4px;font-weight:bold;">{{this.judgement}}</td>
        <td style="border:1px solid #555;padding:4px;text-align:left;">{{this.remarks}}</td>
      </tr>
      {{/each}}
    </tbody>
  </table>
</div>
HTML,
            'report_applicant', 'report_hired', 'report_general' => <<<'HTML'
<div style="text-align:center;margin-bottom:10px;">
  <h2 style="margin:0;">{{title}}</h2>
  <small>Periode: {{filters.date_from}} s.d. {{filters.date_to}} | Status: {{filters.status}}</small>
</div>

<table class="data" style="width:100%;">
  <thead>
    <tr style="background:#f1f5f9;">
      <th style="border:1px solid #ccc;padding:6px;">No</th>
      <th style="border:1px solid #ccc;padding:6px;">Nama</th>
      <th style="border:1px solid #ccc;padding:6px;">Posisi</th>
      <th style="border:1px solid #ccc;padding:6px;">Status</th>
    </tr>
  </thead>
  <tbody>
    {{#each rows}}
    <tr>
      <td style="border:1px solid #ddd;padding:5px;text-align:center;">{{this.no}}</td>
      <td style="border:1px solid #ddd;padding:5px;">{{this.name}}</td>
      <td style="border:1px solid #ddd;padding:5px;">{{this.position}}</td>
      <td style="border:1px solid #ddd;padding:5px;">{{this.status}}</td>
    </tr>
    {{/each}}
  </tbody>
</table>

<p style="margin-top:10px;font-size:10px;color:#666;">Total: {{total}} baris | Dicetak: {{now.date}} {{now.time}}</p>
HTML,
            default => <<<'HTML'
<div style="padding:20px;">
  <h2>Document Title</h2>
  <p>Mulai desain dokumen Anda. Drag block dari panel kiri, lalu sisipkan token <code>{{user.name}}</code>, <code>{{company.name}}</code>, dst dari panel kanan.</p>
</div>
HTML,
        };
    }
}
