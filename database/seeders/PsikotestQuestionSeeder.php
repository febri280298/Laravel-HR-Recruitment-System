<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PsikotestPackage;
use App\Models\PsikotestQuestion;

class PsikotestQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $package = PsikotestPackage::where('status', 'active')->first();
        if (! $package) {
            $this->command->error('Tidak ada paket psikotest aktif. Buat dulu di admin.');
            return;
        }

        $existing = $package->questions()->count();
        if ($existing >= 20) {
            $this->command->warn("Paket \"{$package->title}\" sudah punya {$existing} soal. Skip.");
            return;
        }

        $questions = [
            // ═══ DERET ANGKA (6 soal) ═══════════════════════════
            [
                'question' => 'Tentukan angka selanjutnya dari deret: 2, 4, 8, 16, 32, ...',
                'type'     => 'multiple_choice',
                'options'  => ['A' => '48', 'B' => '64', 'C' => '36', 'D' => '128'],
                'correct'  => 'B',
                'points'   => 5,
            ],
            [
                'question' => 'Tentukan angka selanjutnya dari deret: 3, 6, 11, 18, 27, ...',
                'type'     => 'multiple_choice',
                'options'  => ['A' => '36', 'B' => '38', 'C' => '40', 'D' => '35'],
                'correct'  => 'B',
                'points'   => 5,
            ],
            [
                'question' => 'Tentukan angka selanjutnya dari deret: 1, 1, 2, 3, 5, 8, ...',
                'type'     => 'multiple_choice',
                'options'  => ['A' => '11', 'B' => '12', 'C' => '13', 'D' => '10'],
                'correct'  => 'C',
                'points'   => 5,
            ],
            [
                'question' => 'Tentukan angka selanjutnya dari deret: 5, 10, 20, 40, ...',
                'type'     => 'multiple_choice',
                'options'  => ['A' => '60', 'B' => '70', 'C' => '80', 'D' => '50'],
                'correct'  => 'C',
                'points'   => 5,
            ],
            [
                'question' => 'Tentukan angka selanjutnya dari deret: 100, 95, 85, 70, 50, ...',
                'type'     => 'multiple_choice',
                'options'  => ['A' => '30', 'B' => '25', 'C' => '20', 'D' => '35'],
                'correct'  => 'B',
                'points'   => 5,
            ],
            [
                'question' => 'Tentukan angka selanjutnya dari deret: 2, 6, 18, 54, ...',
                'type'     => 'multiple_choice',
                'options'  => ['A' => '108', 'B' => '162', 'C' => '72', 'D' => '216'],
                'correct'  => 'B',
                'points'   => 5,
            ],

            // ═══ LOGIKA & PENALARAN (6 soal) ═══════════════════
            [
                'question' => 'Semua burung memiliki sayap. Pinguin adalah burung. Maka:',
                'type'     => 'multiple_choice',
                'options'  => [
                    'A' => 'Pinguin bisa terbang',
                    'B' => 'Pinguin memiliki sayap',
                    'C' => 'Pinguin bukan burung',
                    'D' => 'Tidak dapat disimpulkan',
                ],
                'correct'  => 'B',
                'points'   => 5,
            ],
            [
                'question' => 'Jika hujan, maka jalanan basah. Jalanan tidak basah. Maka:',
                'type'     => 'multiple_choice',
                'options'  => [
                    'A' => 'Sedang hujan',
                    'B' => 'Tidak sedang hujan',
                    'C' => 'Mungkin hujan',
                    'D' => 'Jalanan rusak',
                ],
                'correct'  => 'B',
                'points'   => 5,
            ],
            [
                'question' => 'Ali lebih tinggi dari Budi. Budi lebih tinggi dari Citra. Siapa yang paling pendek?',
                'type'     => 'multiple_choice',
                'options'  => ['A' => 'Ali', 'B' => 'Budi', 'C' => 'Citra', 'D' => 'Tidak bisa ditentukan'],
                'correct'  => 'C',
                'points'   => 5,
            ],
            [
                'question' => 'Dalam sebuah antrian, Dina berada di posisi ke-5 dari depan dan ke-8 dari belakang. Berapa jumlah orang dalam antrian?',
                'type'     => 'multiple_choice',
                'options'  => ['A' => '12', 'B' => '13', 'C' => '11', 'D' => '14'],
                'correct'  => 'A',
                'points'   => 5,
            ],
            [
                'question' => 'Pernyataan: "Tidak semua karyawan datang terlambat" sama artinya dengan:',
                'type'     => 'multiple_choice',
                'options'  => [
                    'A' => 'Semua karyawan datang tepat waktu',
                    'B' => 'Ada karyawan yang datang tepat waktu',
                    'C' => 'Tidak ada karyawan yang datang tepat waktu',
                    'D' => 'Semua karyawan datang terlambat',
                ],
                'correct'  => 'B',
                'points'   => 5,
            ],
            [
                'question' => 'Jika A = 1, B = 2, C = 3, ... Z = 26, berapa nilai dari kata "CAB"?',
                'type'     => 'multiple_choice',
                'options'  => ['A' => '5', 'B' => '6', 'C' => '7', 'D' => '8'],
                'correct'  => 'B',
                'points'   => 5,
            ],

            // ═══ NUMERIK / HITUNG (4 soal) ═══════════════════
            [
                'question' => 'Jika harga sebuah barang Rp 80.000 dan mendapat diskon 25%, berapa yang harus dibayar?',
                'type'     => 'multiple_choice',
                'options'  => ['A' => 'Rp 55.000', 'B' => 'Rp 60.000', 'C' => 'Rp 65.000', 'D' => 'Rp 70.000'],
                'correct'  => 'B',
                'points'   => 5,
            ],
            [
                'question' => 'Sebuah tangki air berisi 500 liter. Jika setiap hari dipakai 35 liter, berapa hari tangki akan kosong?',
                'type'     => 'multiple_choice',
                'options'  => ['A' => '12 hari', 'B' => '13 hari', 'C' => '14 hari', 'D' => '15 hari'],
                'correct'  => 'C',
                'points'   => 5,
            ],
            [
                'question' => 'Rata-rata nilai 5 orang siswa adalah 78. Jika seorang siswa baru bergabung dengan nilai 90, berapa rata-rata baru?',
                'type'     => 'multiple_choice',
                'options'  => ['A' => '78', 'B' => '80', 'C' => '82', 'D' => '84'],
                'correct'  => 'B',
                'points'   => 5,
            ],
            [
                'question' => 'Sebuah mobil menempuh 240 km dalam 3 jam. Berapa kecepatan rata-rata mobil tersebut?',
                'type'     => 'multiple_choice',
                'options'  => ['A' => '60 km/jam', 'B' => '70 km/jam', 'C' => '80 km/jam', 'D' => '90 km/jam'],
                'correct'  => 'C',
                'points'   => 5,
            ],

            // ═══ BENAR / SALAH (4 soal) ═══════════════════════
            [
                'question' => 'Indonesia terletak di garis khatulistiwa sehingga memiliki 2 musim: hujan dan kemarau.',
                'type'     => 'true_false',
                'options'  => ['A' => 'Benar', 'B' => 'Salah'],
                'correct'  => 'Benar',
                'points'   => 5,
            ],
            [
                'question' => 'Hasil dari 15 × 15 adalah 215.',
                'type'     => 'true_false',
                'options'  => ['A' => 'Benar', 'B' => 'Salah'],
                'correct'  => 'Salah',
                'points'   => 5,
            ],
            [
                'question' => 'Matahari terbit dari arah barat dan tenggelam di arah timur.',
                'type'     => 'true_false',
                'options'  => ['A' => 'Benar', 'B' => 'Salah'],
                'correct'  => 'Salah',
                'points'   => 5,
            ],
            [
                'question' => 'Dalam segitiga, jumlah ketiga sudutnya selalu 180 derajat.',
                'type'     => 'true_false',
                'options'  => ['A' => 'Benar', 'B' => 'Salah'],
                'correct'  => 'Benar',
                'points'   => 5,
            ],
        ];

        $order = $existing + 1;
        $created = 0;

        foreach ($questions as $q) {
            PsikotestQuestion::create([
                'package_id'     => $package->id,
                'question'       => $q['question'],
                'type'           => $q['type'],
                'options'        => $q['options'],
                'correct_answer' => $q['correct'],
                'points'         => $q['points'],
                'order'          => $order++,
            ]);
            $created++;
        }

        $this->command->info("Paket: {$package->title} (ID #{$package->id})");
        $this->command->info("Soal ditambahkan: {$created}");
        $this->command->info("Total soal sekarang: " . $package->questions()->count());
        $this->command->info("Passing score: {$package->passing_score}%");
        $this->command->info("Durasi: {$package->duration_minutes} menit");
        $this->command->info("Total poin: " . $package->questions()->sum('points'));
    }
}
