<x-filament-widgets::widget>
    <x-filament::section>
        <div style="display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; min-height:3rem;">
            <div style="min-width:0;">
                <h3 style="font-weight:600; font-size:1rem;">Aviso de privacidad integral</h3>

                @if ($existe)
                    <p style="font-size:0.875rem; opacity:0.75;">
                        PDF publicado el {{ $actualizado?->timezone(config('app.timezone'))->format('d/m/Y') }} ·
                        <a href="{{ route('legal.privacidad') }}" target="_blank" rel="noopener" style="text-decoration:underline;">Ver en el sitio</a>
                    </p>
                @else
                    <p style="font-size:0.875rem; opacity:0.75;">Sin PDF publicado todavía</p>
                @endif
            </div>

            <div style="display:flex; gap:0.5rem;">
                {{ $this->subirAction }}

                @if ($existe)
                    {{ $this->quitarAction }}
                @endif
            </div>
        </div>
    </x-filament::section>

    <x-filament-actions::modals />
</x-filament-widgets::widget>