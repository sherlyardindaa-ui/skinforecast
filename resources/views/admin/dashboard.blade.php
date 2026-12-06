<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-cocoa-900">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="rounded-2xl bg-blush-200 p-6 text-cocoa-800">
                Halo, {{ auth()->user()->name }}. Ini halaman admin sementara.
            </div>
        </div>
    </div>
</x-app-layout>