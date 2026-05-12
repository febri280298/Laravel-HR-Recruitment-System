<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Clinic;

class ClinicSeeder extends Seeder
{
    public function run(): void
    {
        $clinics = [
            [
                'code'         => 'RSPB',
                'name'         => 'RS. Premier Bintaro',
                'address'      => 'Jl. MH Thamrin No.1, Pondok Aren, Tangerang Selatan',
                'city'         => 'Tangerang Selatan',
                'phone'        => '021-7456789',
                'email'        => 'mcu@rspremierbintaro.co.id',
                'pic_name'     => 'dr. Andi Setiawan',
                'pic_phone'    => '0812-3456-7890',
                'mcu_packages' => 'MCU Standar (cek darah, urin, EKG, rontgen, fisik)',
                'price_mcu'    => 850000,
                'notes'        => 'Operasional Senin–Sabtu 07:00–14:00. Reservasi via PIC min. H-1.',
            ],
            [
                'code'         => 'KMHJ',
                'name'         => 'Klinik Medika Husada Jakarta',
                'address'      => 'Jl. Sudirman Kav. 21, Jakarta Pusat',
                'city'         => 'Jakarta Pusat',
                'phone'        => '021-5701234',
                'email'        => 'admin@medikahusada.co.id',
                'pic_name'     => 'dr. Lina Maharani',
                'pic_phone'    => '0856-1122-3344',
                'mcu_packages' => 'MCU Pre-Employment Lengkap (lab + thorax + EKG + audiometri)',
                'price_mcu'    => 750000,
                'notes'        => 'Diskon 10% untuk grup ≥10 orang. Konsultasi dokter inklusif.',
            ],
            [
                'code'         => 'RSCM',
                'name'         => 'RSCM (RS. Cipto Mangunkusumo)',
                'address'      => 'Jl. Diponegoro No.71, Kenari, Senen, Jakarta Pusat',
                'city'         => 'Jakarta Pusat',
                'phone'        => '021-3918301',
                'email'        => 'mcu@rscm.co.id',
                'pic_name'     => 'dr. Budi Santoso, Sp.OK',
                'pic_phone'    => '0813-9876-5432',
                'mcu_packages' => 'MCU Pekerja (lab darah lengkap, urin, fisik, EKG)',
                'price_mcu'    => 650000,
                'notes'        => 'RS Pemerintah — tarif lebih ekonomis, antrian bisa panjang.',
            ],
            [
                'code'         => 'RSPI',
                'name'         => 'RS. Pondok Indah - Puri Indah',
                'address'      => 'Jl. Puri Indah Raya Blok S-2, Kembangan, Jakarta Barat',
                'city'         => 'Jakarta Barat',
                'phone'        => '021-25695200',
                'email'        => 'mcu@rspondokindah.co.id',
                'pic_name'     => 'dr. Sari Indrawati',
                'pic_phone'    => '0817-2345-6789',
                'mcu_packages' => 'MCU Premium (full lab + USG + treadmill test)',
                'price_mcu'    => 1500000,
                'notes'        => 'Untuk posisi Senior/Manajerial — fasilitas premium.',
            ],
            [
                'code'         => 'KAS',
                'name'         => 'Klinik Anugerah Sehat',
                'address'      => 'Jl. Raya Bekasi KM.18, Bekasi Timur',
                'city'         => 'Bekasi',
                'phone'        => '021-88345678',
                'email'        => 'info@klinikanugerah.com',
                'pic_name'     => 'dr. Hendra Wijaya',
                'pic_phone'    => '0821-9988-7766',
                'mcu_packages' => 'MCU Standar Industri (lab dasar + thorax + audiometri)',
                'price_mcu'    => 550000,
                'notes'        => 'Spesialis untuk kandidat operator/teknisi. Buka Sabtu.',
            ],
            [
                'code'         => 'RSAB',
                'name'         => 'RS. Awal Bros Tangerang',
                'address'      => 'Jl. MH Thamrin No.3, Cikokol, Tangerang',
                'city'         => 'Tangerang',
                'phone'        => '021-55758888',
                'email'        => 'mcu@awalbros.com',
                'pic_name'     => 'dr. Yuli Anggraini',
                'pic_phone'    => '0815-4567-8910',
                'mcu_packages' => 'MCU Karyawan Baru (24 paket pemeriksaan)',
                'price_mcu'    => 950000,
                'notes'        => 'Hasil keluar 2-3 hari kerja. Free konsultasi follow-up.',
            ],
        ];

        foreach ($clinics as $c) {
            Clinic::firstOrCreate(['code' => $c['code']], array_merge($c, ['status' => 'active']));
        }

        $this->command->info('✓ Seeded ' . count($clinics) . ' klinik/RS sample.');
    }
}
