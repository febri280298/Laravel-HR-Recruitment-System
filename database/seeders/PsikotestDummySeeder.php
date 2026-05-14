<?php

namespace Database\Seeders;

use App\Models\PsikotestPackage;
use App\Models\PsikotestQuestion;
use Illuminate\Database\Seeder;

/**
 * Seed 3 paket psikotes dummy beserta soal-soalnya:
 * 1. Tes Kemampuan Umum — Staff Office (15 soal, intelligence)
 * 2. Tes Dasar — Operator & Produksi (12 soal, logic, level non-staff)
 * 3. Tes Kepribadian Singkat (10 soal, personality, untuk semua tipe)
 *
 * Idempotent: pakai firstOrCreate untuk paket, dan skip seed soal kalau
 * paket sudah punya soal (supaya bisa run berulang tanpa duplikasi).
 */
class PsikotestDummySeeder extends Seeder
{
    public function run(): void
    {
        $this->seedStaffPackage();
        $this->seedNonStaffPackage();
        $this->seedPersonalityPackage();

        $this->command->info('✓ PsikotestDummySeeder selesai. Cek admin → Psikotest untuk verifikasi.');
    }

    // ═══════════════════════════════════════════════════════════════════
    // PAKET 1 — STAFF OFFICE (intelligence + logika + numerik)
    // ═══════════════════════════════════════════════════════════════════
    protected function seedStaffPackage(): void
    {
        $pkg = PsikotestPackage::firstOrCreate(
            ['title' => 'Tes Kemampuan Umum — Staff Office'],
            [
                'description'         => 'Tes kemampuan kognitif dasar untuk posisi staff: logika, numerik, verbal, dan analisis. Durasi 60 menit. Minimal lulus 65%.',
                'category'            => 'intelligence',
                'position_type'       => 'staff',
                'duration_minutes'    => 60,
                'passing_score'       => 65,
                'randomize_questions' => true,
                'is_active'           => true,
            ]
        );

        if ($pkg->questions()->count() > 0) {
            $this->command->warn("Paket \"{$pkg->title}\" sudah punya soal — skip.");
            return;
        }

        $questions = [
            // ── Deret angka ──
            ['q' => 'Tentukan angka selanjutnya dari deret: 2, 4, 8, 16, 32, ...', 'opt' => ['A'=>'48','B'=>'64','C'=>'36','D'=>'128'], 'ans' => 'B'],
            ['q' => 'Tentukan angka selanjutnya dari deret: 3, 6, 11, 18, 27, ...', 'opt' => ['A'=>'36','B'=>'38','C'=>'40','D'=>'35'], 'ans' => 'B'],
            ['q' => 'Tentukan angka selanjutnya dari deret: 1, 1, 2, 3, 5, 8, ...', 'opt' => ['A'=>'11','B'=>'12','C'=>'13','D'=>'10'], 'ans' => 'C'],
            // ── Aritmatika ──
            ['q' => 'Sebuah barang dijual Rp 240.000 setelah diskon 20%. Berapa harga sebelum diskon?', 'opt' => ['A'=>'Rp 280.000','B'=>'Rp 288.000','C'=>'Rp 300.000','D'=>'Rp 320.000'], 'ans' => 'C'],
            ['q' => 'Jika 3 pekerja menyelesaikan tugas dalam 12 hari, berapa hari yang dibutuhkan 4 pekerja dengan kecepatan sama?', 'opt' => ['A'=>'8 hari','B'=>'9 hari','C'=>'10 hari','D'=>'16 hari'], 'ans' => 'B'],
            ['q' => 'Berapakah 25% dari 480?', 'opt' => ['A'=>'100','B'=>'110','C'=>'120','D'=>'130'], 'ans' => 'C'],
            // ── Verbal ──
            ['q' => 'Sinonim dari kata "EFISIEN" adalah ...', 'opt' => ['A'=>'Cermat','B'=>'Hemat','C'=>'Tepat guna','D'=>'Cepat'], 'ans' => 'C'],
            ['q' => 'Antonim dari kata "OPTIMIS" adalah ...', 'opt' => ['A'=>'Realistis','B'=>'Pesimis','C'=>'Apatis','D'=>'Skeptis'], 'ans' => 'B'],
            ['q' => 'DOKTER : RUMAH SAKIT = GURU : ...', 'opt' => ['A'=>'Buku','B'=>'Murid','C'=>'Sekolah','D'=>'Pelajaran'], 'ans' => 'C'],
            // ── Logika ──
            ['q' => 'Semua karyawan harus memakai seragam. Andi adalah karyawan. Kesimpulan yang tepat:', 'opt' => ['A'=>'Andi mungkin pakai seragam','B'=>'Andi harus pakai seragam','C'=>'Andi tidak perlu seragam','D'=>'Andi pakai seragam jika diperintah'], 'ans' => 'B'],
            ['q' => 'Beberapa A adalah B. Semua B adalah C. Kesimpulan yang pasti benar:', 'opt' => ['A'=>'Beberapa A adalah C','B'=>'Semua A adalah C','C'=>'Tidak ada A yang C','D'=>'Semua C adalah A'], 'ans' => 'A'],
            // ── Numerik/aljabar ──
            ['q' => 'Jika 2x + 5 = 17, berapakah nilai x?', 'opt' => ['A'=>'5','B'=>'6','C'=>'7','D'=>'8'], 'ans' => 'B'],
            ['q' => 'Sebuah kantor memiliki 60 karyawan, 40% di antaranya adalah perempuan. Berapa jumlah karyawan laki-laki?', 'opt' => ['A'=>'24','B'=>'30','C'=>'36','D'=>'40'], 'ans' => 'C'],
            // ── Spasial/pola ──
            ['q' => 'Sebuah persegi panjang memiliki panjang 12 cm dan lebar 8 cm. Berapakah luasnya (cm²)?', 'opt' => ['A'=>'40','B'=>'48','C'=>'96','D'=>'120'], 'ans' => 'C'],
            ['q' => 'Manakah yang BUKAN termasuk kelompok: APEL, JERUK, MANGGA, KENTANG?', 'opt' => ['A'=>'Apel','B'=>'Jeruk','C'=>'Mangga','D'=>'Kentang'], 'ans' => 'D'],
        ];

        $this->insertQuestions($pkg, $questions, 5);
        $this->command->info("✓ Paket Staff: 15 soal di-seed → {$pkg->title}");
    }

