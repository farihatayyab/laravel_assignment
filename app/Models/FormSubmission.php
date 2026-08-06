<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormSubmission extends Model
{
    use HasFactory;

    protected $table = 'form_submissions';

    protected $fillable = [
        'form_id',
        'data',
        'ip_address',
    ];

    protected $casts = [
        'data' => 'array', // JSON data ko automatically PHP array me convert karne ke liye
    ];

    public function form()
    {
        return $this->belongsTo(Form::class);
    }
}