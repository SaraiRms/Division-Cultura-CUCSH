@extends('layouts.public')

@section('title', 'Aviso de privacidad integral · ' . config('site.nombre'))

@section('content')
<article class="mx-auto max-w-5xl px-6 py-12 text-marino">

    <h1 class="flex items-center gap-3 text-3xl text-vino">
        <span class="h-px w-14 bg-vino"></span> Aviso de privacidad integral
    </h1>

    @if ($hayAviso)
        <p class="mt-2 text-sm text-neutral-500">Última actualización: {{ $actualizado->format('d/m/Y') }}</p>

        {{-- Pantallas medianas y grandes: el PDF se lee dentro de la página --}}
        <iframe src="{{ route('legal.privacidad.pdf') }}#view=FitH"
                title="Aviso de privacidad integral (PDF)"
                class="mt-8 hidden h-[80vh] w-full border border-neutral-200 bg-white md:block"></iframe>

        {{-- Celular: los navegadores no muestran bien un PDF incrustado, se ofrece abrirlo --}}
        <div class="mt-8 bg-neutral-50 p-6 text-center shadow-sm md:hidden">
            <p>Lee el aviso de privacidad integral en formato PDF.</p>
            <a href="{{ route('legal.privacidad.pdf') }}"
               class="mt-4 inline-block bg-vino px-5 py-3 text-white">Abrir el aviso</a>
        </div>

        <p class="mt-4 text-sm">
            <a href="{{ route('legal.privacidad.pdf', ['descargar' => 1]) }}" class="text-vino underline">Descargar el PDF</a>
        </p>
    @else
        <div class="mt-8 border-l-4 border-vino bg-neutral-50 p-6 shadow-sm">
            <p class="text-lg">El aviso de privacidad integral estará disponible próximamente.</p>
            <p class="mt-3">
                Se encuentra en revisión por las instancias universitarias correspondientes y se publicará en esta página en cuanto sea aprobado.
                @if (config('site.contacto_datos.correo'))
                    Si tienes dudas, escríbenos a
                    <a href="mailto:{{ config('site.contacto_datos.correo') }}" class="text-vino underline">{{ config('site.contacto_datos.correo') }}</a>.
                @endif
            </p>
        </div>
    @endif

</article>
@endsection
