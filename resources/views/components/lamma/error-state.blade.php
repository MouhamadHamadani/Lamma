{{-- What a region shows when loading its data failed: one message and a Try again button. Pass the retry action as attributes, e.g. <x-lamma.error-state wire:click="load" />;
     class, id and data-test stay on the wrapper. The message is announced when it appears. --}}
@props(['message' => null, 'retry' => null])
<div role="alert" {{ $attributes->only(['class', 'id', 'data-test'])->class('grid justify-items-start gap-3 py-4') }}>
    <p class="flex max-w-[52ch] items-center gap-2 font-semibold text-coral-700">
        <x-lamma.icon name="alert" :size="20" />
        {{ $message ?? __('We could not load this. Check your connection and try again.') }}
    </p>
    <x-lamma.button variant="quiet" size="sm" icon="refresh" {{ $attributes->except(['class', 'id', 'data-test']) }}>{{ $retry ?? __('Try again') }}</x-lamma.button>
</div>
