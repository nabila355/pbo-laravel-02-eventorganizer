<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Event;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventOrganizerTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function staff(): User
    {
        return User::factory()->create(['role' => 'user']);
    }

    private function makeEvent(float $budgetLimit): Event
    {
        $client = Client::create(['name' => 'PT Maju Jaya']);

        return Event::create([
            'client_id' => $client->id,
            'name' => 'Wedding Test',
            'event_date' => '2026-12-31',
            'location' => 'Gedung Test',
            'budget_limit' => $budgetLimit,
            'status' => 'draft',
        ]);
    }

    public function test_tamu_yang_belum_login_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('clients.index'))->assertRedirect(route('login'));
    }

    public function test_user_biasa_boleh_melihat_daftar_klien(): void
    {
        $this->actingAs($this->staff())
            ->get(route('clients.index'))
            ->assertOk();
    }

    public function test_user_biasa_tidak_boleh_menambah_klien(): void
    {
        $this->actingAs($this->staff())
            ->post(route('clients.store'), ['name' => 'Klien Baru'])
            ->assertForbidden();

        $this->assertDatabaseCount('clients', 0);
    }

    public function test_admin_boleh_menambah_klien(): void
    {
        $this->actingAs($this->admin())
            ->post(route('clients.store'), ['name' => 'Klien Baru'])
            ->assertRedirect(route('clients.index'));

        $this->assertDatabaseHas('clients', ['name' => 'Klien Baru']);
    }

    public function test_validasi_menolak_nama_klien_kosong(): void
    {
        $this->actingAs($this->admin())
            ->post(route('clients.store'), ['name' => ''])
            ->assertSessionHasErrors('name');
    }

    public function test_vendor_dalam_anggaran_berhasil_ditambahkan(): void
    {
        $event = $this->makeEvent(8000000);
        $vendor = Vendor::create(['name' => 'Panggung Jaya', 'type' => 'stage', 'base_rate' => 500000]);

        $this->actingAs($this->admin())
            ->post(route('events.budgets.store', $event), [
                'vendor_id' => $vendor->id,
                'quantity' => 6,
            ])
            ->assertRedirect(route('events.show', $event));

        $this->assertDatabaseHas('budgets', ['event_id' => $event->id, 'cost' => 3000000]);
    }

    public function test_vendor_yang_melebihi_anggaran_ditolak(): void
    {
        $event = $this->makeEvent(1000000);
        $vendor = Vendor::create(['name' => 'Panggung Jaya', 'type' => 'stage', 'base_rate' => 500000]);

        $this->actingAs($this->admin())
            ->post(route('events.budgets.store', $event), [
                'vendor_id' => $vendor->id,
                'quantity' => 6, // 3.000.000 > 1.000.000
            ])
            ->assertSessionHasErrors('budget');

        $this->assertDatabaseCount('budgets', 0);
    }
}
