<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\FormVersion;
use App\Models\FormSubmission;

class Form extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'slug', 'schema', 'is_active'];

    protected $casts = [
        'schema' => 'array',
        'is_active' => 'boolean',
    ];

    public function submissions()
    {
        return $this->hasMany(FormSubmission::class);
    }

    public function versions()
{
    return $this->hasMany(FormVersion::class)->orderBy('version_number', 'desc');
}
}