    // ═══════════════════════════════════════════════════════════════════
    // PAKET 2 — OPERATOR & PRODUKSI (logika dasar, hitungan praktis)
    // ═══════════════════════════════════════════════════════════════════
    protected function seedNonStaffPackage(): void
    {
        $pkg = PsikotestPackage::firstOrCreate(
            ['title' => 'Tes Dasar — Operator & Produksi'],
            [
                'description'         => 'Tes kemampuan dasar untuk posisi operator dan produksi: hitungan ringan, pemahaman instruksi, dan kesadaran keselamatan kerja. Durasi 45 menit. Minimal lulus 55%.',
                'category'            => 'logic',
                'position_type'       => 'non_staff',
                'duration_minutes'    => 45,
                'passing_score'       => 55,
                'randomize_questions' => true,
                'is_active'           => true,
            ]
        );

        if ($pkg->questions()->count() > 0) {
            $this->command->warn("Paket \"{$pkg->title}\" sudah punya soal — skip.");
            return;
        }

        $questions = [
            // ── Hitungan dasar ──
            ['q' => 'Berapakah hasil dari 125 + 78?', 'opt' => ['A'=>'193','B'=>'203','C'=>'213','D'=>'183'], 'ans' => 'B'],
            ['q' => 'Berapakah hasil dari 240 ÷ 8?', 'opt' => ['A'=>'25','B'=>'28','C'=>'30','D'=>'32'], 'ans' => 'C'],
            ['q' => 'Sebuah box berisi 12 botol. Berapa botol dalam 8 box?', 'opt' => ['A'=>'80','B'=>'84','C'=>'96','D'=>'108'], 'ans' => 'C'],
            // ── Pemahaman produksi ──
            ['q' => 'Jika 1 mesin menghasilkan 50 produk per jam, berapa produk dihasilkan 4 mesin dalam 2 jam?', 'opt' => ['A'=>'200','B'=>'300','C'=>'400','D'=>'500'], 'ans' => 'C'],
            ['q' => 'Shift kerja dimulai pukul 07:00 dan berakhir pukul 15:30. Berapa jam total shift (dipotong istirahat 30 menit)?', 'opt' => ['A'=>'7 jam','B'=>'7,5 jam','C'=>'8 jam','D'=>'8,5 jam'], 'ans' => 'C'],
            ['q' => 'Target produksi 480 unit dalam 8 jam. Berapa unit yang harus dihasilkan per jam?', 'opt' => ['A'=>'50','B'=>'55','C'=>'60','D'=>'65'], 'ans' => 'C'],
            // ── Keselamatan kerja ──
            ['q' => 'Saat bekerja dengan mesin berputar, hal pertama yang harus dilakukan jika terjadi keadaan darurat adalah?', 'opt' => ['A'=>'Melapor ke supervisor','B'=>'Menekan tombol emergency stop','C'=>'Menjauhkan tangan','D'=>'Mengganti shift'], 'ans' => 'B'],
            ['q' => 'APD (Alat Pelindung Diri) yang WAJIB dipakai di area produksi adalah ...', 'opt' => ['A'=>'Hanya sepatu safety','B'=>'Hanya helm','C'=>'Helm, sepatu safety, dan sarung tangan','D'=>'Cukup seragam kerja'], 'ans' => 'C'],
            ['q' => 'Jika menemukan barang rusak di line produksi, tindakan yang benar adalah?', 'opt' => ['A'=>'Membuangnya diam-diam','B'=>'Memisahkan dan lapor ke QC/supervisor','C'=>'Memperbaiki sendiri','D'=>'Mengabaikan dan lanjut bekerja'], 'ans' => 'B'],
            // ── Pola sederhana ──
            ['q' => 'Lanjutkan pola: ◯ ◼ ◯ ◼ ◯ ...', 'opt' => ['A'=>'◯','B'=>'◼','C'=>'△','D'=>'✕'], 'ans' => 'B'],
            ['q' => 'Manakah yang berbeda dari kelompok: PALU, OBENG, KUNCI INGGRIS, BUKU?', 'opt' => ['A'=>'Palu','B'=>'Obeng','C'=>'Kunci Inggris','D'=>'Buku'], 'ans' => 'D'],
            // ── Membaca instruksi ──
            ['q' => 'Anda diminta mengambil 3 dus dari rak A dan 2 dus dari rak B. Total berapa dus yang Anda ambil?', 'opt' => ['A'=>'4 dus','B'=>'5 dus','C'=>'6 dus','D'=>'3 dus'], 'ans' => 'B'],
        ];

        $this->insertQuestions($pkg, $questions, 5);
        $this->command->info("✓ Paket Non-Staff: 12 soal di-seed → {$pkg->title}");
    }

