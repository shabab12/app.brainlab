<?php

namespace App\Providers;

use Anaseqal\NovaImport\NovaImport;
use App\Models\Code;
use App\Models\Invitation;
use App\Models\Question;
use App\Models\QuizInvitation;
use App\Models\Team;
use App\Nova\Quiz;
use App\Nova\User;
use App\Observers\CodeObserver;
use App\Observers\InvitationObserver;
use App\Observers\QuestionObserver;
use App\Observers\QuizInvitationObserver;
use App\Observers\TeamObserver;
use Bolechen\NovaActivitylog\NovaActivitylog;
use Brainlab\Profile\Profile;
use Day4\SwitchLocale\SwitchLocale;
use Illuminate\Support\Facades\Gate;
use Laravel\Nova\Nova;
use Laravel\Nova\NovaApplicationServiceProvider;
use Whitecube\NovaPage\NovaPageTool;

class NovaServiceProvider extends NovaApplicationServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        Nova::serving(function () {
            Question::observe(QuestionObserver::class);
            Team::observe(TeamObserver::class);
            Invitation::observe(InvitationObserver::class);
            QuizInvitation::observe(QuizInvitationObserver::class);
            Code::observe(CodeObserver::class);
        });
    }

    /*
     *
     */
    public static $displayInNavigation = false;

    /**
     * Register the Nova routes.
     *
     * @return void
     */
    protected function routes()
    {
        Nova::routes()
            ->withAuthenticationRoutes()
            ->withPasswordResetRoutes()
            ->register();
    }

    /**
     * Register the Nova gate.
     *
     * This gate determines who can access Nova in non-local environments.
     *
     * @return void
     */
    protected function gate()
    {
        Gate::define('viewNova', function ($user) {
            return $user->role == 'super_admin' || $user->role == 'counselor' || $user->role == 'team_owner';
        });
    }

    protected function resources()
    {
        Nova::resourcesIn(app_path('Nova'));

        Nova::resources([
            User::class,
            Quiz::class,
        ]);
    }

    /**
     * Get the cards that should be displayed on the default Nova dashboard.
     *
     * @return array
     */
    protected function cards()
    {
        return [
//            new Help,
        ];
    }

    /**
     * Get the extra dashboards that should be displayed on the Nova dashboard.
     *
     * @return array
     */
    protected function dashboards()
    {
        return [];
    }

    /**
     * Get the tools that should be listed in the Nova sidebar.
     *
     * @return array
     */
    public function tools()
    {
        return [
            new SwitchLocale([
                "locales" => [
                    "en" => "English",
                    "ar" => "العربية"
                ],
                "useFallback" => false,
                "customDetailToolbar" => false //optional
            ]),
            new Profile,
            NovaActivitylog::make(),
            NovaPageTool::make()->canSee(function ($request) {
                return $request->user()->role == 'super_admin';
            }),
            new NovaImport(),

        ];
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
