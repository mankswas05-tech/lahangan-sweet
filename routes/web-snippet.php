<?php
// Salin bagian ini ke routes/web.php, sesuaikan nama route dan layout proyek.
use App\Models\HomepageSection;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $sections = HomepageSection::where('is_active', true)
        ->orderBy('sort_order')
        ->get()
        ->keyBy('section_key');

    return view('homepage.dynamic', compact('sections'));
})->name('home');

// Di bagian atas routes/web.php, atau di dalam group admin yang sudah ada:
// require __DIR__.'/homepage-admin.php';
