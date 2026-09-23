<?php

namespace App\Services;

use App\Models\AiSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiService
{
    /**
     * Resolve active provider, API key, and model.
     */
    public function getActiveConfig(): array
    {
        $setting = AiSetting::getSettings();
        $provider = $setting->active_provider ?: env('AI_PROVIDER', 'gemini');

        if ($provider === 'openrouter') {
            $apiKey = $setting->openrouter_api_key ?: env('OPENROUTER_API_KEY', '');
            $model = $setting->openrouter_model ?: env('OPENROUTER_MODEL', 'google/gemini-2.5-flash-lite');
        } else {
            $provider = 'gemini';
            $apiKey = $setting->gemini_api_key ?: env('GEMINI_API_KEY', '');
            $model = $setting->gemini_model ?: env('GEMINI_MODEL', 'gemini-2.0-flash');
        }

        return [
            'provider' => $provider,
            'api_key' => trim($apiKey),
            'model' => trim($model),
        ];
    }

    /**
     * Test connection to a specific provider.
     */
    public function testConnection(string $provider, ?string $apiKey = null, ?string $model = null): array
    {
        $config = $this->getActiveConfig();
        $key = $apiKey ?: ($provider === 'openrouter' ? (AiSetting::getSettings()->openrouter_api_key ?: env('OPENROUTER_API_KEY')) : (AiSetting::getSettings()->gemini_api_key ?: env('GEMINI_API_KEY')));
        $chosenModel = $model ?: ($provider === 'openrouter' ? ($config['model'] ?: 'google/gemini-2.5-flash-lite') : ($config['model'] ?: 'gemini-2.0-flash'));

        if (empty($key)) {
            return [
                'success' => false,
                'message' => "API Key untuk provider {$provider} belum diisi.",
            ];
        }

        $testPrompt = "Jawab hanya dengan format JSON persis seperti ini: {\"status\":\"ok\",\"message\":\"Koneksi AI Berhasil\"}";

        try {
            if ($provider === 'openrouter') {
                $raw = $this->callOpenRouter($testPrompt, $key, $chosenModel);
            } else {
                $raw = $this->callGemini($testPrompt, $key, $chosenModel);
            }

            $parsed = $this->cleanJson($raw);
            if (!empty($parsed)) {
                return [
                    'success' => true,
                    'message' => 'Koneksi ke ' . strtoupper($provider) . " ({$chosenModel}) Berhasil!",
                    'data' => $parsed,
                ];
            }

            return [
                'success' => true,
                'message' => 'Koneksi Berhasil! Response: ' . substr($raw, 0, 100),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Koneksi Gagal: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Generate complete news article in ID & EN.
     */
    public function generateNews(string $topic, ?string $category = 'GLI', string $tone = 'Jurnalistik', ?string $notes = null): array
    {
        $config = $this->getActiveConfig();
        if (empty($config['api_key'])) {
            return [
                'success' => false,
                'message' => "API Key untuk {$config['provider']} belum dikonfigurasi. Silakan isi API Key di Pengaturan AI.",
            ];
        }

        $prompt = <<<PROMPT
Anda adalah jurnalis dan editor profesional untuk Institut Hijau Indonesia (IHI), organisasi masyarakat sipil yang berfokus pada keadilan ekologis, keadilan sosial, dan kepemimpinan hijau.

Tugas Anda: Buat satu artikel berita lengkap dan mendalam yang siap tayang di website resmi IHI berdasarkan informasi berikut:
- TOPIK / POIN UTAMA: {$topic}
- KATEGORI / PROGRAM TERKAIT: {$category}
- GAYA BAHASA (TONE): {$tone}
- CATATAN KHUSUS / DETAIL TAMBAHAN: {$notes}

Instruksi Konten:
1. "judul": Judul berita dalam Bahasa Indonesia yang kuat, menarik, dan berstandar jurnalistik (maks 100 karakter).
2. "judul_en": Terjemahan profesional judul berita dalam Bahasa Inggris.
3. "ringkasan": Ringkasan/lead berita 2-3 kalimat padat dalam Bahasa Indonesia (maks 250 karakter).
4. "ringkasan_en": Terjemahan profesional ringkasan berita dalam Bahasa Inggris.
5. "isi_berita": Konten artikel lengkap dalam Bahasa Indonesia minimal 3-5 paragraf mendalam. Format WAJIB menggunakan tag HTML semantik seperti <p>, <h3> untuk subjudul, <ul> dan <li> jika ada poin penting, dan <strong> untuk penekanan. JANGAN sertakan tag <html>, <head>, atau <body>, cukup HTML artikel saja.
6. "isi_berita_en": Konten artikel lengkap dalam Bahasa Inggris dengan kualitas editorial native yang setara dan format tag HTML yang identik dengan isi_berita.
7. "kategori": Kategori yang paling sesuai (pilih salah satu: GLI, CIVIC, GROW, SUAR, Kotak Suara Lingkungan, Ekososlab, Blog, After Class Report, You Rings, GreenPil, GYM, JPH).

Keluaran WAJIB dalam format JSON murni persis dengan struktur berikut tanpa teks pengantar:
{
  "judul": "...",
  "judul_en": "...",
  "ringkasan": "...",
  "ringkasan_en": "...",
  "isi_berita": "<p>...</p><h3>...</h3><p>...</p>",
  "isi_berita_en": "<p>...</p><h3>...</h3><p>...</p>",
  "kategori": "{$category}"
}
PROMPT;

        try {
            if ($config['provider'] === 'openrouter') {
                $raw = $this->callOpenRouter($prompt, $config['api_key'], $config['model']);
            } else {
                $raw = $this->callGemini($prompt, $config['api_key'], $config['model']);
            }

            $data = $this->cleanJson($raw);
            if (!$data || !isset($data['judul'])) {
                Log::error('AI Generate JSON parse failed', ['raw' => $raw]);
                return [
                    'success' => false,
                    'message' => 'Gagal memproses struktur respons AI. Silakan coba kembali.',
                    'raw' => $raw,
                ];
            }

            return [
                'success' => true,
                'data' => $data,
                'provider' => $config['provider'],
                'model' => $config['model'],
            ];
        } catch (\Exception $e) {
            Log::error('AI Generate Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat memanggil AI: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Auto-translate Indonesian title, summary, and rich HTML content into English.
     */
    public function translateContent(string $title, string $summary, string $htmlContent): array
    {
        $config = $this->getActiveConfig();
        if (empty($config['api_key'])) {
            return [
                'success' => false,
                'message' => "API Key untuk {$config['provider']} belum dikonfigurasi. Silakan isi API Key di Pengaturan AI.",
            ];
        }

        $prompt = <<<PROMPT
Anda adalah penerjemah profesional bilingual (Bahasa Indonesia ke Bahasa Inggris) untuk website resmi Institut Hijau Indonesia.
Tugas Anda adalah menerjemahkan judul, ringkasan, dan isi berita berikut ke dalam Bahasa Inggris dengan gaya bahasa jurnalistik formal yang natural.

PENTING UNTUK ISI BERITA:
- Teks sumber berisi tag-tag HTML (seperti <p>, <h3>, <ul>, <li>, <strong>, <em>, <a>).
- Anda WAJIB mempertahankan seluruh struktur dan tag HTML dengan persis. Hanya terjemahkan teks di dalam tag tersebut.

SUMBER:
[JUDUL]: {$title}
[RINGKASAN]: {$summary}
[ISI_BERITA]:
{$htmlContent}

Keluaran WAJIB berupa JSON murni dengan struktur berikut tanpa teks pembuka/penutup:
{
  "judul_en": "...",
  "ringkasan_en": "...",
  "isi_berita_en": "..."
}
PROMPT;

        try {
            if ($config['provider'] === 'openrouter') {
                $raw = $this->callOpenRouter($prompt, $config['api_key'], $config['model']);
            } else {
                $raw = $this->callGemini($prompt, $config['api_key'], $config['model']);
            }

            $data = $this->cleanJson($raw);
            if (!$data || !isset($data['judul_en'])) {
                Log::error('AI Translate JSON parse failed', ['raw' => $raw]);
                return [
                    'success' => false,
                    'message' => 'Gagal membaca format JSON hasil terjemahan AI.',
                    'raw' => $raw,
                ];
            }

            return [
                'success' => true,
                'data' => $data,
                'provider' => $config['provider'],
            ];
        } catch (\Exception $e) {
            Log::error('AI Translate Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat menerjemahkan: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Call Google Gemini API directly.
     */
    protected function callGemini(string $prompt, string $apiKey, string $model): string
    {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        $response = Http::withoutVerifying()
            ->timeout(60)
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->post($url, [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'responseMimeType' => 'application/json',
                ],
            ]);

        if (!$response->successful()) {
            $errorMsg = $response->json('error.message') ?? $response->body();
            throw new \Exception("Gemini API Error ({$response->status()}): {$errorMsg}");
        }

        $candidates = $response->json('candidates');
        if (empty($candidates) || !isset($candidates[0]['content']['parts'][0]['text'])) {
            throw new \Exception("Gemini API tidak mengembalikan konten yang valid.");
        }

        return $candidates[0]['content']['parts'][0]['text'];
    }

    /**
     * Call OpenRouter API (OpenAI-compatible chat completion).
     */
    protected function callOpenRouter(string $prompt, string $apiKey, string $model): string
    {
        $url = 'https://openrouter.ai/api/v1/chat/completions';

        $response = Http::withoutVerifying()
            ->timeout(60)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'HTTP-Referer' => url('/'),
                'X-Title' => config('app.name', 'Institut Hijau Indonesia'),
                'Content-Type' => 'application/json',
            ])
            ->post($url, [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are an expert bilingual journalist for Institut Hijau Indonesia. You always respond in valid JSON.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.7,
                'max_tokens' => 3000,
                'response_format' => ['type' => 'json_object'],
            ]);

        if (!$response->successful()) {
            $errorMsg = $response->json('error.message') ?? $response->body();
            throw new \Exception("OpenRouter API Error ({$response->status()}): {$errorMsg}");
        }

        $choices = $response->json('choices');
        if (empty($choices) || !isset($choices[0]['message']['content'])) {
            throw new \Exception("OpenRouter API tidak mengembalikan konten yang valid.");
        }

        return $choices[0]['message']['content'];
    }

    /**
     * Clean markdown fences and decode JSON string into array.
     */
    protected function cleanJson(string $raw): ?array
    {
        $cleaned = trim($raw);
        // Remove markdown backticks if present
        if (str_starts_with($cleaned, '```json')) {
            $cleaned = substr($cleaned, 7);
        } elseif (str_starts_with($cleaned, '```')) {
            $cleaned = substr($cleaned, 3);
        }
        if (str_ends_with($cleaned, '```')) {
            $cleaned = substr($cleaned, 0, -3);
        }
        $cleaned = trim($cleaned);

        $data = json_decode($cleaned, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
            return $data;
        }

        // Fallback: search for first { and last }
        $first = strpos($cleaned, '{');
        $last = strrpos($cleaned, '}');
        if ($first !== false && $last !== false && $last > $first) {
            $sub = substr($cleaned, $first, $last - $first + 1);
            $data = json_decode($sub, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
                return $data;
            }
        }

        return null;
    }
}
