<x-profile-layout :step="1" title="Profil Kulit · Tipe kulit">
    <form method="POST" action="{{ route('skin-profile.type.store') }}" class="flex flex-1 flex-col">
        @csrf

        <div>
            <h1 class="text-[26px] font-semibold leading-tight text-ink sm:text-[33px]">Apa tipe kulitmu?</h1>
            <p class="mt-2 text-sm text-muted">Pilih kondisi yang paling menggambarkan kulitmu sehari-hari.</p>

            <div class="mt-10 grid gap-[22px] sm:grid-cols-2">
                @foreach ($types as $value => $label)
                    <label class="group relative block cursor-pointer rounded-[14px] border border-line bg-white px-[22px] py-[17px] transition has-[:checked]:bg-blush-200 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-maroon-500">
                        <input type="radio" name="skin_type" value="{{ $value }}" class="sr-only" required
                               @checked(old('skin_type', $profile?->skin_type) === $value)>
                        <span class="block text-[17px] font-semibold text-ink group-has-[:checked]:text-maroon-500">{{ $label }}</span>
                        <span class="mt-2 block text-[11px] text-muted">{{ $descriptions[$value] }}</span>
                        <span class="absolute right-[22px] top-5 flex h-5 w-5 items-center justify-center rounded-full border-[1.5px] border-maroon-500">
                            <span class="h-2.5 w-2.5 rounded-full bg-maroon-500 opacity-0 group-has-[:checked]:opacity-100"></span>
                        </span>
                    </label>
                @endforeach
            </div>

            <x-input-error :messages="$errors->get('skin_type')" class="mt-3" />
        </div>

        <div class="mt-auto flex items-center justify-between pt-10">
            <a href="{{ route('home') }}" class="inline-flex h-[50px] items-center rounded-xl border border-line bg-white px-[43px] text-sm font-semibold text-maroon-500 transition hover:bg-cream-200">&larr; Kembali</a>
            <x-primary-button class="px-[72px]">Lanjut &rarr;</x-primary-button>
        </div>
    </form>
</x-profile-layout>