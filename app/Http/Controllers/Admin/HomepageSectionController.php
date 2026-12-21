<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class HomepageSectionController extends Controller
{
    public function index()
    {
        $sections = HomepageSection::orderBy('sort_order')->get();

        return view('admin.homepage.index', compact('sections'));
    }

    public function update(Request $request, HomepageSection $section): RedirectResponse
    {
        $validated = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:150'],
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:10000'],
            'button_label' => ['nullable', 'string', 'max:100'],
            'button_url' => ['nullable', 'string', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'extra_json' => ['nullable', 'json'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['extra'] = $request->filled('extra_json')
            ? json_decode($request->input('extra_json'), true)
            : null;
        unset($validated['extra_json']);

        if ($request->hasFile('image')) {
            if ($section->image_path) {
                Storage::disk('public')->delete($section->image_path);
            }

            $validated['image_path'] = $request->file('image')->store('homepage', 'public');
        }

        unset($validated['image']);
        $section->update($validated);

        return back()->with('success', 'Bagian "' . $section->label . '" berhasil diperbarui.');
    }

    public function toggle(HomepageSection $section): RedirectResponse
    {
        $section->is_active = !$section->is_active;
        $section->save();

        return back()->with('success', 'Bagian "' . $section->label . '" berhasil ' . ($section->is_active ? 'diaktifkan' : 'dinonaktifkan') . '.');
    }

    public function lihat_website()
    {
        $sections = HomepageSection::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->keyBy('section_key');

        return view('homepage.lihat_website', compact('sections'));
    }
}
