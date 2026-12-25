<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateKontenBerandaRequest;
use App\Models\KontenBeranda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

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

        $replaceImage = $request->hasFile('gambar');
        $removeImage = $request->boolean('hapus_gambar') && ! $replaceImage;
        $storedImages = [];
        $galleryImagePaths = [];
        $oldImage = null;

        try {
            if ($replaceImage) {
                $validated['gambar'] = $this->storeImage($request->file('gambar'), $storedImages);
            } elseif ($removeImage) {
                $validated['gambar'] = '';
            } else {
                unset($validated['gambar']);
            }

            unset($validated['hapus_gambar']);
            $validated['id_admin'] = $request->user('admin')->getKey();

            foreach ($galleryImages as $image) {
                $galleryImagePaths[] = $this->storeImage($image, $storedImages);
            }

            DB::transaction(function () use ($content, $validated, $galleryImagePaths, $request, &$oldImage): void {
                $lockedContent = KontenBeranda::query()
                    ->whereKey($content->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $oldImage = $lockedContent->gambar;
                $lockedContent->update($validated);

                if ($lockedContent->section_key !== 'gallery.heading' || $galleryImagePaths === []) {
                    return;
                }

                $nextPhotoNumber = KontenBeranda::query()
                    ->where('section_key', 'like', 'gallery.photo.%')
                    ->get(['section_key'])
                    ->map(fn (KontenBeranda $photo) => (int) substr($photo->section_key, strlen('gallery.photo.')))
                    ->max() + 1;

                foreach ($galleryImagePaths as $imagePath) {
                    KontenBeranda::create([
                        'section_key' => 'gallery.photo.' . $nextPhotoNumber++,
                        'id_admin' => $request->user('admin')->getKey(),
                        'judul' => 'Foto Galeri',
                        'isi_konten' => '',
                        'gambar' => $imagePath,
                        'status_tampil' => 'Tampil',
                    ]);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedImages);

            throw $exception;
        }

        if ($oldImage !== null && $oldImage !== '' && ($replaceImage || $removeImage)) {
            Storage::disk('public')->delete($oldImage);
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

    private function storeImage(UploadedFile $image, array &$storedImages): string
    {
        $path = $image->store('konten-beranda', 'public');

        if ($path === false) {
            throw new RuntimeException('Gambar konten beranda gagal disimpan.');
        }

        $storedImages[] = $path;

        return $path;
    }
}
