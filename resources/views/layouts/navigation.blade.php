<nav class="bg-white border-b border-gray-200">
    @php
        $u = Auth::user();
        $first = $u ? \Illuminate\Support\Str::before($u->name, ' ') : 'Usuario';
    @endphp

    <!-- Top bar -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Left: Brand + links -->
            <div class="flex items-center gap-6">
                <a href="{{ route('malla.view') }}" class="shrink-0 flex items-center gap-3">
                    <img src="{{ asset('img/konecta-logo.png') }}" alt="Konecta"
                         class="block w-auto" style="height:32px;max-height:32px;object-fit:contain;">
                    <span class="font-semibold tracking-tight text-[#2900C8]">
                        Konecta · Portal de Turnos
                    </span>
                </a>

                @php $isMalla = request()->routeIs('malla.view'); @endphp
                <div class="hidden sm:flex">
                    <a href="{{ route('malla.view') }}"
                       class="px-2 py-1 text-sm font-medium border-b-2
                              {{ $isMalla
                                  ? 'text-[#2900C8] border-[#2900C8]'
                                  : 'text-gray-900 border-transparent hover:text-[#2900C8] hover:border-[#2900C8]' }}">
                        Malla Soporte Local
                    </a>
                </div>
            </div>

            <!-- Right: User dropdown (JS vanilla con data-attributes) -->
            @php
              $u = Auth::user();
              $first = $u ? \Illuminate\Support\Str::before($u->name, ' ') : 'Usuario';
            @endphp
            <div class="hidden sm:flex sm:items-center sm:ms-6">
              <div class="relative" data-dropdown>
                {{-- Botón (nombre + rol) --}}
                <button type="button" data-dd-trigger
                        class="inline-flex items-center gap-2 px-3 py-2 border border-gray-300 text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition"
                        aria-haspopup="menu" aria-expanded="false">
                  <span class="font-semibold">{{ $first }}</span>
                  <span class="text-xs px-2 py-0.5 rounded-full border
                    {{ $u->role === 'ADMIN'
                        ? 'text-purple-700 border-purple-200 bg-purple-50'
                        : 'text-slate-700 border-slate-200 bg-slate-50' }}">
                    {{ $u->role }}
                  </span>
                  <svg class="w-4 h-4 opacity-70" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.08l3.71-3.85a.75.75 0 111.08 1.04l-4.24 4.4a.75.75 0 01-1.08 0l-4.24-4.4a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                  </svg>
                </button>

                {{-- Dropdown (anclado debajo del botón) --}}
                <div data-dd-menu hidden
                     class="absolute right-0 top-full mt-2 w-60 rounded-lg border bg-white shadow-xl z-[100]">
                  <div class="px-4 py-3">
                    <div class="text-sm font-semibold text-slate-900">{{ $u->name }}</div>
                    <div class="text-xs text-slate-500 truncate">{{ $u->email }}</div>
                  </div>
                  <div class="border-t"></div>

                  <a href="{{ route('malla.view') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Malla de turnos</a>
                  @if ($u->role === 'ADMIN')
                    <a href="{{ route('import.form') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Importar Excel/CSV</a>
                  @endif

                  <div class="border-t"></div>
                  <form method="POST" action="{{ route('logout') }}" class="px-2 py-2">
                    @csrf
                    <button type="submit" class="w-full text-left text-sm text-slate-700 hover:bg-slate-50 rounded-md px-2 py-2">
                      Cerrar sesión
                    </button>
                  </form>
                </div>
              </div>
            </div>

            <!-- Hamburger (mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button id="hamburgerBtn"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:text-gray-800 hover:bg-gray-100 focus:outline-none transition"
                        aria-label="Abrir menú">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path id="hamburgerIconOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                        <path id="hamburgerIconClose" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobileMenu" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('malla.view') }}"
               class="block ps-3 pe-4 py-2 text-base font-medium
                      {{ request()->routeIs('malla.view') ? 'text-[#2900C8]' : 'text-gray-900 hover:text-[#2900C8]' }}">
                Malla Soporte Local
            </a>
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ $u->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ $u->email }}</div>
                <div class="mt-1 inline-block text-xs px-2 py-0.5 rounded-full border
                    {{ $u->role === 'ADMIN'
                        ? 'text-purple-700 border-purple-200 bg-purple-50'
                        : 'text-slate-700 border-slate-200 bg-slate-50' }}">
                    {{ $u->role }}
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left ps-3 pe-4 py-2 text-base font-medium text-gray-900 hover:text-[#2900C8]">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- JS para dropdown (desktop) y menú móvil -->
    <script>
      (function () {
        // ===== Desktop dropdown con data-attributes =====
        const dropdowns = document.querySelectorAll('[data-dropdown]');

        function closeAll() {
          dropdowns.forEach(dd => {
            const menu = dd.querySelector('[data-dd-menu]');
            const btn  = dd.querySelector('[data-dd-trigger]');
            if (menu && !menu.hasAttribute('hidden')) menu.setAttribute('hidden','');
            if (btn) btn.setAttribute('aria-expanded','false');
          });
        }

        dropdowns.forEach(dd => {
          const btn  = dd.querySelector('[data-dd-trigger]');
          const menu = dd.querySelector('[data-dd-menu]');
          if (!btn || !menu) return;

          btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !menu.hasAttribute('hidden');
            closeAll();
            if (!isOpen) {
              menu.removeAttribute('hidden');
              btn.setAttribute('aria-expanded','true');
            }
          });
        });

        document.addEventListener('click', (e) => {
          const inside = [...dropdowns].some(dd => dd.contains(e.target));
          if (!inside) closeAll();
        });

        document.addEventListener('keydown', (e) => {
          if (e.key === 'Escape') closeAll();
        });

        // ===== Mobile hamburger =====
        const mobBtn   = document.getElementById('hamburgerBtn');
        const mobMenu  = document.getElementById('mobileMenu');
        const iconOpen = document.getElementById('hamburgerIconOpen');
        const iconClose= document.getElementById('hamburgerIconClose');

        function toggleMobile() {
          if (!mobMenu) return;
          const isHidden = mobMenu.classList.contains('hidden');
          mobMenu.classList.toggle('hidden');
          if (iconOpen && iconClose) {
            iconOpen.classList.toggle('hidden', !isHidden);
            iconClose.classList.toggle('hidden', isHidden);
          }
        }

        if (mobBtn && mobMenu) {
          mobBtn.addEventListener('click', (e) => { e.stopPropagation(); toggleMobile(); });
          document.addEventListener('click', (e) => {
            const inside = mobMenu.contains(e.target) || mobBtn.contains(e.target);
            if (!inside && !mobMenu.classList.contains('hidden')) toggleMobile();
          });
          document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !mobMenu.classList.contains('hidden')) toggleMobile();
          });
        }
      })();
    </script>
</nav>
