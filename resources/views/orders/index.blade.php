<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Order</h2>
    </x-slot>

    <div class="rounded-lg bg-white p-6 shadow-sm">
        <h1 class="text-xl font-semibold">Daftar Order</h1>
        <p class="mt-2 text-sm text-gray-600">Cabang: {{ $branch->name }}</p>
        <p class="mt-4 text-sm text-gray-500">Modul order akan dikembangkan pada Pertemuan 3.</p>
    </div>
</x-app-layout>
