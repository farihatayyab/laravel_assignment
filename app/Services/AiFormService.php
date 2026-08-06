<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiFormService
{
    public function generateFormFromPrompt(string $prompt)
    {
        $apiKey = config('services.gemini.key') ?? env('GEMINI_API_KEY');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.6-flash:generateContent?key=" . $apiKey;

        $systemPrompt = "You are an expert form builder AI. Based on the user's prompt, generate a JSON object representing a form structure. 
        The JSON must strictly have a root object with a 'fields' array. 
        Each field must have: id, type (text, email, phone, date, textarea, select, radio), label, placeholder, required (boolean), and options (array of strings, only if type is select or radio, otherwise empty array). 
        Return ONLY valid raw JSON without any markdown formatting or extra text.";

        $startTime = microtime(true);

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->withOptions([
                'verify' => false,
            ])->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $systemPrompt . "\n\nUser Request: " . $prompt]
                        ]
                    ]
                ]
            ]);

            $latency = round((microtime(true) - $startTime) * 1000, 2); // in milliseconds

            if ($response->successful()) {
                $result = $response->json();
                
                // Extract token usage and metadata if provided by Gemini
                $usageMetadata = $result['usageMetadata'] ?? [];
                $promptTokens = $usageMetadata['promptTokenCount'] ?? 0;
                $candidatesTokens = $usageMetadata['candidatesTokenCount'] ?? 0;
                $totalTokens = $usageMetadata['totalTokenCount'] ?? 0;

                // Log model, tokens, and latency as required
                Log::info('AI Form Generation Metrics', [
                    'model' => 'gemini-3.6-flash',
                    'latency_ms' => $latency,
                    'prompt_tokens' => $promptTokens,
                    'completion_tokens' => $candidatesTokens,
                    'total_tokens' => $totalTokens,
                ]);

                $content = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';
                $content = trim(str_replace(['```json', '```'], '', $content));
                
                if (preg_match('/\{[\s\S]*\}/', $content, $matches)) {
                    $content = $matches[0];
                }

                $decodedSchema = json_decode($content, true);

                if (json_last_error() === JSON_ERROR_NONE && isset($decodedSchema['fields'])) {
                    return $decodedSchema;
                }
            } else {
                Log::error('Gemini API HTTP Error: ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('Gemini Exception Error: ' . $e->getMessage());
        }

        // Fallback schema
        return [
            'fields' => [
                ['id' => 'full_name', 'type' => 'text', 'label' => 'Full Name', 'placeholder' => 'Enter your name', 'required' => true, 'options' => []],
                ['id' => 'email', 'type' => 'email', 'label' => 'Email Address', 'placeholder' => 'Enter your email', 'required' => true, 'options' => []],
            ]
        ];
    }

    public function editFormFromPrompt(array $existingSchema, string $prompt)
    {
        $apiKey = config('services.gemini.key') ?? env('GEMINI_API_KEY');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.6-flash:generateContent?key=" . $apiKey;
        
        $systemPrompt = "You are an expert form editor. Modify the existing form schema JSON strictly according to the user modification request. 
        Return ONLY a valid JSON object with a 'fields' array using the exact same structure: id, type, label, placeholder, required, options. No markdown formatting.";

        $startTime = microtime(true);

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->withOptions([
                'verify' => false,
            ])->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $systemPrompt . "\n\nExisting Schema: " . json_encode($existingSchema) . "\n\nModification Request: " . $prompt]
                        ]
                    ]
                ]
            ]);

            $latency = round((microtime(true) - $startTime) * 1000, 2);

            if ($response->successful()) {
                $result = $response->json();
                $usageMetadata = $result['usageMetadata'] ?? [];

                Log::info('AI Form Editing Metrics', [
                    'model' => 'gemini-3.6-flash',
                    'latency_ms' => $latency,
                    'total_tokens' => $usageMetadata['totalTokenCount'] ?? 0,
                ]);

                $content = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';
                $content = trim(str_replace(['```json', '```'], '', $content));
                
                if (preg_match('/\{[\s\S]*\}/', $content, $matches)) {
                    $content = $matches[0];
                }

                $decodedSchema = json_decode($content, true);

                if (json_last_error() === JSON_ERROR_NONE && isset($decodedSchema['fields'])) {
                    return $decodedSchema;
                }
            }
        } catch (\Exception $e) {
            Log::error('Gemini Form Edit Exception: ' . $e->getMessage());
        }

        return $existingSchema;
    }
}