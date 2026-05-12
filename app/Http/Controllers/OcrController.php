<?php

namespace App\Http\Controllers;

use App\Services\OcrService;
use App\Models\ApplicantProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OcrController extends Controller
{
    private OcrService $ocrService;

    public function __construct(OcrService $ocrService)
    {
        $this->ocrService = $ocrService;
    }

    public function uploadKtp(Request $request)
    {
        $request->validate([
            'ktp_photo' => 'required|file|image|mimes:jpeg,jpg,png|max:1024', // max 1MB
        ], [
            'ktp_photo.required' => 'File KTP wajib diunggah.',
            'ktp_photo.image' => 'File harus berupa gambar.',
            'ktp_photo.max' => 'Ukuran file maksimal 1MB.',
        ]);

        try {
            $file = $request->file('ktp_photo');
            $path = $file->store('ktp_photos', 'public');
            $fullPath = Storage::disk('public')->path($path);

            // Extract KTP data using OCR
            $ocrData = $this->ocrService->extractKtpData($fullPath);

            // Update applicant profile
            $profile = auth()->user()->profile;
            if ($profile) {
                $updateData = ['ktp_photo' => $path, 'ocr_data' => $ocrData];

                if (!empty($ocrData['nik'])) $updateData['nik'] = $ocrData['nik'];
                if (!empty($ocrData['nama'])) $updateData['full_name'] = $ocrData['nama'];
                if (!empty($ocrData['tempat_lahir'])) $updateData['birth_place'] = $ocrData['tempat_lahir'];
                if (!empty($ocrData['tanggal_lahir'])) $updateData['birth_date'] = $ocrData['tanggal_lahir'];
                if (!empty($ocrData['jenis_kelamin'])) $updateData['gender'] = $ocrData['jenis_kelamin'];
                if (!empty($ocrData['agama'])) $updateData['religion'] = $ocrData['agama'];

                $profile->update($updateData);
            }

            // Update address if address data extracted
            if (!empty($ocrData['alamat'])) {
                auth()->user()->addresses()->updateOrCreate(
                    ['type' => 'ktp'],
                    [
                        'address' => $ocrData['alamat'],
                        'rt_rw' => $ocrData['rt_rw'] ?? null,
                        'kelurahan' => $ocrData['kelurahan'] ?? null,
                        'kecamatan' => $ocrData['kecamatan'] ?? null,
                        'city' => $ocrData['kota'] ?? '',
                        'province' => $ocrData['provinsi'] ?? '',
                    ]
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'KTP berhasil diupload dan data berhasil dibaca.',
                'data' => $ocrData,
                'ktp_url' => asset('storage/' . $path),
            ]);

        } catch (\Exception $e) {
            \Log::error('KTP upload error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses KTP. Silakan isi data secara manual.',
                'error' => $e->getMessage(),
            ], 422);
        }
    }
}
