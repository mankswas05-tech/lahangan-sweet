<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Camping;
use App\Models\Pembayaran;
use App\Models\Pengunjung;
use App\Models\Reservasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminReservasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_reservation_metrics_search_and_status_filter_use_database_records(): void
    {
        Storage::fake('public');
        $admin = Admin::query()->create([
            'username' => 'Admin Reservasi',
            'email' => 'reservasi-admin@example.test',
            'password' => 'password',
        ]);
        $camping = Camping::query()->create([
            'nama_paket' => 'Paket Tes',
            'deskripsi' => 'Paket untuk pengujian.',
            'tarif' => 65000,
            'kapasitas_tenda' => 20,
            'status' => 'Aktif',
        ]);
        $visitor = Pengunjung::query()->create([
            'nama' => 'Pengunjung Reservasi',
            'email' => 'pengunjung-reservasi@example.test',
            'no_telepon' => '08123456789',
        ]);

        $waitingPayment = $this->createReservation($camping, $visitor, 'LS-ABC123', 'Menunggu Verifikasi', 1);
        $verifiedReservation = $this->createReservation($camping, $visitor, 'LS-DEF456', 'Terverifikasi', 2);
        $verifiedReservation->update(['total_biaya' => 200000]);
        $this->createReservation($camping, $visitor, 'LS-GHI789', 'Menunggu DP', 1);

        $pendingPayment = Pembayaran::query()->create([
            'id_reservasi' => $waitingPayment->id_reservasi,
            'jenis_pembayaran' => 'DP',
            'jumlah_bayar' => 150000,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_transfer' => 'bukti-transfer/reservasi-test.pdf',
            'status_verifikasi' => 'Menunggu Verifikasi',
            'tanggal_pembayaran' => now(),
        ]);
        Storage::disk('public')->put('bukti-transfer/reservasi-test.pdf', 'test proof');
        Pembayaran::query()->create([
            'id_reservasi' => $verifiedReservation->id_reservasi,
            'jenis_pembayaran' => 'DP',
            'jumlah_bayar' => 200000,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_transfer' => 'bukti-transfer/reservasi-verified.pdf',
            'status_verifikasi' => 'Terverifikasi',
            'tanggal_pembayaran' => now(),
        ]);

        $this->actingAs($admin, 'admin');

        $this->get(route('admin.reservasi.index'))
            ->assertOk()
            ->assertSee('placeholder="Cari kode atau nama"', false)
            ->assertSee('>3</p>', false)
            ->assertSee('>1</p>', false)
            ->assertSee('4<span class="text-xl font-semibold text-stone-400"> / 20</span>', false)
            ->assertSee('Rp200.000')
            ->assertSee('LS-ABC123')
            ->assertSee('Lihat Bukti')
            ->assertSee(route('admin.reservasi.proof', $waitingPayment), false)
            ->assertDontSee('data-reservation-proof', false)
            ->assertDontSee('reservation-proof-dialog', false)
            ->assertDontSee('Verifikasi Pembayaran DP')
            ->assertSee('data-reservation-action="cancel"', false);

        $this->get(route('admin.reservasi.proof', $waitingPayment))
            ->assertOk()
            ->assertSee('id="admin-sidebar"', false)
            ->assertSee('Verifikasi Pembayaran DP')
            ->assertSee('Bukti transfer dari pelanggan')
            ->assertSee('title="Pratinjau PDF bukti transfer"', false)
            ->assertSee('Tolak Bukti')
            ->assertSee('Terima dan Konfirmasi DP')
            ->assertSee('proof-rejection-reason')
            ->assertSee(route('camping.ticket', $waitingPayment), false)
            ->assertSee('data-open-ticket', false)
            ->assertSee('https://wa.me/628123456789?text=', false)
            ->assertSee('Kirim Tiket WA')
            ->assertSee(route('admin.pembayaran.update', $pendingPayment), false);

        $this->get(route('admin.reservasi.index', ['search' => 'LS-ABC']))
            ->assertOk()
            ->assertSee('LS-ABC123')
            ->assertDontSee('LS-DEF456')
            ->assertDontSee('LS-GHI789');

        $this->get(route('admin.reservasi.index', ['status' => 'Menunggu DP']))
            ->assertOk()
            ->assertSee('LS-GHI789')
            ->assertDontSee('LS-ABC123')
            ->assertDontSee('LS-DEF456');

        $this->post(route('admin.pembayaran.update', $pendingPayment), [
            'status_verifikasi' => 'Terverifikasi',
        ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Pembayaran berhasil diverifikasi.');

        $this->assertDatabaseHas('pembayaran', [
            'id_pembayaran' => $pendingPayment->id_pembayaran,
            'status_verifikasi' => 'Terverifikasi',
            'id_admin' => $admin->id_admin,
        ]);
        $this->assertDatabaseHas('reservasi', [
            'id_reservasi' => $waitingPayment->id_reservasi,
            'status_reservasi' => 'Terverifikasi',
        ]);
    }

    public function test_admin_can_cancel_reservation_with_reason_and_prevent_pending_payment_verification(): void
    {
        $admin = Admin::query()->create([
            'username' => 'Admin Pembatalan',
            'email' => 'pembatalan-admin@example.test',
            'password' => 'password',
        ]);
        $camping = Camping::query()->create([
            'nama_paket' => 'Paket Tes',
            'deskripsi' => 'Paket untuk pengujian.',
            'tarif' => 65000,
            'kapasitas_tenda' => 20,
            'status' => 'Aktif',
        ]);
        $visitor = Pengunjung::query()->create([
            'nama' => 'Pengunjung Pembatalan',
            'email' => 'pengunjung-pembatalan@example.test',
            'no_telepon' => '08123456789',
        ]);
        $reservation = $this->createReservation($camping, $visitor, 'LS-CANCEL1', 'Menunggu Verifikasi', 1);
        $payment = Pembayaran::query()->create([
            'id_reservasi' => $reservation->id_reservasi,
            'jenis_pembayaran' => 'DP',
            'jumlah_bayar' => 150000,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_transfer' => 'bukti-transfer/cancel-test.pdf',
            'status_verifikasi' => 'Menunggu Verifikasi',
            'tanggal_pembayaran' => now(),
        ]);
        $reason = 'Bukti transfer DP tidak sesuai dengan nominal reservasi.';
        $cancelUrl = route('admin.reservasi.cancel', $reservation);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.reservasi.index'))
            ->assertOk()
            ->assertSee($cancelUrl, false)
            ->assertSee('reservation-cancel-dialog', false)
            ->assertSee('name="alasan_pembatalan"', false);

        $this->from(route('admin.reservasi.index'))
            ->post($cancelUrl)
            ->assertRedirect(route('admin.reservasi.index'))
            ->assertSessionHasErrors('alasan_pembatalan');

        $this->from(route('admin.reservasi.index'))
            ->post($cancelUrl, ['alasan_pembatalan' => $reason])
            ->assertRedirect(route('admin.reservasi.index'))
            ->assertSessionHas('success', 'Reservasi berhasil dibatalkan. Alasan pembatalan telah disimpan.');

        $this->assertDatabaseHas('reservasi', [
            'id_reservasi' => $reservation->id_reservasi,
            'id_admin' => $admin->id_admin,
            'status_reservasi' => 'Dibatalkan',
            'alasan_pembatalan' => $reason,
        ]);
        $this->assertDatabaseHas('pembayaran', [
            'id_pembayaran' => $payment->id_pembayaran,
            'id_admin' => $admin->id_admin,
            'status_verifikasi' => 'Bukti Ditolak',
        ]);

        $this->post(route('admin.pembayaran.update', $payment), [
            'status_verifikasi' => 'Terverifikasi',
        ])->assertSessionHasErrors('status_verifikasi');

        $this->post(route('orders.search'), [
            'kode_booking' => $reservation->kode_booking,
            'no_telepon' => $visitor->no_telepon,
        ])
            ->assertOk()
            ->assertSee('Alasan pembatalan:')
            ->assertSee($reason);
    }

    public function test_admin_must_give_reason_when_rejecting_payment_proof(): void
    {
        $admin = Admin::query()->create([
            'username' => 'Admin Bukti',
            'email' => 'admin-bukti@example.test',
            'password' => 'password',
        ]);
        $camping = Camping::query()->create([
            'nama_paket' => 'Paket Tes',
            'deskripsi' => 'Paket untuk pengujian.',
            'tarif' => 65000,
            'kapasitas_tenda' => 20,
            'status' => 'Aktif',
        ]);
        $visitor = Pengunjung::query()->create([
            'nama' => 'Pengunjung Bukti',
            'email' => 'pengunjung-bukti@example.test',
            'no_telepon' => '08123456789',
        ]);
        $reservation = $this->createReservation($camping, $visitor, 'LS-REJECT1', 'Menunggu Verifikasi', 1);
        $payment = Pembayaran::query()->create([
            'id_reservasi' => $reservation->id_reservasi,
            'jenis_pembayaran' => 'DP',
            'jumlah_bayar' => 150000,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_transfer' => 'bukti-transfer/reject-test.jpg',
            'status_verifikasi' => 'Menunggu Verifikasi',
            'tanggal_pembayaran' => now(),
        ]);
        $updateUrl = route('admin.pembayaran.update', $payment);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.reservasi.index'))
            ->post($updateUrl, ['status_verifikasi' => 'Bukti Ditolak'])
            ->assertRedirect(route('admin.reservasi.index'))
            ->assertSessionHasErrors('alasan_penolakan');

        $reason = 'Nominal pada bukti tidak sesuai.';
        $this->from(route('admin.reservasi.index'))
            ->post($updateUrl, [
                'status_verifikasi' => 'Bukti Ditolak',
                'alasan_penolakan' => $reason,
            ])
            ->assertRedirect(route('admin.reservasi.index'))
            ->assertSessionHas('success', 'Bukti pembayaran ditolak.');

        $this->assertDatabaseHas('pembayaran', [
            'id_pembayaran' => $payment->id_pembayaran,
            'status_verifikasi' => 'Bukti Ditolak',
            'alasan_penolakan' => $reason,
        ]);
        $this->assertDatabaseHas('reservasi', [
            'id_reservasi' => $reservation->id_reservasi,
            'status_reservasi' => 'Bukti Ditolak',
        ]);

        $this->post(route('orders.search'), [
            'kode_booking' => $reservation->kode_booking,
            'no_telepon' => $visitor->no_telepon,
        ])
            ->assertOk()
            ->assertSee($reason);
    }

    private function createReservation(
        Camping $camping,
        Pengunjung $visitor,
        string $code,
        string $status,
        int $tentCount,
    ): Reservasi {
        return Reservasi::query()->create([
            'id_pengunjung' => $visitor->id_pengunjung,
            'id_camping' => $camping->id_camping,
            'kode_reservasi' => $code,
            'tanggal_checkin' => now()->toDateString(),
            'tanggal_checkout' => now()->addDay()->toDateString(),
            'jenis_tenda' => 'sewa',
            'jumlah_tenda_sewa' => $tentCount,
            'jumlah_pengunjung' => $tentCount * 2,
            'status_reservasi' => $status,
            'total_biaya' => 300000,
        ]);
    }
}
