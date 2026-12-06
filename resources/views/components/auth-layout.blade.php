@props(['title' => null])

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

        <main class="grid flex-1 items-center gap-10 py-10 lg:grid-cols-[600px_minmax(0,1fr)] lg:gap-24">
            <aside class="hidden min-h-[739px] flex-col justify-between rounded-[28px] bg-blush-200 p-10 lg:flex">
                <div>
                    <p class="pt-2 text-[11px] font-semibold uppercase tracking-wider text-maroon-500">
                        Kenali kulitmu, selangkah lebih dekat
                    </p>

                    <h2 class="mt-12 text-[39px] font-semibold leading-tight text-ink">
                        Perawatan personal<br>dimulai dari dirimu.
                    </h2>

                    <p class="mt-8 text-[17px] leading-relaxed text-muted">
                        Cuaca berubah. Kebutuhan kulit juga.<br>Temukan rutinitas yang sesuai untukmu.
                    </p>

                    <ol class="mt-14 space-y-8">
                        @foreach (['Lengkapi profil kulitmu', 'Kenali prakiraan hari ini', 'Catat dan pahami perubahan'] as $i => $step)
                            <li class="flex items-center gap-[17px]">
                                <span class="flex h-[42px] w-[42px] items-center justify-center rounded-[14px] bg-white text-xs font-semibold text-maroon-500">
                                    {{ sprintf('%02d', $i + 1) }}
                                </span>
                                <span class="text-base font-medium text-ink">{{ $step }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <p class="text-[13px] font-medium text-maroon-500">Kenali Kulitmu, Sesuaikan Perawatanmu</p>
            </aside>

            <section class="mx-auto w-full max-w-[560px] lg:mx-0">
                {{ $slot }}
            </section>
        </main>

        <x-footer-note />
    </div>
</body>
</html>