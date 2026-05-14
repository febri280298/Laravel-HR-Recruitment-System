<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seed template TAMBAHAN untuk WA Blast (broadcasting manual + rejection
 * per-stage yang belum ada di WaNotificationTemplateSeeder).
 *
 * Bedakan:
 * - auto_send=true  → otomatis terkirim saat stage transition di pipeline
 * - auto_send=false → manual blast / digunakan untuk broadcast bulk
 *
 * Idempotent: pakai updateOrInsert dengan key 'event', aman re-run.
 */
class WaBlastTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            // ═══════════════════════════════════════════════════════════
            // ── BLAST UMUM (manual broadcast — bukan trigger pipeline) ──
            // ═══════════════════════════════════════════════════════════
            [
                'event'         => 'blast_new_jobs',
                'name'          => '📣 Pengumuman Lowongan Baru',
                'position_type' => 'all',
                'auto_send'     => false,
                'body'          => "Halo {nama} 👋\n\nKami senang menginformasikan ada *lowongan baru* di *{perusahaan}*:\n\n💼 {posisi}\n📍 {lokasi}\n\nKesempatan ini terbuka untuk Anda. Daftar sekarang sebelum tanggal {deadline}.\n\n🔗 {link}\n\nSemoga sukses! 🌟",
            ],
            [
                'event'         => 'blast_register_reminder',
                'name'          => '⏰ Reminder Lengkapi Profil',
                'position_type' => 'all',
                'auto_send'     => false,
                'body'          => "Halo {nama} 👋\n\nKami menemukan profil Anda di sistem rekrutmen *{perusahaan}* belum lengkap.\n\nLengkapi profil Anda agar bisa melamar berbagai posisi yang sesuai:\n🔗 {link}\n\nButuh bantuan? Balas pesan ini. Terima kasih 🙏",
            ],
            [
                'event'         => 'blast_apply_reminder',
                'name'          => '💡 Belum Melamar? Lowongan Masih Terbuka',
                'position_type' => 'all',
                'auto_send'     => false,
                'body'          => "Halo {nama} 👋\n\nLowongan *{posisi}* di *{perusahaan}* yang sebelumnya Anda lihat *masih terbuka* hingga {deadline}.\n\nJangan lewatkan kesempatan ini! Daftar sekarang:\n🔗 {link}\n\nSemangat! 💪",
            ],
            [
                'event'         => 'blast_job_fair',
                'name'          => '🎪 Undangan Job Fair / Open Recruitment',
                'position_type' => 'all',
                'auto_send'     => false,
                'body'          => "Halo {nama} 👋\n\nAnda diundang ke acara *Open Recruitment / Job Fair* {perusahaan}!\n\n📅 Tanggal : {tanggal}\n⏰ Pukul   : {waktu} WIB\n📍 Lokasi  : {lokasi}\n\nDatang langsung membawa CV dan KTP. Banyak posisi tersedia! Sampai jumpa 🤝",
            ],
            [
                'event'         => 'blast_holiday_greeting',
                'name'          => '🎉 Greeting Hari Raya / Event',
                'position_type' => 'all',
                'auto_send'     => false,
                'body'          => "Halo {nama} 👋\n\nSegenap tim *{perusahaan}* mengucapkan *{ucapan}*.\n\nSemoga hari spesial ini membawa kebahagiaan dan keberkahan untuk Anda dan keluarga. 🙏\n\nSalam hangat,\nTim Rekrutmen {perusahaan}",
            ],
            [
                'event'         => 'blast_survey',
                'name'          => '📊 Survey / Feedback Kandidat',
                'position_type' => 'all',
                'auto_send'     => false,
                'body'          => "Halo {nama} 👋\n\nKami menghargai pengalaman Anda mengikuti proses rekrutmen di *{perusahaan}*. Mohon bantu isi survey singkat (3 menit) untuk membantu kami berkembang:\n\n🔗 {link}\n\nFeedback Anda sangat berarti. Terima kasih 🙏",
            ],
            [
                'event'         => 'blast_talent_pool',
                'name'          => '🌟 Masuk Talent Pool / Cadangan',
                'position_type' => 'all',
                'auto_send'     => false,
                'body'          => "Halo {nama} 👋\n\nTerima kasih atas partisipasi Anda di proses rekrutmen *{perusahaan}*. Meskipun belum cocok di posisi *{posisi}* saat ini, profil Anda kami masukkan ke *Talent Pool* untuk pertimbangan posisi berikutnya.\n\nKami akan menghubungi Anda jika ada peluang yang sesuai. Tetap semangat! 💪",
            ],

            // ═══════════════════════════════════════════════════════════
            // ── REJECTION per stage (NON-STAFF) — belum ada ──
            // ═══════════════════════════════════════════════════════════
            [
                'event'         => 'ns_pre_interview_rejected',
                'name'          => 'Tidak Lulus Pre-Interview (Non-Staff)',
                'position_type' => 'non_staff',
                'auto_send'     => true,
                'body'          => "Halo {nama},\n\nTerima kasih telah mengikuti *Pre-Interview* untuk posisi *{posisi}* di *{perusahaan}*.\n\nSetelah evaluasi, kami belum bisa melanjutkan proses Anda ke tahap berikutnya. Profil Anda akan kami simpan untuk kesempatan lain.\n\nTetap semangat & sampai jumpa di lain kesempatan 🙏",
            ],
            [
                'event'         => 'ns_psikotest_rejected',
                'name'          => 'Tidak Lulus Psikotest (Non-Staff)',
                'position_type' => 'non_staff',
                'auto_send'     => true,
                'body'          => "Halo {nama},\n\nTerima kasih telah mengikuti *Psikotest* untuk posisi *{posisi}*.\n\nHasil tes belum memenuhi standar yang dibutuhkan. Kami menghargai usaha Anda dan mendoakan sukses di kesempatan berikutnya.\n\nSalam 🙏",
            ],
            [
                'event'         => 'ns_interview_user_rejected',
                'name'          => 'Tidak Lulus Interview User (Non-Staff)',
                'position_type' => 'non_staff',
                'auto_send'     => true,
                'body'          => "Halo {nama},\n\nTerima kasih telah mengikuti *Interview User* untuk posisi *{posisi}* di *{perusahaan}*.\n\nSetelah pertimbangan matang, posisi ini belum cocok dengan profil Anda saat ini. Tetap semangat untuk peluang berikutnya.\n\nSalam 🙏",
            ],
            [
                'event'         => 'ns_interview_hr_rejected',
                'name'          => 'Tidak Lulus Interview HR (Non-Staff)',
                'position_type' => 'non_staff',
                'auto_send'     => true,
                'body'          => "Halo {nama},\n\nTerima kasih telah mengikuti *Interview HR Final* untuk posisi *{posisi}* di *{perusahaan}*.\n\nSetelah evaluasi menyeluruh, kami memutuskan untuk melanjutkan dengan kandidat lain. Profil Anda akan kami simpan di Talent Pool kami.\n\nSalam 🙏",
            ],
            [
                'event'         => 'ns_medical_unfit',
                'name'          => 'Hasil MCU Unfit (Non-Staff)',
                'position_type' => 'non_staff',
                'auto_send'     => true,
                'body'          => "Halo {nama},\n\nTerima kasih telah mengikuti *Medical Check-Up* untuk posisi *{posisi}*.\n\nBerdasarkan hasil pemeriksaan, kondisi Anda saat ini belum memenuhi standar yang dipersyaratkan untuk posisi ini. Kami menyarankan untuk konsultasi lebih lanjut dengan dokter pribadi.\n\nSemoga lekas sehat dan sukses selalu 🙏",
            ],

            // ═══════════════════════════════════════════════════════════
            // ── REJECTION per stage (STAFF) — belum ada ──
            // ═══════════════════════════════════════════════════════════
            [
                'event'         => 'st_interview_hr_rejected',
                'name'          => 'Tidak Lulus Interview HR (Staff)',
                'position_type' => 'staff',
                'auto_send'     => true,
                'body'          => "Halo {nama},\n\nTerima kasih telah mengikuti *Interview HR* untuk posisi *{posisi}* di *{perusahaan}*.\n\nSetelah evaluasi, kami belum bisa melanjutkan proses Anda. Kami menghargai waktu yang Anda luangkan dan mendoakan kesuksesan Anda di tempat lain.\n\nSalam 🙏",
            ],
            [
                'event'         => 'st_interview_user_rejected',
                'name'          => 'Tidak Lulus Interview User (Staff)',
                'position_type' => 'staff',
                'auto_send'     => true,
                'body'          => "Halo {nama},\n\nTerima kasih telah mengikuti *Interview User* untuk posisi *{posisi}* di *{perusahaan}*.\n\nSetelah pertimbangan, posisi ini belum cocok dengan profil Anda. Tetap semangat untuk peluang berikutnya yang lebih baik.\n\nSalam 🙏",
            ],
            [
                'event'         => 'st_assessment_rejected',
                'name'          => 'Tidak Lulus Assessment (Staff)',
                'position_type' => 'staff',
                'auto_send'     => true,
                'body'          => "Halo {nama},\n\nTerima kasih telah mengikuti *Assessment* untuk posisi *{posisi}*.\n\nHasil assessment belum memenuhi standar yang dibutuhkan untuk posisi ini. Kami berharap Anda sukses di kesempatan berikutnya.\n\nSalam 🙏",
            ],
            [
                'event'         => 'st_medical_unfit',
                'name'          => 'Hasil MCU Unfit (Staff)',
                'position_type' => 'staff',
                'auto_send'     => true,
                'body'          => "Halo {nama},\n\nTerima kasih telah mengikuti *Medical Check-Up* untuk posisi *{posisi}*.\n\nBerdasarkan hasil pemeriksaan, kondisi kesehatan Anda belum memenuhi standar untuk posisi ini. Konsultasi lebih lanjut dengan dokter pribadi disarankan.\n\nSemoga lekas sehat 🙏",
            ],
            [
                'event'         => 'st_offering_declined',
                'name'          => 'Konfirmasi Offering Ditolak Kandidat (Staff)',
                'position_type' => 'staff',
                'auto_send'     => true,
                'body'          => "Halo {nama},\n\nKami menerima konfirmasi Anda menolak *Offering Letter* untuk posisi *{posisi}* di *{perusahaan}*.\n\nKami menghormati keputusan Anda. Terima kasih atas waktu yang telah diluangkan selama proses rekrutmen.\n\nSukses selalu, sampai jumpa di lain kesempatan 🙏",
            ],

            // ═══════════════════════════════════════════════════════════
            // ── CONFIRMATION / ADDITIONAL ──
            // ═══════════════════════════════════════════════════════════
            [
                'event'         => 'st_offering_accepted',
                'name'          => 'Konfirmasi Offering Diterima (Staff)',
                'position_type' => 'staff',
                'auto_send'     => true,
                'body'          => "Halo {nama} 👋\n\nTerima kasih telah menerima *Offering Letter* untuk posisi *{posisi}* di *{perusahaan}*! 🎉\n\nKami akan menghubungi Anda untuk proses kontrak dan onboarding berikutnya.\n\nSelamat & sampai jumpa di tim kami! 🤝",
            ],
            [
                'event'         => 'ns_offering_accepted',
                'name'          => 'Konfirmasi Offering Diterima (Non-Staff)',
                'position_type' => 'non_staff',
                'auto_send'     => true,
                'body'          => "Halo {nama} 👋\n\nTerima kasih telah menerima offering posisi *{posisi}* di *{perusahaan}*! 🎉\n\nTim HRD akan menghubungi Anda untuk persiapan onboarding.\n\nSampai jumpa! 🤝",
            ],
            [
                'event'         => 'reminder_psikotest_deadline',
                'name'          => '⏰ Reminder Deadline Psikotest',
                'position_type' => 'all',
                'auto_send'     => false,
                'body'          => "Halo {nama} 👋\n\n*Pengingat* — psikotest Anda *belum diselesaikan*. Deadline:\n\n📅 {deadline}\n\nSilakan kerjakan secepatnya:\n🔗 {link}\n\nButuh bantuan teknis? Balas pesan ini. Semangat! 💪",
            ],
            [
                'event'         => 'reminder_offering_deadline',
                'name'          => '⏰ Reminder Deadline Konfirmasi Offering',
                'position_type' => 'all',
                'auto_send'     => false,
                'body'          => "Halo {nama} 👋\n\n*Pengingat* — Offering Letter untuk posisi *{posisi}* menunggu konfirmasi Anda.\n\n📅 Deadline: {deadline}\n🔗 Link: {link}\n\nJika ada pertanyaan, hubungi HRD kami. Terima kasih 🙏",
            ],
        ];

        $now = now();
        $inserted = 0;
        $updated  = 0;

        foreach ($templates as $tpl) {
            $existing = DB::table('wa_notification_templates')->where('event', $tpl['event'])->first();
            $payload = array_merge($tpl, [
                'is_active'  => true,
                'updated_at' => $now,
            ]);
            if ($existing) {
                // Sudah ada → JANGAN overwrite body kalau admin udah sempat customize.
                // Cuma update name + auto_send (metadata) supaya konsisten.
                DB::table('wa_notification_templates')->where('event', $tpl['event'])->update([
                    'name'      => $tpl['name'],
                    'auto_send' => $tpl['auto_send'],
                    'updated_at'=> $now,
                ]);
                $updated++;
            } else {
                $payload['created_at'] = $now;
                DB::table('wa_notification_templates')->insert($payload);
                $inserted++;
            }
        }

        $this->command->info("✓ WaBlastTemplateSeeder: {$inserted} template baru, {$updated} di-skip (sudah ada, name diperbarui).");
    }
}
