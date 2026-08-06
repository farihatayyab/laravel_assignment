<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormVersion extends Model
{
    protected $fillable = ['form_id', 'version_number', 'schema'];

    protected $casts = [
        'schema' => 'array',
    ];

    public function form()
    {
        return $this->belongsTo(Form::class);
    }
}