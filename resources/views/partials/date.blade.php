<div class="flex p-[16px] gap-[16px] ">
    @php
        $create = getData($cache, 'dates', 'created_at');
        $update = getData($cache, 'dates', 'updated_at');
        $push = getData($cache, 'dates', 'last_push');

    @endphp
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const create = document.getElementById("created_at")
            const createDate = "{{ $create }}" != "N/A" ? new Date("{{ $create }}") : null;
            console.log("{{ $create }}")
            create.textContent = createDate ? createDate.toLocaleString() : "N/A";
            const update = document.getElementById("last_updated").textContent = getDateRelative(
                "{{ $update }}");
            const push = document.getElementById("last_push").textContent = getDateRelative("{{ $push }}");

        });
    </script>
    <div class="w-[50%] flex flex-col gap-[16px]">
        <x-card cardTitle="Created at">
            <p id="created_at" class="text-[14px] opacity-[0.8]">
            </p>
        </x-card>
        <x-card cardTitle="Last Updated">
            <p id="last_updated" class="text-[14px] opacity-[0.8]">
            </p>
        </x-card>
    </div>
    <x-card class="w-[50%]" cardTitle="Last push">
        <p id="last_push" class="text-[14px] opacity-[0.8]">
            N/A
        </p>
    </x-card>
</div>
