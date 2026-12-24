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
            ->assertSee('Новая эра веб-разработки')
            ->assertSee('/galery?image=images%2Ffull1.jpg', false);

        $this->get('/galery?image=images/full1.jpg')
            ->assertOk()
            ->assertSee('images/full1.jpg', false);

        $this->get('/galery?image=https://evil.example/image.jpg')
            ->assertOk()
            ->assertSee('Изображение не найдено.')
            ->assertDontSee('evil.example');
    }
}
