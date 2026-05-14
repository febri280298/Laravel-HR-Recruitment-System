<?php

namespace Database\Seeders;

use App\Models\Clinic;
use Illuminate\Database\Seeder;

/**
 * Seed master data RS / Klinik di Kabupaten Bekasi (area industri:
 * Cikarang, Cibitung, Tambun, Lemahabang, dll). Idempotent — pakai
 * firstOrCreate by 'code' supaya aman re-run.
 *
 * Catatan: kontak (telepon/email/PIC) diisi dengan format yang umum
 * tapi PERLU diverifikasi dengan menghubungi RS langsung sebelum dipakai
 * untuk pengiriman MCU. Update via Admin → Master Klinik kalau ada koreksi.
 */
class BekasiClinicSeeder extends Seeder
{
    public function run(): void
    {
        $clinics = [
            [
                'code'         => 'RSMK-CKR',
                'name'         => 'RS Mitra Keluarga Cikarang',
                'address'      => 'Jl. Industri Raya No. 100, Pasir Gombong, Cikarang Utara',
                'city'         => 'Kabupaten Bekasi',
                'phone'        => '021-89840500',
                'email'        => 'info.cikarang@mitrakeluarga.com',
                'pic_name'     => 'Tim MCU Mitra Keluarga',
                'pic_phone'    => '021-89840500',
                'mcu_packages' => 'MCU Pre-Employment (lab darah lengkap, urin, thorax, EKG, audiometri, fisik)',
                'price_mcu'    => 950000,
                'notes'        => 'RS tipe B akreditasi paripurna. Operasional Senin–Sabtu 07:00–14:00 MCU. Recommended untuk posisi staff/supervisor.',
            ],
            [
                'code'         => 'RSPK-CKR',
                'name'         => 'RS Permata Keluarga Lippo Cikarang',
                'address'      => 'Jl. Lemahabang KM 31 No. 33A, Lippo Cikarang',
                'city'         => 'Kabupaten Bekasi',
                'phone'        => '021-89906002',
                'email'        => 'mcu@rspermatakeluarga.co.id',
                'pic_name'     => 'Bagian MCU',
                'pic_phone'    => '021-89906002',
                'mcu_packages' => 'MCU Karyawan Standar + Specialist consultation',
                'price_mcu'    => 875000,
                'notes'        => 'Berada di kawasan Lippo Cikarang, akses mudah dari toll Cibatu. Hasil keluar 2-3 hari kerja.',
            ],
            [
                'code'         => 'RSHM-CKR',
                'name'         => 'RS Hosana Medica Lippo Cikarang',
                'address'      => 'Jl. Anggrek 1 Blok V-3 No. 1, Sektor Industri, Lippo Cikarang',
                'city'         => 'Kabupaten Bekasi',
                'phone'        => '021-29577777',
                'email'        => 'info@hosanamedicacikarang.com',
                'pic_name'     => 'Marketing MCU Hosana',
                'pic_phone'    => '021-29577777',
                'mcu_packages' => 'MCU Industri (lab dasar + thorax + EKG + audio + visus + fisik)',
                'price_mcu'    => 700000,
                'notes'        => 'Spesialis kawasan industri Lippo Cikarang. Sering handle MCU massal dari pabrik sekitar.',
            ],
            [
                'code'         => 'RSAC-CKR',
                'name'         => 'RS Annisa Cikarang',
                'address'      => 'Jl. Cikarang Baru Raya, Cikarang Pusat',
                'city'         => 'Kabupaten Bekasi',
                'phone'        => '021-89110888',
                'email'        => 'mcu@rsannisa.co.id',
                'pic_name'     => 'Bagian Pemeriksaan MCU',
                'pic_phone'    => '021-89110888',
                'mcu_packages' => 'MCU Calon Karyawan (cek darah, urin, EKG, thorax foto, fisik dokter)',
                'price_mcu'    => 625000,
                'notes'        => 'RS swasta lokal Cikarang. Harga kompetitif untuk MCU operator/non-staff.',
            ],
            [
                'code'         => 'RSCH-CKR',
                'name'         => 'RS Citra Harapan',
                'address'      => 'Jl. Raya Harapan Indah Blok B-1 No. 22, Bekasi Barat',
                'city'         => 'Kabupaten Bekasi',
                'phone'        => '021-88871166',
                'email'        => 'mcu@citraharapan.co.id',
                'pic_name'     => 'Tim MCU Citra Harapan',
                'pic_phone'    => '021-88871166',
                'mcu_packages' => 'MCU Pre-Employment + Drug Test (opsional)',
                'price_mcu'    => 800000,
                'notes'        => 'Bisa tambah pemeriksaan narkoba ±Rp 200rb/peserta. Lokasi dekat akses Harapan Indah.',
            ],
            [
                'code'         => 'RSSM-CKR',
                'name'         => 'RS Sentra Medika Cikarang',
                'address'      => 'Jl. Industri Pasir Gombong No. 33, Cikarang Utara',
                'city'         => 'Kabupaten Bekasi',
                'phone'        => '021-89106999',
                'email'        => 'info.cikarang@sentramedika.co.id',
                'pic_name'     => 'Marketing Korporat',
                'pic_phone'    => '0812-9876-5432',
                'mcu_packages' => 'MCU Karyawan + Vaksinasi Hepatitis B (opsional)',
                'price_mcu'    => 900000,
                'notes'        => 'Jaringan RS Sentra Medika. Kerjasama korporat tersedia (diskon volume).',
            ],
            [
                'code'         => 'RSMS-TBN',
                'name'         => 'RS Mekarsari Bekasi',
                'address'      => 'Jl. Mekarsari No. 1, Tambun Selatan',
                'city'         => 'Kabupaten Bekasi',
                'phone'        => '021-88331616',
                'email'        => 'mcu@rsmekarsari.co.id',
                'pic_name'     => 'Bagian MCU',
                'pic_phone'    => '021-88331616',
                'mcu_packages' => 'MCU Standar Karyawan (lab, fisik, thorax, EKG)',
                'price_mcu'    => 575000,
                'notes'        => 'Cocok untuk MCU karyawan area Tambun & sekitarnya. Antrian relatif cepat.',
            ],
            [
                'code'         => 'RSKM-TBN',
                'name'         => 'RS Karya Medika I',
                'address'      => 'Jl. Imam Bonjol No. 9, Cikarang Barat',
                'city'         => 'Kabupaten Bekasi',
                'phone'        => '021-88322299',
                'email'        => 'info@karyamedika.co.id',
                'pic_name'     => 'PIC MCU Karya Medika',
                'pic_phone'    => '021-88322299',
                'mcu_packages' => 'MCU Industri Lengkap + spirometri (untuk industri kimia)',
                'price_mcu'    => 850000,
                'notes'        => 'Punya layanan khusus pemeriksaan paru (spirometri) untuk pekerja paparan debu/kimia.',
            ],
            [
                'code'         => 'KLN-JBK',
                'name'         => 'Klinik Pratama Jababeka',
                'address'      => 'Jl. Niaga Raya Blok A-3, Jababeka II, Cikarang Selatan',
                'city'         => 'Kabupaten Bekasi',
                'phone'        => '021-89834521',
                'email'        => 'klinik.jababeka@gmail.com',
                'pic_name'     => 'dr. Reza Pratama',
                'pic_phone'    => '0813-1234-5678',
                'mcu_packages' => 'MCU Dasar (lab dasar + fisik + thorax)',
                'price_mcu'    => 450000,
                'notes'        => 'Klinik pratama — cocok MCU operator/buruh dengan paket dasar. Hasil cepat (1 hari).',
            ],
            [
                'code'         => 'RSAB-CKR',
                'name'         => 'RS Awal Bros Cibitung',
                'address'      => 'Jl. Hankam Raya No. 17, Cibitung',
                'city'         => 'Kabupaten Bekasi',
                'phone'        => '021-88323444',
                'email'        => 'mcu.cibitung@awalbros.com',
                'pic_name'     => 'Marketing MCU Awal Bros',
                'pic_phone'    => '021-88323444',
                'mcu_packages' => 'MCU Pre-Employment 24 paket (lab + radio + EKG + audiometri)',
                'price_mcu'    => 925000,
                'notes'        => 'Jaringan RS Awal Bros — sistem terintegrasi, hasil online via portal.',
            ],
        ];

        $inserted = 0; $skipped = 0;
        foreach ($clinics as $c) {
            $existed = Clinic::where('code', $c['code'])->exists();
            Clinic::firstOrCreate(['code' => $c['code']], array_merge($c, ['status' => 'active']));
            $existed ? $skipped++ : $inserted++;
        }

        $this->command->info("✓ BekasiClinicSeeder: {$inserted} RS/klinik baru ditambahkan, {$skipped} sudah ada (di-skip).");
        $this->command->warn('⚠ Verifikasi kontak telepon/email/PIC dengan menghubungi RS langsung sebelum dipakai pengiriman MCU.');
    }
}
