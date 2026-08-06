<?php

namespace App\Livewire;

use App\Models\Form;
use Livewire\Component;

class FormList extends Component
{
    public function deleteForm($id)
    {
        Form::findOrFail($id)->delete();
        session()->flash('message', 'Form deleted successfully.');
    }

    public function render()
    {
        return view('livewire.form-list', [
            'forms' => Form::latest()->get()
        ])->layout('components.layouts.app');
    }
}