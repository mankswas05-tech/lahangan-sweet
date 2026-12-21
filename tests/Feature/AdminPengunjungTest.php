<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Camping;
use App\Models\Pengunjung;
use App\Models\Reservasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPengunjungTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_statistics_search_and_status_filter_use_reservation_data(): void
    {
        $admin = Admin::query()->create([
            'username' => 'Admin Pengunjung',
            'email' => 'pengunjung-admin@example.test',
            'password' => 'password',
        ]);
        $camping = Camping::query()->create([
            'nama_paket' => 'Paket Tes',
            'deskripsi' => 'Paket untuk pengujian.',
            'tarif' => 65000,
            'kapasitas_tenda' => 10,
            'status' => 'Aktif',
        ]);
        $returningVisitor = $this->createVisitor('Visitor Alpha', 'alpha@example.test', '08111111111');
        $completedVisitor = $this->createVisitor('Visitor Beta', 'beta@example.test', '08222222222');
        $newVisitor = $this->createVisitor('Visitor Gamma', 'gamma@example.test', '08333333333');
        $upcomingVisitor = $this->createVisitor('Visitor Delta', 'delta@example.test', '08444444444');

        $this->createReservation($camping, $returningVisitor, 'LS-ALPHA01', now()->subDays(10), now()->subDays(8));
        $this->createReservation($camping, $returningVisitor, 'LS-ALPHA02', now(), now()->addDay());
        $this->createReservation($camping, $completedVisitor, 'LS-BETA01', now()->subDays(5), now()->subDays(4));
        $this->createReservation($camping, $upcomingVisitor, 'LS-DELTA01', now()->addDays(5), now()->addDays(6));

        $this->actingAs($admin, 'admin');

        $this->get(route('admin.pengunjung.index'))
            ->assertOk()
            ->assertSee('placeholder="Cari nama atau kontak"', false)
            ->assertSee('Visitor Alpha')
            ->assertSee('Visitor Beta')
            ->assertSee('Visitor Gamma')
            ->assertSee('Visitor Delta')
            ->assertSee('2x')
            ->assertSee('Menginap')
            ->assertSee('Selesai')
            ->assertSee('Terkonfirmasi')
            ->assertSee('>4</p>', false)
            ->assertSee('>1</p>', false);

        $this->get(route('admin.pengunjung.index', ['search' => '082222']))
            ->assertOk()
            ->assertSee('Visitor Beta')
            ->assertDontSee('Visitor Alpha')
            ->assertDontSee('Visitor Gamma');

        $this->get(route('admin.pengunjung.index', ['status' => 'Menginap']))
            ->assertOk()
            ->assertSee('Visitor Alpha')
            ->assertDontSee('Visitor Beta')
            ->assertDontSee('Visitor Gamma');

        $this->get(route('admin.pengunjung.index', ['status' => 'Belum berkunjung']))
            ->assertOk()
            ->assertSee('Visitor Gamma')
            ->assertDontSee('Visitor Alpha')
            ->assertDontSee('Visitor Beta')
            ->assertDontSee('Visitor Delta');

        $this->get(route('admin.pengunjung.index', ['status' => 'Terkonfirmasi']))
            ->assertOk()
            ->assertSee('Visitor Delta')
            ->assertDontSee('Visitor Alpha')
            ->assertDontSee('Visitor Beta')
            ->assertDontSee('Visitor Gamma');
    }

    private function createVisitor(string $name, string $email, string $phone): Pengunjung
    {
        return Pengunjung::query()->create([
            'nama' => $name,
            'email' => $email,
            'no_telepon' => $phone,
        ]);
    }

    private function createReservation(
        Camping $camping,
        Pengunjung $visitor,
        string $code,
        \Carbon\CarbonInterface $checkin,
        \Carbon\CarbonInterface $checkout,
    ): Reservasi {
        return Reservasi::query()->create([
            'id_pengunjung' => $visitor->id_pengunjung,
            'id_camping' => $camping->id_camping,
            'kode_reservasi' => $code,
            'tanggal_checkin' => $checkin->toDateString(),
            'tanggal_checkout' => $checkout->toDateString(),
            'jenis_tenda' => 'sendiri',
            'jumlah_tenda_sewa' => 1,
            'jumlah_pengunjung' => 2,
            'status_reservasi' => 'Terverifikasi',
            'total_biaya' => 150000,
        ]);
    }
}
