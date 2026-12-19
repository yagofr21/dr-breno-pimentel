<?php

namespace Tests\Feature;

use Tests\TestCase;

class OpticsTest extends TestCase
{
    public function test_optical_story_remains_optional(): void
    {
        $this->withoutVite();
        $page = $this->get('/')->assertOk()->assertSee('href="#tratamento"', false)
            ->assertSee('id="tratamento"', false)->assertSee('Pausar')->assertSee('Pular')
            ->assertSee('O que a lente revela')->assertSee('9355-880.webp');
        foreach (['porcelana.mp4', 'foco.mp4', 'lente.webp'] as $name) {
            $page->assertSee('/media/breno-v2/'.$name);
        }
        $this->assertSame(2, substr_count($page->getContent(), 'preload="none"'));
        $this->get('/tratamento-de-canal')->assertSee('molar.webp');
        $this->get('/endodontia-microscopica')->assertSee('prisma.webp');
    }
}
