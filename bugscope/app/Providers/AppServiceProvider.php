<?php

namespace App\Providers;

use App\Models\Project;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Paginator::useBootstrapFive();
        View::composer('layouts.app', function (\Illuminate\View\View $view): void {
            $view->with('railProjects', Project::accessibleTo(request()->user())->orderBy('name')->limit(6)->get());
        });
    }
}
