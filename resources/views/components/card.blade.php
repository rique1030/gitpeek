<div
    {{ $attributes->merge(['class' => 'p-[16px] border-solid border-[1px] bg-gray-800 border-gray-700 rounded-[0px] shadow-lg']) }}>
    <p class="font-[1000] text-[16px] text-teal-400">{{ $cardTitle }}</p>
    {{ $slot }}
</div>
