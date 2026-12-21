<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Camping;
use App\Models\Pembayaran;
use App\Models\Pengunjung;
use App\Models\Reservasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminLaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_month_filter_updates_report_totals_and_reservation_rows(): void
    {
        $admin = Admin::query()->create([
            'username' => 'Admin Laporan',
            'email' => 'laporan@example.test',
            'password' => 'password',
        ]);
        $camping = Camping::query()->create([
            'nama_paket' => 'Paket Laporan',
            'deskripsi' => 'Paket untuk pengujian laporan.',
            'tarif' => 65000,
            'kapasitas_tenda' => 10,
            'status' => 'Aktif',
        ]);
        $visitor = Pengunjung::query()->create([
            'nama' => 'Pengunjung Laporan',
            'email' => 'pengunjung-laporan@example.test',
            'no_telepon' => '08123456789',
        ]);

        $confirmedReservation = $this->createReservation($camping, $visitor, 'LS-REPORT1', 'Terverifikasi');
        $this->createReservation($camping, $visitor, 'LS-REPORT2', 'Dibatalkan');
        $oldReservation = $this->createReservation($camping, $visitor, 'LS-OLDMONTH', 'Terverifikasi');
        DB::table('reservasi')
            ->where('id_reservasi', $oldReservation->id_reservasi)
            ->update(['created_at' => now()->subMonth()]);

        Pembayaran::query()->create([
            'id_reservasi' => $confirmedReservation->id_reservasi,
            'jenis_pembayaran' => 'Pelunasan',
            'jumlah_bayar' => 350000,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_transfer' => 'bukti-transfer/laporan-verified.pdf',
            'status_verifikasi' => 'Terverifikasi',
            'tanggal_pembayaran' => now(),
        ]);
        Pembayaran::query()->create([
            'id_reservasi' => $confirmedReservation->id_reservasi,
            'jenis_pembayaran' => 'DP',
            'jumlah_bayar' => 50000,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_transfer' => 'bukti-transfer/laporan-pending.pdf',
            'status_verifikasi' => 'Menunggu Verifikasi',
            'tanggal_pembayaran' => now(),
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.laporan.index', ['month' => now()->format('Y-m')]))
            ->assertOk()
            ->assertSee('name="month"', false)
            ->assertSee('Unduh PDF')
            ->assertSee(route('admin.laporan.pdf', ['month' => now()->format('Y-m')]), false)
            ->assertSee('>2</p>', false)
            ->assertSee('LS-REPORT1')
            ->assertSee('LS-REPORT2')
            ->assertDontSee('LS-OLDMONTH')
            ->assertSee('Rp350.000')
            ->assertDontSee('Rp50.000');

        $pdfResponse = $this->get(route('admin.laporan.pdf', ['month' => now()->format('Y-m')]));

        $pdfResponse->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $pdfResponse->getContent());
        $this->assertStringContainsString(
            'laporan-reservasi-' . now()->format('Y-m') . '.pdf',
            $pdfResponse->headers->get('content-disposition')
        );
        $this->assertGreaterThan(1000, strlen($pdfResponse->getContent()));
    }

    private function createReservation(
        Camping $camping,
        Pengunjung $visitor,
        string $code,
        string $status,
    ): Reservasi {
        return Reservasi::query()->create([
            'id_pengunjung' => $visitor->id_pengunjung,
            'id_camping' => $camping->id_camping,
            'kode_reservasi' => $code,
            'tanggal_checkin' => now()->addDay()->toDateString(),
            'tanggal_checkout' => now()->addDays(2)->toDateString(),
            'jenis_tenda' => 'sendiri',
            'jumlah_tenda_sewa' => 1,
            'jumlah_pengunjung' => 2,
            'status_reservasi' => $status,
            'total_biaya' => 350000,
        ]);
    }
}
