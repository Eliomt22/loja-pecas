<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_a_pagina_principal_redireciona_para_as_pecas(): void
    {
        $this->get('/')->assertRedirect('/pecas');
    }
}
