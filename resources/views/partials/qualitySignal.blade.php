@php
    $webcommit = getData($cache, 'security', 'web_commit');
    $archived = getData($cache, 'security', 'archived');
    $workflows = getData($cache, 'security', 'workflows', 'N/A');
    if (!isset($webcommit)) {
        $webcommit = 'N/A';
    }
    if (!isset($archived)) {
        $archived = 'N/A';
    }

    if (!isset($workflows) || !is_array($workflows)) {
        $workflows = 'N/A';
    } else {
        $workflows = $workflows['workflows'];
    }

@endphp
<div class="flex p-[16px] gap-[16px] flex-col">
    <div class="w-full flex flex-row gap-[16px]">
        <x-card class="w-[40%] min-w-fit flex flex-col gap-[16px]" cardTitle="Web Commit Sign Off">
            <p class="text-[14px] opacity-[0.8]">
                {{ $webcommit ? 'Required' : 'Not Required' }}
            </p>
        </x-card>
        <x-card
            class="w-full flex justify-center items-center {{ $archived ? 'bg-yellow-800 text-yellow-400 border-yellow-600' : '' }}"
            cardTitle="">
            <p class="text-[14px] {{ !$archived ? 'opacity-[0.8]' : 'opacity-[1]' }}  font-[1000] ">
                {{ $archived ? 'ARCHIVED' : 'NOT ARCHIVED' }}
            </p>
        </x-card>
    </div>
    <x-card cardTitle="Workflows">
        @if (is_array($workflows) && count($workflows) > 0)
            <div class="w-full h-full pt-[16px]">
                <table>
                    <tr class="bg-gray-700">
                        <th class=>
                            Name
                        </th>
                        <th>
                            State
                        </th>
                    </tr>
                    @foreach ($workflows as $wf)
                        <tr>
                            <td>{{ $wf['name'] }}</td>
                            <td>{{ $wf['state'] }}</td>
                        </tr>
                    @endforeach

                </table>
            </div>
        @else
            <p class="opacity-[0.8]">N/A</p>
        @endif
    </x-card>
</div>
