<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
use Illuminate\Pagination\Paginator;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Models\Setting;



class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // ── SQLite testing guard ──────────────────────────────────────────────
        // 30+ migration files in this project use MySQL-only `ALTER TABLE ... MODIFY COLUMN`
        // syntax incompatible with SQLite. Register a custom Migrator that silently skips
        // MODIFY statements when running on SQLite (testing only).
        // Production MySQL is unaffected.
        if (app()->environment('testing')) {
            $this->app->extend('migrator', function ($migrator, $app) {
                return new \App\Database\SqliteCompatMigrator(
                    $app['migration.repository'],
                    $app['db'],
                    $app['files'],
                    $app['events']
                );
            });
        }
    }

    public function boot(): void
    {
        Relation::morphMap([
            'gps_kendaraan'      => \App\Models\GpsKendaraan::class,
            'pajak_kendaraan'    => \App\Models\PajakKendaraan::class,
            'asuransi_kendaraan' => \App\Models\AsuransiKendaraan::class,
            'kir'                => \App\Models\Kir::class,
            'stnk'               => \App\Models\Stnk::class,
            'service_history'    => \App\Models\ServiceHistory::class,
            'service_part'       => \App\Models\ServicePart::class,
            'service_asuransi'   => \App\Models\ServiceAsuransi::class,
            'service_incident'   => \App\Models\ServiceIncident::class,
        ]);

        Paginator::defaultView('vendor.pagination.custom-purple');

        // Daftarkan sebagai Blade directive supaya bisa @formatSisaWaktu($detik)
        Blade::directive('formatSisaWaktu', function ($expression) {
            return "<?php echo formatSisaWaktu((int)($expression)); ?>";
        });

        View::composer('*', function ($view) {
            try {
                $setting = Setting::first();
            } catch (\Exception $e) {
                $setting = null;
            }
            View::share('globalSetting', $setting);
        });
    }
}