@props(['step' => 1, 'title' => null])

@php
    $steps = ['Tipe kulit', 'Masalah utama', 'Kota & anggaran'];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
    <div class="mx-auto flex min-h-screen max-w-[1440px] flex-col px-5 sm:px-8 lg:px-16">
        <header class="pt-8 lg:pt-[38px]">
            <x-brand />
        </header>

        <main class="grid flex-1 gap-10 py-10 lg:grid-cols-[352px_minmax(0,864px)] lg:gap-[76px] lg:py-[34px]">
            <aside class="hidden min-h-[695px] flex-col rounded-3xl bg-blush-200 p-8 lg:flex">
                <p class="pt-1 text-[11px] font-semibold uppercase tracking-wider text-maroon-500">Profil kulit</p>

                <h2 class="mt-10 text-[37px] font-semibold leading-[1.2] text-ink">Setiap kulit<br>punya cerita.</h2>

                <p class="mt-8 text-base leading-relaxed text-muted">
                    Bantu kami memahami kulitmu agar saran terasa lebih sesuai.
                </p>

                <ol class="mt-auto space-y-[35px] pb-6">
                    @foreach ($steps as $i => $label)
                        @php $n = $i + 1; @endphp
                        <li class="flex items-center gap-[14px]">
                            <span class="flex h-[37px] w-[37px] items-center justify-center rounded-full text-[13px] font-semibold {{ $n <= $step ? 'bg-maroon-500 text-white' : 'bg-white text-muted' }}">
                                @if ($n < $step)
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                @else
                                    {{ $n }}
                                @endif
                            </span>
                            <span class="text-sm {{ $n === $step ? 'font-semibold text-maroon-500' : 'text-muted' }}">{{ $label }}</span>
                        </li>
                    @endforeach
                </ol>
            </aside>

            <div class="flex min-h-[695px] flex-col">
                <p class="pt-2 text-xs font-semibold uppercase tracking-wide text-maroon-500">Langkah {{ $step }} dari 3</p>

                <div class="mt-5 grid grid-cols-3 gap-4">
                    @foreach ($steps as $i => $label)
                        <span class="h-[5px] rounded-sm {{ $i + 1 <= $step ? 'bg-maroon-500' : 'bg-line' }}"></span>
                    @endforeach
                </div>

                <div class="mt-10 flex flex-1 flex-col">
                    {{ $slot }}
                </div>
            </div>
        </main>

        <x-footer-note />
    </div>
</body>
</html>