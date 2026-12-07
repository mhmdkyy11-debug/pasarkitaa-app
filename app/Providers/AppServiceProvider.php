<?php

namespace App\Providers;

use App\Models\Keranjang;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.ringkas');

        // @rp($angka) -> "Rp 1.250.000"
        Blade::directive('rp', fn ($e) => "<?php echo 'Rp ' . number_format((int) ({$e}), 0, ',', '.'); ?>");

        View::composer('layouts.app', function ($view) {
            $view->with('jumlahKeranjang', Auth::check()
                ? (int) Keranjang::where('user_id', Auth::id())->sum('qty')
                : 0);
        });
    }
}
