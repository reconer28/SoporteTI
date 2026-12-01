<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Comprobación inicial del proyecto.
     */
    public function test_inicio_responde_correctamente(): void
    {
        $respuesta = $this->get('/');

        $respuesta->assertStatus(200);
    }
}
