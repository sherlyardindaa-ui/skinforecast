<x-profile-layout :step="3" title="Profil Kulit · Kota & anggaran">
    <form method="POST" action="{{ route('skin-profile.city.store') }}" class="flex flex-1 flex-col"
          x-data="{
              city: @js(old('city', $profile->city ?? 'Jakarta')),
              digits: @js((string) old('monthly_budget', $profile->monthly_budget ?? '')),
              get shown() { return this.digits ? 'Rp ' + Number(this.digits).toLocaleString('id-ID') : ''; },
              set shown(value) { this.digits = value.replace(/\D/g, '').slice(0, 9); },
          }">
        @csrf

        <div>
            <h1 class="text-[26px] font-semibold leading-tight text-ink sm:text-[31px]">Di mana kamu merawat kulitmu?</h1>
            <p class="mt-2 text-sm text-muted">Cuaca dan anggaran membantu menyesuaikan rekomendasi.</p>

            <div class="mt-10 space-y-5">
                <div>
                    <x-input-label for="city" value="Kota tempat tinggal" />
                    <x-select-input id="city" name="city" x-model="city" required>
                        @foreach ($cities as $name)
                            <option value="{{ $name }}">{{ $name }}</option>
                        @endforeach
                    </x-select-input>
                    <x-input-error :messages="$errors->get('city')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="budget" value="Anggaran skincare per bulan" />
                    <x-text-input id="budget" type="text" inputmode="numeric" x-model="shown" placeholder="Rp 300.000" autocomplete="off" />
                    <input type="hidden" name="monthly_budget" :value="digits">
                    <x-input-error :messages="$errors->get('monthly_budget')" class="mt-2" />
                </div>
            </div>

            <div class="mt-8 rounded-2xl bg-cream-200 p-6">
                <p class="text-[13px] font-semibold text-maroon-500">Profil kulitmu</p>
                <p class="mt-3 text-sm text-ink">
                    {{ $profile->skinTypeLabel() }} &middot; {{ $profile->concernLabels()[0] ?? '-' }} &middot;
                    <span x-text="city"></span> &middot;
                    <span x-text="digits ? shown + ' / bulan' : 'anggaran belum diisi'"></span>
                </p>
            </div>
        </div>

        <div class="mt-auto flex items-center justify-between pt-10">
            <a href="{{ route('skin-profile.concern') }}" class="inline-flex h-[50px] items-center rounded-xl border border-line bg-white px-[43px] text-sm font-semibold text-maroon-500 transition hover:bg-cream-200">&larr; Kembali</a>
            <x-primary-button class="px-12">Simpan Profil &rarr;</x-primary-button>
        </div>
    </form>
</x-profile-layout>