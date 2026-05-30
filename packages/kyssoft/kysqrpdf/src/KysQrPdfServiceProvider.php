<?php

namespace KysSoft\KysQrPdf;

use Illuminate\Support\ServiceProvider;

class KysQrPdfServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // KysQrPdf sinifini singleton olarak kaydet
        $this->app->singleton('kysqrpdf', function ($app) {
            $config = $app['config']->get('kysqrpdf', []);
            return new KysQrPdf($config);
        });

        // Config dosyasini birlestir
        $this->mergeConfigFrom(
            __DIR__ . '/../config/kysqrpdf.php',
            'kysqrpdf'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Config dosyasini yayinla
        $this->publishes([
            __DIR__ . '/../config/kysqrpdf.php' => config_path('kysqrpdf.php'),
        ], 'kysqrpdf-config');
    }
}
