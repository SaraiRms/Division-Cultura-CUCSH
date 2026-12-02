<?php

namespace App\Models;

use App\Models\Concerns\HasYoutubeThumbnail;
use App\Rules\EnlaceDeYoutube;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Conversatorio extends Model
{
    use SoftDeletes, HasYoutubeThumbnail;

    protected $table = 'conversatorios';

    public const STATUS_LABELS = [
        'scheduled' => 'Programado',
        'live' => 'En vivo',
        'finished' => 'Finalizado',
    ];

    protected $fillable = ['title', 'speaker', 'description', 'scheduled_at', 'duration_minutes', 'stream_url', 'status', 'created_by'];

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime'];
    }

    protected function youtubeUrlField(): string
    {
        return 'stream_url';
    }

    public function getYoutubeIdAttribute(): ?string
    {
        return EnlaceDeYoutube::id((string) $this->{$this->youtubeUrlField()});
    }
    
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Cambia el estado según la fecha, la hora y la duración (sin consultar nada externo):
    //   Programado -> En vivo     cuando llega la hora (y ya tiene enlace de transmisión)
    //   En vivo    -> Finalizado  cuando se cumple la duración
    // Solo avanza, nunca retrocede: un "Finalizado" puesto a mano se respeta.
    // Se llama al abrir las páginas públicas y la lista del panel, así que no hace falta cron.
    public static function actualizarEstados(): void
    {
        $ahora = now()->toDateTimeString();

        static::where('status', 'scheduled')
            ->whereNotNull('stream_url')
            ->where('scheduled_at', '<=', $ahora)
            ->update(['status' => 'live']);

        static::where('status', 'live')
            ->whereRaw('DATE_ADD(scheduled_at, INTERVAL duration_minutes MINUTE) <= ?', [$ahora])
            ->update(['status' => 'finished']);
    }

    // El conversatorio grande: el que está en vivo; si no hay, el próximo programado.
    public static function featured(): ?self
    {
        return static::where('status', 'live')->latest('scheduled_at')->first()
            ?? static::where('status', 'scheduled')->where('scheduled_at', '>=', now())->orderBy('scheduled_at')->first();
    }

    // Los últimos terminados (por defecto 3) para "Conversatorios anteriores".
    public function scopeLatestFinished($query, int $limit = 3)
    {
        return $query->where('status', 'finished')->orderByDesc('scheduled_at')->limit($limit);
    }
}
