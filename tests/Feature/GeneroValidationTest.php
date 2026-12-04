<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Testes automatizados de validação para o CRUD de Gêneros.
 */
class GeneroValidationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verifica se o campo GNRNOME é obrigatório.
     */
    public function test_genero_nome_is_required()
    {
        $response = $this->post('/generos', [
            'GNRNOME' => '',
        ]);

        $response->assertSessionHasErrors('GNRNOME');
    }

    /**
     * Verifica se o campo GNRNOME exige o mínimo de caracteres.
     */
    public function test_genero_nome_min_chars()
    {
        $response = $this->post('/generos', [
            'GNRNOME' => 'Ab',
        ]);

        $response->assertSessionHasErrors('GNRNOME');
    }
}
