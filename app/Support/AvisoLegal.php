<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

// Dónde vive el PDF del Aviso de privacidad integral (carpeta privada, un solo archivo).
class AvisoLegal
{
    public const RUTA = 'legal/aviso-de-privacidad-integral.pdf';

    public static function existe(): bool
    {
        return Storage::disk('local')->exists(self::RUTA);
    }

    public static function rutaCompleta(): string
    {
        return Storage::disk('local')->path(self::RUTA);
    }

    public static function actualizadoEn(): ?Carbon
    {
        return self::existe()
            ? Carbon::createFromTimestamp(Storage::disk('local')->lastModified(self::RUTA))
            : null;
    }
}
