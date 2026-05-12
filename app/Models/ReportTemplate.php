<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportTemplate extends Model
{
    use HasFactory;

    protected $table = 'pdf_templates';

    protected $fillable = [
        'type',
        'slug',
        'name',
        'description',
        'company_id',
        'paper_size',
        'orientation',
        'html',
        'css',
        'grapes_data',
        'is_active',
        'is_default',
        'created_by',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'is_default' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Daftar tipe template yang didukung sistem.
     */
    public static function types(): array
    {
        return [
            'offering_letter'  => 'Surat Penawaran (Offering Letter)',
            'mcu_letter'       => 'Surat Pengantar MCU',
            'rejection_letter' => 'Surat Penolakan',
            'contract_letter'  => 'Surat Kontrak Kerja',
            'invitation_letter'=> 'Surat Undangan / Panggilan',
            'report_applicant'         => 'Laporan Data Pelamar',
            'report_hired'             => 'Laporan Kandidat Diterima',
            'report_candidate_progress'=> 'Laporan Progress Kandidat (Candidate Progress)',
            'report_general'           => 'Laporan Umum (Tabel)',
            'custom'                   => 'Custom Document',
        ];
    }

    /**
     * Daftar token (placeholder) yang tersedia per tipe template.
     * Disusun per-grup agar mudah ditampilkan di sidebar editor.
     *
     * Format placeholder di template: {{group.field}}
     */
    public static function tokensFor(string $type): array
    {
        $common = [
            'Tanggal & Sistem' => [
                'now.date'      => 'Tanggal hari ini (07 Mei 2026)',
                'now.date_full' => 'Tanggal lengkap (Rabu, 07 Mei 2026)',
                'now.time'      => 'Jam sekarang (14:30)',
                'now.year'      => 'Tahun (2026)',
                'app.name'      => 'Nama aplikasi',
            ],
            'Perusahaan' => [
                'company.name'        => 'Nama perusahaan',
                'company.code'        => 'Kode perusahaan',
                'company.address'     => 'Alamat',
                'company.city'        => 'Kota',
                'company.phone'       => 'Telepon',
                'company.email'       => 'Email',
                'company.logo_url'    => 'URL Logo',
                'company.hrd_name'    => 'Nama HRD penandatangan',
                'company.hrd_title'   => 'Jabatan HRD',
                'company.hrd_signature_url' => 'URL TTD HRD',
            ],
        ];

        $perType = match ($type) {
            'offering_letter', 'rejection_letter', 'contract_letter', 'invitation_letter' => [
                'Pelamar / Karyawan' => [
                    'user.name'           => 'Nama lengkap',
                    'user.email'          => 'Email',
                    'user.phone'          => 'No. HP',
                    'profile.birth_place' => 'Tempat lahir',
                    'profile.birth_date'  => 'Tanggal lahir',
                    'profile.address'     => 'Alamat',
                    'profile.gender'      => 'Jenis kelamin',
                ],
                'Pekerjaan' => [
                    'job.title'              => 'Posisi/Jabatan',
                    'job.department.name'    => 'Departemen',
                    'job.position_type'      => 'Tipe posisi',
                ],
                'Penawaran' => [
                    'hiring.position'         => 'Posisi yang ditawarkan',
                    'hiring.offered_salary'   => 'Gaji ditawarkan',
                    'hiring.start_date'       => 'Tanggal bergabung',
                    'hiring.offering_expires' => 'Berlaku sampai',
                    'hiring.offering_notes'   => 'Catatan penawaran',
                    'nomor_surat'             => 'Nomor surat',
                    'tanggal_surat'           => 'Tanggal surat',
                ],
            ],
            'mcu_letter' => [
                'Pelamar' => [
                    'user.name'           => 'Nama lengkap',
                    'profile.birth_place' => 'Tempat lahir',
                    'profile.birth_date'  => 'Tanggal lahir',
                    'profile.gender'      => 'Jenis kelamin',
                    'profile.address'     => 'Alamat',
                ],
                'MCU' => [
                    'mcu.scheduled_date' => 'Tanggal jadwal MCU',
                    'mcu.clinic_name'    => 'Nama klinik / RS',
                    'mcu.clinic_address' => 'Alamat klinik',
                    'mcu.notes'          => 'Catatan MCU',
                    'nomor_surat'        => 'Nomor surat',
                    'tanggal_surat'      => 'Tanggal surat',
                ],
                'Pekerjaan' => [
                    'job.title'           => 'Posisi yang dilamar',
                    'job.department.name' => 'Departemen',
                ],
            ],
            'report_applicant', 'report_hired', 'report_general' => [
                'Periode' => [
                    'filters.date_from' => 'Tanggal mulai',
                    'filters.date_to'   => 'Tanggal akhir',
                    'filters.status'    => 'Filter status',
                    'title'             => 'Judul laporan',
                    'total'             => 'Total baris data',
                ],
            ],
            'report_candidate_progress' => [
                'Header Laporan' => [
                    'period'        => 'Periode (mis. JANUARI 2025)',
                    'position'      => 'Posisi yang dilamar',
                    'qualification' => 'Kualifikasi (multi-line)',
                    'user_pic'      => 'User PIC (mis. Mr. Yayan Nuryana)',
                    'city'          => 'Kota (mis. Bekasi)',
                    'report_date'   => 'Tanggal laporan',
                    'total'         => 'Total kandidat',
                ],
                'Penandatangan' => [
                    'signers.approved'    => 'Nama Approved',
                    'signers.checked'     => 'Nama Checked',
                    'signers.prepared'    => 'Nama Prepared',
                ],
                'Loop Kandidat (rows)' => [
                    'this.no'              => 'Nomor urut',
                    'this.name'            => 'Nama',
                    'this.birth_place'     => 'Tempat lahir',
                    'this.born_date'       => 'Tanggal lahir',
                    'this.age'             => 'Umur',
                    'this.gender'          => 'L/P',
                    'this.address'         => 'Alamat',
                    'this.school'          => 'Sekolah/Universitas',
                    'this.major'           => 'Jurusan',
                    'this.phone'           => 'No. HP',
                    'this.last_experience' => 'Pengalaman terakhir',
                    'this.last_position'   => 'Posisi pengalaman terakhir',
                    'this.skills'          => 'Keahlian',
                    'this.reference'       => 'Sumber/Referensi',
                    'this.pre_screening'   => 'Pre-Screening (OK/X/-)',
                    'this.interview_hrd'   => 'Interview HRD',
                    'this.interview_user'  => 'Interview User',
                    'this.interview_mgmt'  => 'Interview Management',
                    'this.psikotes'        => 'Psikotes',
                    'this.mcu'             => 'MCU',
                    'this.judgement'       => 'OK/GAGAL/PROSES',
                    'this.remarks'         => 'Catatan',
                ],
            ],
            default => [],
        };

        return array_merge($common, $perType);
    }
}
