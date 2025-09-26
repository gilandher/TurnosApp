<x-app-layout>
  <x-slot name="header">
    <h2 class="font-bold text-xl">Importar malla de turnos</h2>
  </x-slot>

  <div class="rounded-2xl bg-white shadow-[0_10px_25px_-5px_rgb(0_0_0_/_0.10),_0_8px_10px_-6px_rgb(0_0_0_/_0.10)] p-6">
    {{-- Mensajes flash --}}
    @if(session('ok'))
      <div class="mb-4 rounded-lg bg-green-50 text-green-800 px-4 py-2 border border-green-200">
        {{ session('ok') }}
      </div>
    @endif
    @if(session('error'))
      <div class="mb-4 rounded-lg bg-red-50 text-red-800 px-4 py-2 border border-red-200">
        {{ session('error') }}
      </div>
    @endif
    @if ($errors->any())
      <div class="mb-4 rounded-lg bg-red-50 text-red-800 px-4 py-2 border border-red-200">
        <ul class="list-disc list-inside">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- FORMULARIO --}}
    {{-- Usamos url('importar') para que funcione en subcarpetas (respeta <base href>) --}}
    <form id="frm-import" action="{{ url('importar') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
      @csrf

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Sede</label>
        <select name="sede_id" class="border rounded-lg px-3 py-2 w-80" required>
          @foreach($sedes as $s)
            <option value="{{ $s->id }}" @selected(old('sede_id')==$s->id)>{{ $s->nombre }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Periodo (YYYY-MM)</label>
        <input type="month" name="periodo" value="{{ old('periodo', now()->format('Y-m')) }}"
               class="border rounded-lg px-3 py-2 w-60" required>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Archivo Excel / CSV</label>
        <input type="file" name="file" accept=".xlsx,.xls,.csv,.txt"
               class="border rounded-lg px-3 py-2 w-[28rem]" required>
        <p class="text-xs text-gray-500 mt-1">
          Cabeceras mínimas: <strong>documento</strong>, <strong>fecha</strong>, <strong>turno</strong>.
        </p>
      </div>

      <div>
        <!-- Botón IMPORTAR con estilos corporativos -->
        <button id="btn-import" type="submit" class="k-btn">Importar</button>
      </div>
    </form>
  </div>
</x-app-layout>

@push('scripts')
<script>
  // Deshabilita el botón mientras se envía para evitar dobles clics
  document.addEventListener('DOMContentLoaded', () => {
    const frm = document.getElementById('frm-import');
    const btn = document.getElementById('btn-import');
    frm.addEventListener('submit', () => {
      btn.disabled = true;
      btn.textContent = 'Importando...';
    });
  });
</script>
@endpush

{{-- 
  NOTA: este archivo se carga desde resources/views/malla/index.blade.php
  NOTA: y usa el layout resources/views/layouts/app.blade.php--}}