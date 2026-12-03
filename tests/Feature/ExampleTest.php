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
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_hanggara_profile_displays_the_provided_biodata(): void
    {
        $this->get('/hanggara')
            ->assertOk()
            ->assertSeeText('Hanggara')
            ->assertSeeText('29 September 2006')
            ->assertSeeText('Laki-laki')
            ->assertSeeText('Mahasiswa UHN')
            ->assertSeeText('Bulu tangkis')
            ->assertSeeText('Tidak dicantumkan')
            ->assertDontSeeText('Belum diisi');
    }

    public function test_other_profile_pages_still_render_without_database_data(): void
    {
        foreach ([
            '/gekya' => 'Gekya',
            '/anonim' => 'Anonim',
        ] as $path => $name) {
            $this->get($path)
                ->assertOk()
                ->assertSeeText($name)
                ->assertSeeText('Belum diisi');
        }
    }
}
