<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Destana;
use App\Models\SubDistrict;
use App\Models\User;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DestanaControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_form_saves_destana_without_a_status(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin_praben',
        ]));

        $subDistrict = SubDistrict::create([
            'name' => 'Kecamatan Uji',
        ]);
        $village = Village::create([
            'subdistrict_id' => $subDistrict->id,
            'name' => 'Desa Uji',
        ]);

        $this->get(route('destana.create'))
            ->assertDontSee('name="status"', false);

        $this->assertFalse(Schema::hasColumn('destanas', 'status'));

        $response = $this->post(route('destana.store'), [
            'village_id' => $village->id,
            'leader_name' => 'Ketua Desa Uji, S.PD',
            'phone_number' => '081234567890',
        ]);

        $response->assertRedirect(route('destana.index'));
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('destanas', [
            'village_id' => $village->id,
            'leader_name' => 'KETUA DESA UJI, S.PD',
            'phone_number' => '081234567890',
        ]);
    }

    public function test_uploaded_sk_is_saved_and_shown_in_the_destana_list(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin_praben',
        ]));

        $this->get(route('destana.create'))
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('Upload SK Prabencana (PDF, maksimal 2MB)');

        $subDistrict = SubDistrict::create([
            'name' => 'Kecamatan Uji',
        ]);
        $village = Village::create([
            'subdistrict_id' => $subDistrict->id,
            'name' => 'Desa Uji',
        ]);
        Storage::fake('public');

        $response = $this->post(route('destana.store'), [
            'village_id' => $village->id,
            'leader_name' => 'KETUA UJI',
            'phone_number' => '081234567890',
            'file_sk' => UploadedFile::fake()->create('sk-destana.pdf', 10, 'application/pdf'),
        ]);

        $response->assertRedirect(route('destana.index'));
        $response->assertSessionHasNoErrors();

        $destana = Destana::query()->where('leader_name', 'KETUA UJI')->firstOrFail();
        $this->assertDatabaseHas('destanas', [
            'id' => $destana->id,
            'file_sk' => $destana->file_sk,
        ]);
        Storage::disk('public')->assertExists($destana->file_sk);

        $this->get(route('destana.index'))
            ->assertSee('Lihat SK')
            ->assertSee('href="'.asset('storage/'.$destana->file_sk).'"', false);
    }

    public function test_sk_larger_than_2mb_is_rejected_with_a_validation_message(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin_praben',
        ]));

        $subDistrict = SubDistrict::create([
            'name' => 'Kecamatan Uji',
        ]);
        $village = Village::create([
            'subdistrict_id' => $subDistrict->id,
            'name' => 'Desa Uji',
        ]);

        $this->from(route('destana.create'))
            ->post(route('destana.store'), [
                'village_id' => $village->id,
                'leader_name' => 'KETUA UJI',
                'phone_number' => '081234567890',
                'file_sk' => UploadedFile::fake()->create('sk-destana.pdf', 2049, 'application/pdf'),
            ])
            ->assertRedirect(route('destana.create'))
            ->assertSessionHasErrors([
                'file_sk' => 'Ukuran file SK tidak boleh lebih dari 2MB.',
            ]);

        $this->assertDatabaseMissing('destanas', [
            'leader_name' => 'KETUA UJI',
        ]);
    }

    public function test_oversized_destana_request_redirects_to_a_form_with_a_friendly_error(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin_praben',
        ]));

        $response = $this->from(route('destana.create'))
            ->call('POST', route('destana.store'), [
                'village_id' => 1,
                'leader_name' => 'KETUA UJI',
                'phone_number' => '081234567890',
            ], [], [], [
                'CONTENT_LENGTH' => (string) (20 * 1024 * 1024),
            ])
            ->assertRedirect(route('destana.create', ['upload_error' => 'file_too_large']));

        $this->get($response->headers->get('Location'))
            ->assertSee('Ukuran file SK tidak boleh lebih dari 2MB. Silakan pilih file yang lebih kecil.');
    }

    public function test_edit_form_displays_the_current_sk_and_accepts_a_replacement(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin_praben',
        ]));

        $subDistrict = SubDistrict::create([
            'name' => 'Kecamatan Uji',
        ]);
        $village = Village::create([
            'subdistrict_id' => $subDistrict->id,
            'name' => 'Desa Uji',
        ]);
        Storage::fake('public');
        Storage::disk('public')->put('destana/sk/sk-lama.pdf', 'old pdf');
        $destana = Destana::create([
            'village_id' => $village->id,
            'leader_name' => 'KETUA UJI',
            'phone_number' => '081234567890',
            'file_sk' => 'destana/sk/sk-lama.pdf',
        ]);

        $this->get(route('destana.edit', $destana))
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertDontSee('name="status"', false)
            ->assertSee('Ganti SK Prabencana (PDF, maksimal 2MB)')
            ->assertSee('Kosongkan jika tidak ingin mengganti SK saat ini.')
            ->assertSee('href="'.asset('storage/'.$destana->file_sk).'"', false);

        $response = $this->put(route('destana.update', $destana), [
            'village_id' => $village->id,
            'leader_name' => 'KETUA UJI',
            'phone_number' => '081234567890',
            'file_sk' => UploadedFile::fake()->create('sk-baru.pdf', 10, 'application/pdf'),
        ]);

        $response->assertRedirect(route('destana.index'));
        $response->assertSessionHasNoErrors();

        $destana->refresh();
        $this->assertDatabaseHas('destanas', [
            'id' => $destana->id,
            'file_sk' => $destana->file_sk,
        ]);
        Storage::disk('public')->assertExists($destana->file_sk);
        Storage::disk('public')->assertMissing('destana/sk/sk-lama.pdf');
    }

    public function test_editing_destana_without_a_new_sk_keeps_the_current_file(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin_praben',
        ]));

        $subDistrict = SubDistrict::create([
            'name' => 'Kecamatan Uji',
        ]);
        $village = Village::create([
            'subdistrict_id' => $subDistrict->id,
            'name' => 'Desa Uji',
        ]);
        Storage::fake('public');
        Storage::disk('public')->put('destana/sk/sk-lama.pdf', 'old pdf');
        $destana = Destana::create([
            'village_id' => $village->id,
            'leader_name' => 'KETUA UJI',
            'phone_number' => '081234567890',
            'file_sk' => 'destana/sk/sk-lama.pdf',
        ]);

        $response = $this->put(route('destana.update', $destana), [
            'village_id' => $village->id,
            'leader_name' => 'KETUA UJI',
            'phone_number' => '081234567890',
        ]);

        $response->assertRedirect(route('destana.index'));
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('destanas', [
            'id' => $destana->id,
            'file_sk' => 'destana/sk/sk-lama.pdf',
        ]);
        Storage::disk('public')->assertExists('destana/sk/sk-lama.pdf');
    }

    public function test_oversized_edit_request_redirects_to_edit_form_with_a_friendly_error(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin_praben',
        ]));

        $subDistrict = SubDistrict::create([
            'name' => 'Kecamatan Uji',
        ]);
        $village = Village::create([
            'subdistrict_id' => $subDistrict->id,
            'name' => 'Desa Uji',
        ]);
        $destana = Destana::create([
            'village_id' => $village->id,
            'leader_name' => 'KETUA UJI',
            'phone_number' => '081234567890',
        ]);

        $response = $this->from(route('destana.edit', $destana))
            ->call('POST', route('destana.update', $destana), [
                '_method' => 'PUT',
            ], [], [], [
                'CONTENT_LENGTH' => (string) (20 * 1024 * 1024),
            ])
            ->assertRedirect(route('destana.edit', [
                'destana' => $destana->id,
                'upload_error' => 'file_too_large',
            ]));

        $this->get($response->headers->get('Location'))
            ->assertSee('Ukuran file SK tidak boleh lebih dari 2MB. Silakan pilih file yang lebih kecil.');
    }
}
