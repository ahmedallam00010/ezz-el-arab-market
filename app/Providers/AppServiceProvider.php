<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Prepare the scheduled storefront-closure fields automatically.
        // This avoids requiring the site owner to run an Artisan migration manually.
        try {
            if (Schema::hasTable('store_settings')) {
                $missing = [];
                if (!Schema::hasColumn('store_settings', 'storefront_is_closed')) {
                    $missing[] = 'storefront_is_closed';
                }
                if (!Schema::hasColumn('store_settings', 'storefront_reopens_at')) {
                    $missing[] = 'storefront_reopens_at';
                }
                if (!Schema::hasColumn('store_settings', 'storefront_closure_message')) {
                    $missing[] = 'storefront_closure_message';
                }
                if (!Schema::hasColumn('store_settings', 'storefront_opens_at')) {
                    $missing[] = 'storefront_opens_at';
                }
                if (!Schema::hasColumn('store_settings', 'storefront_closes_at')) {
                    $missing[] = 'storefront_closes_at';
                }

                if ($missing) {
                    Schema::table('store_settings', function (Blueprint $table) use ($missing): void {
                        if (in_array('storefront_is_closed', $missing, true)) {
                            $table->boolean('storefront_is_closed')->default(false);
                        }
                        if (in_array('storefront_reopens_at', $missing, true)) {
                            $table->dateTime('storefront_reopens_at')->nullable();
                        }
                        if (in_array('storefront_closure_message', $missing, true)) {
                            $table->string('storefront_closure_message', 1000)->nullable();
                        }
                        if (in_array('storefront_opens_at', $missing, true)) {
                            $table->time('storefront_opens_at')->nullable();
                        }
                        if (in_array('storefront_closes_at', $missing, true)) {
                            $table->time('storefront_closes_at')->nullable();
                        }
                    });
                }
            }
        } catch (\Throwable $exception) {
            // Keep the admin/site available; the database account may not have ALTER rights.
            report($exception);
        }
    }
}
