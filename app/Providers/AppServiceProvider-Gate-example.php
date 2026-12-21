<?php
// Pindahkan isi Gate::define ini ke method boot() AppServiceProvider.php.
// Sesuaikan kolom role dengan struktur autentikasi admin pada proyek Anda.
use Illuminate\Support\Facades\Gate;

Gate::define('manage-homepage', function ($user) {
    return ($user->role ?? null) === 'admin';
});
