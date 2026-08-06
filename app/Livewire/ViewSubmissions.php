<?php

namespace App\Livewire;

use App\Models\Form;
use App\Models\FormSubmission;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ViewSubmissions extends Component
{
    use WithPagination;

    public $form;
    public $search = '';

    public function mount($formId)
    {
        $this->form = Form::findOrFail($formId);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function exportCSV(): StreamedResponse
    {
        $fileName = 'submissions-' . $this->form->id . '-' . date('Y-m-d') . '.csv';
        
        $submissions = FormSubmission::where('form_id', $this->form->id)->get();
        
        // Form ke fields fetch karna taake CSV headers ban sakein
        $fields = $this->form->schema['fields'] ?? [];
        $fieldKeys = collect($fields)->pluck('id')->toArray();
        $fieldLabels = collect($fields)->pluck('label', 'id')->toArray();

        return response()->streamDownload(function () use ($submissions, $fieldKeys, $fieldLabels) {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            $headers = ['Submission ID', 'Submitted At'];
            foreach ($fieldKeys as $key) {
                $headers[] = $fieldLabels[$key] ?? $key;
            }
            fputcsv($file, $headers);

            // CSV Rows
            foreach ($submissions as $sub) {
                $row = [$sub->id, $sub->created_at];
                foreach ($fieldKeys as $key) {
                    $row[] = $sub->data[$key] ?? '';
                }
                fputcsv($file, $row);
            }

            fclose($file);
        }, $fileName);
    }

    public function render()
    {
        $submissions = FormSubmission::where('form_id', $this->form->id)
            ->when($this->search, function ($query) {
                $search = $this->search;
                $query->where(function($q) use ($search) {
                    $q->where('id', 'like', "%{$search}%")
                      ->orWhere('data', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.view-submissions', [
            'submissions' => $submissions,
            'fields' => $this->form->schema['fields'] ?? []
        ])->layout('components.layouts.app');
    }
}