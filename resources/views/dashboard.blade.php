<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Dashboard</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <p class="mb-4 text-gray-600">Halo, {{ auth()->user()->name }}.</p>
            <div class="grid sm:grid-cols-3 gap-6">
                @foreach ($kartu as $label => $nilai)
                    <div class="bg-white shadow rounded p-6">
                        <p class="text-sm text-gray-500">{{ $label }}</p>
                        <p class="text-3xl font-bold mt-2">{{ $nilai }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>