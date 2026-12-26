<?php

namespace App\Providers;

use App\Models\Exam;
use App\Models\Implementation;
use App\Models\Participation;
use App\Models\Project;
use App\Models\User;
use App\Policies\ExamPolicy;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Gate;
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
        Gate::policy(Exam::class, ExamPolicy::class);

        Relation::enforceMorphMap([
            'project' => Project::class,
            'implementation' => Implementation::class,
            'user' => User::class,
            'participation' => Participation::class
        ]);
    }
}
