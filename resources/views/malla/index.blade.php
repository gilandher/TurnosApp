<x-app-layout>
  {{-- HEADER corporativo --}}
  <x-slot name="header">
    <div class="rounded-xl bg-[#2900C8] text-white px-4 py-3 flex items-center justify-between shadow-sm">
      <h2 class="text-xl font-bold text-slate-900">Malla de Turnos</h2>
      <span class="hidden sm:inline text-xs font-medium opacity-90">Portal de Turnos</span>
    </div>
  </x-slot>

  @php
    $rol = auth()->user()->role;
    // Valores iniciales desde la URL (por si venimos de /importar)
    $qMes    = request('mes', now()->format('Y-m'));
    $qSedeId = request('sede_id'); // puede venir null
  @endphp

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

  {{-- Barra de filtros / acciones --}}
  <div class="flex flex-wrap gap-3 mb-4 items-end">
    {{-- SEDE: visible para TODOS (con opción "Todas") --}}
    <label class="text-sm text-slate-600">
      <span class="block mb-1">Sede</span>
      <select id="sede" class="border rounded-lg px-3 py-2 min-w-[14rem]">
        <option value="">Todas las sedes</option>
        @foreach($sedes as $s)
          <option value="{{ $s->id }}" @selected($qSedeId == $s->id)>{{ $s->nombre }}</option>
        @endforeach
      </select>
    </label>

    {{-- MES: visible para TODOS --}}
    <label class="text-sm text-slate-600">
      <span class="block mb-1">Periodo (YYYY-MM)</span>
      <input type="month" id="mes" class="border rounded-lg px-3 py-2 min-w-[14rem]" value="{{ $qMes }}">
    </label>

    {{-- BOTÓN cargar/actualizar: TODOS --}}
    <div class="flex items-end">
      <button id="btnCargar" class="k-btn">Actualizar</button>
    </div>

    {{-- Importar: SOLO ADMIN --}}
    @if($rol === 'ADMIN')
      <div class="ms-auto flex items-end">
        <a href="{{ route('import.form') }}" class="k-btn-outline">Importar Excel/CSV</a>
      </div>
    @endif
  </div>

  {{-- Contenedor calendario --}}
  <div class="rounded-2xl bg-white shadow-[0_10px_25px_-5px_rgb(0_0_0_/_0.10),_0_8px_10px_-6px_rgb(0_0_0_/_0.10)] p-4 relative">
    {{-- Estado / errores --}}
    <div id="statusMsg" class="hidden mb-3 rounded-lg px-3 py-2 text-sm"></div>

    {{-- Overlay loading --}}
    <div id="loadingOverlay" class="hidden absolute inset-0 bg-white/50 backdrop-blur-sm rounded-2xl z-10 flex items-center justify-center">
      <div class="animate-spin h-6 w-6 border-2 border-[#2900C8] border-t-transparent rounded-full"></div>
      <span class="ml-2 text-sm text-slate-700">Cargando…</span>
    </div>

    <div id="calendar"></div>
  </div>

  @push('styles')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/main.min.css" rel="stylesheet">
    <style>
      .fc-theme-standard .fc-scrollgrid { background:#ffffff; }
      .fc-theme-standard td, .fc-theme-standard th { border-color:#e5e7eb; }
      .fc .fc-toolbar-title { color:#0f172a; }
      .fc .fc-col-header-cell-cushion { color:#0f172a; font-weight:600; }
      .fc .fc-daygrid-day-number { color:#0f172a; }
      .fc .fc-button-primary { background:#2900C8; border:0; }
      .fc .fc-button-primary:hover { background:#2200a4; }
      /* Estilo de evento: chip código + nombre */
      .ev-code{
        display:inline-block;font-weight:700;border-radius:.375rem;
        padding:.05rem .35rem;margin-right:.25rem;background:#fff;color:#0f172a
      }
      .ev-name{display:block;font-size:.78rem;line-height:1.1;margin-top:.1rem;opacity:.95}
      /* Ayuda a que no se desborde el título */
      .fc .fc-daygrid-day-events { padding: 2px 4px; }
    </style>
  @endpush

  @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/locales-all.global.min.js"></script>
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        const el  = document.getElementById('calendar');
        const rol = @json($rol);

        const statusMsg = document.getElementById('statusMsg');
        const overlay   = document.getElementById('loadingOverlay');
        const sedeSel   = document.getElementById('sede');
        const mesInp    = document.getElementById('mes');
        const btn       = document.getElementById('btnCargar');

        const calendar = new FullCalendar.Calendar(el, {
          initialView: 'dayGridMonth',
          height: 'auto',
          locale: 'es',
          firstDay: 1,
          headerToolbar: { left: 'prev,next today', center: 'title', right: '' },
          dayMaxEventRows: true,
          eventOrder: 'title',
          eventDidMount(info){
            const det = info.event.extendedProps?.detalle || '';
            if (det) info.el.title = det;
          },
          eventContent(arg) {
            const title = arg.event.title || '';
            const parts = title.split('–');
            const code  = (parts[0] || '').trim();
            const name  = (parts[1] || '').trim();
            const inner = document.createElement('div');
            inner.innerHTML = `<span class="ev-code">${code}</span>` + (name ? `<span class="ev-name">${name}</span>` : '');
            return { domNodes: [inner] };
          },
          eventClick(info){
            if (rol !== 'ADMIN') return; // TÉCNICO = solo lectura
            const aId = info.event.extendedProps.asignacion_id;
            alert('ADMIN: aquí abrirías la edición de asignación ' + aId);
          }
        });

        calendar.render();

        function showStatus(msg, type='info'){
          statusMsg.classList.remove('hidden');
          statusMsg.className = 'mb-3 rounded-lg px-3 py-2 text-sm';
          if(type==='error'){
            statusMsg.classList.add('bg-red-50','text-red-800','border','border-red-200');
          }else if(type==='ok'){
            statusMsg.classList.add('bg-green-50','text-green-800','border','border-green-200');
          }else{
            statusMsg.classList.add('bg-slate-50','text-slate-800','border','border-slate-200');
          }
          statusMsg.textContent = msg;
        }
        function clearStatus(){
          statusMsg.classList.add('hidden');
          statusMsg.textContent = '';
        }
        const showOverlay = (v) => overlay.classList.toggle('hidden', !v);

        function updateQueryString(mes, sede){
          const url = new URL(window.location.href);
          url.searchParams.set('mes', mes);
          if (sede) url.searchParams.set('sede_id', sede); else url.searchParams.delete('sede_id');
          window.history.replaceState({}, '', url.toString());
        }

        async function cargarEventos(){
          clearStatus();
          showOverlay(true);
          try{
            const mes  = mesInp.value;
            const sede = sedeSel.value;

            // Endpoint según tenga sede o no
            const url = sede
              ? `/api/asignaciones?sede_id=${encodeURIComponent(sede)}&mes=${encodeURIComponent(mes)}`
              : `/api/asignaciones-mes?mes=${encodeURIComponent(mes)}`;

            const res = await fetch(url, { headers: { 'Accept':'application/json' }});
            if(!res.ok) throw new Error('No fue posible cargar los turnos.');

            const data = await res.json();

            calendar.removeAllEvents();
            calendar.addEventSource(data);

            updateQueryString(mes, sede);
            showStatus(`Turnos cargados${sede ? ' · Sede #' + sede : ''} · ${mes}`, 'ok');
          }catch(err){
            showStatus(err.message || 'Error cargando turnos.', 'error');
          }finally{
            showOverlay(false);
          }
        }

        // Carga inicial (respeta ?mes= y ?sede_id= si venimos de import)
        cargarEventos();

        // Click en botón Actualizar
        btn.addEventListener('click', cargarEventos);

        // Enter para cualquier control
        [sedeSel, mesInp].forEach(ctrl => {
          ctrl.addEventListener('keydown', e => {
            if(e.key === 'Enter'){ e.preventDefault(); cargarEventos(); }
          });
        });
      });
    </script>
  @endpush
</x-app-layout>
