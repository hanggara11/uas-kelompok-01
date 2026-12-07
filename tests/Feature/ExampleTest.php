<?php

namespace Tests\Feature;

use App\Models\Gekya;
use App\Models\HanggaraProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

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
            ->assertSee('Simpan Biodata')
            ->assertDontSeeText('Belum diisi');
    }

    public function test_hanggara_biodata_can_be_created_updated_and_deleted(): void
    {
        $this->post('/hanggara', [
            'birth_place' => 'Jakarta',
            'birth_date' => '2006-09-29',
            'gender' => 'Laki-laki',
            'address' => 'Jl. Mawar',
            'education' => 'Mahasiswa UHN',
            'hobby' => 'Bulu tangkis',
        ])->assertRedirect('/hanggara');

        $profile = HanggaraProfile::first();
        $this->assertNotNull($profile);
        $this->assertSame('Jakarta', $profile->birth_place);

        $this->put("/hanggara/{$profile->id}", [
            'birth_place' => 'Bandung',
            'birth_date' => '2006-09-30',
            'gender' => 'Laki-laki',
            'address' => 'Jl. Melati',
            'education' => 'Universitas UHN',
            'hobby' => 'Badminton',
        ])->assertRedirect('/hanggara');

        $this->assertDatabaseHas('hanggara_profiles', [
            'id' => $profile->id,
            'birth_place' => 'Bandung',
            'education' => 'Universitas UHN',
        ]);

        $this->delete("/hanggara/{$profile->id}")
            ->assertRedirect('/hanggara');

        $this->assertDatabaseMissing('hanggara_profiles', ['id' => $profile->id]);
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

    public function test_gekya_biodata_can_be_created_updated_and_deleted(): void
    {
        $this->post('/gekya', [
            'birth_place' => 'Jakarta',
            'birth_date' => '2004-05-10',
            'gender' => 'Perempuan',
            'address' => 'Jl. Mawar',
            'education' => 'Universitas Indonesia',
            'hobby' => 'Membaca',
        ])->assertRedirect('/gekya');

        $gekya = Gekya::first();
        $this->assertNotNull($gekya);
        $this->assertSame('Jakarta', $gekya->birth_place);

        $this->put("/gekya/{$gekya->id}", [
            'birth_place' => 'Bandung',
            'birth_date' => '2004-05-11',
            'gender' => 'Perempuan',
            'address' => 'Jl. Melati',
            'education' => 'Institut Teknologi Bandung',
            'hobby' => 'Menulis',
        ])->assertRedirect('/gekya');

        $this->assertDatabaseHas('gekya_profiles', [
            'id' => $gekya->id,
            'birth_place' => 'Bandung',
            'education' => 'Institut Teknologi Bandung',
        ]);

        $this->delete("/gekya/{$gekya->id}")
            ->assertRedirect('/gekya');

        $this->assertDatabaseMissing('gekya_profiles', ['id' => $gekya->id]);
    }

    public function test_gekya_biodata_rejects_invalid_input_and_duplicate_profiles(): void
    {
        $this->from('/gekya')
            ->post('/gekya', ['birth_place' => str_repeat('a', 101)])
            ->assertRedirect('/gekya')
            ->assertSessionHasErrors('birth_place');

        $this->assertDatabaseCount('gekya_profiles', 0);

        Gekya::create(['birth_place' => 'Jakarta']);

        $this->from('/gekya')
            ->post('/gekya', ['birth_place' => 'Bandung'])
            ->assertRedirect('/gekya')
            ->assertSessionHasErrors('profile');

        $this->assertDatabaseCount('gekya_profiles', 1);
    }
}
