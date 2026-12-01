<div id="flash" {{ $attributes->merge(['class' => 'w-full']) }}>

    @foreach ([
        'success',
        'danger',
        'warning',
        'info',
    ] as $variant)

        @if (session()->has($variant))
            <flux:callout :variant="$variant" class="mb-6">
                {{ session($variant) }}
            </flux:callout>
        @endif

    @endforeach

</div>