<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * WaDriverService
 *
 * Driver WA yang bisa switch antara:
 *  - baileys  : gratis, self-hosted Node.js (untuk development)
 *  - fonnte   : berbayar, API siap pakai (untuk production)
 *  - wablas   : berbayar, lokal Indonesia (alternatif production)
 *  - log      : tidak kirim WA, hanya log ke storage/logs (untuk testing)
 *
 * Konfigurasi di .env:
 *  WA_DRIVER=baileys        # baileys | fonnte | wablas | log
 *
 *  # Baileys (Node.js local)
 *  BAILEYS_URL=http://localhost:3000
 *  BAILEYS_API_KEY=          # opsional, kalau pakai auth
 *
 *  # Fonnte (production)
 *  FONNTE_TOKEN=your_token_here
 *
 *  # WaBlas (production alternatif)
 *  WABLAS_TOKEN=your_token_here
 *  WABLAS_URL=https://console.wablas.com
 */
class WaDriverService
{
    /**
     * Kirim pesan WA ke satu nomor.
     *
     * @param string $phone   — nomor tujuan format 628xxx
     * @param string $message — isi pesan (sudah di-resolve variabel)
     * @return array ['success' => bool, 'message_id' => string|null, 'error' => string|null]
     */
    public function send(string $phone, string $message): array
    {
        // Baca driver dari database (WaSetting) — bisa diubah Super Admin dari UI
        // Fallback ke config/wa.php kalau belum ada di database
        $driver = \App\Models\WaSetting::get('wa_driver', config('wa.driver', 'log'));

        return match($driver) {
            'fonnte'  => $this->sendViaFonnte($phone, $message),
            'wablas'  => $this->sendViaWablas($phone, $message),
            'baileys' => $this->sendViaBaileys($phone, $message),
            default   => $this->sendViaLog($phone, $message),
        };
    }

    // ── DRIVER: Log (testing, tidak kirim WA) ────────────────────
    private function sendViaLog(string $phone, string $message): array
    {
        Log::channel('daily')->info("[WA-LOG] Simulasi kirim WA", [
            'phone'   => $phone,
            'message' => $message,
        ]);

        return [
            'success'    => true,
            'message_id' => 'log-' . uniqid(),
            'error'      => null,
        ];
    }

    // ── DRIVER: Baileys (Node.js self-hosted, gratis) ─────────────
    // Setup: https://github.com/WhiskeySockets/Baileys
    // Jalankan server Node.js: node server.js
    // Port default: 3000
    private function sendViaBaileys(string $phone, string $message): array
    {
        $url    = \App\Models\WaSetting::get('wa_driver_baileys_url', config('wa.baileys.url', 'http://localhost:3000'));
        $apiKey = \App\Models\WaSetting::get('wa_driver_baileys_api_key', config('wa.baileys.api_key', ''));

        try {
            $headers = ['Content-Type' => 'application/json'];
            if ($apiKey) $headers['Authorization'] = 'Bearer ' . $apiKey;

            $response = Http::withHeaders($headers)
                ->timeout(10)
                ->post("{$url}/send", [
                    'phone'   => $phone,
                    'message' => $message,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success'    => true,
                    'message_id' => $data['id'] ?? $data['messageId'] ?? null,
                    'error'      => null,
                ];
            }

            return [
                'success'    => false,
                'message_id' => null,
                'error'      => 'Baileys error: ' . $response->status() . ' — ' . $response->body(),
            ];

        } catch (\Exception $e) {
            return [
                'success'    => false,
                'message_id' => null,
                'error'      => 'Baileys tidak dapat dihubungi: ' . $e->getMessage(),
            ];
        }
    }

    // ── DRIVER: Fonnte (berbayar, production) ─────────────────────
    // Daftar: https://fonnte.com
    // Isi FONNTE_TOKEN di .env
    private function sendViaFonnte(string $phone, string $message): array
    {
        $token = \App\Models\WaSetting::get('wa_driver_fonnte_token', config('wa.fonnte.token', ''));

        if (!$token) {
            return ['success' => false, 'message_id' => null, 'error' => 'FONNTE_TOKEN belum diisi di .env'];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->timeout(15)->post('https://api.fonnte.com/send', [
                'target'  => $phone,
                'message' => $message,
                'typing'  => false,
                'delay'   => 2,
            ]);

            $data = $response->json();

            if ($response->successful() && ($data['status'] ?? false)) {
                return [
                    'success'    => true,
                    'message_id' => $data['id'] ?? null,
                    'error'      => null,
                ];
            }

            return [
                'success'    => false,
                'message_id' => null,
                'error'      => 'Fonnte error: ' . ($data['reason'] ?? $response->body()),
            ];

        } catch (\Exception $e) {
            return [
                'success'    => false,
                'message_id' => null,
                'error'      => 'Fonnte tidak dapat dihubungi: ' . $e->getMessage(),
            ];
        }
    }

    // ── DRIVER: WaBlas (berbayar, lokal Indonesia) ────────────────
    // Daftar: https://wablas.com
    // Isi WABLAS_TOKEN di .env
    private function sendViaWablas(string $phone, string $message): array
    {
        $token = \App\Models\WaSetting::get('wa_driver_wablas_token', config('wa.wablas.token', ''));
        $url   = \App\Models\WaSetting::get('wa_driver_wablas_url', config('wa.wablas.url', 'https://console.wablas.com'));

        if (!$token) {
            return ['success' => false, 'message_id' => null, 'error' => 'WABLAS_TOKEN belum diisi di .env'];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->timeout(15)->post("{$url}/api/send-message", [
                'phone'   => $phone,
                'message' => $message,
            ]);

            $data = $response->json();

            if ($response->successful() && ($data['status'] ?? false)) {
                return [
                    'success'    => true,
                    'message_id' => $data['data']['messages'][0]['id'] ?? null,
                    'error'      => null,
                ];
            }

            return [
                'success'    => false,
                'message_id' => null,
                'error'      => 'WaBlas error: ' . ($data['message'] ?? $response->body()),
            ];

        } catch (\Exception $e) {
            return [
                'success'    => false,
                'message_id' => null,
                'error'      => 'WaBlas tidak dapat dihubungi: ' . $e->getMessage(),
            ];
        }
    }
}