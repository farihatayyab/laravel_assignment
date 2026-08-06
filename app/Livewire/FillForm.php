<?php

namespace App\Livewire;

use App\Models\Form;
use App\Models\FormSubmission;
use Livewire\Component;

class FillForm extends Component
{
    public $form;
    public $responses = [];
    public $hp_website = ''; // Honeypot property added here

    public function mount($slug)
    {
        $this->form = Form::where('slug', $slug)->firstOrFail();
        
        // Har field ke liye default response key set karna
        foreach ($this->form->schema['fields'] ?? [] as $field) {
            $this->responses[$field['id']] = '';
        }
    }

    public function submit()
    {
        // 1. Honeypot Check
        if (!empty($this->hp_website)) {
            session()->flash('success', 'Form submitted successfully.');
            return;
        }

        // 2. Reliable Session-based Rate Limiting (Max 5 submissions per session/minute)
        $attempts = session()->get('form_submit_attempts', 0);
        $lastTime = session()->get('form_submit_time', now());

       if ($attempts >= 5 && now()->diffInSeconds($lastTime) < 60) {
        $remaining = 60 - now()->diffInSeconds($lastTime);
        // Round function lagane se ab decimals show nahi honge
        $roundedSeconds = round($remaining); 
        session()->flash('error', "Too many submissions. Please try again in {$roundedSeconds} seconds.");
        return;
    }

        // Reset attempts if time window (60 seconds) passed
        if (now()->diffInSeconds($lastTime) >= 60) {
            $attempts = 0;
        }

        session()->put('form_submit_attempts', $attempts + 1);
        session()->put('form_submit_time', now());

        // Submission save karne ka code (Fixed typo here)
        FormSubmission::create([
            'form_id' => $this->form->id,
            'data' => $this->responses,
        ]);

        session()->flash('success', 'Form submitted successfully!');
        $this->reset('responses');
    }

    public function render()
    {
        return view('livewire.fill-form')->layout('components.layouts.app');
    }
}