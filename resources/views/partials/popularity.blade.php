<div class="flex p-[16px] gap-[16px] ">
    <div class="w-[50%] flex flex-col gap-[16px]">
        <x-card cardTitle="Watchers">
            <p class="text-[14px] opacity-[0.8]">
                {{ getData($cache, 'popularity', 'watchers', 0) }} Watcher(s)
            </p>
        </x-card>
        <x-card cardTitle="Forks">
            <p class="text-[14px] opacity-[0.8]">
                {{ getData($cache, 'popularity', 'forks', 0) }} Forks
            </p>
        </x-card>
        <x-card cardTitle="Network Count">
            <p class="text-[14px] opacity-[0.8]">
                {{ getData($cache, 'popularity', 'network', 0) }} Network count(s)
            </p>
        </x-card>
    </div>

    <div class="w-[50%] flex flex-col gap-[16px] opacity[0.8]">
        <x-card class="h-full" cardTitle="Stars">
            <p class="text-[14px] opacity-[0.8]">
                {{ getData($cache, 'popularity', 'stars', 0) }} Stargazer(s)
            </p>
        </x-card>
        <x-card cardTitle="Subscribers">
            <p class="text-[14px] opacity-[0.8]">
                {{ getData($cache, 'popularity', 'subscribers', 0) }} Subscriber(s)
            </p>
        </x-card>
    </div>
</div>
