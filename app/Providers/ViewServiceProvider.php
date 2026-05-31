<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Configurations;

class ViewServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Kirim data toko ke header
        View::composer('layouts.header', function ($view) {
            $config = Configurations::first(); // atau pakai where kalau perlu
            $view->with('config', $config);
        });
    }

    public function register() {}
}