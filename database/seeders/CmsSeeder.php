<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\CmsContent;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // ── HERO ──
            ['key'=>'hero_title_1',      'section'=>'hero','type'=>'text',    'label'=>'Judul Hero (Baris 1)',      'value'=>'Rekrut Talenta Terbaik dengan','order'=>1],
            ['key'=>'hero_title_2',      'section'=>'hero','type'=>'text',    'label'=>'Judul Hero (Baris 2, warna)','value'=>'Kecerdasan Digital','order'=>2],
            ['key'=>'hero_subtitle',     'section'=>'hero','type'=>'textarea','label'=>'Subtitle Hero',             'value'=>'Platform rekrutmen modern dengan OCR KTP otomatis, algoritma ranking kandidat cerdas, dan dashboard analytics HR — semua dalam satu sistem terintegrasi.','order'=>3],
            ['key'=>'hero_btn_primary',  'section'=>'hero','type'=>'text',    'label'=>'Teks Tombol Utama',         'value'=>'Daftar Sekarang','order'=>4],
            ['key'=>'hero_btn_secondary','section'=>'hero','type'=>'text',    'label'=>'Teks Tombol Kedua',         'value'=>'Lihat Lowongan','order'=>5],

            // ── COMPANY ──
            ['key'=>'company_name',      'section'=>'company','type'=>'text', 'label'=>'Nama Perusahaan',           'value'=>'PT. RecruitSys Indonesia','order'=>1],
            ['key'=>'company_tagline',   'section'=>'company','type'=>'text', 'label'=>'Tagline / Slogan',          'value'=>'Recruitment Platform','order'=>2],
            ['key'=>'company_address',   'section'=>'company','type'=>'textarea','label'=>'Alamat Kantor',          'value'=>'Jl. HR. Rasuna Said No. 1, Jakarta Selatan 12950','order'=>3],
            ['key'=>'company_phone',     'section'=>'company','type'=>'text', 'label'=>'Nomor Telepon',             'value'=>'+62 21 5555 0000','order'=>4],
            ['key'=>'company_email',     'section'=>'company','type'=>'text', 'label'=>'Email Perusahaan',          'value'=>'hr@recruitsys.com','order'=>5],
            ['key'=>'company_instagram', 'section'=>'company','type'=>'url',  'label'=>'Instagram URL',             'value'=>'#','order'=>6],
            ['key'=>'company_linkedin',  'section'=>'company','type'=>'url',  'label'=>'LinkedIn URL',              'value'=>'#','order'=>7],
            ['key'=>'company_twitter',   'section'=>'company','type'=>'url',  'label'=>'Twitter/X URL',             'value'=>'#','order'=>8],

            // ── ABOUT ──
            ['key'=>'about_title',       'section'=>'about','type'=>'text',   'label'=>'Judul Tentang',             'value'=>'Platform Rekrutmen Cerdas untuk Bisnis Modern','order'=>1],
            ['key'=>'about_text',        'section'=>'about','type'=>'textarea','label'=>'Teks Tentang Kami',        'value'=>'RecruitSys hadir sebagai solusi rekrutmen digital yang menggabungkan teknologi OCR, kecerdasan buatan, dan analitik data untuk membantu tim HR menemukan kandidat terbaik dengan lebih efisien.','order'=>2],
            ['key'=>'about_stat_1_num',  'section'=>'about','type'=>'text',   'label'=>'Statistik 1 - Angka',       'value'=>'500+','order'=>3],
            ['key'=>'about_stat_1_label','section'=>'about','type'=>'text',   'label'=>'Statistik 1 - Label',       'value'=>'Kandidat Diproses','order'=>4],
            ['key'=>'about_stat_2_num',  'section'=>'about','type'=>'text',   'label'=>'Statistik 2 - Angka',       'value'=>'50+','order'=>5],
            ['key'=>'about_stat_2_label','section'=>'about','type'=>'text',   'label'=>'Statistik 2 - Label',       'value'=>'Posisi Terbuka','order'=>6],
            ['key'=>'about_stat_3_num',  'section'=>'about','type'=>'text',   'label'=>'Statistik 3 - Angka',       'value'=>'95%','order'=>7],
            ['key'=>'about_stat_3_label','section'=>'about','type'=>'text',   'label'=>'Statistik 3 - Label',       'value'=>'Kepuasan HR','order'=>8],

            // ── CTA ──
            ['key'=>'cta_title',         'section'=>'cta','type'=>'text',     'label'=>'Judul CTA',                 'value'=>'Siap Bergabung dengan Perusahaan Impianmu?','order'=>1],
            ['key'=>'cta_subtitle',      'section'=>'cta','type'=>'textarea', 'label'=>'Subtitle CTA',              'value'=>'Ribuan lowongan menanti. Daftarkan diri sekarang dan temukan karier terbaik dengan sistem rekrutmen digital kami.','order'=>2],
            ['key'=>'cta_btn_primary',   'section'=>'cta','type'=>'text',     'label'=>'Teks Tombol Utama CTA',     'value'=>'Mulai Sekarang — Gratis','order'=>3],
            ['key'=>'cta_btn_secondary', 'section'=>'cta','type'=>'text',     'label'=>'Teks Tombol Kedua CTA',     'value'=>'Lihat Semua Lowongan','order'=>4],

            // ── FOOTER ──
            ['key'=>'footer_about',      'section'=>'footer','type'=>'textarea','label'=>'Teks Footer (Tentang)',   'value'=>'Platform rekrutmen digital modern yang membantu perusahaan menemukan talenta terbaik dengan teknologi AI dan analitik data.','order'=>1],
            ['key'=>'footer_copyright',  'section'=>'footer','type'=>'text',  'label'=>'Teks Copyright',            'value'=>'© 2025 RecruitSys. All rights reserved.','order'=>2],
        ];

        foreach ($items as $item) {
            CmsContent::updateOrCreate(['key' => $item['key']], $item);
        }
    }
}
