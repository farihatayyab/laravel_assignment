<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use PhpOffice\PhpWord\IOFactory as WordIOFactory;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;

class ProcessDocumentImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $filePath;
    protected $fileType;

    public function __construct($filePath, $fileType)
    {
        $this->filePath = $filePath;
        $this->fileType = $fileType;
    }

    public function handle()
    {
        try {
            $fullPath = storage_path('app/public/' . $this->filePath);
            
            if ($this->fileType === 'docx') {
                // Word processing logic in background
                $phpWord = WordIOFactory::load($fullPath);
                // Process elements...
            } else {
                // Excel processing logic in background
                $data = Excel::toArray([], $fullPath);
                // Process rows...
            }

            Log::info('Large document processed successfully via queue.');
        } catch (\Exception $e) {
            Log::error('Queue Document Parsing Failed: ' . $e->getMessage());
        }
    }
}