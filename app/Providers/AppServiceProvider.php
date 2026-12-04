<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Connectors\PostgresConnector;
use Illuminate\Database\PostgresConnection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->configureNeonPostgresDriver();

        // Keep CSS/JS/images on the same host the visitor opened
        // (vercel.app and custom domain both work).
        if (! $this->app->runningInConsole()) {
            $request = request();
            URL::forceRootUrl($request->getSchemeAndHttpHost());

            if ($this->app->environment('production') || $request->isSecure()) {
                URL::forceScheme('https');
            }
        } elseif ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        RateLimiter::for('login', function (Request $request) {
            $email = strtolower((string) $request->input('email'));

            return [
                Limit::perMinute(5)->by($email.'|'.$request->ip()),
                Limit::perMinute(20)->by($request->ip()),
            ];
        });
    }

    private function configureNeonPostgresDriver(): void
    {
        DB::extend('pgsql', function (array $config, string $name): PostgresConnection {
            $connector = new class extends PostgresConnector
            {
                protected function getDsn(array $config): string
                {
                    $dsn = parent::getDsn($config);

                    if (! empty($config['neon_endpoint'])) {
                        $dsn .= ';options=endpoint='.$config['neon_endpoint'];
                    }

                    return $dsn;
                }
            };

            return new PostgresConnection(
                $connector->connect($config),
                $config['database'],
                $config['prefix'] ?? '',
                $config,
            );
        });
    }
}