    // ═══════════════════════════════════════════════════════════════════
    // PAKET 3 — PERSONALITY (untuk semua tipe, both)
    // ═══════════════════════════════════════════════════════════════════
    protected function seedPersonalityPackage(): void
    {
        $pkg = PsikotestPackage::firstOrCreate(
            ['title' => 'Tes Kepribadian Singkat'],
            [
                'description'         => 'Asesmen kepribadian untuk melihat kecocokan kandidat dengan budaya kerja: integritas, kerja sama tim, tanggung jawab, dan ketahanan kerja. Durasi 20 menit.',
                'category'            => 'personality',
                'position_type'       => 'both',
                'duration_minutes'    => 20,
                'passing_score'       => 60,
                'randomize_questions' => false,
                'is_active'           => true,
            ]
        );

        if ($pkg->questions()->count() > 0) {
            $this->command->warn("Paket \"{$pkg->title}\" sudah punya soal — skip.");
            return;
        }

        // Untuk personality, 'correct_answer' = jawaban yang dianggap "ideal"
        // (B atau C biasanya = kerja sama / tanggung jawab). Bukan benar/salah mutlak.
        $questions = [
            ['q' => 'Ketika rekan kerja melakukan kesalahan yang merugikan tim, sikap Anda adalah?',
             'opt' => ['A'=>'Melaporkan langsung ke atasan tanpa bicara dulu dengan yang bersangkutan','B'=>'Membicarakan secara baik-baik dengan rekan kerja terlebih dahulu','C'=>'Mendiamkan saja agar tidak terjadi konflik','D'=>'Membicarakan ke rekan lain agar semua tahu'], 'ans' => 'B'],

            ['q' => 'Anda diberi deadline pekerjaan yang terasa sulit dipenuhi. Yang Anda lakukan?',
             'opt' => ['A'=>'Berusaha keras sampai larut malam tanpa komunikasi','B'=>'Mundur dan menyerahkan ke orang lain','C'=>'Komunikasi ke atasan, prioritaskan tugas, dan bekerja efisien','D'=>'Mengeluh ke rekan kerja'], 'ans' => 'C'],

            ['q' => 'Saat Anda tidak setuju dengan keputusan atasan, sikap Anda?',
             'opt' => ['A'=>'Diam dan mengikuti meskipun tidak setuju','B'=>'Menyampaikan pendapat dengan sopan dan profesional, lalu menghormati keputusan akhir','C'=>'Menolak terang-terangan','D'=>'Membicarakan keberatan ke rekan kerja lain'], 'ans' => 'B'],

            ['q' => 'Jika ada kesempatan promosi tetapi Anda harus pindah kota, sikap Anda?',
             'opt' => ['A'=>'Langsung menolak tanpa pertimbangan','B'=>'Mempertimbangkan matang antara karir dan keluarga, lalu mengambil keputusan dewasa','C'=>'Langsung menerima tanpa pikir panjang','D'=>'Meminta gaji jauh lebih tinggi sebagai syarat'], 'ans' => 'B'],

            ['q' => 'Saat tugas selesai lebih cepat dari deadline, Anda?',
             'opt' => ['A'=>'Beristirahat dan bermain HP','B'=>'Pulang lebih awal','C'=>'Membantu rekan atau memulai tugas berikutnya','D'=>'Berpura-pura masih sibuk'], 'ans' => 'C'],

            ['q' => 'Anda menemukan kelemahan dalam SOP perusahaan. Yang Anda lakukan?',
             'opt' => ['A'=>'Diam karena merasa bukan kewajiban','B'=>'Menyampaikan secara konstruktif ke atasan dengan usulan perbaikan','C'=>'Mengeluh ke rekan kerja saja','D'=>'Mengabaikan SOP karena lemah'], 'ans' => 'B'],

            ['q' => 'Bagaimana Anda menyikapi feedback negatif dari atasan?',
             'opt' => ['A'=>'Marah dan defensif','B'=>'Diam tapi merasa kecewa berlarut-larut','C'=>'Menerima dengan terbuka, menanyakan area perbaikan, lalu memperbaiki','D'=>'Pura-pura terima tapi tidak berubah'], 'ans' => 'C'],

            ['q' => 'Anda dipercaya menyimpan informasi rahasia perusahaan. Sikap Anda?',
             'opt' => ['A'=>'Berbagi dengan keluarga dekat saja','B'=>'Menjaga sepenuhnya, tidak membagi ke siapapun yang tidak berwenang','C'=>'Membagi ke teman dekat asal tidak menyebar','D'=>'Sharing ke rekan kantor sebatas tim sendiri'], 'ans' => 'B'],

            ['q' => 'Saat menghadapi tekanan kerja tinggi, Anda lebih memilih?',
             'opt' => ['A'=>'Menyimpannya sendiri','B'=>'Mengeluh terbuka di media sosial','C'=>'Mengatur prioritas, istirahat cukup, dan komunikasi dengan tim','D'=>'Resign dan cari kerja baru'], 'ans' => 'C'],

            ['q' => 'Anda diminta mengerjakan tugas yang bukan bidang utama Anda. Reaksi Anda?',
             'opt' => ['A'=>'Menolak karena bukan jobdesk','B'=>'Menerima sebagai kesempatan belajar dan menyelesaikan dengan baik','C'=>'Menerima tapi mengerjakan asal-asalan','D'=>'Mengoper ke orang lain diam-diam'], 'ans' => 'B'],
        ];

        $this->insertQuestions($pkg, $questions, 10);
        $this->command->info("✓ Paket Personality: 10 soal di-seed → {$pkg->title}");
    }

    /**
     * Helper insert soal — mapping schema $fillable PsikotestQuestion.
     */
    protected function insertQuestions(PsikotestPackage $pkg, array $questions, int $pointsEach): void
    {
        foreach ($questions as $i => $row) {
            PsikotestQuestion::create([
                'package_id'     => $pkg->id,
                'question'       => $row['q'],
                'type'           => 'multiple_choice',
                'options'        => $row['opt'],
                'correct_answer' => $row['ans'],
                'points'         => $pointsEach,
                'order'          => $i + 1,
            ]);
        }
    }
}
