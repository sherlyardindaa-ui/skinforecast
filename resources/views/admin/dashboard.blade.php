<x-guest-layout>
    <h1 class="text-xl font-semibold text-ink">Dashboard Admin</h1>
    <p class="mt-2 text-sm text-muted">
        Halo, {{ auth()->user()->name }}. Halaman admin dibuat pada tahap berikutnya.
    </p>

    <form method="POST" action="{{ route('logout') }}" class="mt-6">
        @csrf
        <x-primary-button>Keluar</x-primary-button>
    </form>
</x-guest-layout>