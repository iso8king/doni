<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Admin dan resepsionis sama-sama staf (akses pelanggan & reservasi)
        Gate::define('staff', fn (User $user) => in_array($user->role, ['admin', 'resepsionis']));

        // Khusus admin (kelola kamar & laporan)
        Gate::define('admin', fn (User $user) => $user->role === 'admin');
    }
}
