<x-layouts.app title="Staff sign in · Albay Park & Wildlife">
    <section class="shell flex min-h-[calc(100vh-13rem)] items-center justify-center py-10">
        <div class="card w-full max-w-md p-7 sm:p-9"><span
                class="grid size-12 place-items-center rounded-2xl bg-[#e7f1e9] text-2xl">🛡️</span>
            <p class="mt-5 text-xs font-bold tracking-[.18em] text-[#318066]">STAFF ACCESS</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight">Welcome back.</h1>
            <p class="mt-3 text-sm leading-6 text-[#648177]">Sign in to manage animal information, environment monitors
                and park operations.</p>
            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-7 space-y-4">@csrf<label
                    class="block text-sm font-bold">Username<input name="email" type="email"
                        value="{{ old('email') }}" required autofocus
                        class="mt-2 w-full rounded-xl border border-[#cbded0] bg-white px-4 py-3 font-normal outline-none ring-[#156f55] focus:ring-2"></label><label
                    class="block text-sm font-bold">Password
                    <span class="relative mt-2 block">
                        <input id="staff-password" name="password" type="password" required
                            class="w-full rounded-xl border border-[#cbded0] bg-white py-3 pl-4 pr-12 font-normal outline-none ring-[#156f55] focus:ring-2">
                        <button type="button" data-password-toggle data-target="staff-password"
                            class="absolute inset-y-0 right-0 grid w-12 place-items-center rounded-r-xl text-lg text-[#45655d] transition hover:bg-[#edf6ef] hover:text-[#155d48]"
                            aria-label="Show password" aria-pressed="false">👁️</button>
                    </span>
                </label>
                @error('email')
                    <p class="text-sm font-semibold text-red-700">{{ $message }}</p>
                @enderror
                <button class="primary-button mt-2 w-full" type="submit">Sign in to dashboard →</button>
            </form>
            <p class="mt-6 rounded-xl bg-[#fff8e8] p-3 text-xs leading-5 text-[#77551b]">For the local demo, use the
                administrator account created during setup. Change its password before deploying.</p>
        </div>
    </section>
</x-layouts.app>
