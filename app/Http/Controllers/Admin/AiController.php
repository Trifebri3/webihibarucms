<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiSetting;
use App\Services\AiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiController extends Controller
{
    protected AiService $aiService;

    public function __construct(AiService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Generate news article from topic and outline.
     */
    public function generate(Request $request): JsonResponse
    {
        $request->validate([
            'topic' => 'required|string|min:3|max:1000',
            'category' => 'nullable|string',
            'tone' => 'nullable|string',
            'notes' => 'nullable|string|max:1000',
        ]);

        $result = $this->aiService->generateNews(
            $request->input('topic'),
            $request->input('category', 'GLI'),
            $request->input('tone', 'Jurnalistik Formal'),
            $request->input('notes')
        );

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    /**
     * Auto-translate title, summary, and rich content into English.
     */
    public function translate(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:300',
            'summary' => 'nullable|string|max:1000',
            'content' => 'required|string',
        ]);

        $result = $this->aiService->translateContent(
            $request->input('title'),
            $request->input('summary', ''),
            $request->input('content')
        );

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    /**
     * Get current AI configuration for admin modal.
     */
    public function getSettings(): JsonResponse
    {
        $setting = AiSetting::getSettings();
        $geminiKey = $setting->gemini_api_key ?: env('GEMINI_API_KEY', '');
        $openrouterKey = $setting->openrouter_api_key ?: env('OPENROUTER_API_KEY', '');

        return response()->json([
            'success' => true,
            'settings' => [
                'active_provider' => $setting->active_provider ?: 'gemini',
                'gemini_model' => $setting->gemini_model ?: 'gemini-2.0-flash',
                'openrouter_model' => $setting->openrouter_model ?: 'google/gemini-2.0-flash-001',
                'has_gemini_key' => !empty($geminiKey),
                'has_openrouter_key' => !empty($openrouterKey),
                'gemini_key_masked' => $this->maskKey($geminiKey),
                'openrouter_key_masked' => $this->maskKey($openrouterKey),
            ],
        ]);
    }

    /**
     * Save AI configuration.
     */
    public function saveSettings(Request $request): JsonResponse
    {
        $request->validate([
            'active_provider' => 'required|in:gemini,openrouter',
            'gemini_api_key' => 'nullable|string',
            'gemini_model' => 'nullable|string',
            'openrouter_api_key' => 'nullable|string',
            'openrouter_model' => 'nullable|string',
        ]);

        $setting = AiSetting::getSettings();
        $setting->active_provider = $request->input('active_provider');

        // Only update key if provided (not placeholder mask)
        if ($request->filled('gemini_api_key') && !str_contains($request->input('gemini_api_key'), '••••')) {
            $setting->gemini_api_key = trim($request->input('gemini_api_key'));
        }

        if ($request->filled('openrouter_api_key') && !str_contains($request->input('openrouter_api_key'), '••••')) {
            $setting->openrouter_api_key = trim($request->input('openrouter_api_key'));
        }

        if ($request->filled('gemini_model')) {
            $setting->gemini_model = trim($request->input('gemini_model'));
        }

        if ($request->filled('openrouter_model')) {
            $setting->openrouter_model = trim($request->input('openrouter_model'));
        }

        $setting->save();

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan AI berhasil disimpan.',
        ]);
    }

    /**
     * Test connection for chosen provider.
     */
    public function test(Request $request): JsonResponse
    {
        $request->validate([
            'provider' => 'required|in:gemini,openrouter',
            'api_key' => 'nullable|string',
            'model' => 'nullable|string',
        ]);

        $provider = $request->input('provider');
        $apiKey = $request->input('api_key');
        if ($apiKey && str_contains($apiKey, '••••')) {
            $apiKey = null; // fallback to saved key
        }

        $result = $this->aiService->testConnection($provider, $apiKey, $request->input('model'));

        return response()->json($result);
    }

    /**
     * Mask API key for secure display.
     */
    protected function maskKey(?string $key): string
    {
        if (empty($key)) {
            return '';
        }
        $len = strlen($key);
        if ($len <= 8) {
            return '••••••••';
        }
        return substr($key, 0, 4) . '••••••••' . substr($key, -4);
    }
}
