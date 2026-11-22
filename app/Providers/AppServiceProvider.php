<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    

    public function register(): void
    {
        
    }

    

    public function boot(): void
    {
        // Di balik proxy Vercel, Laravel mendeteksi skema sebagai http sehingga
        // asset() menghasilkan http://... dan browser memblokir stylesheet
        // sebagai mixed content. Paksa https hanya di produksi agar dev lokal
        // (http://127.0.0.1:8000) tetap berjalan.
        if ($this->app->environment('production')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
    }
}
