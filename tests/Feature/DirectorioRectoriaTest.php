<?php

namespace Tests\Feature;

use App\Models\DirectoryRectoria;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DirectorioRectoriaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function crear(string $unidad, ?DirectoryRectoria $padre = null, array $extra = []): DirectoryRectoria
    {
        return DirectoryRectoria::create(array_merge([
            'unidad'    => $unidad,
            'full_name' => 'Persona de ' . $unidad,
            'cargo'     => 'Coordinador',
            'parent_id' => $padre?->id,
        ], $extra));
    }

    public function test_el_arbol_llega_a_cuatro_niveles_y_ordena_por_nombre_entre_iguales(): void
    {
        $rectoria = $this->crear('Rectoría');
        $academica = $this->crear('Secretaría Académica', $rectoria);
        $this->crear('Coordinación de Docencia', $academica);
        $tecnologias = $this->crear('Coordinación de Tecnologías', $academica);
        $computo = $this->crear('Unidad de Cómputo', $tecnologias);
        $this->crear('Coordinación de Posgrado', $academica);

        $arbol = DirectoryRectoria::arbol();

        $this->assertSame([
            'Rectoría',
            'Secretaría Académica',
            'Coordinación de Docencia',
            'Coordinación de Posgrado',
            'Coordinación de Tecnologías',
            'Unidad de Cómputo',
        ], $arbol->pluck('unidad')->all());

        $this->assertSame(
            ['Rectoría', 'Secretaría Académica', 'Coordinación de Tecnologías', 'Unidad de Cómputo'],
            $arbol->firstWhere('id', $computo->id)->ruta
        );
    }

    public function test_el_puesto_decide_quien_va_primero(): void
    {
        // Aunque "División" va antes en el abecedario, la Rectora tiene el puesto más alto
        $this->crear('División de Estudios de la Cultura', null, ['cargo' => 'Secretario Académico']);
        $this->crear('Rectoría', null, ['cargo' => 'Rectora']);

        $this->assertSame(
            ['Rectoría', 'División de Estudios de la Cultura'],
            DirectoryRectoria::arbol()->pluck('unidad')->all()
        );
    }

    public function test_si_se_elimina_el_padre_nadie_se_pierde(): void
    {
        $rectoria = $this->crear('Rectoría');
        $this->crear('Secretaría Académica', $rectoria);

        $rectoria->delete();

        $arbol = DirectoryRectoria::arbol();

        $this->assertCount(1, $arbol);
        $this->assertSame(['Secretaría Académica'], $arbol->first()->ruta);
    }

    public function test_la_pagina_publica_muestra_la_ruta_el_nombre_y_el_contacto(): void
    {
        $rectoria = $this->crear('Rectoría');
        $this->crear('Secretaría Académica', $rectoria, [
            'full_name' => 'Dra. Rocío Calderón García',
            'email'     => 'sacademica@ejemplo.com',
            'phone_ext' => '23335',
        ]);

        $this->get('/directorio?vista=rectoria')
            ->assertOk()
            ->assertSee('Secretaría Académica')
            ->assertSee('Dra. Rocío Calderón García')
            ->assertSee('sacademica@ejemplo.com')
            ->assertSee('23335');
    }
}