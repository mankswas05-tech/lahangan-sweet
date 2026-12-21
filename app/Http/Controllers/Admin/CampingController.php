<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Camping;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CampingController extends Controller
{
    public function index(): View
    {
        $campingOptions = Camping::query()
            ->withCount('reservasies')
            ->orderBy('nama_paket')
            ->paginate(15);
        $totalPackages = Camping::query()->count();
        $activePackages = Camping::query()->where('status', 'Aktif')->count();
        $activeTentCapacity = Camping::query()
            ->where('status', 'Aktif')
            ->sum('kapasitas_tenda');

        return view('admin.data.camping', compact(
            'campingOptions',
            'totalPackages',
            'activePackages',
            'activeTentCapacity',
        ));
    }

    public function create(): View
    {
        return view('admin.data.camping-form', ['camping' => new Camping()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Camping::query()->create($this->validatedAttributes($request));

        return redirect()->route('admin.camping.index')
            ->with('success', 'Paket camping berhasil ditambahkan.');
    }

    public function edit(Camping $camping): View
    {
        return view('admin.data.camping-form', compact('camping'));
    }

    public function update(Request $request, Camping $camping): RedirectResponse
    {
        $camping->update($this->validatedAttributes($request));

        return redirect()->route('admin.camping.index')
            ->with('success', 'Data paket camping berhasil diperbarui.');
    }

    public function destroy(Camping $camping): RedirectResponse
    {
        if ($camping->reservasies()->exists()) {
            return redirect()->route('admin.camping.index')
                ->with('error', 'Paket tidak dapat dihapus karena sudah digunakan pada reservasi. Ubah statusnya menjadi Tidak Aktif.');
        }

        $camping->delete();

        return redirect()->route('admin.camping.index')
            ->with('success', 'Paket camping berhasil dihapus.');
    }

    private function validatedAttributes(Request $request): array
    {
        return $request->validate([
            'nama_paket' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'max:10000'],
            'tarif' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'tarif_sewa_tenda' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'kapasitas_tenda' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'status' => ['required', Rule::in(['Aktif', 'Tidak Aktif'])],
        ]);
    }
}
