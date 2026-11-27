<?php

namespace App\Providers;

use App\Http\Controllers\DisplayModeController;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer('*', function ($view) {
            $req = request();
            $storedMode = $req->session()->get(DisplayModeController::COOKIE_NAME)
                ?? $req->cookie(DisplayModeController::COOKIE_NAME);

            $hasChosenUiMode = in_array($storedMode, DisplayModeController::VALID_MODES, true);
            $uiMode = $hasChosenUiMode ? $storedMode : 'modern';

            $view->with([
                'uiMode' => $uiMode,
                'isSimpleMode' => $uiMode === 'simple',
                'hasChosenUiMode' => $hasChosenUiMode,
            ]);
        });
    }
}
