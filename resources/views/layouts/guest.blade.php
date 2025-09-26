<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Konecta · Portal de Turnos') }}</title>

    <base href="{{ url('/') }}/">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
      .k-btn{
        display:inline-flex;align-items:center;justify-content:center;width:100%;
        height:44px;border-radius:.6rem;font-weight:700;letter-spacing:.02em;
        background:#2900C8;color:#fff;border:0;transition:background .15s ease;
      }
      .k-btn:hover{ background:#2200a4 }
      /* para que el footer fijo no tape contenido */
      body{ padding-bottom:56px; }
    </style>
  </head>

  <body class="bg-white text-slate-900 antialiased">
    <div class="min-h-screen flex items-center justify-center px-4">
      {{-- wrapper del card: ancho controlado --}}
      <div class="w-full max-w-[340px] md:max-w-[360px] mx-auto">
         {{-- <- ANCHO ARREGLADO (≈384px) --}}
        {{-- Logo más grande --}}
        <div class="flex justify-center mb-6">
          <img src="{{ asset('img/konecta-logo.png') }}" alt="Konecta" class="h-12 w-auto">
        </div>

        {{-- Card del formulario --}}
        <div class="bg-white border border-slate-200/70 shadow-[0_10px_30px_-12px_rgb(2_6_23_/_0.25)] rounded-2xl p-6 sm:p-7">
          {{ $slot }}
        </div>
      </div>
    </div>

    {{-- Footer fijo inferior con texto visible y línea divisoria --}}
    <footer class="fixed bottom-0 inset-x-0 bg-white/95 border-t border-slate-200 backdrop-blur">
      <div class="max-w-7xl mx-auto px-4 py-3 text-center text-sm text-slate-700">
        Konecta 2025 · Tecnología — Todos los derechos reservados
      </div>
    </footer>
  </body>
</html>


