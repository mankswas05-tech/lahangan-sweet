<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Camping;
use App\Models\Pembayaran;
use App\Models\Pengunjung;
use App\Models\Reservasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_share_the_sidebar_and_header_except_full_width_homepage_preview(): void
    {
        $admin = Admin::query()->create([
            'username' => 'Admin Navigasi',
            'email' => 'navigasi@example.test',
            'password' => 'password',
        ]);
        $camping = Camping::query()->create([
            'nama_paket' => 'Paket Tes',
            'deskripsi' => 'Paket untuk pengujian.',
            'tarif' => 65000,
            'kapasitas_tenda' => 10,
            'status' => 'Aktif',
        ]);
        $visitor = Pengunjung::query()->create([
            'nama' => 'Pengunjung Tes',
            'email' => 'pengunjung-nav@example.test',
            'no_telepon' => '08123456789',
        ]);
        $reservation = Reservasi::query()->create([
            'id_pengunjung' => $visitor->id_pengunjung,
            'id_camping' => $camping->id_camping,
            'kode_reservasi' => 'LS-000001',
            'tanggal_checkin' => now()->addDay()->toDateString(),
            'tanggal_checkout' => now()->addDays(2)->toDateString(),
            'jenis_tenda' => 'sendiri',
            'jumlah_tenda_sewa' => 1,
            'jumlah_pengunjung' => 2,
            'status_reservasi' => 'Menunggu Verifikasi',
            'total_biaya' => 130000,
        ]);
        Pembayaran::query()->create([
            'id_reservasi' => $reservation->id_reservasi,
            'jenis_pembayaran' => 'DP',
            'jumlah_bayar' => 65000,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_transfer' => 'bukti-transfer/tes.pdf',
            'status_verifikasi' => 'Menunggu Verifikasi',
            'tanggal_pembayaran' => now(),
        ]);

        $this->actingAs($admin, 'admin');

        foreach ([
            'admin.dashboard',
            'admin.reservasi.index',
            'admin.pembayaran.index',
            'admin.camping.index',
            'admin.pengunjung.index',
            'admin.laporan.index',
        ] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee('data-admin-sidebar-toggle', false)
                ->assertSee('Data Camping')
                ->assertSee('Keluar')
                ->assertSee('aria-label="1 reservasi perlu ditindaklanjuti"', false);
        }

        $this->get(route('admin.pembayaran.index'))
            ->assertOk()
            ->assertSee('data-payment-proof', false)
            ->assertSee('data-proof-type="pdf"', false)
            ->assertSee('payment-proof-dialog', false)
            ->assertSee('Pratinjau PDF bukti pembayaran');

        $this->get(route('admin.beranda.preview'))
            ->assertOk()
            ->assertDontSee('data-admin-sidebar-toggle', false)
            ->assertSee('Edit Beranda');
    }

    public function test_dashboard_shows_requested_summary_and_latest_reservations(): void
    {
        $admin = Admin::query()->create([
            'username' => 'Admin Dashboard',
            'email' => 'dashboard@example.test',
            'password' => 'password',
        ]);
        $camping = Camping::query()->create([
            'nama_paket' => 'Paket Tes',
            'deskripsi' => 'Paket untuk pengujian.',
            'tarif' => 65000,
            'kapasitas_tenda' => 10,
            'status' => 'Aktif',
        ]);
        $visitor = Pengunjung::query()->create([
            'nama' => 'Pengunjung Dashboard',
            'email' => 'pengunjung-dashboard@example.test',
            'no_telepon' => '08123456789',
        ]);
        $reservation = Reservasi::query()->create([
            'id_pengunjung' => $visitor->id_pengunjung,
            'id_camping' => $camping->id_camping,
            'kode_reservasi' => 'LS-DASH01',
            'tanggal_checkin' => now()->toDateString(),
            'tanggal_checkout' => now()->addDay()->toDateString(),
            'jenis_tenda' => 'sendiri',
            'jumlah_tenda_sewa' => 2,
            'jumlah_pengunjung' => 3,
            'status_reservasi' => 'Terverifikasi',
            'total_biaya' => 150000,
        ]);
        Reservasi::query()->create([
            'id_pengunjung' => $visitor->id_pengunjung,
            'id_camping' => $camping->id_camping,
            'kode_reservasi' => 'LS-CANCEL1',
            'tanggal_checkin' => now()->toDateString(),
            'tanggal_checkout' => now()->addDay()->toDateString(),
            'jenis_tenda' => 'sendiri',
            'jumlah_tenda_sewa' => 5,
            'jumlah_pengunjung' => 5,
            'status_reservasi' => 'Dibatalkan',
            'total_biaya' => 250000,
        ]);
        Pembayaran::query()->create([
            'id_reservasi' => $reservation->id_reservasi,
            'jenis_pembayaran' => 'DP',
            'jumlah_bayar' => 150000,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_transfer' => 'bukti-transfer/dashboard.pdf',
            'status_verifikasi' => 'Terverifikasi',
            'tanggal_pembayaran' => now(),
        ]);
        Pembayaran::query()->create([
            'id_reservasi' => $reservation->id_reservasi,
            'jenis_pembayaran' => 'Pelunasan',
            'jumlah_bayar' => 50000,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_transfer' => 'bukti-transfer/dashboard-pending.pdf',
            'status_verifikasi' => 'Menunggu Verifikasi',
            'tanggal_pembayaran' => now(),
        ]);
        $this->actingAs($admin, 'admin');

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan aktivitas')
            ->assertSee('Reservasi hari ini')
            ->assertDontSee('reservasi perlu ditindaklanjuti')
            ->assertSee('Rp150.000')
            ->assertSee('LS-DASH01')
            ->assertSee('Pengunjung Dashboard')
            ->assertSee('title="1 reservasi pada hari', false)
            ->assertSee('20<span class="text-xl">%</span>', false);
    }
}
