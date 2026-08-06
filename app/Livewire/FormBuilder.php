<?php

namespace App\Livewire;

use App\Models\Form;
use Livewire\Component;
use Illuminate\Support\Str;

class FormBuilder extends Component
{
    public $title = '';
    public $description = '';
    public $fields = [];
    public $rawJson = ''; 
    public $activeTab = 'builder'; 

    public function mount($formId = null)
    {
        if ($formId) {
            $form = Form::findOrFail($formId);
            $this->title = $form->title;
            $this->description = $form->description;
            $this->fields = $form->schema['fields'] ?? [];
        }
        $this->updateRawJson();
    }

    public function addField($type)
    {
        $this->fields[] = [
            'id' => 'field_' . Str::random(6),
            'type' => $type,
            'label' => ucfirst($type) . ' Field',
            'placeholder' => 'Enter ' . $type,
            'help_text' => '',
            'default' => '',
            'required' => false,
            'options' => in_array($type, ['dropdown', 'radio', 'checkbox']) ? ['Option 1', 'Option 2'] : [],
            'validation' => [
                'min' => '',
                'max' => '',
                'regex' => '',
            ]
        ];
        $this->updateRawJson();
    }

    public function addOption($fieldIndex)
    {
        $this->fields[$fieldIndex]['options'][] = 'New Option';
        $this->updateRawJson();
    }

    public function removeOption($fieldIndex, $optionIndex)
    {
        unset($this->fields[$fieldIndex]['options'][$optionIndex]);
        $this->fields[$fieldIndex]['options'] = array_values($this->fields[$fieldIndex]['options']);
        $this->updateRawJson();
    }

    public function removeField($index)
    {
        unset($this->fields[$index]);
        $this->fields = array_values($this->fields);
        $this->updateRawJson();
    }

    public function duplicateField($index)
    {
        $fieldCopy = $this->fields[$index];
        $fieldCopy['id'] = 'field_' . Str::random(6);
        $fieldCopy['label'] .= ' (Copy)';
        
        array_splice($this->fields, $index + 1, 0, [$fieldCopy]);
        $this->updateRawJson();
    }

    public function moveUp($index)
    {
        if ($index > 0) {
            $item = $this->fields[$index];
            $this->fields[$index] = $this->fields[$index - 1];
            $this->fields[$index - 1] = $item;
            $this->updateRawJson();
        }
    }

    public function moveDown($index)
    {
        if ($index < count($this->fields) - 1) {
            $item = $this->fields[$index];
            $this->fields[$index] = $this->fields[$index + 1];
            $this->fields[$index + 1] = $item;
            $this->updateRawJson();
        }
    }

    public function updateRawJson()
    {
        $schema = ['fields' => $this->fields];
        $this->rawJson = json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function updatedRawJson($value)
    {
        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE && isset($decoded['fields'])) {
            $this->fields = $decoded['fields'];
        }
    }

    public function saveForm()
    {
        $this->validate([
            'title' => 'required|string|max:255',
        ]);

        $decoded = json_decode($this->rawJson, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            session()->flash('error', 'Invalid JSON Schema syntax!');
            return;
        }

        $slug = Str::slug($this->title) . '-' . Str::random(5);

        Form::create([
            'title' => $this->title,
            'description' => $this->description,
            'slug' => $slug,
            'schema' => ['fields' => $this->fields],
            'is_active' => true,
        ]);

        session()->flash('message', 'Form successfully created with valid JSON schema!');
        return redirect()->to('/forms/create');
    }

    public function render()
    {
        return view('livewire.form-builder')->layout('components.layouts.app');
    }
}