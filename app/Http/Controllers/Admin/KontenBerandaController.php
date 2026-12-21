<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateKontenBerandaRequest;
use App\Models\KontenBeranda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KontenBerandaController extends Controller
{
    public function show(): View
    {
        return $this->renderPage(false);
    }

    public function adminPreview(): View
    {
        return $this->renderPage(true);
    }

    public function update(UpdateKontenBerandaRequest $request, KontenBeranda $content): RedirectResponse
    {
        $validated = $request->validated();
        $galleryImages = $request->file('gallery_images', []);
        unset($validated['gallery_images']);

        if (str_starts_with($content->section_key, 'gallery.photo.')) {
            $validated['isi_konten'] = $validated['isi_konten'] ?? $content->isi_konten ?? '';
        }

        $oldImage = $content->gambar;
        $replaceImage = $request->hasFile('gambar');
        $removeImage = $request->boolean('hapus_gambar') && ! $replaceImage;

        if ($replaceImage) {
            $validated['gambar'] = $request->file('gambar')->store('konten-beranda', 'public');
        } elseif ($removeImage) {
            $validated['gambar'] = '';
        } else {
            unset($validated['gambar']);
        }

        unset($validated['hapus_gambar']);
        $validated['id_admin'] = $request->user('admin')->getKey();

        $content->update($validated);

        if ($oldImage !== '' && ($replaceImage || $removeImage)) {
            Storage::disk('public')->delete($oldImage);
        }

        if ($content->section_key === 'gallery.heading') {
            $nextPhotoNumber = KontenBeranda::query()
                ->where('section_key', 'like', 'gallery.photo.%')
                ->get(['section_key'])
                ->map(fn (KontenBeranda $photo) => (int) substr($photo->section_key, strlen('gallery.photo.')))
                ->max() + 1;

            foreach ($galleryImages as $image) {
                KontenBeranda::create([
                    'section_key' => 'gallery.photo.' . $nextPhotoNumber++,
                    'id_admin' => $request->user('admin')->getKey(),
                    'judul' => 'Foto Galeri',
                    'isi_konten' => '',
                    'gambar' => $image->store('konten-beranda', 'public'),
                    'status_tampil' => 'Tampil',
                ]);
            }
        }

        return redirect()->route('admin.beranda.preview')
            ->with('success', 'Bagian "' . $content->judul . '" berhasil diperbarui.')
            ->with('editing_mode', true);
    }

    private function renderPage(bool $adminMode): View
    {
        $contents = KontenBeranda::query()
            ->orderBy('id_konten')
            ->get()
            ->keyBy('section_key');

        return view('beranda', compact('contents', 'adminMode'));
    }
}
