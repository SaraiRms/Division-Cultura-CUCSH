<?php

namespace Tests\Feature;

use App\Support\AvisoLegal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AvisoDePrivacidadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
    }

    public function test_sin_pdf_la_pagina_avisa_que_estara_disponible(): void
    {
        $this->get('/aviso-de-privacidad')
            ->assertOk()
            ->assertSee('estará disponible próximamente')
            ->assertDontSee('<iframe', false);

        $this->get('/aviso-de-privacidad/pdf')->assertNotFound();
    }

    public function test_con_pdf_se_muestra_dentro_de_la_pagina(): void
    {
        Storage::disk('local')->put(AvisoLegal::RUTA, "%PDF-1.4\n%prueba\n");

        $this->get('/aviso-de-privacidad')
            ->assertOk()
            ->assertSee('<iframe', false)
            ->assertSee('/aviso-de-privacidad/pdf', false)
            ->assertDontSee('estará disponible próximamente');

        $pdf = $this->get('/aviso-de-privacidad/pdf')->assertOk();
        $this->assertStringContainsString('application/pdf', $pdf->headers->get('Content-Type'));
        $this->assertStringStartsWith('inline', $pdf->headers->get('Content-Disposition'));

        $descarga = $this->get('/aviso-de-privacidad/pdf?descargar=1')->assertOk();
        $this->assertStringStartsWith('attachment', $descarga->headers->get('Content-Disposition'));
    }
}
