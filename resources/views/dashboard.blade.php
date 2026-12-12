<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Selamat datang, {{ $user->name }}</h1>
            <p class="mt-1 text-sm text-gray-600">
                Role: <strong>{{ $user->role?->name ?? '-' }}</strong>
                @if ($activeBranch)
                    · Cabang aktif: <strong>{{ $activeBranch->name }}</strong>
                @endif
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            @foreach ([['label' => 'Total Order Hari Ini', 'note' => 'Aktif pada pertemuan 3'], ['label' => 'Order Dalam Proses', 'note' => 'Aktif pada pertemuan 4'], ['label' => 'Omzet Hari Ini', 'note' => 'Aktif pada pertemuan 5–6']] as $card)
                <div class="rounded-lg bg-white p-5 shadow-sm">
                    <div class="text-xs uppercase tracking-wide text-gray-500">{{ $card['label'] }}</div>
                    <div class="mt-2 text-3xl font-bold text-gray-800">—</div>
                    <div class="mt-1 text-xs text-gray-400">{{ $card['note'] }}</div>
                </div>
            @endforeach
        </div>

        <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800">
            <p class="font-semibold">Fondasi aplikasi berhasil dipasang.</p>
            <p class="mt-1">Pertemuan 1 fokus pada autentikasi, role, cabang, branch scope, dan layout dasar.</p>
        </div>
    </div>
</x-app-layout>
