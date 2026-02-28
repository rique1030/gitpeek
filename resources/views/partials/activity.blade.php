@php
    $commits = getData($cache, 'activity', 'recent_commits', 0);
@endphp
<div class="flex p-[16px] gap-[16px] flex-col">
    <div class="w-full flex flex-row gap-[16px]">
        <x-card class="w-full" cardTitle="Open Issues">
            <p class="text-[14px] opacity-[0.8]">
                {{ getData($cache, 'activity', 'open_issues', 0) }} Open Issue(s)
            </p>
        </x-card>
        <x-card class="w-full" cardTitle="Contributors">
            <p class="text-[14px] opacity-[0.8]">
                {{ getData($cache, 'activity', 'contributors_count', 0) }} Contributor(s)
            </p>
        </x-card>
        <x-card class="w-full" cardTitle="Pull requests">
            <p class="text-[14px] opacity-[0.8]">
                {{ getData($cache, 'activity', 'pull_request_count', 0) }} Pull Request(s)
            </p>
        </x-card>
    </div>

    <x-card class="flex flex-col gap-[16px] " cardTitle="Recent Commits">
        @if (isset($commits) && is_array($commits))
            @foreach ($commits as $cmt)
                <div class="border-solid border-[1px] border-gray-600 hover:bg-gray-700">
                    <p
                        class="
                        border-b-[1px]
                        border-gray-600
                        px-[16px]
                        pb-[16px]
                        opacity-[0.8]
                        whitespace-pre-line
                        overflow-scroll
                        ">
                        {{ $cmt['commit']['message'] }}
                    </p>
                    <div class="p-[16px] flex flex-row justify-between">
                        <p>By <span class="font-[1000] underline"> {{ $cmt['commit']['author']['name'] }}</span> </p>
                        <p>{{ new DateTime($cmt['commit']['author']['date'])->format('Y-m-d') }}</p>
                    </div>

                </div>
            @endforeach
        @endif
    </x-card>
</div>
