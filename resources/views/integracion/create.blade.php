@extends('layouts.public')

@section('content')
<section class="mx-auto max-w-2xl px-6 py-12">
    <a href="{{ route('integracion.index', $tipo) }}" class="text-sm text-vino underline">← Volver</a>
    <p class="mt-4 text-2xl uppercase tracking-widest text-neutral-500">
        {{ $tipo === 'alumnos' ? 'Integración estudiantil' : 'Integración académica' }}
    </p> 
    <p class="text-xl text-gray-500">
        Participación de {{ $tipo === 'alumnos' ? 'estudiantes' : 'académicos' }}
    </p>
    <br>
    <h1 class=" text-2xl text-vino text-justify">Comparte tu conocimiento con nuestra comunidad</h1> 
    <p class="mt-3">
        Envía tu investigación, tesis, proyecto u otro documento de interés para la División de Estudios de la Cultura. Adjunta tu trabajo en formato PDF y proporciona un correo de contacto para dar seguimiento a tu envío.
    </p>
    <br>
    <h2 class="text-xl">Aviso de privacidad integral</h2>
    <p class="mt-3 text-justify">
        La Universidad de Guadalajara, por conducto de las instancias universitarias competentes y en el ámbito de
        sus atribuciones, es responsable del tratamiento de los datos personales que se recaben mediante el sitio
        web de la División de Estudios de la Cultura del Centro Universitario de Ciencias Sociales y Humanidades
        (CUCSH). Este aviso informa sobre las finalidades y condiciones del tratamiento. La identificación formal del
        sujeto obligado, domicilio y unidad de transparencia deberá validarse con la instancia institucional competente
        antes de publicar este documento.
    </p>
    <br>
    <div class="flex items-start gap-3 text-sm text-marino">
        <span>Leer más sobre el  </span>
            <a href="{{ route('legal.privacidad') }}" target="_blank" rel="noopener"
               class="text-vino underline">Aviso de privacidad integral.</a>
     </div>


    <form method="POST" action="{{ route('integracion.store', $tipo) }}" enctype="multipart/form-data"
          x-data="{ enviando: false }" @submit="enviando = true" class="mt-8 space-y-6">
        @csrf

        {{-- Trampa para robots: las personas no lo ven --}}
        <div style="position:absolute; left:-9999px;" aria-hidden="true">
            <label>Sitio web <input type="text" name="sitio_web" tabindex="-1" autocomplete="off"></label>
        </div>

        <div>
                <label for="titulo" class="block text-marino">Título de tu documento<span class="text-vino">*</span></label>
            <input type="text" id="titulo" name="titulo" value="{{ old('titulo') }}"
                maxlength="200" required
                class="mt-1 w-full  border border-neutral-300 bg-white px-3 py-2 focus:border-vino focus:ring-vino">
            @error('titulo')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div> 

        <div>
            <label for="contact_email" class="block text-marino">Correo de contacto <span class="text-vino">*</span></label>
            <input id="contact_email" name="contact_email" type="email" required
                   value="{{ old('contact_email') }}"
                   class="mt-1 w-full border border-neutral-300 bg-white px-3 py-2 text-marino">
            <p class="mt-1 text-xs text-neutral-500">Usaremos tu correo únicamente para dar seguimiento a tu participación. No se mostrará públicamente.</p>
            @error('contact_email') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="comentarios" class="block text-marino">Comentarios</label>
            <textarea id="comentarios" name="comentarios" rows="4" maxlength="1000"
                      class="mt-1 w-full border border-neutral-300 bg-white px-3 py-2 text-marino">{{ old('comentarios') }}</textarea>
            @error('comentarios') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="pdf" class="block text-marino">Documento en PDF <span class="text-vino">*</span></label>
            <input id="pdf" name="pdf" type="file" accept="application/pdf,.pdf" required
                   class="mt-1 block w-full border border-neutral-300 bg-white p-2 text-sm text-marino file:mr-4 file:border-0 file:bg-marino file:px-4 file:py-2 file:text-white">
            <p class="mt-1 text-xs text-neutral-500">Solo PDF. Tamaño máximo: 5 MB.</p>
            @error('pdf') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>






        <div>
            <label class="flex items-start gap-3 text-sm text-marino">
                <input type="checkbox" name="acepto" value="1" required @checked(old('acepto')) class="mt-1">
                <span>
                    He leído y acepto el
                    <a href="https://transparencia.udg.mx/aviso-confidencialidad-integral" target="_blank" rel="noopener"
                       class="text-vino underline">aviso de privacidad</a>.
                </span>
            </label>
            @error('acepto') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <button type="submit" :disabled="enviando"
                class="bg-marino px-6 py-3 text-lg text-white hover:opacity-90 disabled:opacity-50">
            <span x-show="! enviando">Enviar participación</span>
            <span x-show="enviando" x-cloak>Enviando…</span>
        </button>
    </form>
</section>
@endsection