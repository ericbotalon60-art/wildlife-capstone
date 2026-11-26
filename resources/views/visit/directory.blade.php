<x-layouts.app title="Explore animals · Albay Park & Wildlife">
    <section class="shell py-10">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div><span class="text-xs font-bold tracking-[.18em] text-[#318066]">ANIMAL DIRECTORY</span>
                <h1 class="mt-2 text-4xl font-black tracking-tight">Who will you meet today?</h1>
                <p class="mt-3 text-[#648177]">Explore the park's residents and find their home.</p>
            </div><label class="relative block"><span class="absolute left-4 top-3 text-[#648177]">⌕</span><input
                    data-directory-search
                    class="w-full rounded-full border border-[#cbded0] bg-white py-3 pl-10 pr-4 text-sm outline-none ring-[#156f55] focus:ring-2 sm:w-72"
                    placeholder="Search animals"></label>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($animals as $animal)
                <article data-animal-card="{{ strtolower($animal->species->common_name . ' ' . $animal->enclosure->name) }}"
                    class="card group overflow-hidden transition hover:-translate-y-1 hover:shadow-xl">
                    <div
                        class="relative grid h-38 place-items-center bg-gradient-to-br from-[#dcefe3] to-[#a7d2b2] text-7xl">
                        <span
                            class="transition duration-300 group-hover:scale-110">{{ $animal->cover_emoji }}</span><span
                            class="absolute right-3 top-3 rounded-full bg-white/85 px-2.5 py-1 text-[10px] font-bold text-[#155d48]">OPEN</span>
                    </div>
                    <div class="p-5">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#648177]">
                            {{ $animal->enclosure->name }}</p>
                        <h2 class="mt-1 text-xl font-black">{{ $animal->species->common_name }}</h2>
                        <p class="mt-1 text-sm italic text-[#648177]">{{ $animal->species->scientific_name }}</p>
                        <div class="mt-4 flex items-center justify-between"><span
                                class="text-xs font-semibold text-[#318066]">Tap to discover</span><a
                                aria-label="View {{ $animal->species->common_name }}"
                                href="{{ route('animals.show', $animal) }}"
                                class="grid size-9 place-items-center rounded-full bg-[#e7f1e9] font-bold text-[#156f55]">→</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</x-layouts.app>
