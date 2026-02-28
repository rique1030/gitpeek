<a {{ $attributes->class([
    'cursor-pointer w-full text-center h-full border-b-[4px] flex items-center justify-center',
    'text-teal-50 font-[1000]' => request()->is($link),
    'text-gray-500' => !request()->is($link),
]) }}
    class="" href="{{ "/$link" ?? '#' }}">
    <span class="material-icons text-center">
        {{ $slot }}
    </span>
</a>
