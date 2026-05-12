<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\McuTemplate;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class McuTemplateController extends Controller
{
    /**
     * Daftar semua template surat MCU
     */
    public function index()
    {
        $templates = McuTemplate::with('company')
            ->latest()
            ->paginate(15);

        $companies = Company::where('is_active', true)->orderBy('code')->get();

        return view('admin.mcu-template.index', compact('templates', 'companies'));
    }

    /**
     * Simpan template baru
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'company_id'  => 'required|exists:companies,id',
            'name'        => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'file'        => 'required|file|mimes:pdf,doc,docx|max:5120', // maks 5 MB
            'is_active'   => 'nullable',
        ]);

        // Simpan file ke storage/app/public/mcu-templates/
        $path = $request->file('file')->store('mcu-templates', 'public');

        McuTemplate::create([
            'company_id'    => $data['company_id'],
            'name'          => $data['name'],
            'description'   => $data['description'] ?? null,
            'file_path'     => $path,
            'original_name' => $request->file('file')->getClientOriginalName(),
            'mime_type'     => $request->file('file')->getClientMimeType(),
            'file_size'     => $request->file('file')->getSize(),
            'is_active'     => $request->boolean('is_active', true),
            'uploaded_by'   => auth()->id(),
        ]);

        return back()->with('success', 'Template surat MCU berhasil diupload!');
    }

    /**
     * Update meta template (nama, deskripsi, status)
     * File bisa diganti atau dibiarkan
     */
    public function update(Request $request, McuTemplate $mcuTemplate)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'company_id'  => 'required|exists:companies,id',
            'file'        => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'is_active'   => 'nullable',
        ]);

        $updateData = [
            'company_id'  => $data['company_id'],
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'is_active'   => $request->boolean('is_active'),
        ];

        // Jika ada file baru, hapus yang lama lalu simpan yang baru
        if ($request->hasFile('file')) {
            if ($mcuTemplate->file_path && Storage::disk('public')->exists($mcuTemplate->file_path)) {
                Storage::disk('public')->delete($mcuTemplate->file_path);
            }
            $updateData['file_path']     = $request->file('file')->store('mcu-templates', 'public');
            $updateData['original_name'] = $request->file('file')->getClientOriginalName();
            $updateData['mime_type']     = $request->file('file')->getClientMimeType();
            $updateData['file_size']     = $request->file('file')->getSize();
        }

        $mcuTemplate->update($updateData);

        return back()->with('success', 'Template berhasil diperbarui!');
    }

    /**
     * Download file template
     */
    public function download(McuTemplate $mcuTemplate)
    {
        if (!$mcuTemplate->file_path || !Storage::disk('public')->exists($mcuTemplate->file_path)) {
            return back()->with('error', 'File tidak ditemukan di server.');
        }

        return Storage::disk('public')->download(
            $mcuTemplate->file_path,
            $mcuTemplate->original_name ?? 'template-mcu.pdf'
        );
    }

    /**
     * Preview file di browser (untuk PDF)
     */
    public function preview(McuTemplate $mcuTemplate)
    {
        if (!$mcuTemplate->file_path || !Storage::disk('public')->exists($mcuTemplate->file_path)) {
            return back()->with('error', 'File tidak ditemukan di server.');
        }

        $filePath = Storage::disk('public')->path($mcuTemplate->file_path);
        $mime     = $mcuTemplate->mime_type ?? 'application/octet-stream';

        return response()->file($filePath, [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="' . ($mcuTemplate->original_name ?? 'template.pdf') . '"',
        ]);
    }

    /**
     * Toggle status aktif / nonaktif
     */
    public function toggleStatus(McuTemplate $mcuTemplate)
    {
        $mcuTemplate->update(['is_active' => !$mcuTemplate->is_active]);
        $label = $mcuTemplate->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Template berhasil {$label}.");
    }

    /**
     * Hapus template beserta filenya
     */
    public function destroy(McuTemplate $mcuTemplate)
    {
        if ($mcuTemplate->file_path && Storage::disk('public')->exists($mcuTemplate->file_path)) {
            Storage::disk('public')->delete($mcuTemplate->file_path);
        }
        $mcuTemplate->delete();
        return back()->with('success', 'Template berhasil dihapus.');
    }
}
