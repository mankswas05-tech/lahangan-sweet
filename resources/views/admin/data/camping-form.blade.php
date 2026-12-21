@extends('admin.layouts.app')

@section('title', $camping->exists ? 'Edit Paket Camping' : 'Tambah Paket Camping')

@section('content')
    <div class="mx-auto max-w-3xl">
        <p class="mb-6 text-sm text-stone-600">Atur harga tiket tenda sendiri dan harga sewa tenda. Tarif berlaku sama pada hari biasa dan akhir pekan.</p>

        @if($errors->any())
            <div class="mb-5 rounded-xl bg-red-100 p-4 text-red-900">
                <p class="font-semibold">Periksa kembali data paket.</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ $camping->exists ? route('admin.camping.update', $camping) : route('admin.camping.store') }}"
              class="space-y-5 rounded-xl bg-white p-6 shadow-sm md:p-8">
            @csrf
            @if($camping->exists)
                @method('PUT')
            @endif

            <div>
                <label for="nama_paket" class="mb-2 block text-sm font-semibold">Nama Paket</label>
                <input id="nama_paket" name="nama_paket" required maxlength="100"
                       value="{{ old('nama_paket', $camping->nama_paket) }}"
                       class="w-full rounded-lg border border-stone-300 px-4 py-3 focus:border-green-800 focus:outline-none">
                @error('nama_paket')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="deskripsi" class="mb-2 block text-sm font-semibold">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" maxlength="10000" required
                          class="w-full rounded-lg border border-stone-300 px-4 py-3 focus:border-green-800 focus:outline-none">{{ old('deskripsi', $camping->deskripsi) }}</textarea>
                @error('deskripsi')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="tarif" class="mb-2 block text-sm font-semibold">Tenda sendiri / orang / malam (Rp)</label>
                    <input id="tarif" name="tarif" type="number" min="0" max="99999999.99" step="0.01" required
                           value="{{ old('tarif', $camping->tarif) }}"
                           class="w-full rounded-lg border border-stone-300 px-4 py-3 focus:border-green-800 focus:outline-none">
                    @error('tarif')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="tarif_sewa_tenda" class="mb-2 block text-sm font-semibold">Sewa tenda / tenda / malam (Rp)</label>
                    <input id="tarif_sewa_tenda" name="tarif_sewa_tenda" type="number" min="0" max="99999999.99" step="0.01" required
                           value="{{ old('tarif_sewa_tenda', $camping->tarif_sewa_tenda ?? 300000) }}"
                           class="w-full rounded-lg border border-stone-300 px-4 py-3 focus:border-green-800 focus:outline-none">
                    <p class="mt-1 text-xs text-stone-500">Termasuk maksimal {{ \App\Models\Camping::RENTAL_TENT_CAPACITY }} orang per tenda.</p>
                    @error('tarif_sewa_tenda')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="kapasitas_tenda" class="mb-2 block text-sm font-semibold">Kapasitas tenda</label>
                    <input id="kapasitas_tenda" name="kapasitas_tenda" type="number" min="1" step="1" required
                           value="{{ old('kapasitas_tenda', $camping->kapasitas_tenda) }}"
                           class="w-full rounded-lg border border-stone-300 px-4 py-3 focus:border-green-800 focus:outline-none">
                    @error('kapasitas_tenda')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label for="status" class="mb-2 block text-sm font-semibold">Status</label>
                <select id="status" name="status" required
                        class="w-full rounded-lg border border-stone-300 bg-white px-4 py-3 focus:border-green-800 focus:outline-none">
                    <option value="Aktif" @selected(old('status', $camping->status ?? 'Aktif') === 'Aktif')>Aktif</option>
                    <option value="Tidak Aktif" @selected(old('status', $camping->status) === 'Tidak Aktif')>Tidak Aktif</option>
                </select>
                @error('status')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-stone-100 pt-5">
                <a href="{{ route('admin.camping.index') }}" class="rounded-lg border border-stone-300 px-5 py-3 font-semibold text-stone-700 hover:bg-stone-50">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-green-900 px-5 py-3 font-semibold text-white hover:bg-green-800">
                    {{ $camping->exists ? 'Simpan Perubahan' : 'Tambah Paket' }}
                </button>
            </div>
        </form>
    </div>
@endsection
