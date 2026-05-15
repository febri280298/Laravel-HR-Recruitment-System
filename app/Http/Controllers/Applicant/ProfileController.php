<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\ApplicantEducation;
use App\Models\ApplicantExperience;
use App\Models\ApplicantSkill;
use App\Models\ApplicantDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index() {
        $user = auth()->user()->load(['profile','education','experiences','skills','documents','addresses']);
        return view('applicant.profile.index', compact('user'));
    }

    /**
     * Title-case helper: "fajar nugroho" → "Fajar Nugroho".
     * Tetap pertahankan kata pendek (di, ke, dari) lowercase kalau bukan kata pertama.
     */
    private function titleCase(?string $s): ?string {
        if (!$s) return $s;
        $s = mb_strtolower(trim($s));
        // Pakai mb_convert_case agar handle UTF-8 dengan benar
        $s = mb_convert_case($s, MB_CASE_TITLE, 'UTF-8');
        // Lowercase kata penghubung Indonesia kalau bukan kata pertama
        $small = ['Di','Ke','Dari','Dan','Atau','Yang','Untuk','Pada','Bin','Binti'];
        $words = explode(' ', $s);
        foreach ($words as $i => $w) {
            if ($i > 0 && in_array($w, $small)) $words[$i] = mb_strtolower($w);
        }
        return implode(' ', $words);
    }

    public function updateBasic(Request $request) {
        $user = auth()->user();
        // Pre-normalize text fields BEFORE validation supaya output konsisten
        $request->merge([
            'name'        => $this->titleCase($request->name),
            'birth_place' => $this->titleCase($request->birth_place),
            'nationality' => $this->titleCase($request->nationality),
        ]);

        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'nullable|email|unique:users,email,'.$user->id,
            'phone'           => 'nullable|string|max:20',
            'birth_place'     => 'nullable|string|max:100',
            'birth_date'      => 'nullable|date|before:today',
            'gender'          => 'nullable|in:male,female',
            'religion'        => 'nullable|in:islam,kristen,katolik,hindu,buddha,konghucu',
            'marital_status'  => 'nullable|in:single,married,divorced,widowed',
            'blood_type'      => 'nullable|in:A,B,AB,O,A+,A-,B+,B-,AB+,AB-,O+,O-',
            'height_cm'       => 'nullable|integer|min:50|max:250',
            'weight_kg'       => 'nullable|integer|min:20|max:200',
            'nationality'     => 'nullable|string|max:30',
            'linkedin_url'    => 'nullable|url|max:255',
            'website_url'     => 'nullable|url|max:255',
            'bio'             => 'nullable|string|max:500',
            'photo'           => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
        ], [
            'photo.max' => 'Ukuran foto profil maksimal 1MB.',
            'birth_date.before' => 'Tanggal lahir harus sebelum hari ini.',
        ]);

        $user->update(['name' => $data['name'], 'email' => $data['email'] ?? $user->email]);

        $profileData = collect($data)->only([
            'phone','birth_place','birth_date','gender','religion','marital_status',
            'blood_type','height_cm','weight_kg','nationality','linkedin_url','website_url','bio',
        ])->toArray();

        // Foto profile (kalau di-upload)
        if ($request->hasFile('photo')) {
            $oldPhoto = $user->profile?->photo;
            $profileData['photo'] = $request->file('photo')->store('profiles/'.$user->id, 'public');
            if ($oldPhoto) Storage::disk('public')->delete($oldPhoto);
        }

        $user->profile()->updateOrCreate(['user_id'=>$user->id], $profileData);
        return back()->with('success','Data pribadi berhasil disimpan!');
    }

    public function storeAddress(Request $request) {
        $user = auth()->user();
        $request->merge([
            'city'     => $this->titleCase($request->city),
            'province' => $this->titleCase($request->province),
        ]);
        $data = $request->validate([
            'address_type' => 'required|in:ktp,domicile,other',
            'address'      => 'required|string|max:500',
            'city'         => 'nullable|string|max:100',
            'province'     => 'nullable|string|max:100',
            'postal_code'  => 'nullable|string|max:10',
            'is_primary'   => 'nullable|boolean',
        ]);
        // Kalau set primary, un-set primary lain
        if (!empty($data['is_primary'])) {
            $user->addresses()->update(['is_primary' => false]);
        }
        $user->addresses()->updateOrCreate(
            ['address_type' => $data['address_type']],
            $data
        );
        return back()->with('success','Alamat berhasil disimpan!');
    }

    public function deleteAddress(\App\Models\ApplicantAddress $address) {
        abort_unless($address->user_id === auth()->id(), 403);
        $address->delete();
        return back()->with('success','Alamat dihapus!');
    }

    public function storeEducation(Request $request) {
        $request->merge([
            'institution_name' => $this->titleCase($request->institution_name),
            'field_of_study'   => $this->titleCase($request->field_of_study),
        ]);
        $data = $request->validate([
            'education_level'  => 'required|in:sd,smp,sma,smk,d1,d2,d3,d4,s1,s2,s3',
            'institution_name' => 'required|string|max:200',
            'field_of_study'   => 'nullable|string|max:200',
            'graduation_year'  => 'nullable|integer|min:1950|max:'.(date('Y')+10),
            'gpa'              => 'nullable|numeric|min:0|max:4',
        ]);
        $data['user_id'] = auth()->id();
        ApplicantEducation::create($data);
        return back()->with('success','Pendidikan berhasil ditambahkan!');
    }

    public function deleteEducation(ApplicantEducation $education) {
        abort_unless($education->user_id === auth()->id(), 403);
        $education->delete();
        return back()->with('success','Pendidikan dihapus!');
    }

    public function storeExperience(Request $request) {
        $request->merge([
            'company_name'   => $this->titleCase($request->company_name),
            'position_title' => $this->titleCase($request->position_title),
        ]);
        $data = $request->validate([
            'company_name'   => 'required|string|max:200',
            'position_title' => 'required|string|max:200',
            'start_date'     => 'required|date|before_or_equal:today',
            'end_date'       => 'nullable|date|after_or_equal:start_date',
            'is_current'     => 'nullable|boolean',
            'description'    => 'nullable|string|max:1000',
        ]);
        $data['user_id']    = auth()->id();
        $data['is_current'] = $request->boolean('is_current');
        if ($data['is_current']) $data['end_date'] = null;
        ApplicantExperience::create($data);
        return back()->with('success','Pengalaman berhasil ditambahkan!');
    }

    public function deleteExperience(ApplicantExperience $experience) {
        abort_unless($experience->user_id === auth()->id(), 403);
        $experience->delete();
        return back()->with('success','Pengalaman dihapus!');
    }

    public function storeSkill(Request $request) {
        $request->validate(['skill_name'=>'required','skill_level'=>'required|in:basic,intermediate,advanced']);
        ApplicantSkill::firstOrCreate(['user_id'=>auth()->id(),'skill_name'=>$request->skill_name],['skill_level'=>$request->skill_level]);
        return back()->with('success','Skill ditambahkan!');
    }

    public function deleteSkill(ApplicantSkill $skill) {
        abort_unless($skill->user_id === auth()->id(), 403);
        $skill->delete();
        return back()->with('success','Skill dihapus!');
    }

    public function uploadDocument(Request $request) {
        $request->validate([
            'document'      => 'required|file|mimes:pdf,doc,docx|max:1024',
            'document_type' => 'required|in:cv,ktp,ijazah,transkrip,sertifikat,portfolio,other',
            'document_name' => 'required|string|max:200',
        ], [
            'document.max'        => 'Ukuran file maksimal 1MB.',
            'document.mimes'      => 'Format file harus PDF, DOC, atau DOCX.',
            'document_type.in'    => 'Tipe dokumen tidak valid.',
        ]);
        $file = $request->file('document');
        // Path: documents/{user_id}/{random_hash}.{ext}  — random cegah enumerasi
        $hash = \Illuminate\Support\Str::random(32);
        $ext  = $file->getClientOriginalExtension();
        $path = $file->storeAs('documents/'.auth()->id(), $hash.'.'.$ext, 'local');
        ApplicantDocument::create([
            'user_id'       => auth()->id(),
            'document_type' => $request->document_type,
            'document_name' => $request->document_name,
            'file_path'     => $path,
            'file_size'     => $file->getSize(),
        ]);
        return back()->with('success','Dokumen berhasil diupload!');
    }

    /**
     * Download dokumen — auth-gated, hanya owner atau HRD/admin yang boleh.
     * File disimpan di disk 'local' (tidak public-accessible).
     */
    public function downloadDocument(ApplicantDocument $document) {
        $user = auth()->user();
        $isOwner = $document->user_id === $user->id;
        $isStaff = in_array(($user->role->slug ?? ''), ['admin', 'hrd']);
        abort_unless($isOwner || $isStaff, 403);

        // Backward-compat: dokumen lama mungkin tersimpan di disk 'public' atau bahkan
        // dengan path yang sudah ada prefix 'public/'. Coba semua kandidat path.
        $candidates = [
            ['disk' => 'local',  'path' => $document->file_path],
            ['disk' => 'public', 'path' => $document->file_path],
            // Strip 'public/' prefix kalau ada (path lama)
            ['disk' => 'public', 'path' => ltrim(preg_replace('#^public/#', '', $document->file_path), '/')],
        ];
        $found = null;
        foreach ($candidates as $c) {
            if (Storage::disk($c['disk'])->exists($c['path'])) {
                $found = $c;
                break;
            }
        }

        if (!$found) {
            // Log untuk debug — bantu identifikasi file yang hilang vs path salah
            \Log::warning('Document not found on disk', [
                'document_id' => $document->id,
                'file_path'   => $document->file_path,
                'user_id'     => $document->user_id,
                'tried'       => $candidates,
            ]);
            abort(404, 'File dokumen tidak ditemukan di server. Mungkin file belum di-upload ulang setelah migrasi atau telah dihapus. Path: '.$document->file_path);
        }

        $ext       = pathinfo($document->file_path, PATHINFO_EXTENSION);
        $fileName  = $document->document_name . '.' . $ext;
        $fullPath  = Storage::disk($found['disk'])->path($found['path']);
        $mime      = Storage::disk($found['disk'])->mimeType($found['path']) ?: 'application/octet-stream';

        // PDF & image → tampilkan inline di browser (HRD mau preview, bukan force download).
        // DOC/DOCX → force download karena browser tidak preview.
        $previewable = in_array(strtolower($ext), ['pdf','jpg','jpeg','png','webp']);
        $disposition = $previewable ? 'inline' : 'attachment';

        return response()->file($fullPath, [
            'Content-Type'        => $mime,
            'Content-Disposition' => $disposition . '; filename="' . addslashes($fileName) . '"',
        ]);
    }

    public function deleteDocument(ApplicantDocument $document) {
        abort_unless($document->user_id === auth()->id(), 403);
        // Hapus dari disk yang tepat
        if (Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        } elseif (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }
        $document->delete();
        return back()->with('success','Dokumen dihapus!');
    }
}
