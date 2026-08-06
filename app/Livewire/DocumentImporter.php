<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use PhpOffice\PhpWord\IOFactory as WordIOFactory;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\IOFactory;

class DocumentImporter extends Component
{
    use WithFileUploads;

    public $document;
    public $extractedData = [];
    public $isParsed = false;

    public function parseDocument()
    {
        $this->validate([
            'document' => 'required|file|mimes:docx,xlsx|max:10240', // Max 10MB
        ]);

        $path = $this->document->store('documents', 'public');
        $fileSize = $this->document->getSize();

        // Agar file 2MB se bari hai toh Queue mein bhej dein (Large file handling)
        if ($fileSize > 2 * 1024 * 1024) {
            \App\Jobs\ProcessDocumentImport::dispatch($path, $this->document->getClientOriginalExtension());
            session()->flash('message', 'Your file is large and has been queued for background processing. You will be notified shortly.');
            return;
        }

        // Choti files ke liye direct parsing
        $fullPath = storage_path('app/public/' . $path);
        $extension = $this->document->getClientOriginalExtension();

        if ($extension === 'docx') {
            $this->parseWord($fullPath);
        } else {
            $this->parseExcel($fullPath);
        }

        $this->isParsed = true;
    }

    private function parseWord($path)
    {
        $phpWord = WordIOFactory::load($path);
        $fields = [];
        $currentSection = 'General';

        try {
            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    if (method_exists($element, 'getText')) {
                        $text = trim($element->getText());
                        if (empty($text)) continue;

                        $style = method_exists($element, 'getStyle') ? $element->getStyle() : null;

                        // Safe check for heading or style name
                        $styleString = '';
                        if (is_string($style)) {
                            $styleString = $style;
                        } elseif (is_object($style) && method_exists($style, 'getName')) {
                            $styleString = $style->getName();
                        }

                        if (!empty($styleString) && str_contains(strtolower($styleString), 'heading')) {
                            $currentSection = $text;
                            continue;
                        }

                        $type = 'text';
                        $options = [];

                        if (str_starts_with($text, '[ ]') || str_starts_with($text, '[x]')) {
                            $type = 'checkbox';
                            $text = trim(str_replace(['[ ]', '[x]'], '', $text));
                        } elseif (str_contains(strtolower($text), 'select') || str_contains(strtolower($text), 'choose')) {
                            $type = 'select';
                            $options = ['Option 1', 'Option 2'];
                        }

                        $fields[] = [
                            'id' => 'field_' . \Illuminate\Support\Str::random(8),
                            'label' => $text,
                            'type' => $type,
                            'section' => $currentSection,
                            'options' => $options,
                            'required' => false
                        ];
                    }
                }
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Word Parsing Error: ' . $e->getMessage());
        }

        $this->extractedData = $fields;
    }
    private function parseExcel($path)
    {
        $data = Excel::toArray([], $path);
        $rows = $data[0] ?? [];

        $fields = [];
        if (!empty($rows)) {
            $headers = $rows[0];
            foreach ($headers as $header) {
                if (!empty($header)) {
                    $fields[] = [
                        'id' => 'field_' . \Illuminate\Support\Str::random(8), // <-- Yeh line add ki
                        'label' => trim($header),
                        'type' => 'text',
                        'required' => false
                    ];
                }
            }
        }

        $this->extractedData = $fields;
    }

    public function render()
    {
        return view('livewire.document-importer')
            ->layout('components.layouts.app');
    }

    public function saveForm()
    {
        $this->validate([
            'extractedData' => 'required|array|min:1',
        ]);

        $form = \App\Models\Form::create([
            'title' => 'Imported Form - ' . now()->format('Y-m-d H:i:s'),
            'slug' => \Illuminate\Support\Str::slug('Imported Form ' . uniqid()),
            'schema' => [
                'fields' => $this->extractedData
            ], // <-- Yeh format baqi forms ki tarah 'fields' key ke andar array rakhega
        ]);

        return redirect()->to('/')->with('message', 'Form imported and saved successfully!');
    }
}
