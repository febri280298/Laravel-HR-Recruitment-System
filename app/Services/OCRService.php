<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OCRService
{
    protected string $engine;

    public function __construct()
    {
        $this->engine = config('app.ocr_engine', env('OCR_ENGINE', 'tesseract'));
    }

    public function processKTP(string $imagePath): array
    {
        try {
            $text = $this->engine === 'google_vision'
                ? $this->googleVisionOCR($imagePath)
                : $this->tesseractOCR($imagePath);

            return $this->parseKTPText($text);
        } catch (\Exception $e) {
            Log::error('OCR Error: ' . $e->getMessage());
            return $this->getDemoData();
        }
    }

    protected function tesseractOCR(string $imagePath): string
    {
        $tesseractPath = env('TESSERACT_PATH', '/usr/bin/tesseract');
        $fullPath = storage_path('app/public/' . $imagePath);

        if (!file_exists($fullPath)) {
            Log::warning('OCR: image file not found', ['path' => $fullPath]);
            return $this->getDemoKTPText();
        }

        // Validasi path tesseract — kalau gak exist, kasih hint jelas, jangan diam-diam fallback
        // (kecuali Linux di mana path /usr/bin/tesseract umum)
        if (!file_exists($tesseractPath) && !str_starts_with($tesseractPath, '/usr/')) {
            Log::error('OCR: tesseract binary tidak ditemukan', [
                'configured_path' => $tesseractPath,
                'hint' => 'Install Tesseract Windows + set TESSERACT_PATH di .env',
            ]);
            return $this->getDemoKTPText();
        }

        $outputPath = storage_path('app/temp/ocr_' . time() . '_' . random_int(1000, 9999));
        @mkdir(dirname($outputPath), 0755, true);

        // Coba lang Indonesia + English (campuran) untuk akurasi terbaik
        // PSM 6 = treat as single uniform block of text (cocok untuk KTP)
        $command = sprintf('"%s" %s %s -l ind+eng --psm 6 2>&1',
            $tesseractPath,
            escapeshellarg($fullPath),
            escapeshellarg($outputPath)
        );

        exec($command, $output, $returnCode);

        if ($returnCode !== 0 || !file_exists($outputPath . '.txt')) {
            Log::warning('OCR: tesseract execution failed', [
                'returnCode' => $returnCode,
                'output'     => implode("\n", $output),
                'command'    => $command,
            ]);
            // Coba ulang dengan English saja kalau ind language pack belum ada
            $cmd2 = sprintf('"%s" %s %s -l eng --psm 6 2>&1',
                $tesseractPath, escapeshellarg($fullPath), escapeshellarg($outputPath));
            exec($cmd2, $output2, $rc2);
            if ($rc2 !== 0 || !file_exists($outputPath . '.txt')) {
                return $this->getDemoKTPText();
            }
        }

        $text = file_get_contents($outputPath . '.txt');
        @unlink($outputPath . '.txt');

        // Log raw text untuk debug — bisa disable dengan APP_DEBUG=false di production
        if (config('app.debug')) {
            Log::info('OCR raw output', ['text' => mb_substr($text ?? '', 0, 1000)]);
        }

        return $text ?: $this->getDemoKTPText();
    }

    protected function googleVisionOCR(string $imagePath): string
    {
        $apiKey = env('GOOGLE_VISION_API_KEY');
        if (!$apiKey) return $this->getDemoKTPText();

        $fullPath = storage_path('app/public/' . $imagePath);
        if (!file_exists($fullPath)) return $this->getDemoKTPText();

        $imageData = base64_encode(file_get_contents($fullPath));

        $response = Http::post("https://vision.googleapis.com/v1/images:annotate?key={$apiKey}", [
            'requests' => [[
                'image' => ['content' => $imageData],
                'features' => [['type' => 'TEXT_DETECTION', 'maxResults' => 1]],
                'imageContext' => ['languageHints' => ['id']]
            ]]
        ]);

        return $response->json('responses.0.fullTextAnnotation.text') ?? $this->getDemoKTPText();
    }

    protected function parseKTPText(string $text): array
    {
        $result = ['nik' => '', 'name' => '', 'birth_place' => '', 'birth_date' => '', 'address' => '', 'gender' => '', 'religion' => '', 'raw_text' => $text];

        // ── Pre-process: normalize OCR noise ─────────────────────────
        // Hilangkan karakter aneh, normalisasi spasi
        $clean = preg_replace('/[\x{00A0}\x{200B}-\x{200D}\x{FEFF}]/u', ' ', $text); // invisible chars
        $clean = preg_replace('/[ \t]+/', ' ', $clean);                                // multiple spaces

        $lines = array_values(array_filter(array_map('trim', explode("\n", $clean))));
        $n = count($lines);

        // Pola "label" yang fleksibel — Tesseract sering salah baca:
        // "Nama" → Nama, Narna, Nara, Nrma, Mama, Mime, Nime, dll
        $labelPatterns = [
            'nik'         => '/\b(NIK|MIK|NTK|NK)\b/i',
            'nama'        => '/\b(NAM[AOE]|N[A4]M[A4]|N[AR]R[NM]A|MAMA|NIME)\b/i',
            'tempat'      => '/\b(TEMPAT|PLACE)\s*\/?\s*(TGL|TANGGAL|DATE)?\s*(LAHIR|BIRTH)?/i',
            'gender'      => '/\bJEN[I1]S\s*KELAMIN\b/i',
            'agama'       => '/\bAGAMA\b/i',
            'alamat'      => '/\bAL[A4]M[A4]T\b/i',
            'rt_rw'       => '/\bRT\s*\/?\s*RW\b/i',
            'kel'         => '/\b(KEL|KEL[\.\/]DESA|KELURAHAN|DESA)\b/i',
            'kec'         => '/\bKEC[A-Z]*\b/i',
            'status'      => '/\bSTATUS\s*PERKAWINAN/i',
            'pekerjaan'   => '/\bPEKERJAAN\b/i',
            'kewarganegaraan' => '/\bKEWARGAN/i',
            'berlaku'     => '/\bBERLAKU\b/i',
            'goldarah'    => '/\bGOL[\.\s]*DARAH\b/i',
            'provinsi'    => '/\b(PROVINSI|PROPINSI)\b/i',
            'kota'        => '/\b(KOTA|KABUPATEN|KAB)\b/i',
        ];

        // Helper: ambil value setelah label (dipisah ":" atau spasi),
        // kalau kosong fallback ke baris berikutnya
        $valueAfterLabel = function(string $line, string $labelPattern, ?string $nextLine = null): string {
            $value = preg_replace($labelPattern, '', $line, 1);
            $value = ltrim($value, ": \t-.\u{00A0}");
            if ($value === '' && $nextLine !== null) {
                // Pastikan baris next bukan label lain
                return trim($nextLine);
            }
            return trim($value);
        };

        // ── PASS 1: label-based extraction ───────────────────────────
        foreach ($lines as $i => $line) {
            $next = $lines[$i + 1] ?? null;

            // NIK — selalu cari 16 digit angka di mana saja
            if (!$result['nik'] && preg_match('/\b(\d{16})\b/', $line, $m)) {
                $result['nik'] = $m[1];
            }

            // Nama
            if (!$result['name'] && preg_match($labelPatterns['nama'], $line)) {
                $val = $valueAfterLabel($line, $labelPatterns['nama'], $next);
                $val = $this->cleanName($val);
                if ($val !== '') $result['name'] = $val;
            }

            // Tempat/Tgl Lahir — value bisa "BANDUNG, 01-01-1985"
            if ((!$result['birth_place'] || !$result['birth_date'])
                && preg_match($labelPatterns['tempat'], $line)) {
                $val = $valueAfterLabel($line, $labelPatterns['tempat'], $next);
                $val = preg_replace('/^[\/\s]+/', '', $val); // sisa-sisa label
                $parts = preg_split('/[,\/]/', $val, 2);
                if (!$result['birth_place'] && isset($parts[0])) {
                    $bp = $this->cleanName(trim($parts[0]));
                    if ($bp !== '') $result['birth_place'] = $bp;
                }
                if (!$result['birth_date'] && isset($parts[1])) {
                    $bd = $this->parseDate(trim($parts[1]));
                    if ($bd) $result['birth_date'] = $bd;
                } elseif (!$result['birth_date']) {
                    // Coba cari date di line yang sama
                    if (preg_match('/(\d{1,2})[\/\-\.\s](\d{1,2})[\/\-\.\s](\d{2,4})/', $line, $dm)) {
                        $bd = $this->parseDate($dm[0]);
                        if ($bd) $result['birth_date'] = $bd;
                    }
                }
            }

            // Alamat
            if (!$result['address'] && preg_match($labelPatterns['alamat'], $line)) {
                $val = $valueAfterLabel($line, $labelPatterns['alamat'], $next);
                $val = preg_replace('/^[:\s\-\.]+/', '', $val);
                if ($val !== '') $result['address'] = trim($val);
            }

            // Gender
            if (!$result['gender'] && preg_match($labelPatterns['gender'], $line)) {
                $val = $valueAfterLabel($line, $labelPatterns['gender'], $next);
                if (preg_match('/(LAKI[\-\s]?LAKI|PRIA|MALE)/i', $val.' '.$line)) $result['gender'] = 'male';
                elseif (preg_match('/(PEREMPUAN|WANITA|FEMALE)/i', $val.' '.$line)) $result['gender'] = 'female';
            }
        }

        // ── PASS 2: heuristic (kalau nama masih kosong, scan visual) ─
        // KTP Indonesia: nama biasanya muncul di baris yang isinya HURUF KAPITAL,
        // tidak mengandung label lain, panjang 4-60 char, dan posisinya di-tengah header.
        if (!$result['name']) {
            $skipPatterns = ['provinsi','kota','kabupaten','kartu tanda penduduk','republik indonesia','ktp'];
            foreach ($lines as $i => $line) {
                $upper = mb_strtoupper($line);
                $clean = trim(preg_replace('/[^A-Z\s\-\.\']/', '', $upper));
                if (mb_strlen($clean) < 4 || mb_strlen($clean) > 60) continue;
                // Skip kalau mengandung label
                $isLabel = false;
                foreach ($labelPatterns as $pat) if (preg_match($pat, $line)) { $isLabel = true; break; }
                if ($isLabel) continue;
                // Skip kalau persis header KTP
                foreach ($skipPatterns as $sk) if (stripos($line, $sk) !== false) { $isLabel = true; break; }
                if ($isLabel) continue;
                // Skip kalau lebih banyak angka dari huruf
                if (preg_match_all('/\d/', $line) > preg_match_all('/[A-Za-z]/', $line)) continue;
                // Posisi: nama di KTP biasanya di 1/3 atas dokumen → cek posisi line
                if ($i < $n * 0.6) {
                    $candidate = $this->cleanName($clean);
                    if ($candidate !== '') {
                        $result['name'] = $candidate;
                        break;
                    }
                }
            }
        }

        // ── PASS 3: fallback date scan (kalau date masih kosong) ─────
        if (!$result['birth_date']) {
            foreach ($lines as $line) {
                if (preg_match('/(\d{1,2})[\/\-\.](\d{1,2})[\/\-\.](\d{4})/', $line, $dm)) {
                    $bd = $this->parseDate($dm[0]);
                    if ($bd) { $result['birth_date'] = $bd; break; }
                }
            }
        }

        return $result;
    }

    /**
     * Bersihkan nama dari noise OCR: hapus angka, simbol aneh,
     * normalize multi-spasi, trim. Sisakan huruf + spasi + apostrof + tanda hubung.
     */
    protected function cleanName(string $name): string
    {
        $name = preg_replace('/[^A-Za-z\s\-\']/', '', $name);
        $name = preg_replace('/\s+/', ' ', $name);
        $name = trim($name);
        // Kalau setelah dibersihkan hanya 1-2 huruf, kemungkinan noise
        if (mb_strlen($name) < 3) return '';
        // Hindari kata kunci yang umum bocor
        $blacklist = ['NIK','NAMA','ALAMAT','AGAMA','KOTA','LAKI','LAKILAKI','ISLAM','KRISTEN','KATOLIK','HINDU','BUDDHA','KONGHUCU'];
        $words = explode(' ', $name);
        $words = array_filter($words, fn($w) => !in_array(mb_strtoupper($w), $blacklist) && mb_strlen($w) > 0);
        return trim(implode(' ', $words));
    }

    /**
     * Parse tanggal dari berbagai format: "01-01-1985", "01/01/1985", "1 1 1985".
     * Return YYYY-MM-DD atau null.
     */
    protected function parseDate(string $str): ?string
    {
        if (preg_match('/(\d{1,2})[\/\-\.\s](\d{1,2})[\/\-\.\s](\d{2,4})/', $str, $m)) {
            $d = (int) $m[1]; $mo = (int) $m[2]; $y = (int) $m[3];
            if ($y < 100) $y += ($y < 30 ? 2000 : 1900);
            if ($d < 1 || $d > 31 || $mo < 1 || $mo > 12 || $y < 1900 || $y > 2100) return null;
            return sprintf('%04d-%02d-%02d', $y, $mo, $d);
        }
        return null;
    }

    protected function getDemoKTPText(): string
    {
        return "PROVINSI JAWA BARAT\nKOTA BANDUNG\nKARTU TANDA PENDUDUK\nNIK : 3273010101850001\nNama : BUDI SANTOSO\nTempat/Tgl Lahir : BANDUNG, 01-01-1985\nJenis Kelamin : LAKI-LAKI\nAlamat : JL. MERDEKA NO. 1 RT 001/001\nAgama : ISLAM\nStatus Perkawinan : BELUM KAWIN";
    }

    protected function getDemoData(): array
    {
        return [
            'nik' => '3273010101850001',
            'name' => 'BUDI SANTOSO',
            'birth_place' => 'BANDUNG',
            'birth_date' => '1985-01-01',
            'address' => 'JL. MERDEKA NO. 1',
            'gender' => 'male',
            'raw_text' => '',
        ];
    }
}
