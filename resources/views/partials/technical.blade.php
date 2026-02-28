<div class="flex p-[16px] gap-[16px] flex-row">
    @php
        $lang = getData($cache, 'technical', 'languages');
        $license = getData($cache, 'technical', 'license');
        if (is_array($license) && isset($license)) {
            $license = $license['name'];
        } else {
            $license = 'N\A';
        }

    @endphp
    <div class="w-[50%] flex flex-col gap-[16px]">
        <x-card class="h-full" cardTitle="Release Count">
            <p class="text-[14px] opacity-[0.8]">
                {{ getData($cache, 'technical', 'release_count', 0) }} Public Release(s)
            </p>
        </x-card>
        <x-card class="h-full" cardTitle="License">
            <p class="text-[14px] opacity-[0.8]">
                {{ $license }}
            </p>
        </x-card>
        <x-card class="h-full" cardTitle="Repository Size">
            <p class="text-[14px] opacity-[0.8]">
                {{ getData($cache, 'technical', 'size', 0) }} MB
            </p>
        </x-card>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const lang = @json($lang);
            console.log(lang);
            const labels = Object.keys(lang);
            const values = Object.values(lang);

            if (typeof window.updatePieChart === "function") {
                window.updatePieChart(labels, values);
            }
        });
    </script>

    <x-card class="w-[70%]" cardTitle="Languages">
        <canvas id="languages-chart"></canvas>
    </x-card>
</div>
