<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WaSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // ── MASTER SWITCH ──────────────────────────────────────
            [
                'key'   => 'wa_enabled',
                'value' => '0',          // default OFF sampai Super Admin aktifkan
                'label' => 'Aktifkan Modul WA Blast',
                'group' => 'general',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'wa_active_device_id',
                'value' => null,
                'label' => 'Device WhatsApp Aktif',
                'group' => 'general',
                'type'  => 'integer',
            ],

            // ── EVENT NON-STAFF ────────────────────────────────────
            [
                'key'   => 'event_ns_doc_screening_passed',
                'value' => '1',
                'label' => 'Lulus screening dokumen (Non-Staff)',
                'group' => 'event_nonstaff',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'event_ns_doc_screening_rejected',
                'value' => '1',
                'label' => 'Penolakan screening dokumen (Non-Staff)',
                'group' => 'event_nonstaff',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'event_ns_pre_interview_scheduled',
                'value' => '1',
                'label' => 'Undangan pre-interview HR (Non-Staff)',
                'group' => 'event_nonstaff',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'event_ns_interview_user_scheduled',
                'value' => '1',
                'label' => 'Undangan interview user (Non-Staff)',
                'group' => 'event_nonstaff',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'event_ns_psikotest_assigned',
                'value' => '1',
                'label' => 'Link psikotest CBT (Non-Staff)',
                'group' => 'event_nonstaff',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'event_ns_interview_hr_scheduled',
                'value' => '1',
                'label' => 'Undangan interview HR (Non-Staff)',
                'group' => 'event_nonstaff',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'event_ns_medical_scheduled',
                'value' => '1',
                'label' => 'Jadwal MCU (Non-Staff)',
                'group' => 'event_nonstaff',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'event_ns_contract_issued',
                'value' => '1',
                'label' => 'Kontrak diterbitkan / diterima (Non-Staff)',
                'group' => 'event_nonstaff',
                'type'  => 'boolean',
            ],

            // ── EVENT STAFF ────────────────────────────────────────
            [
                'key'   => 'event_st_screening_rejected',
                'value' => '1',
                'label' => 'Penolakan pre-screening (Staff)',
                'group' => 'event_staff',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'event_st_interview_hr_scheduled',
                'value' => '1',
                'label' => 'Undangan interview HR (Staff)',
                'group' => 'event_staff',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'event_st_interview_user_scheduled',
                'value' => '1',
                'label' => 'Undangan interview user (Staff)',
                'group' => 'event_staff',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'event_st_assessment_assigned',
                'value' => '1',
                'label' => 'Link assessment CBT (Staff)',
                'group' => 'event_staff',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'event_st_medical_scheduled',
                'value' => '1',
                'label' => 'Jadwal MCU (Staff)',
                'group' => 'event_staff',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'event_st_offering_sent',
                'value' => '1',
                'label' => 'Offering letter (Staff)',
                'group' => 'event_staff',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'event_st_contract_sign_request',
                'value' => '1',
                'label' => 'Link TTD kontrak online (Staff)',
                'group' => 'event_staff',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'event_st_hired',
                'value' => '1',
                'label' => 'Selamat bergabung / info onboarding (Staff)',
                'group' => 'event_staff',
                'type'  => 'boolean',
            ],

            // ── REMINDER OTOMATIS ──────────────────────────────────
            [
                'key'   => 'event_reminder_interview',
                'value' => '1',
                'label' => 'Reminder H-1 interview',
                'group' => 'event_reminder',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'event_reminder_medical',
                'value' => '1',
                'label' => 'Reminder H-1 MCU',
                'group' => 'event_reminder',
                'type'  => 'boolean',
            ],
            [
                'key'   => 'event_reminder_contract_sign',
                'value' => '1',
                'label' => 'Reminder deadline TTD kontrak',
                'group' => 'event_reminder',
                'type'  => 'boolean',
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('wa_settings')->updateOrInsert(
                ['key' => $setting['key']],
                array_merge($setting, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
