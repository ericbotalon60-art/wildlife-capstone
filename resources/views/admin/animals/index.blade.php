<x-layouts.app title="Animals · Albay Park & Wildlife">
    <section class="shell py-8"><a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-[#318066]">← Staff
            dashboard</a>
        <div class="mt-5 grid gap-6 lg:grid-cols-[.85fr_1.15fr]">
            <section class="card p-6">
                <p class="text-xs font-bold tracking-[.18em] text-[#318066]">ANIMAL MANAGEMENT</p>
                <h1 class="mt-2 text-3xl font-black tracking-tight">Add an animal profile</h1>
                <p class="mt-2 text-sm leading-6 text-[#648177]">The profile will appear in the visitor directory when
                    published.</p>
                @if (session('status'))
                    <p class="mt-5 rounded-xl bg-[#e7f6e9] p-3 text-sm font-semibold text-[#20713c]">
                        {{ session('status') }}</p>
                @endif
                <form method="POST" action="{{ route('admin.animals.store') }}" class="mt-6 space-y-4">
                    @csrf<label class="block text-sm font-bold">Enclosure<select name="enclosure_id" required
                            class="mt-2 w-full rounded-xl border border-[#cbded0] bg-white px-3 py-2.5 font-normal">
                            <option value="">Choose an enclosure</option>
                            @foreach ($enclosures as $enclosure)
                                <option value="{{ $enclosure->id }}" @selected(old('enclosure_id') == $enclosure->id)>{{ $enclosure->name }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <div class="grid grid-cols-[1fr_5rem] gap-3"><label class="block text-sm font-bold">Common
                            name<input name="common_name" value="{{ old('common_name') }}" required
                                class="mt-2 w-full rounded-xl border border-[#cbded0] px-3 py-2.5 font-normal"></label><label
                            class="block text-sm font-bold">Icon<input name="cover_emoji"
                                value="{{ old('cover_emoji', '🐾') }}" required
                                class="mt-2 w-full rounded-xl border border-[#cbded0] px-3 py-2.5 text-center font-normal"></label>
                    </div><label class="block text-sm font-bold">Scientific name<input name="scientific_name"
                            value="{{ old('scientific_name') }}"
                            class="mt-2 w-full rounded-xl border border-[#cbded0] px-3 py-2.5 font-normal"></label><label
                        class="block text-sm font-bold">Description
                        <textarea name="description" rows="3"
                            class="mt-2 w-full rounded-xl border border-[#cbded0] px-3 py-2.5 font-normal">{{ old('description') }}</textarea>
                    </label>
                    <div class="grid grid-cols-2 gap-3"><label class="block text-sm font-bold">Diet<input name="diet"
                                value="{{ old('diet') }}"
                                class="mt-2 w-full rounded-xl border border-[#cbded0] px-3 py-2.5 font-normal"></label><label
                            class="block text-sm font-bold">Habitat<input name="habitat" value="{{ old('habitat') }}"
                                class="mt-2 w-full rounded-xl border border-[#cbded0] px-3 py-2.5 font-normal"></label>
                    </div><label class="flex items-center gap-2 text-sm font-bold"><input name="is_published"
                            value="1" type="checkbox" checked class="size-4 accent-[#156f55]"> Publish in visitor
                        directory</label>
                    @if ($errors->any())
                        <p class="rounded-xl bg-red-50 p-3 text-sm font-semibold text-red-700">{{ $errors->first() }}
                        </p>
                    @endif
                    <button class="primary-button w-full" type="submit">
                        Add animal profile</button>
                </form>
            </section>
            <section>
                <h2 class="text-xl font-black">Recent profiles</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @forelse($animals as $animal)
                        <div class="card flex items-center gap-3 p-4"><span
                                class="text-3xl">{{ $animal->cover_emoji }}</span>
                            <div>
                                <p class="font-black">{{ $animal->species->common_name }}</p>
                                <p class="text-xs text-[#718c82]">{{ $animal->enclosure->name }}</p>
                            </div>
                    </div>@empty<p class="text-sm text-[#648177]">No animal profiles yet.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </section>
</x-layouts.app>
