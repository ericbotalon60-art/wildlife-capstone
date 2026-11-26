<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#156f55">
    <title>{{ $title ?? 'Albay Park & Wildlife' }}</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <header class="sticky top-0 z-20 border-b border-[#e4ede6]/80 bg-[#f7f7f2]/95 backdrop-blur">
        <div class="shell flex h-18 items-center justify-between gap-3"><a href="{{ route('visit.landing') }}"
                class="flex items-center gap-3"><span
                    class="grid size-10 place-items-center rounded-2xl bg-[#156f55] text-xl shadow-lg shadow-[#156f55]/20">🦁</span><span
                    class="leading-tight"><strong class="block text-sm tracking-tight">ALBAY PARK</strong><span
                        class="block text-[11px] font-semibold tracking-[.18em] text-[#5d786d]">&
                        WILDLIFE</span></span></a>
            <nav class="hidden items-center gap-1 md:flex"><a class="nav-link"
                    href="{{ route('animals.index') }}">Explore animals</a><a class="nav-link"
                    href="{{ route('visit.map') }}">Park map</a><a class="nav-link"
                    href="{{ auth()->check() ? route('admin.dashboard') : route('admin.login') }}">Staff dashboard</a>
            </nav><a class="rounded-full bg-[#e6f2e8] px-3 py-2 text-xs font-bold text-[#156f55] md:hidden"
                href="{{ route('animals.index') }}">Explore</a>
        </div>
    </header>
    <main>{{ $slot }}</main>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @stack('scripts')
    <footer class="mt-16 border-t border-[#dce8df] bg-white py-9">
        <div class="shell flex flex-col justify-between gap-3 text-xs text-[#648177] sm:flex-row"><span>©
                {{ date('Y') }} Albay Park & Wildlife · Legazpi City, Philippines</span><span>Map data ©
                OpenStreetMap contributors</span></div>
    </footer>
</body>

</html>
