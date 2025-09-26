<x-guest-layout>
    {{-- Estado de sesión (opcional) --}}
    @if (session('status'))
      <div class="mb-4 rounded-lg bg-green-50 text-green-800 px-4 py-2 border border-green-200">
        {{ session('status') }}
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-900">
                Email
            </label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900
                       shadow-sm focus:outline-none focus:ring-2 focus:ring-[#2900C8] focus:border-[#2900C8]"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Contraseña --}}
        <div>
            <label for="password" class="block text-sm font-semibold text-slate-900">
                Contraseña
            </label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900
                       shadow-sm focus:outline-none focus:ring-2 focus:ring-[#2900C8] focus:border-[#2900C8]"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Recordarme --}}
        <div class="flex items-center">
            <label for="remember_me" class="inline-flex items-center">
                <input
                    id="remember_me"
                    name="remember"
                    type="checkbox"
                    class="rounded border-slate-300 text-[#2900C8] shadow-sm focus:ring-[#2900C8]"
                >
                <span class="ms-2 text-sm text-slate-700">Recordarme</span>
            </label>
        </div>

        {{-- Botón Ingresar --}}
        <div>
            <button type="submit" class="k-btn">INGRESAR</button>
        </div>

        {{-- Se quitó el enlace de recuperar contraseña --}}
    </form>
</x-guest-layout>
