<div class="flex p-[16px] gap-[16px] flex-col">
    <div class="w-full flex flex-row gap-[16px]">
        <x-card class="w-full flex flex-col gap-[16px]" cardTitle="Clone Repository">
            @php
                $cloneRepo = getData($cache, 'links', 'clone', '...');
                $raw = getData($cache, 'links', 'raw_data');
                function getRawData($raw, string $name)
                {
                    $data = [];
                    if (isset($raw) && is_array($raw)) {
                        $data = $raw[$name];
                    }
                    return trim(
                        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                    );
                }
                $repo = getRawData($raw, 'repo');
                $languages = getRawData($raw, 'languages');
                $releases = getRawData($raw, 'releases');
                $pulls = getRawData($raw, 'pulls');
                $contributors = getRawData($raw, 'contributors');
                $commits = getRawData($raw, 'commits');
                $workflows = getRawData($raw, 'workflows');
            @endphp
            <div class="w-[80%] border-solid border-[1px] rounded-[4px] border-teal-400 opacity-[0.8] relative">
                <input id="clone_input" class="focus:outline-none text-[14px] px-[16px] py-[4px] w-full" type="text"
                    readonly value="git clone {{ $cloneRepo }}" />
                <button onclick="copyElementValue('clone_input', 'clone_button')"
                    class="absolute right-0 bg-teal-400 h-full w-[50px] focus:outline-none active:opacity-[0.5]">
                    <span id="clone_button" class="material-icons text-gray-800" style="font-size: 16px !important">
                        content_copy
                    </span>
                </button>
            </div>
        </x-card>
    </div>
    <x-card class="flex flex-col gap-[16px]" cardTitle="Raw Data">
        <x-card class="h-fit" cardTitle="Repository">
            <x-code-block :code="$repo"></x-code-block>
        </x-card>
        <x-card class="h-fit" cardTitle="Languages">
            <x-code-block :code="$languages"></x-code-block>
        </x-card>
        <x-card class="h-fit" cardTitle="Releases">
            <x-code-block :code="$releases"></x-code-block>
        </x-card>
        <x-card class="h-fit" cardTitle="Pulls">
            <x-code-block :code="$pulls"></x-code-block>
        </x-card>
        <x-card class="h-fit" cardTitle="Contributors">
            <x-code-block :code="$contributors"></x-code-block>
        </x-card>
        <x-card class="h-fit" cardTitle="Commits">
            <x-code-block :code="$commits"></x-code-block>
        </x-card>
        <x-card class="h-fit" cardTitle="Workflows">
            <x-code-block :code="$workflows"></x-code-block>
        </x-card>
    </x-card>

</div>
