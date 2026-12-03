<x-layouts.app title="Welcome · Albay Park & Wildlife">
    <section class="shell py-8 sm:py-14">
        <div class="relative overflow-hidden rounded-[2rem] shadow-[0_16px_34px_rgba(19,53,45,.16)]">
          <div style="background-image: url('/images/wildlife.png'); height: 420px; background-size: cover; background-position: center; border-radius: 2rem;"></div>
               
            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#15352f]/90 via-[#15352f]/55 to-transparent px-6 py-6 text-white sm:px-12 sm:py-9">
                <div class="max-w-xl">
                    <span class="pill bg-[#d9f3bd] text-[#225137]">● PARK IS OPEN TODAY</span>
                    <p class="mt-3 max-w-md text-sm leading-6 text-[#edf7ef] sm:text-base">Meet the animals, find your
                        way around, and make every moment count at Albay Park & Wildlife.</p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a class="primary-button bg-[#e8f7d1] text-[#164d3c] shadow-none hover:bg-white"
                            href="{{ route('animals.index') }}">Meet the animals <span>→</span></a>
                        <a class="ghost-button border-white/30 bg-white/10 text-white hover:bg-white/20"
                            href="{{ route('visit.map') }}">View park map</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="shell">
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="card p-5">
                <div class="text-2xl">🐾</div>
                <p class="mt-3 text-2xl font-black">{{ $animalCount }}</p>
                <p class="text-sm text-[#648177]">Animals to discover</p>
            </div>
            <div class="card p-5">
                <div class="text-2xl">🗺️</div>
                <p class="mt-3 text-2xl font-black">{{ $enclosureCount }}</p>
                <p class="text-sm text-[#648177]">Enclosures on the map</p>
            </div>
            <div class="card p-5">
                <div class="text-2xl">📍</div>
                <p class="mt-3 text-2xl font-black">Easy</p>
                <p class="text-sm text-[#648177]">Directions from the entrance</p>
            </div>
        </div>
    </section>
    <section class="shell mt-14 grid gap-6 md:grid-cols-[1fr_.85fr] md:items-center">
        <div><span class="text-xs font-bold tracking-[.18em] text-[#318066]">YOUR PARK COMPANION</span>
            <h2 class="mt-3 text-3xl font-black tracking-tight sm:text-4xl">Find an animal. <br>Follow the trail.
                <br>Enjoy the
                moment.</h2>
            <p class="mt-4 max-w-lg leading-7 text-[#648177]">No app, no account, no fuss. Browse animal stories and get
                simple directions whenever you need them.</p>
        </div>
        <div class="map-grid relative h-64 overflow-hidden rounded-[2rem] border border-[#c5dbcb]">
            <div
                class="absolute left-[2%] top-[76%] rounded-full bg-[#15352f] px-3 py-1.5 text-xs font-bold text-white">
                Entrance</div>
            <div
                class="absolute left-[39%] top-[39%] grid size-10 place-items-center rounded-full bg-[#f8c85c] text-lg shadow-lg">
                🐅</div>
            <div
                class="absolute right-[5%] top-[12%] grid size-10 place-items-center rounded-full bg-white text-lg shadow-lg">
                🦚</div><svg class="absolute inset-0 h-full w-full" viewBox="0 0 500 260" preserveAspectRatio="none">
                <path d="M60 190 C120 150 170 205 230 150 S340 110 430 55" fill="none" stroke="#157157"
                    stroke-width="5" stroke-dasharray="9 8" />
            </svg>
        </div>
    </section>
</x-layouts.app>
