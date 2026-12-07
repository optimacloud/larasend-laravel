<?php

namespace Larasend\Laravel;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;

class LarasendServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/larasend.php', 'larasend');

        $this->app->singleton(LarasendClient::class, function () {
            return new LarasendClient(
                apiKey: config('larasend.api_key'),
                endpoint: config('larasend.endpoint'),
                timeout: (int) config('larasend.timeout', 15),
            );
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/larasend.php' => config_path('larasend.php'),
        ], 'larasend-config');

        Mail::extend('larasend', function (array $config = []) {
            return new LarasendTransport($this->clientFor($config));
        });
    }

    /**
     * The client for one mailer. A mailer that sets its own `api_key` (and,
     * optionally, `endpoint` or `timeout`) in config/mail.php gets a client of
     * its own, so two mailers can send through two Larasend sources; any key it
     * leaves out falls back to config/larasend.php. A mailer that sets none of
     * them shares the container's client.
     *
     * @param  array<string, mixed>  $config
     */
    private function clientFor(array $config): LarasendClient
    {
        if (! array_key_exists('api_key', $config) && ! array_key_exists('endpoint', $config) && ! array_key_exists('timeout', $config)) {
            return $this->app->make(LarasendClient::class);
        }

        return new LarasendClient(
            apiKey: $config['api_key'] ?? config('larasend.api_key'),
            endpoint: $config['endpoint'] ?? config('larasend.endpoint'),
            timeout: (int) ($config['timeout'] ?? config('larasend.timeout', 15)),
        );
    }
}
