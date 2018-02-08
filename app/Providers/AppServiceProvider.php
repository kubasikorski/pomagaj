<?php

namespace App\Providers;

use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;
use Laravel\Horizon\Horizon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        /*
        |--------------------------------------------------------------------------
        | services binding
        |--------------------------------------------------------------------------
        */
        $this->app->singleton(\App\Services\Grants::class);
        $this->app->singleton(\App\Services\DomainLocale::class);
        $this->app->singleton(\App\Services\Translations::class);

        /*
        |--------------------------------------------------------------------------
        | blade directives
        |--------------------------------------------------------------------------
        */
        \Blade::directive('gt', function ($string) {
            return "<?php echo gt($string); ?>";
        });

        \Blade::directive('grant', function ($name) {
            return "<?php if (app('App\\Services\\Grants')->isGranted($name)): ?>";
        });

        \Blade::directive('endgrant', function () {
            return '<?php endif; ?>';
        });

        /*
        |--------------------------------------------------------------------------
        | validation rules
        |--------------------------------------------------------------------------
        */
        \Validator::extend('price', function ($attribute, $value, $parameters, $validator) {
            return preg_match('/^\d*(\.\d{2})?$/', $value);
        });

        \Validator::extend('date_date_format', function ($attribute, $value, $parameters, $validator) {
            return $validator->validateDateFormat($attribute, $value, ['Y-m-d']);
        });

        \Validator::extend('date_time_format', function ($attribute, $value, $parameters, $validator) {
            return $validator->validateDateFormat($attribute, $value, ['Y-m-d H:i:s']);
        });

        \Validator::extend('unique_slug', function ($attribute, $value, $parameters, $validator) {
            return ! (bool)\DB::table($parameters[0])
                ->where($parameters[1], str_slug($value, '_'))
                ->where(function ($query) use ($parameters) {
                    if (isset($parameters[2]) && isset($parameters[2])) {
                        $query->where($parameters[2], '!=', $parameters[3]);
                    }
                })
                ->count('id');
        });

        /*
        |--------------------------------------------------------------------------
        | horizon
        |--------------------------------------------------------------------------
        */
        Horizon::auth(function (Request $request) {
            $user = $request->user('backend');
            if ($user && $user->is_admin) {
                return true;
            }

            return false;
        });
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        if ($this->app->environment() !== 'production') {
            $this->app->register(\Barryvdh\Debugbar\ServiceProvider::class);
            $this->app->register(\Barryvdh\LaravelIdeHelper\IdeHelperServiceProvider::class);
        }
    }
}
