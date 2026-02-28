        @php
            $id = uniqid();
            $box_id = 'code_block_' . $id;
            $button_id = 'code_button_' . $id;

        @endphp
        <pre class="max-h-[300px] p-[16px] relative" style="background: oklch(21% 0.034 264.665) !important; font-size: 12px;"><code id="{{ $box_id }}"
        class="language-json"
        style="text-shadow: none !important; font-size: 12px;"
        >{{ $code }}</code>
        <button onclick="copyElementValue('{{ $box_id }}', '{{ $button_id }}')"
            class="absolute top-[16px] right-[16px] p-xs bg-teal-400 w-[40px] h-[40px] active:opacity-[0.8] rounded-[8px]"
            ><span class="material-icons" id="{{ $button_id }}" style="font-size: 16px !important;">content_copy</span></button>
        </pre>
