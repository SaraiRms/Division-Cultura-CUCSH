<?php

namespace Tests\Feature;

use App\Models\Conversatorio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConversatorioAutomaticoTest extends TestCase
{
    use RefreshDatabase;

    private function conversatorio(string $estado, ?string $enlace = 'https://youtu.be/dQw4w9WgXcQ'): Conversatorio
    {
        // Empieza el 10 de diciembre a las 10:00 y dura 2 horas (por defecto)
        return Conversatorio::create([
            'title'        => 'Prueba',
            'scheduled_at' => '2026-12-10 10:00:00',
            'stream_url'   => $enlace,
            'status'       => $estado,
        ]);
    }

    public function test_antes_de_la_hora_sigue_programado(): void
    {
        $c = $this->conversatorio('scheduled');
        $this->travelTo('2026-12-10 09:59:00');

        Conversatorio::actualizarEstados();

        $this->assertSame('scheduled', $c->fresh()->status);
    }

    public function test_a_la_hora_de_inicio_pasa_a_en_vivo(): void
    {
        $c = $this->conversatorio('scheduled');
        $this->travelTo('2026-12-10 10:00:00');

        Conversatorio::actualizarEstados();

        $this->assertSame('live', $c->fresh()->status);
    }

    public function test_al_cumplirse_la_duracion_pasa_a_finalizado(): void
    {
        $c = $this->conversatorio('live');
        $this->travelTo('2026-12-10 11:59:00');
        Conversatorio::actualizarEstados();
        $this->assertSame('live', $c->fresh()->status);

        $this->travelTo('2026-12-10 12:00:00');
        Conversatorio::actualizarEstados();
        $this->assertSame('finished', $c->fresh()->status);
    }

    public function test_si_nadie_abrio_el_sitio_durante_el_evento_termina_finalizado(): void
    {
        $c = $this->conversatorio('scheduled');
        $this->travelTo('2026-12-11 08:00:00');

        Conversatorio::actualizarEstados();

        $this->assertSame('finished', $c->fresh()->status);
    }

    public function test_sin_enlace_de_transmision_no_pasa_a_en_vivo(): void
    {
        $c = $this->conversatorio('scheduled', null);
        $this->travelTo('2026-12-10 10:30:00');

        Conversatorio::actualizarEstados();

        $this->assertSame('scheduled', $c->fresh()->status);
    }

    public function test_un_finalizado_puesto_a_mano_se_respeta(): void
    {
        $c = $this->conversatorio('finished');
        $this->travelTo('2026-12-10 10:30:00');

        Conversatorio::actualizarEstados();

        $this->assertSame('finished', $c->fresh()->status);
    }

    public function test_la_pagina_publica_pone_al_dia_los_estados(): void
    {
        $this->withoutVite();
        $c = $this->conversatorio('scheduled');
        $this->travelTo('2026-12-10 10:30:00');

        $this->get('/conversatorios')->assertOk();

        $this->assertSame('live', $c->fresh()->status);
    }
}
