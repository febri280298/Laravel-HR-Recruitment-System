<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WaNotificationTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            // ── SHARED ─────────────────────────────────────────────
            [
                'event'         => 'application_received',
                'name'          => 'Konfirmasi Lamaran Masuk',
                'position_type' => 'all',
                'body'          => "Halo {nama} 👋\n\nTerima kasih telah melamar posisi *{posisi}* di *{perusahaan}*.\n\nLamaran Anda sudah kami terima dan sedang dalam proses review. Kami akan menghubungi Anda jika ada perkembangan lebih lanjut.\n\nSalam 🙏",
                'is_active'     => true,
                'auto_send'     => true,
            ],

            // ── NON-STAFF ───────────────────────────────────────────
            [
                'event'         => 'ns_doc_screening_passed',
                'name'          => 'Lulus Screening Dokumen (Non-Staff)',
                'position_type' => 'non_staff',
                'body'          => "Halo {nama} 👋\n\nSelamat! Dokumen lamaran Anda untuk posisi *{posisi}* di *{perusahaan}* telah lolos seleksi administrasi.\n\nTim HRD kami akan segera menghubungi Anda terkait jadwal Pre-Interview.\n\nTerima kasih 🙏",
                'is_active'     => true,
                'auto_send'     => true,
            ],
            [
                'event'         => 'ns_doc_screening_rejected',
                'name'          => 'Penolakan Screening Dokumen (Non-Staff)',
                'position_type' => 'non_staff',
                'body'          => "Halo {nama},\n\nTerima kasih atas antusiasme Anda melamar posisi *{posisi}* di *{perusahaan}*.\n\nSetelah melalui proses seleksi administrasi, kami belum bisa melanjutkan proses Anda saat ini. Semoga bisa bergabung di kesempatan lain.\n\nSalam 🙏",
                'is_active'     => true,
                'auto_send'     => true,
            ],
            [
                'event'         => 'ns_pre_interview_scheduled',
                'name'          => 'Undangan Pre-Interview HR (Non-Staff)',
                'position_type' => 'non_staff',
                'body'          => "Halo {nama} 👋\n\nAnda diundang untuk *Pre-Interview* bersama tim HRD *{perusahaan}*.\n\n📅 Tanggal : {tanggal}\n⏰ Pukul   : {waktu} WIB\n📍 Lokasi  : {lokasi}\n\nMohon hadir tepat waktu. Jika ada halangan, segera hubungi kami.\n\nSampai jumpa! 🤝",
                'is_active'     => true,
                'auto_send'     => true,
            ],
            [
                'event'         => 'ns_interview_user_scheduled',
                'name'          => 'Undangan Interview User (Non-Staff)',
                'position_type' => 'non_staff',
                'body'          => "Halo {nama} 👋\n\nSelamat, Anda lolos Pre-Interview! Anda diundang untuk *Interview User* posisi *{posisi}*.\n\n📅 Tanggal : {tanggal}\n⏰ Pukul   : {waktu} WIB\n📍 Lokasi  : {lokasi}\n\nSemangat! 💪",
                'is_active'     => true,
                'auto_send'     => true,
            ],
            [
                'event'         => 'ns_psikotest_assigned',
                'name'          => 'Link Psikotest CBT (Non-Staff)',
                'position_type' => 'non_staff',
                'body'          => "Halo {nama} 👋\n\nAnda dijadwalkan mengikuti *Psikotest* untuk posisi *{posisi}* di *{perusahaan}*.\n\n🔗 Link psikotest: {link}\n\nKerjakan dengan tenang dan jujur. Semangat! 💪",
                'is_active'     => true,
                'auto_send'     => true,
            ],
            [
                'event'         => 'ns_interview_hr_scheduled',
                'name'          => 'Undangan Interview HR (Non-Staff)',
                'position_type' => 'non_staff',
                'body'          => "Halo {nama} 👋\n\nAnda diundang untuk *Interview HR Final* posisi *{posisi}* di *{perusahaan}*.\n\n📅 Tanggal : {tanggal}\n⏰ Pukul   : {waktu} WIB\n📍 Lokasi  : {lokasi}\n\nIni tahap akhir sebelum keputusan. Semangat! 🌟",
                'is_active'     => true,
                'auto_send'     => true,
            ],
            [
                'event'         => 'ns_medical_scheduled',
                'name'          => 'Jadwal MCU (Non-Staff)',
                'position_type' => 'non_staff',
                'body'          => "Halo {nama} 👋\n\nSelamat! Anda lanjut ke tahap *Medical Check-Up (MCU)* untuk posisi *{posisi}*.\n\n📅 Tanggal : {tanggal}\n📍 Lokasi  : {lokasi}\n\nHarap datang dalam kondisi puasa minimal 8 jam dan bawa KTP asli.\n\nSemangat! 💪",
                'is_active'     => true,
                'auto_send'     => true,
            ],
            [
                'event'         => 'ns_contract_issued',
                'name'          => 'Kontrak Diterbitkan / Diterima (Non-Staff)',
                'position_type' => 'non_staff',
                'body'          => "Halo {nama} 👋\n\nSelamat bergabung bersama *{perusahaan}*! 🎉\n\nKontrak kerja Anda untuk posisi *{posisi}* telah diterbitkan. Tim HRD akan menghubungi Anda terkait detail bergabung.\n\nSalam sukses! ✨",
                'is_active'     => true,
                'auto_send'     => true,
            ],

            // ── STAFF ───────────────────────────────────────────────
            [
                'event'         => 'st_screening_rejected',
                'name'          => 'Penolakan Pre-Screening (Staff)',
                'position_type' => 'staff',
                'body'          => "Halo {nama},\n\nTerima kasih telah melamar posisi *{posisi}* di *{perusahaan}*.\n\nSetelah melalui proses seleksi awal, kami belum bisa melanjutkan proses Anda saat ini. Semoga bisa bergabung di kesempatan lain.\n\nSalam 🙏",
                'is_active'     => true,
                'auto_send'     => true,
            ],
            [
                'event'         => 'st_interview_hr_scheduled',
                'name'          => 'Undangan Interview HR (Staff)',
                'position_type' => 'staff',
                'body'          => "Halo {nama} 👋\n\nAnda diundang untuk *Interview HR* posisi *{posisi}* di *{perusahaan}*.\n\n📅 Tanggal : {tanggal}\n⏰ Pukul   : {waktu} WIB\n📍 Lokasi  : {lokasi}\n\nSampai jumpa! 🤝",
                'is_active'     => true,
                'auto_send'     => true,
            ],
            [
                'event'         => 'st_interview_user_scheduled',
                'name'          => 'Undangan Interview User (Staff)',
                'position_type' => 'staff',
                'body'          => "Halo {nama} 👋\n\nSelamat lolos Interview HR! Anda diundang untuk *Interview User* posisi *{posisi}*.\n\n📅 Tanggal : {tanggal}\n⏰ Pukul   : {waktu} WIB\n📍 Lokasi  : {lokasi}\n\nSemangat! 💪",
                'is_active'     => true,
                'auto_send'     => true,
            ],
            [
                'event'         => 'st_assessment_assigned',
                'name'          => 'Link Assessment CBT (Staff)',
                'position_type' => 'staff',
                'body'          => "Halo {nama} 👋\n\nAnda dijadwalkan mengikuti *Assessment* untuk posisi *{posisi}* di *{perusahaan}*.\n\n🔗 Link assessment: {link}\n\nKerjakan dengan tenang. Semangat! 💪",
                'is_active'     => true,
                'auto_send'     => true,
            ],
            [
                'event'         => 'st_medical_scheduled',
                'name'          => 'Jadwal MCU (Staff)',
                'position_type' => 'staff',
                'body'          => "Halo {nama} 👋\n\nAnda lanjut ke tahap *Medical Check-Up* untuk posisi *{posisi}* di *{perusahaan}*.\n\n📅 Tanggal : {tanggal}\n📍 Lokasi  : {lokasi}\n\nBawa KTP asli dan puasa minimal 8 jam. Semangat! 💪",
                'is_active'     => true,
                'auto_send'     => true,
            ],
            [
                'event'         => 'st_offering_sent',
                'name'          => 'Offering Letter (Staff)',
                'position_type' => 'staff',
                'body'          => "Halo {nama} 👋\n\nKami dengan senang hati menyampaikan *Offering Letter* untuk posisi *{posisi}* di *{perusahaan}*.\n\nSilakan konfirmasi paling lambat *{deadline}*:\n🔗 {link}\n\nJika ada pertanyaan, hubungi kami. Salam 🙏",
                'is_active'     => true,
                'auto_send'     => true,
            ],
            [
                'event'         => 'st_contract_sign_request',
                'name'          => 'Link TTD Kontrak Online (Staff)',
                'position_type' => 'staff',
                'body'          => "Halo {nama} 👋\n\nSelamat bergabung bersama *{perusahaan}*! 🎉\n\nKontrak kerja Anda siap ditandatangani secara digital:\n🔗 {link}\n\nLink berlaku 7 hari. Hubungi HRD jika ada kendala.\n\nSalam sukses! ✨",
                'is_active'     => true,
                'auto_send'     => true,
            ],
            [
                'event'         => 'st_hired',
                'name'          => 'Selamat Bergabung (Staff)',
                'position_type' => 'staff',
                'body'          => "Halo {nama} 👋\n\nSelamat resmi bergabung bersama *{perusahaan}*! 🎉\n\nKami sangat senang memiliki Anda di tim kami. Informasi onboarding akan segera disampaikan.\n\nSampai jumpa! 🤝",
                'is_active'     => true,
                'auto_send'     => true,
            ],

            // ── REMINDER ────────────────────────────────────────────
            [
                'event'         => 'reminder_interview',
                'name'          => 'Reminder H-1 Interview',
                'position_type' => 'all',
                'body'          => "Halo {nama} 👋\n\n*Pengingat* — besok Anda ada jadwal interview!\n\n📅 {tanggal}\n⏰ {waktu} WIB\n📍 {lokasi}\n\nPastikan sudah siap. Semangat! 💪",
                'is_active'     => true,
                'auto_send'     => true,
            ],
            [
                'event'         => 'reminder_medical',
                'name'          => 'Reminder H-1 MCU',
                'position_type' => 'all',
                'body'          => "Halo {nama} 👋\n\n*Pengingat* — besok Anda ada jadwal MCU!\n\n📅 {tanggal}\n📍 {lokasi}\n\nJangan lupa puasa minimal 8 jam dan bawa KTP. Semangat! 💪",
                'is_active'     => true,
                'auto_send'     => true,
            ],
            [
                'event'         => 'reminder_contract_sign',
                'name'          => 'Reminder Deadline TTD Kontrak',
                'position_type' => 'all',
                'body'          => "Halo {nama} 👋\n\nKami mengingatkan bahwa kontrak kerja Anda *belum ditandatangani*.\n\nSilakan segera TTD melalui:\n🔗 {link}\n\nHubungi HRD jika ada kendala. Terima kasih 🙏",
                'is_active'     => true,
                'auto_send'     => true,
            ],
        ];

        foreach ($templates as $template) {
            DB::table('wa_notification_templates')->updateOrInsert(
                ['event' => $template['event']],
                array_merge($template, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }

        $this->command->info('✅ ' . count($templates) . ' template WA berhasil di-seed.');
    }
}
