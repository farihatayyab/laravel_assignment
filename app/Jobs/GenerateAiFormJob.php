<?php

namespace App\Jobs;

use App\Services\AiFormService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateAiFormJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $prompt;
    public $userId;

    public function __construct($prompt)
    {
        $this->prompt = $prompt;
    }

    public function handle(AiFormService $aiFormService)
    {
        // Background mein AI form generate hoga aur log/cache mein save ho jayega
        $schema = $aiFormService->generateFormFromPrompt($this->prompt);
        
        // Aap yahan session ya cache mein bhi store kar sakti hain taake Livewire component pick kar le
        cache()->put('ai_generated_schema_' . request()->ip(), $schema, 600);
    }
}