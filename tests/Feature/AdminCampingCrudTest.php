<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Camping;
use App\Models\Pengunjung;
use App\Models\Reservasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCampingCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_camping_package(): void
    {
        $this->actingAs($this->createAdmin(), 'admin');

        $this->post(route('admin.camping.store'), $this->campingInput())
            ->assertRedirect(route('admin.camping.index'))
            ->assertSessionHas('success');

        $camping = Camping::query()->where('nama_paket', 'Paket Baru')->firstOrFail();
        $this->assertDatabaseHas('camping', [
            'id_camping' => $camping->id_camping,
            'tarif' => 75000,
            'tarif_sewa_tenda' => 300000,
            'status' => 'Aktif',
        ]);

        $this->put(route('admin.camping.update', $camping), $this->campingInput([
            'nama_paket' => 'Paket Diperbarui',
            'tarif' => 90000,
            'tarif_sewa_tenda' => 350000,
            'status' => 'Tidak Aktif',
        ]))->assertRedirect(route('admin.camping.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('camping', [
            'id_camping' => $camping->id_camping,
            'nama_paket' => 'Paket Diperbarui',
            'tarif' => 90000,
            'tarif_sewa_tenda' => 350000,
            'status' => 'Tidak Aktif',
        ]);

        $this->delete(route('admin.camping.destroy', $camping))
            ->assertRedirect(route('admin.camping.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('camping', ['id_camping' => $camping->id_camping]);
    }

    public function test_admin_cannot_delete_a_package_used_by_reservations(): void
    {
        $this->actingAs($this->createAdmin(), 'admin');
        $camping = Camping::query()->create($this->campingInput());
        $visitor = Pengunjung::query()->create([
            'nama' => 'Pengunjung Tes',
            'email' => 'pengunjung-camping@example.test',
            'no_telepon' => '08123456789',
        ]);

        Reservasi::query()->create([
            'id_pengunjung' => $visitor->id_pengunjung,
            'id_camping' => $camping->id_camping,
            'kode_reservasi' => 'LS-000001',
            'tanggal_checkin' => now()->addDay()->toDateString(),
            'tanggal_checkout' => now()->addDays(2)->toDateString(),
            'jenis_tenda' => 'sendiri',
            'jumlah_tenda_sewa' => 1,
            'jumlah_pengunjung' => 1,
            'status_reservasi' => 'Menunggu DP',
            'total_biaya' => 75000,
        ]);

        $this->delete(route('admin.camping.destroy', $camping))
            ->assertRedirect(route('admin.camping.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('camping', ['id_camping' => $camping->id_camping]);
    }

    public function test_admin_can_open_the_create_package_form(): void
    {
        $this->actingAs($this->createAdmin(), 'admin')
            ->get(route('admin.camping.create'))
            ->assertOk()
            ->assertSee('Tambah Paket Camping')
            ->assertSee('data-admin-sidebar-toggle', false);
    }

    public function test_camping_index_uses_admin_summary_cards_and_styled_table(): void
    {
        Camping::query()->create($this->campingInput());
        Camping::query()->create($this->campingInput([
            'nama_paket' => 'Paket Nonaktif',
            'status' => 'Tidak Aktif',
            'kapasitas_tenda' => 8,
        ]));

        $this->actingAs($this->createAdmin(), 'admin')
            ->get(route('admin.camping.index'))
            ->assertOk()
            ->assertSee('data-admin-sidebar-toggle', false)
            ->assertSee('Total paket camping')
            ->assertSee('Paket aktif')
            ->assertSee('Kapasitas tenda aktif')
            ->assertSee('Daftar paket camping')
            ->assertSee('Paket Baru')
            ->assertSee('Paket Nonaktif')
            ->assertSee('12 tenda')
            ->assertSee('Tenda sendiri / orang / malam')
            ->assertSee('Sewa / tenda / malam');
    }

    private function createAdmin(): Admin
    {
        return Admin::query()->create([
            'username' => 'Admin Camping',
            'email' => 'admin-camping@example.test',
            'password' => 'password',
        ]);
    }

    private function campingInput(array $overrides = []): array
    {
        return array_merge([
            'nama_paket' => 'Paket Baru',
            'deskripsi' => 'Paket camping untuk pengunjung.',
            'tarif' => 75000,
            'tarif_sewa_tenda' => 300000,
            'kapasitas_tenda' => 12,
            'status' => 'Aktif',
        ], $overrides);
    }
}
