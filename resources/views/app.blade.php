<!doctype html>
<html>

<head>
    <meta charset="utf-8" />
    <title>GitPeek</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Icons&display=swap" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-900 h-screen flex flex-col items-center text-teal-50 ">
    <header class="h-[60px] w-screen bg-teal-500 flex items-center  p-[16px] place-content-between">
        <h1 class="font-[1000] text-[28px] text-shadow-lg">GitPeek</h1>
        <form method="POST" action="{{ route('fetch') }}"
            class="bg-teal-600 rounded-[4px] p-[4px] min-w-[300px] flex gap-[8px]">
            @csrf
            <svg fill="white" height="24px" width="24px" id="Layer_1" data-name="Layer 1"
                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path class="cls-1"
                        d="M13.07336,12.29053,10.14679,9.364a3.9711,3.9711,0,1,0-.78284.78284l2.92658,2.92657Zm-6.064-2.4516A2.82914,2.82914,0,1,1,9.8385,7.00934,2.83286,2.83286,0,0,1,7.00934,9.83893Z">
                    </path>
                </g>
            </svg>
            <input name="repository" placeholder="user/repository" type="text" class="focus:outline-hidden " />
        </form>
    </header>
    <main class="h-ft w-screen max-w-[800px] bg-gray-800 flex-1">

        @php
            $cache = Cache::get('data');
            function getData($cache, string $parent, string $name, string $altName = 'N/A')
            {
                if (is_array($cache) && isset($cache['data'])) {
                    $data = $cache['data'];
                    if (isset($data[$parent]) && isset($data[$parent][$name])) {
                        return $data[$parent][$name];
                    }
                }
                return $altName;
            }
        @endphp

        <section class="px-[16px] py-[40px] min-h-[200px] relative overﬂow-y-hidden">
            <img src="{{ asset('images/general-data-background.jpg') }}"
                class="absolute top-0 left-0 max-h-full w-full object-none bg-cover mask-b-from-0% mask-b-to-100% opacity-[0.3]" />
            <div class="relative z-10">
                <h1 class="text-[32px] font-[1000] text-shadow-2xs">
                    {{ getData($cache, 'basic', 'repo_name', '') }}
                </h1>
                <h1 class="text-[16px] font-[800] text-shadow-2xs">
                    {{ getData($cache, 'basic', 'user_name', 'Enter a repository to look into its details.') }}
                </h1>
                <p class="text-[14px] mt-[16px] text-shadow-lg opacity-[0.9]">
                    {{ getData($cache, 'basic', 'description', '') }}
                </p>
            </div>
        </section>
        <section>
            <header>
                @if (!request()->is('/'))
                    <nav class="w-full flex justify-around h-[56px] items-center">
                        <x-navlink title="Dates" link="dates"> calendar_today </x-navlink>
                        <x-navlink title="Popularity" link="popularity">star</x-navlink>
                        <x-navlink title="Activities" link="activity">bar_chart</x-navlink>
                        <x-navlink title="Technical" link="technical">handyman</x-navlink>
                        <x-navlink title="Quality Signal" link="quality-signal">check</x-navlink>
                        <x-navlink title="Link" link="links">link</x-navlink>
                    </nav>
                @endif
            </header>
            @if (request()->is('dates'))
                @include('partials.date')
            @elseif(request()->is('popularity'))
                @include('partials.popularity')
            @elseif(request()->is('activity'))
                @include('partials.activity')
            @elseif(request()->is('technical'))
                @include('partials.technical')
            @elseif(request()->is('quality-signal'))
                @include('partials.qualitySignal')
            @elseif(request()->is('links'))
                @include('partials.links')
            @endif
        </section>
    </main>
    <footer
        class="w-full bg-gray-800 text-teal-50 p-4 mt-10 flex flex-col md:flex-row justify-between items-center text-sm">
        <div>
            © 2026 GitPeek
        </div>
        <div class="flex gap-4 mt-2 md:mt-0">
            <a href="https://github.com/yourusername/gitpeek" class="hover:text-teal-300">GitHub</a>
            <a href="mailto:hello@example.com" class="hover:text-teal-300">Contact</a>
            <span class="hidden md:inline">v1.0.0</span>
        </div>
    </footer>
</body>

</html>
