<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Konecta · Portal de Turnos') }}</title>

    {{-- MUY IMPORTANTE: fija la base para que las URLs relativas funcionen en /turnos-app/public --}}
    <base href="{{ url('/') }}/">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Botones corporativos (inline para ganar a cualquier CSS global) -->
    <style>
      .k-btn{
        display:inline-flex;align-items:center;justify-content:center;
        padding:.5rem 1rem;border-radius:.5rem;
        background:#2900C8;color:#fff;border:0;
        box-shadow:0 2px 6px rgba(0,0,0,.12);cursor:pointer;
        font-weight:600;line-height:1.25
      }
      .k-btn:hover{ background:#2200a4 }

      .k-btn-outline{
        display:inline-flex;align-items:center;justify-content:center;
        padding:.5rem 1rem;border-radius:.5rem;
        background:#fff;color:#2900C8;border:1px solid #c7cffd;
        cursor:pointer;font-weight:600;line-height:1.25
      }
      .k-btn-outline:hover{ background:#eef1ff }
    </style>

    {{-- espacio para estilos que empujen otras vistas --}}
    @stack('styles')
  </head>

  {{-- FORZAMOS MODO CLARO (sin clases dark) --}}
  <body class="min-h-screen bg-[#f7f8fb] text-[#0f172a] font-sans antialiased">
    <div class="min-h-screen">
      @include('layouts.navigation')

      @isset($header)
        <header class="bg-[#F5F4FF] border-b border-[#E7E7FB]">
          <div class="mx-auto max-w-7xl px-4 py-4">
            {{ $header }}
          </div>
        </header>
      @endisset

      <main class="mx-auto max-w-7xl px-4 py-6">
        {{ $slot }}
      </main>

      {{-- Footer corporativo --}}
      <footer class="border-t bg-white">
        <div class="mx-auto max-w-7xl px-4 py-6 flex items-center justify-between text-sm text-gray-600">
          <span>© {{ now()->year }} Konecta. Todos los derechos reservados.</span>
          <span class="opacity-70">Portal de Turnos</span>
        </div>
      </footer>
    </div>

    {{-- espacio para scripts que empujen otras vistas --}}
    @stack('scripts')
  </body>
</html>

