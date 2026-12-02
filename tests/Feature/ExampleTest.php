<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite(); // en pruebas no hace falta compilar el CSS
    }

    public function test_la_pagina_de_inicio_responde(): void
    {
        $this->get('/')->assertStatus(200);
    }
}