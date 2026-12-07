<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiTranslator
{
    public static function translate($text)
    {
        if (empty(trim($text))) {
            return $text;
        }

        $apiKey = env('GEMINI_API_KEY');
        
        if (empty($apiKey)) {
            // Jika API Key belum diset, return teks aslinya
            return $text;
        }

        // Prompt khusus agar AI mengerti konteks penerjemahan bisnis (Keigo)
        $prompt = "Terjemahkan teks bahasa Indonesia berikut ke dalam bahasa Jepang bisnis yang profesional (Keigo) dan sangat natural. HANYA KELUARKAN TEKS HASIL TERJEMAHAN JEPANG SAJA TANPA ADA TAMBAHAN TEKS LAIN ATAU PENJELASAN:\n\n" . $text;

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . $apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $result = $response->json();
                if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                    // Bersihkan spasi kosong atau enter ekstra di awal/akhir
                    return trim($result['candidates'][0]['content']['parts'][0]['text']);
                }
            }
            
            Log::error('Gemini Translation Error: ' . $response->body());
            
        } catch (\Exception $e) {
            Log::error('Gemini Translation Exception: ' . $e->getMessage());
        }

        // Jika terjadi error dari server Gemini, fallback ke teks asli
        return $text;
    }
}
