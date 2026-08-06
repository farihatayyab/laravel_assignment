<?php

namespace App\Livewire;

use App\Models\Form;
use App\Models\FormVersion;
use App\Services\AiFormService;
use Livewire\Component;
use Illuminate\Support\Str;

class AiFormGenerator extends Component
{
    public $prompt = '';
    public $editPrompt = '';
    public $isGenerating = false;
    public $generatedSchema = null;
    public $formTitle = '';
    public $savedForm = null;

    public function generateForm(AiFormService $aiService)
    {
        $this->validate([
            'prompt' => 'required|string|min:5',
        ]);

        $this->isGenerating = true;

        // Call AI Service
        $schema = $aiService->generateFormFromPrompt($this->prompt);

        $this->generatedSchema = $schema;
        $this->formTitle = ucfirst(Str::words($this->prompt, 4, ''));
        $this->isGenerating = false;
    }

    public function editForm(AiFormService $aiService)
    {
        if (!$this->generatedSchema) {
            return;
        }

        $this->validate([
            'editPrompt' => 'required|string|min:2',
        ]);

        $this->isGenerating = true;

        try {
            $updatedSchema = $aiService->editFormFromPrompt($this->generatedSchema, $this->editPrompt);

            if ($updatedSchema && isset($updatedSchema['fields'])) {
                $this->generatedSchema = $updatedSchema;
                
                // Agar form pehle se saved hai toh naya version snapshot create karein
                if ($this->savedForm) {
                    $this->savedForm->update(['schema' => $updatedSchema]);
                    $latestVersion = $this->savedForm->versions()->max('version_number') ?? 0;
                    
                    FormVersion::create([
                        'form_id' => $this->savedForm->id,
                        'version_number' => $latestVersion + 1,
                        'schema' => $updatedSchema,
                    ]);
                    
                    $this->savedForm->load('versions');
                }

                session()->flash('message', 'Form successfully updated via AI!');
            } else {
                session()->flash('error', 'AI could not process the update. Please try a simpler command.');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Error updating form: ' . $e->getMessage());
        }

        $this->editPrompt = '';
        $this->isGenerating = false;
    }

    public function saveAiForm()
    {
        if (!$this->generatedSchema) {
            return;
        }

        // 1. Form create karna
        $form = Form::create([
            'title' => $this->formTitle ?: 'AI Generated Form',
            'description' => 'Generated via prompt: ' . $this->prompt,
            'slug' => Str::slug($this->formTitle) . '-' . Str::random(5),
            'schema' => $this->generatedSchema,
            'is_active' => true,
        ]);

        // 2. Pehla version snapshot create karna
        FormVersion::create([
            'form_id' => $form->id,
            'version_number' => 1,
            'schema' => $form->schema,
        ]);

        $this->savedForm = $form->load('versions');

        session()->flash('message', 'AI Form successfully created and saved with Version History!');
    }

    public function rollbackToVersion($versionId)
    {
        $versionRecord = FormVersion::findOrFail($versionId);

        if ($this->savedForm) {
            // Main form ka schema update karein
            $this->savedForm->update([
                'schema' => $versionRecord->schema,
            ]);

            // Naya version log karein as rollback state
            $nextVersion = $this->savedForm->versions()->max('version_number') + 1;
            FormVersion::create([
                'form_id' => $this->savedForm->id,
                'version_number' => $nextVersion,
                'schema' => $versionRecord->schema,
            ]);

            $this->savedForm->load('versions');
        }

        // Livewire preview schema update
        $this->generatedSchema = $versionRecord->schema;

        session()->flash('message', "Successfully rolled back to Version #{$versionRecord->version_number}!");
    }

    public function render()
    {
        return view('livewire.ai-form-generator')->layout('components.layouts.app');
    }
}