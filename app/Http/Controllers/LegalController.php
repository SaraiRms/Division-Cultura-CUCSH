<?php

namespace App\Http\Controllers;

use App\Support\AvisoLegal;

class LegalController extends Controller
{
    // Página pública: muestra el PDF dentro del sitio (o un aviso si todavía no hay)
    public function privacidad()
    {
        return view('legal.privacidad', [
            'hayAviso'    => AvisoLegal::existe(),
            'actualizado' => AvisoLegal::actualizadoEn(),
        ]);
    }

    // El PDF en sí. "inline" = se abre dentro de la página; con ?descargar=1 se descarga.
    public function privacidadPdf()
    {
        abort_unless(AvisoLegal::existe(), 404);

        $disposicion = request()->boolean('descargar') ? 'attachment' : 'inline';

        return response()->file(AvisoLegal::rutaCompleta(), [
            'Content-Type'           => 'application/pdf',
            'Content-Disposition'    => $disposicion . '; filename="aviso-de-privacidad-integral.pdf"',
            'Cache-Control'          => 'no-cache, must-revalidate',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
