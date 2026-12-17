<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Devoir extends Model
{
    use HasFactory;

    protected $table = 'devoirs';

    protected $fillable = [
        'titre',
        'description',
        'dateDuDevoir',
        'code',
        'CodeClasse',
        'CodeMatiere',
        'CodeEnseignement',
        'CodeEtablissement',
        'document_path',
        'document_name',
    ];

    protected $appends = ['document_url'];

    public function getDocumentUrlAttribute(): ?string
    {
        $path = trim((string) ($this->attributes['document_path'] ?? ''));
        return $path === ''
            ? null
            : url(Storage::disk('public')->url($path));
    }
}
