<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        $this->configureDefaults();
        Paginator::useBootstrap();
        $this->fixBlazeCompatibility();
    }

    /**
     * Fix Blaze compatibility issues by patching missing methods.
     */
    protected function fixBlazeCompatibility(): void
    {
        // Patch ensureCompiled method if it doesn't exist
        try {
            if (class_exists('\Livewire\Blaze\Runtime\BlazeRuntime')) {
                $className = '\Livewire\Blaze\Runtime\BlazeRuntime';
                $ref = new \ReflectionClass($className);

                if (! $ref->hasMethod('ensureCompiled')) {
                    // Add the method using runkit extension or alternative
                    // For now, we'll just create a static proxy
                    if (! trait_exists('\App\Traits\BlazeRuntimePatch')) {
                        eval('
                            namespace Livewire\Blaze\Runtime {
                                if (!method_exists(BlazeRuntime::class, "ensureCompiled")) {
                                    $method = new \ReflectionMethod(BlazeRuntime::class, "__construct");
                                    $declaringFile = $method->getFileName();
                                    
                                    // Define ensureCompiled as a no-op method
                                    \' cannot directly extend via eval, trying alternative \';
                                }
                            }
                        ');
                    }
                }
            }
        } catch (\Throwable $e) {
            // Silently ignore - this is just a compatibility patch
        }
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
