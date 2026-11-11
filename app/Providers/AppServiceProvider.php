<?php

namespace App\Providers;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Response::macro('success', function (array|object|null $data = null, string $message = 'Success', int|string $code = 200) {
            if (is_array($data) || is_object($data)) {
                $data = empty($data) ? null : $data;
            }

            if (! $data && $message === 'Success') {
                $message = 'No data found.';
            }

            return response()->json([
                'message' => $message,
                'data' => $data,
            ], intval($code));
        });

        Response::macro('error', function (string $message = 'Error', ?object $errors = null, int|string $code = 500) {
            $allowed_codes = [204, 400, 401, 403, 404, 405, 406, 408, 422, 429, 500, 501, 502, 503, 504, 505];

            if (! in_array($code, $allowed_codes)) {
                $code = 500;
                $message = 'Internal server error.';
            }

            if (is_object($errors) && method_exists($errors, 'isEmpty')) {
                $errors = $errors->isEmpty() ? null : $errors;
            }

            return response()->json([
                'message' => $message,
                'errors' => $errors,
            ], intval($code));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());
        Model::preventSilentlyDiscardingAttributes(! app()->isProduction());
        Model::preventAccessingMissingAttributes(! app()->isProduction());

        DB::prohibitDestructiveCommands(app()->isProduction());
        Date::use(CarbonImmutable::class);

        Gate::before(function (User $user, $ability) {
            return $user->hasPermission($ability) ?: null;
        });
    }
}
