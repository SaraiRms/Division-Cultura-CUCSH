<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Gate;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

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
        RateLimiter::for('aportaciones', function (Request $request) {
            return [
                Limit::perHour(10)->by($request->ip()),                                         // por conexión
                Limit::perDay(5)->by(strtolower((string) $request->input('contact_email'))),    // por correo
            ];
        });

        Gate::before(function ($user, $ability) {
            // Nadie elimina definitivamente: lo borrado siempre se puede restaurar.
            if (in_array($ability, ['forceDelete', 'forceDeleteAny'])) {
                return false;
            }

            return $user->hasRole('administrador_tecnico') ? true : null;
        });

        Table::configureUsing(function (Table $table): void {
            $table
                ->defaultDateTimeDisplayFormat('d/m/Y H:i')
                ->paginated([10, 25, 50])
                ->striped(); // Opcional: ayuda mucho a leer filas con mucha info
        });

        TextColumn::configureUsing(function (TextColumn $column): void {
            $column->placeholder('—');
        });
    }
}
