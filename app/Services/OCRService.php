<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OCRService
{
    protected string $engine;
    protected ?string $googleApiKey;

    public function __construct()
    {
        // Prioritas: admin UI (system_settings) → .env → default
        // Admin bisa ganti engine + API key tanpa edit .env.
        $this->engine = $this->resolveSetting('ocr_engine', 'OCR_ENGINE', 'tesseract');
        $this->googleApiKey = $this->resolveSetting('google_vision_key', 'GOOGLE_VISION_API_KEY', null) ?: null;
    }

    protected function resolveSetting(string $dbKey, string $envKey, $default)
    {
        try {
            $val = \App\Models\SystemSetting::get($dbKey);
            if ($val !== null && $val !== '') return $val;
        } catch (\Throwable $e) {
            // DB unavailable — fall through to env
        }
        return env($envKey, $default);
    }

    public function processKTP(string $imagePath): array
    {
        try {
            [$text, $sourceOk] = $this->engine === 'google_vision'
                ? $this->googleVisionOCR($imagePath)
                : $this->tesseractOCR($imagePath);

            if (!$sourceOk) {
                return $this->emptyResult('OCR gagal — engine "' . $this->engine . '" tidak bisa membaca gambar. Isi data manual.');
            }
            $parsed = $this->parseKTPText($text);
            $parsed['success'] = !empty($parsed['nik']) || !empty($parsed['name']);
            if (!$parsed['success']) {
                $parsed['error'] = 'OCR berjalan tapi tidak menemukan field KTP. Coba foto lebih jelas atau isi manual.';
            }
            return $parsed;
        } catch (\Exception $e) {
            Log::error('OCR Error: ' . $e->getMessage());
            return $this->emptyResult('OCR error: ' . $e->getMessage());
        }
    }

    /**
     * Hasil kosong untuk failure mode — frontend bisa minta user isi manual,
     * bukan menampilkan demo data BUDI SANTOSO yang menyesatkan.
     */
    protected function emptyResult(string $errorMsg): array
    {
        return [
            'nik' => '', 'name' => '', 'birth_place' => '', 'birth_date' => '',
            'address' => '', 'gender' => '', 'religion' => '', 'raw_text' => '',
            'success' => false, 'error' => $errorMsg,
        ];
    }

    /**
     * @return array{0:string,1:bool} [raw_text, success_flag]
     */
    protected function tesseractOCR(string $imagePath): array
    {
        $tesseractPath = env('TESSERACT_PATH', '/usr/bin/tesseract');
        $fullPath = storage_path('app/public/' . $imagePath);

        if (!file_exists($fullPath)) {
            Log::warning('OCR: image file not found', ['path' => $fullPath]);
            return ['', false];
        }

        // Validasi path tesseract — kalau gak exist, kasih hint jelas, jangan diam-diam fallback
        // (kecuali Linux di mana path /usr/bin/tesseract umum)
        if (!file_exists($tesseractPath) && !str_starts_with($tesseractPath, '/usr/')) {
            Log::error('OCR: tesseract binary tidak ditemukan', [
                'configured_path' => $tesseractPath,
                'hint' => 'Install Tesseract Windows + set TESSERACT_PATH di .env, atau ganti engine ke google_vision di Admin Settings',
            ]);
            return ['', false];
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
                return ['', false];
            }
        }

        $text = file_get_contents($outputPath . '.txt');
        @unlink($outputPath . '.txt');

        // Log raw text untuk debug — bisa disable dengan APP_DEBUG=false di production
        if (config('app.debug')) {
            Log::info('OCR raw output', ['text' => mb_substr($text ?? '', 0, 1000)]);
        }

        return [$text ?: '', !empty($text)];
    }

    /**
     * @return array{0:string,1:bool} [raw_text, success_flag]
     */
    protected function googleVisionOCR(string $imagePath): array
    {
        if (!$this->googleApiKey) {
            Log::warning('OCR: Google Vision API key kosong. Set di Admin Settings (google_vision_key) atau .env (GOOGLE_VISION_API_KEY).');
            return ['', false];
        }

        $fullPath = storage_path('app/public/' . $imagePath);
        if (!file_exists($fullPath)) {
            Log::warning('OCR: image file not found', ['path' => $fullPath]);
            return ['', false];
        }

        $imageData = base64_encode(file_get_contents($fullPath));

        try {
            $response = Http::timeout(15)->post(
                "https://vision.googleapis.com/v1/images:annotate?key={$this->googleApiKey}",
                ['requests' => [[
                    'image' => ['content' => $imageData],
                    'features' => [['type' => 'TEXT_DETECTION', 'maxResults' => 1]],
                    'imageContext' => ['languageHints' => ['id']]
                ]]]
            );
        } catch (\Throwable $e) {
            Log::error('OCR: Google Vision request gagal', ['err' => $e->getMessage()]);
            return ['', false];
        }

        if (!$response->successful()) {
            Log::error('OCR: Google Vision response error', [
                'status' => $response->status(),
                'body'   => mb_substr($response->body(), 0, 500),
            ]);
            return ['', false];
        }

        $text = $response->json('responses.0.fullTextAnnotation.text');
        // Always log raw OCR output (truncated) untuk debugging parser.
        // Vision API berbayar, jadi tiap call layak di-trace.
        Log::info('OCR Google Vision raw output', ['text' => mb_substr($text ?? '', 0, 1000)]);
        return [$text ?? '', !empty($text)];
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

        // Helper: cek apakah suatu baris adalah label KTP (bukan value)
        $isLabelLine = function(string $line) use ($labelPatterns): bool {
            foreach ($labelPatterns as $pat) {
                if (preg_match($pat, $line)) return true;
            }
            return false;
        };

        // Helper: ambil value setelah label (dipisah ":" atau spasi),
        // kalau kosong fallback ke baris berikutnya — tapi SKIP kalau next line adalah label lain
        // (Google Vision sering output semua label dulu, baru semua value, atau campur)
        $valueAfterLabel = function(string $line, string $labelPattern, ?string $nextLine = null) use ($isLabelLine): string {
            $value = preg_replace($labelPattern, '', $line, 1);
            $value = ltrim($value, ": \t-.\u{00A0}");
            if ($value === '' && $nextLine !== null) {
                // Jangan ambil kalau next line ternyata label lain (mis: "Nama\nTempat/Tgl Lahir")
                if ($isLabelLine($nextLine)) return '';
                return trim($nextLine);
            }
            return trim($value);
        };

        // ── PASS 1: label-based extraction ───────────────────────────
        foreach ($lines as $i => $line) {
            $next = $lines[$i + 1] ?? null;

            // NIK — coba 3 strategi:
            // (a) 16 digit berurutan langsung di line
            // (b) line punya label NIK → strip non-digit, cari 16 digit
            // (c) line setelah label NIK punya 16 digit (Google Vision sering pisah baris)
            if (!$result['nik']) {
                if (preg_match('/\b(\d{16})\b/', $line, $m)) {
                    $result['nik'] = $m[1];
                } elseif (preg_match($labelPatterns['nik'], $line)) {
                    // Strip non-digit dari line ini, mungkin "NIK 3317 0128 0218 0001"
                    $stripped = preg_replace('/[^\d]/', '', $line);
                    if (preg_match('/(\d{16})/', $stripped, $m)) {
                        $result['nik'] = $m[1];
                    } elseif ($next !== null) {
                        // Atau NIK ada di baris berikutnya
                        $strippedNext = preg_replace('/[^\d]/', '', $next);
                        if (preg_match('/(\d{16})/', $strippedNext, $m)) {
                            $result['nik'] = $m[1];
                        }
                    }
                }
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

        // ── PASS 2: heuristic — scan untuk baris yang kemungkinan adalah nama
        // KTP Indonesia: nama selalu HURUF KAPITAL, 4-60 char, tidak ada label, tidak ada angka.
        // (Position check dihapus — Google Vision kadang output semua label dulu baru semua value)
        if (!$result['name']) {
            $skipPatterns = [
                'provinsi','propinsi','kota','kabupaten','kartu tanda penduduk','republik indonesia',
                'ktp','islam','kristen','katolik','hindu','buddha','konghucu','protestan',
                'laki-laki','perempuan','wni','wna','kawin','belum kawin','cerai',
                'pegawai','wiraswasta','karyawan','pelajar','mahasiswa','pensiunan',
                'seumur hidup','tidak ada','-','jepara','bandung','jakarta','surabaya',
            ];
            $candidateLines = [];
            foreach ($lines as $i => $line) {
                $upper = mb_strtoupper($line);
                $clean = trim(preg_replace('/[^A-Z\s\-\.\']/', '', $upper));
                if (mb_strlen($clean) < 4 || mb_strlen($clean) > 60) continue;
                // Skip kalau mengandung label
                $isLabel = false;
                foreach ($labelPatterns as $pat) if (preg_match($pat, $line)) { $isLabel = true; break; }
                if ($isLabel) continue;
                // Skip kalau persis header/footer KTP atau value umum yang bukan nama
                $isSkip = false;
                foreach ($skipPatterns as $sk) if (stripos($clean, $sk) !== false) { $isSkip = true; break; }
                if ($isSkip) continue;
                // Skip kalau lebih banyak angka dari huruf
                if (preg_match_all('/\d/', $line) > preg_match_all('/[A-Za-z]/', $line)) continue;
                // Skip kalau cuma 1 kata (nama umumnya 2+ kata, kecuali single name)
                $wordCount = count(array_filter(explode(' ', $clean), fn($w) => mb_strlen($w) >= 2));
                $candidateLines[] = ['line' => $line, 'clean' => $clean, 'index' => $i, 'words' => $wordCount];
            }
            // Pilih kandidat terbaik: lebih banyak kata = lebih mungkin nama
            usort($candidateLines, fn($a, $b) => $b['words'] - $a['words']);
            foreach ($candidateLines as $cand) {
                $candidate = $this->cleanName($cand['clean']);
                if ($candidate !== '') {
                    $result['name'] = $candidate;
                    break;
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

}
