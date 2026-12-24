<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('О нас')
            ->assertSee('Контакты')
            ->assertSee('Гумашян Давид Артакович, Группа 251-3210');

        $this->get('/about')
            ->assertOk()
            ->assertSee('О нас');

        $this->get('/contacts')
            ->assertOk()
            ->assertSee('Наши контакты')
            ->assertSee('info@example.com');
    }
}
