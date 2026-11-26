<x-layouts.app :title="$animal->species->common_name . ' · Albay Park & Wildlife'">
    <section class="shell py-8"><a href="{{ route('animals.index') }}" class="text-sm font-bold text-[#318066]">← All
            animals</a>
        <div class="mt-5 grid gap-6 lg:grid-cols-[.9fr_1.1fr]">
            <div
                class="relative grid min-h-84 place-items-center overflow-hidden rounded-[2rem] bg-gradient-to-br from-[#124b3d] via-[#2b7b5f] to-[#b5d97e] text-[10rem]">
                <span>{{ $animal->cover_emoji }}</span><span
                    class="absolute bottom-5 left-5 rounded-full bg-white/90 px-3 py-1.5 text-xs font-bold text-[#155d48]">{{ $animal->species->conservation_status }}</span>
            </div>
            <div class="py-2">
                <p class="text-xs font-bold tracking-[.18em] text-[#318066]">MEET THE RESIDENT</p>
                <h1 class="mt-2 text-5xl font-black tracking-tight">{{ $animal->species->common_name }}</h1>
                <p class="mt-2 text-lg italic text-[#648177]">{{ $animal->species->scientific_name }}</p>
                <p class="mt-6 max-w-xl text-base leading-7 text-[#49685d]">{{ $animal->description }}</p>
                <div class="mt-6 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl bg-[#edf6ef] p-4">
                        <p class="text-xs font-bold tracking-wide text-[#648177]">DIET</p>
                        <p class="mt-1 font-bold">{{ $animal->species->diet }}</p>
                    </div>
                    <div class="rounded-2xl bg-[#edf6ef] p-4">
                        <p class="text-xs font-bold tracking-wide text-[#648177]">HABITAT</p>
                        <p class="mt-1 font-bold">{{ $animal->species->habitat }}</p>
                    </div>
                </div>
                <div class="mt-6 flex flex-wrap gap-3"><a class="primary-button"
                        href="{{ route('visit.map', $animal) }}">Get directions <span>→</span></a><a
                        class="ghost-button" href="{{ route('visit.map', $animal) }}">View on map</a></div>
            </div>
        </div>
        <div class="mt-8 card flex flex-col gap-4 p-5 sm:flex-row sm:items-center"><span
                class="grid size-12 place-items-center rounded-2xl bg-[#fff1cf] text-2xl">☀</span>
            <div class="grow">
                <p class="font-black">Enclosure conditions</p>
                <p class="text-sm text-[#648177]">Updated just now from the environment monitor</p>
            </div>
            <p class="text-2xl font-black text-[#156f55]">{{ $latestReading?->value ?? '—' }} °C</p>
        </div>
    </section>
</x-layouts.app>
