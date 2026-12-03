<?php

namespace App\Providers;

use App\Models\Extinguisher;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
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
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Carbon::setLocale(config('app.locale'));
        Model::preventLazyLoading(! app()->isProduction());
        Paginator::defaultView('partials.pagination');
        Route::resourceVerbs(['create' => 'baru', 'edit' => 'ubah']);

        Gate::define('manage', fn (User $user) => $user->isAdmin());
        Gate::define('inspect', fn (User $user) => $user->canInspect());

        View::composer('components.layouts.app', function ($view) {
            $view->with('attentionCount', once(fn () => Extinguisher::active()->needsAttention()->count()));
        });
    }
}