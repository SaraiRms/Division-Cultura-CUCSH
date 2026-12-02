<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Contribution extends Model
{
    use SoftDeletes;

    // author_type: 'alumno' o 'profesor'; se asigna según el botón desde donde se abrió el formulario.
    protected $fillable = [
        'author_type', 'contact_email', 'comentarios', 'pdf_path',
        'title', 'banner_path', 'status', 'reviewed_by', 'reviewed_at',
        'review_note',
    ];


    public const STATUS_LABELS = [
        'in_review' => 'En revisión',
        'published' => 'Publicada',
        'rejected'  => 'Rechazada',
    ];

    public const TYPE_LABELS = [
        'alumno'   => 'Estudiante',
        'profesor' => 'Académico',
    ];

    protected static function booted(): void
    {
        // Al cambiar el estado desde el panel, se anota quién lo revisó y cuándo
        static::saving(function (Contribution $c) {
            if ($c->exists && $c->isDirty('status') && auth()->check()) {
                $c->reviewed_by = auth()->id();
                $c->reviewed_at = now();
            }
        });

        // El PDF solo se borra si el registro se borra para siempre (no pasa desde el panel).
        // Con "Eliminar" normal el PDF se queda, para poder restaurar la aportación.
        static::forceDeleted(function (Contribution $c) {
            Storage::disk('local')->delete($c->pdf_path);
        });
    }

    protected function casts(): array
    {
        return ['reviewed_at' => 'datetime'];
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('author_type', $type);
    }
}
