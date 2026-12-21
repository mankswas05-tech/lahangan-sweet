<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Camping;
use App\Models\Pembayaran;
use App\Models\Pengunjung;
use App\Models\Reservasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ReservasiFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_reservation_uses_ticket_price_per_visitor_per_night(): void
    {
        $camping = $this->createCamping();
        $checkin = now()->addDays(10)->toDateString();
        $checkout = now()->addDays(12)->toDateString();

        $this->post(route('camping.store'), $this->reservationInput($camping, [
            'tanggal_checkin' => $checkin,
            'tanggal_checkout' => $checkout,
            'jenis_tenda' => 'sendiri',
            'jumlah_tenda_sewa' => 1,
            'jumlah_pengunjung' => 2,
        ]))->assertRedirect(route('camping.success', 1));

        $this->assertDatabaseHas('reservasi', [
            'id_reservasi' => 1,
            'kode_reservasi' => 'LS-000001',
            'status_reservasi' => 'Menunggu DP',
            'opsi_pembayaran' => 'dp_50',
            'total_biaya' => 260000,
        ]);

        $this->get(route('camping.success', 1))
            ->assertOk()
            ->assertSee('data-open-ticket', false)
            ->assertSee('reservation-ticket-dialog', false);

        $this->post(route('orders.search'), [
            'kode_booking' => 'LS-000001',
            'no_telepon' => '08123456789',
        ])
            ->assertOk()
            ->assertSee('Cetak Tiket')
            ->assertSee('data-open-ticket', false)
            ->assertSee(route('camping.ticket', 1), false)
            ->assertSee('reservation-ticket-dialog', false);

        $this->get(route('camping.ticket', 1))
            ->assertOk()
            ->assertSee('Tiket Reservasi Camping')
            ->assertSee('LS-000001')
            ->assertSee('<title>LS-000001, Pengunjung Test, '.\Carbon\Carbon::parse($checkin)->format('d-m-Y').'</title>', false)
            ->assertSee('src="'.asset('images/logo1.png').'"', false);

        $this->post(route('camping.store'), $this->reservationInput($camping, [
            'tanggal_checkin' => $checkin,
            'tanggal_checkout' => $checkout,
            'jenis_tenda' => 'sendiri',
            'jumlah_tenda_sewa' => 2,
            'jumlah_pengunjung' => 4,
        ]))->assertRedirect(route('camping.success', 2));

        $this->assertDatabaseHas('reservasi', [
            'id_reservasi' => 2,
            'total_biaya' => 520000,
        ]);
        $this->get(route('camping.ticket', 1))
            ->assertRedirect(route('orders.check'));
        $this->assertDatabaseCount('pengunjung', 1);
    }

    public function test_admin_can_print_the_same_ticket_from_reservations(): void
    {
        $camping = $this->createCamping();
        $visitor = Pengunjung::query()->create([
            'nama' => 'Pengunjung Admin',
            'email' => 'pengunjung-admin@example.test',
            'no_telepon' => '08123456789',
            'created_at' => now(),
        ]);
        $reservation = Reservasi::query()->create([
            'id_pengunjung' => $visitor->id_pengunjung,
            'id_camping' => $camping->id_camping,
            'kode_reservasi' => 'LS-PRINT01',
            'tanggal_checkin' => now()->addDays(10)->toDateString(),
            'tanggal_checkout' => now()->addDays(11)->toDateString(),
            'jenis_tenda' => 'sendiri',
            'jumlah_tenda_sewa' => 1,
            'jumlah_pengunjung' => 2,
            'status_reservasi' => 'Terverifikasi',
            'total_biaya' => 130000,
            'created_at' => now(),
        ]);
        Pembayaran::query()->create([
            'id_reservasi' => $reservation->id_reservasi,
            'jenis_pembayaran' => 'Pelunasan',
            'jumlah_bayar' => 130000,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_transfer' => 'bukti-transfer/tiket-lunas.pdf',
            'status_verifikasi' => 'Terverifikasi',
            'tanggal_pembayaran' => now(),
        ]);
        $admin = Admin::query()->create([
            'username' => 'Admin Tiket',
            'email' => 'admin-tiket@example.test',
            'password' => 'password',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.reservasi.index'))
            ->assertOk()
            ->assertSee(route('admin.reservasi.proof', $reservation), false);

        $this->get(route('admin.reservasi.proof', $reservation))
            ->assertOk()
            ->assertSee(route('camping.ticket', $reservation), false)
            ->assertSee('data-open-ticket', false)
            ->assertSee('reservation-ticket-dialog', false);

        $this->get(route('camping.ticket', $reservation))
            ->assertOk()
            ->assertSee('Tiket Reservasi Camping')
            ->assertSee('LS-PRINT01')
            ->assertSee('Pengunjung Admin');

        $sharedTicketUrl = URL::temporarySignedRoute(
            'camping.ticket',
            now()->addMinutes(10),
            ['reservasi' => $reservation->id_reservasi]
        );
        Auth::guard('admin')->logout();
        $this->get($sharedTicketUrl)
            ->assertOk()
            ->assertSee('LS-PRINT01')
            ->assertSee('Pengunjung Admin');

        $reservation->update(['total_biaya' => 260000]);
        $updatedSharedTicketUrl = URL::temporarySignedRoute(
            'camping.ticket',
            now()->addMinutes(10),
            ['reservasi' => $reservation->id_reservasi]
        );
        $this->get($updatedSharedTicketUrl)
            ->assertOk()
            ->assertSee('LS-PRINT01');
    }

    public function test_tent_rental_price_is_per_tent_and_each_tent_covers_two_people(): void
    {
        $camping = $this->createCamping();

        $checkin = now()->addDays(10)->toDateString();
        $checkout = now()->addDays(12)->toDateString();

        $this->post(route('camping.store'), $this->reservationInput($camping, [
            'tanggal_checkin' => $checkin,
            'tanggal_checkout' => $checkout,
            'jenis_tenda' => 'sewa',
            'jumlah_tenda_sewa' => 2,
            'jumlah_pengunjung' => 4,
        ]))->assertRedirect(route('camping.success', 1));

        $this->assertDatabaseHas('reservasi', [
            'id_reservasi' => 1,
            'total_biaya' => 1200000,
        ]);

        $this->from(route('camping.plan'))
            ->post(route('camping.store'), $this->reservationInput($camping, [
                'jenis_tenda' => 'sewa',
                'jumlah_tenda_sewa' => 1,
                'jumlah_pengunjung' => 3,
            ]))
            ->assertRedirect(route('camping.plan'))
            ->assertSessionHasErrors('jumlah_pengunjung');

        $this->assertDatabaseCount('reservasi', 1);
    }

    public function test_reservation_form_displays_both_tent_price_options(): void
    {
        $this->createCamping();

        $this->get(route('camping.plan'))
            ->assertOk()
            ->assertSee('Rp65.000/orang/malam')
            ->assertSee('Rp300.000/tenda/malam')
            ->assertSee('Sewa tenda')
            ->assertSee('Bayar full')
            ->assertSee('DP 50%');
    }

    public function test_visitor_can_choose_full_payment_and_upload_the_full_amount(): void
    {
        Storage::fake('public');
        $camping = $this->createCamping();
        $input = $this->reservationInput($camping, [
            'tanggal_checkin' => now()->addDays(10)->toDateString(),
            'tanggal_checkout' => now()->addDays(12)->toDateString(),
            'jenis_tenda' => 'sendiri',
            'jumlah_tenda_sewa' => 1,
            'jumlah_pengunjung' => 2,
            'opsi_pembayaran' => 'full',
        ]);

        $this->post(route('camping.store'), $input)
            ->assertRedirect(route('camping.success', 1));

        $reservation = Reservasi::query()->findOrFail(1);
        $this->assertSame('full', $reservation->opsi_pembayaran);
        $this->assertSame(260000.0, $reservation->jumlah_tagihan_awal);

        $this->get(route('camping.success', $reservation))
            ->assertOk()
            ->assertSee('Bayar full')
            ->assertSee('Rp260.000');

        $this->post(route('reservasi.payment.store', $reservation), [
            'bukti_transfer' => UploadedFile::fake()->create('pelunasan.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('reservasi.payment.create', $reservation));

        $this->assertDatabaseHas('pembayaran', [
            'id_reservasi' => $reservation->id_reservasi,
            'jenis_pembayaran' => 'Pelunasan',
            'jumlah_bayar' => 260000,
            'status_verifikasi' => 'Menunggu Verifikasi',
        ]);

        $payment = $reservation->pembayarans()->firstOrFail();
        $admin = Admin::query()->create([
            'username' => 'Admin Pelunasan',
            'email' => 'admin-pelunasan@example.test',
            'password' => 'password',
        ]);
        $this->actingAs($admin, 'admin')
            ->post(route('admin.pembayaran.update', $payment), [
                'status_verifikasi' => 'Terverifikasi',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        Auth::guard('admin')->logout();
        $this->get(route('camping.success', $reservation))
            ->assertOk()
            ->assertSee('data-open-ticket', false)
            ->assertSee('reservation-ticket-dialog', false);
        $this->get(route('camping.ticket', $reservation))
            ->assertOk()
            ->assertSee('Tiket Reservasi Camping')
            ->assertSee('LS-000001')
            ->assertSee('Pengunjung Test')
            ->assertSee('Lahangan Sweet');
    }

    public function test_reservation_rejects_inactive_camping_packages(): void
    {
        $camping = $this->createCamping();
        $camping->update(['status' => 'Tidak Aktif']);

        $this->from(route('camping.plan'))
            ->post(route('camping.store'), $this->reservationInput($camping))
            ->assertRedirect(route('camping.plan'))
            ->assertSessionHasErrors('id_camping');

        $this->assertDatabaseCount('reservasi', 0);
    }

    public function test_reservation_rejects_overlapping_tent_capacity(): void
    {
        $camping = $this->createCamping(2);
        $visitor = Pengunjung::query()->create([
            'nama' => 'Pengunjung Lama',
            'email' => 'lama@example.test',
            'no_telepon' => '0811111111',
            'created_at' => now(),
        ]);
        Reservasi::query()->create([
            'id_pengunjung' => $visitor->id_pengunjung,
            'id_camping' => $camping->id_camping,
            'tanggal_checkin' => now()->addDays(10)->toDateString(),
            'tanggal_checkout' => now()->addDays(12)->toDateString(),
            'jenis_tenda' => 'sendiri',
            'jumlah_tenda_sewa' => 2,
            'jumlah_pengunjung' => 4,
            'status_reservasi' => 'Menunggu DP',
            'total_biaya' => 520000,
            'created_at' => now(),
        ]);

        $this->from(route('camping.plan'))
            ->post(route('camping.store'), $this->reservationInput($camping, [
                'tanggal_checkin' => now()->addDays(11)->toDateString(),
                'tanggal_checkout' => now()->addDays(13)->toDateString(),
            ]))
            ->assertRedirect(route('camping.plan'))
            ->assertSessionHasErrors('jumlah_tenda_sewa');

        $this->assertDatabaseCount('reservasi', 1);
    }

    public function test_reservation_counts_capacity_per_night_for_partially_overlapping_bookings(): void
    {
        $camping = $this->createCamping(2);
        $firstDate = now()->addDays(10);
        $secondDate = now()->addDays(11);
        $thirdDate = now()->addDays(12);

        foreach ([
            ['first@example.test', '0811111111', $firstDate, $secondDate],
            ['second@example.test', '0811111112', $secondDate, $thirdDate],
        ] as [$email, $phone, $checkin, $checkout]) {
            $visitor = Pengunjung::query()->create([
                'nama' => 'Pengunjung Lama',
                'email' => $email,
                'no_telepon' => $phone,
                'created_at' => now(),
            ]);
            Reservasi::query()->create([
                'id_pengunjung' => $visitor->id_pengunjung,
                'id_camping' => $camping->id_camping,
                'tanggal_checkin' => $checkin->toDateString(),
                'tanggal_checkout' => $checkout->toDateString(),
                'jenis_tenda' => 'sendiri',
                'jumlah_tenda_sewa' => 1,
                'jumlah_pengunjung' => 2,
                'status_reservasi' => 'Menunggu DP',
                'total_biaya' => 130000,
                'created_at' => now(),
            ]);
        }

        $this->post(route('camping.store'), $this->reservationInput($camping, [
            'tanggal_checkin' => $firstDate->toDateString(),
            'tanggal_checkout' => $thirdDate->toDateString(),
            'jumlah_tenda_sewa' => 1,
            'jumlah_pengunjung' => 1,
        ]))->assertRedirect(route('camping.success', 3));

        $this->assertDatabaseCount('reservasi', 3);
    }

    public function test_visitor_can_upload_proof_and_admin_can_verify_payment(): void
    {
        Storage::fake('public');
        $camping = $this->createCamping();
        $visitor = Pengunjung::query()->create([
            'nama' => 'Pengunjung Test',
            'email' => 'pengunjung@example.test',
            'no_telepon' => '08123456789',
            'created_at' => now(),
        ]);
        $reservation = Reservasi::query()->create([
            'id_pengunjung' => $visitor->id_pengunjung,
            'id_camping' => $camping->id_camping,
            'tanggal_checkin' => now()->addDays(10)->toDateString(),
            'tanggal_checkout' => now()->addDays(11)->toDateString(),
            'jenis_tenda' => 'sewa',
            'jumlah_tenda_sewa' => 1,
            'jumlah_pengunjung' => 2,
            'status_reservasi' => 'Menunggu DP',
            'total_biaya' => 300000,
            'created_at' => now(),
        ]);
        $reservation->update(['kode_reservasi' => 'CUSTOM-BOOKING']);

        $this->post(route('orders.search'), [
            'kode_booking' => $reservation->kode_reservasi,
            'no_telepon' => '08123456789',
        ])->assertOk()
            ->assertSee($reservation->kode_reservasi);

        $this->post(route('reservasi.payment.store', $reservation), [
            'bukti_transfer' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('reservasi.payment.create', $reservation))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('reservasi', [
            'id_reservasi' => $reservation->id_reservasi,
            'status_reservasi' => 'Menunggu Verifikasi',
        ]);
        $this->assertDatabaseHas('pembayaran', [
            'id_reservasi' => $reservation->id_reservasi,
            'jenis_pembayaran' => 'DP',
            'jumlah_bayar' => 150000,
            'status_verifikasi' => 'Menunggu Verifikasi',
        ]);
        $payment = $reservation->pembayarans()->firstOrFail();
        Storage::disk('public')->assertExists($payment->bukti_transfer);

        $adminId = DB::table('admin')->insertGetId([
            'username' => 'Admin Test',
            'email' => 'admin-reservasi@example.test',
            'password' => bcrypt('password'),
            'created_at' => now(),
        ]);
        $admin = Admin::query()->findOrFail($adminId);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.pembayaran.update', $payment), [
                'status_verifikasi' => 'Terverifikasi',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pembayaran', [
            'id_pembayaran' => $payment->id_pembayaran,
            'id_admin' => $admin->id_admin,
            'status_verifikasi' => 'Terverifikasi',
        ]);
        $this->assertDatabaseHas('reservasi', [
            'id_reservasi' => $reservation->id_reservasi,
            'status_reservasi' => 'Terverifikasi',
        ]);
        $this->get(route('camping.ticket', $reservation))
            ->assertOk()
            ->assertSee('Terverifikasi')
            ->assertSee('Rp150.000');
    }

    public function test_visitor_can_replace_a_rejected_payment_proof(): void
    {
        Storage::fake('public');
        $camping = $this->createCamping();
        $visitor = Pengunjung::query()->create([
            'nama' => 'Pengunjung Test',
            'email' => 'pengunjung@example.test',
            'no_telepon' => '08123456789',
            'created_at' => now(),
        ]);
        $reservation = Reservasi::query()->create([
            'id_pengunjung' => $visitor->id_pengunjung,
            'id_camping' => $camping->id_camping,
            'tanggal_checkin' => now()->addDays(10)->toDateString(),
            'tanggal_checkout' => now()->addDays(11)->toDateString(),
            'jenis_tenda' => 'sewa',
            'jumlah_tenda_sewa' => 1,
            'jumlah_pengunjung' => 2,
            'status_reservasi' => 'Bukti Ditolak',
            'total_biaya' => 300000,
            'created_at' => now(),
        ]);
        Storage::disk('public')->put('bukti-transfer/old-proof.pdf', 'old proof');
        Pembayaran::query()->create([
            'id_reservasi' => $reservation->id_reservasi,
            'jenis_pembayaran' => 'DP',
            'jumlah_bayar' => 150000,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_transfer' => 'bukti-transfer/old-proof.pdf',
            'status_verifikasi' => 'Bukti Ditolak',
            'tanggal_pembayaran' => now(),
        ]);

        $this->post(route('orders.search'), [
            'kode_booking' => $reservation->kode_booking,
            'no_telepon' => '08123456789',
        ])->assertOk();

        $this->post(route('reservasi.payment.store', $reservation), [
            'bukti_transfer' => UploadedFile::fake()->create('bukti-baru.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('reservasi.payment.create', $reservation));

        $this->assertDatabaseCount('pembayaran', 1);
        $payment = $reservation->pembayarans()->firstOrFail();
        $this->assertSame('Menunggu Verifikasi', $payment->status_verifikasi);
        $this->assertNotSame('bukti-transfer/old-proof.pdf', $payment->bukti_transfer);
        Storage::disk('public')->assertMissing('bukti-transfer/old-proof.pdf');
        Storage::disk('public')->assertExists($payment->bukti_transfer);
    }

    private function createCamping(int $capacity = 20): Camping
    {
        return Camping::query()->create([
            'nama_paket' => 'Lahangan Sweet',
            'deskripsi' => 'Paket test.',
            'tarif' => 65000,
            'tarif_sewa_tenda' => 300000,
            'kapasitas_tenda' => $capacity,
            'status' => 'Aktif',
        ]);
    }

    private function reservationInput(Camping $camping, array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Pengunjung Test',
            'email' => 'pengunjung@example.test',
            'no_telepon' => '08123456789',
            'id_camping' => $camping->id_camping,
            'tanggal_checkin' => now()->addDays(10)->toDateString(),
            'tanggal_checkout' => now()->addDays(11)->toDateString(),
            'jenis_tenda' => 'sendiri',
            'jumlah_tenda_sewa' => 1,
            'jumlah_pengunjung' => 1,
        ], $overrides);
    }
}
