@php
    $tips = [
        ['Gunakan cahaya alami', 'Hindari bayangan dan cahaya terlalu redup.'],
        ['Wajah terlihat jelas', 'Hadapkan wajah ke kamera tanpa filter.'],
        ['Tanpa penghalang', 'Singkirkan rambut dan hindari riasan tebal.'],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">Analisis Foto</x-slot>

    <h1 class="text-[26px] font-semibold leading-tight text-ink sm:text-[31px]">Kenali kulitmu melalui foto</h1>
    <p class="mt-2 text-sm text-muted">Unggah foto wajah untuk mendapatkan gambaran awal kondisi kulit.</p>

    <form method="POST" action="{{ route('photo.store') }}" enctype="multipart/form-data"
          x-data="{
              dragging: false, preview: null, name: '', submitting: false,
              pick(file) {
                  if (!file) return;
                  this.name = file.name;
                  this.preview = URL.createObjectURL(file);
              },
              drop(event) {
                  const files = event.dataTransfer.files;
                  if (files.length) { this.$refs.input.files = files; this.pick(files[0]); }
                  this.dragging = false;
              },
          }"
          @submit="submitting = true">
        @csrf

        <div class="mt-8 grid gap-6 lg:grid-cols-[662fr_426fr]">
            <div class="rounded-[20px] border border-line bg-white p-7">
                <h2 class="text-[19px] font-semibold text-ink">Unggah foto wajah</h2>

                <div class="mt-6 flex h-[286px] cursor-pointer flex-col items-center justify-center overflow-hidden rounded-2xl border bg-cream-100 text-center transition"
                     :class="dragging ? 'border-maroon-500' : 'border-line'"
                     @click="$refs.input.click()"
                     @dragover.prevent="dragging = true"
                     @dragleave.prevent="dragging = false"
                     @drop.prevent="drop($event)">
                    <template x-if="preview">
                        <img :src="preview" alt="Pratinjau foto" class="h-full w-full object-contain">
                    </template>
                    <template x-if="!preview">
                        <div class="px-4">
                            <p class="text-[44px] font-medium leading-none text-maroon-500">&uarr;</p>
                            <p class="mt-6 text-xl font-medium text-ink">Seret foto ke sini</p>
                            <p class="mt-3 text-xs text-muted">JPG atau PNG &middot; foto wajah tanpa filter</p>
                        </div>
                    </template>
                </div>

                <input type="file" name="photo" accept="image/jpeg,image/png" class="sr-only" x-ref="input"
                       @change="pick($event.target.files[0])">

                <x-input-error :messages="$errors->get('photo')" class="mt-3" />

                <div class="mt-6 flex flex-wrap items-center gap-5">
                    <x-secondary-button type="button" class="h-12 px-[60px] text-[13px]" x-on:click="$refs.input.click()">Pilih foto</x-secondary-button>
                    <p class="text-[11px] text-muted" x-text="name || 'Pratinjau akan tampil setelah foto dipilih.'"></p>
                </div>
            </div>

            <div class="rounded-[20px] bg-blush-200 p-7">
                <h2 class="text-[19px] font-semibold text-ink">Panduan foto yang baik</h2>

                <ol class="mt-8 space-y-9">
                    @foreach ($tips as $i => [$title, $text])
                        <li class="flex gap-4">
                            <span class="pt-0.5 text-xs font-semibold text-maroon-500">{{ sprintf('%02d', $i + 1) }}</span>
                            <div>
                                <p class="text-sm font-semibold text-ink">{{ $title }}</p>
                                <p class="mt-2 text-xs text-muted">{{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>

        <div class="mt-6 rounded-2xl bg-cream-200 px-6 py-4">
            <p class="text-[13px] font-semibold text-ink">Privasi foto</p>
            <p class="mt-2 text-xs text-muted">Foto dihapus setelah analisis. Hanya ringkasan hasil yang disimpan untuk akunmu.</p>
            @if ($usesAi)
                <p class="mt-2 text-xs text-muted">Analisis ini dibantu layanan AI pihak ketiga, jadi foto dikirim ke layanan tersebut hanya untuk satu kali analisis ini.</p>
            @endif
        </div>

        <div class="mt-8 flex justify-end">
            <x-primary-button class="px-[60px] text-[13px] disabled:cursor-not-allowed disabled:opacity-50" x-bind:disabled="!preview || submitting">
                <span x-text="submitting ? 'Menganalisis...' : 'Analisis Kulit →'"></span>
            </x-primary-button>
        </div>
    </form>
</x-app-layout>