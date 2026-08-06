<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\FormBuilder;
use App\Livewire\FillForm;
use App\Livewire\ViewSubmissions;
use App\Livewire\FormList;
use App\Livewire\AiFormGenerator;
use App\Livewire\DocumentImporter;



Route::get('/', FormList::class);
Route::get('/forms/create', FormBuilder::class);
Route::get('/form/{slug}', FillForm::class); // Public fill URL
Route::get('/forms/{formId}/submissions', ViewSubmissions::class);
Route::get('/ai/generate', AiFormGenerator::class);
Route::get('/forms/{formId}/ai-edit', AiFormGenerator::class); 
Route::get('/forms/import', DocumentImporter::class);