{{-- Labelled text input: a 2px ink-muted border, radius 12, and a focus ring that is an outline (never a border change). size: md 48 (auth, join: default) | sm 40 (app screens: settings, dashboard).
     `help` reserves one line under the input (min-height) so an error or a hint never moves the layout; an error shows there in coral-700 with an icon (it never relies on colour alone).
     Email and password fields are always ltr. `viewable` adds a show/hide toggle. The slot sits under the input (e.g. "Forgot password?"). --}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'viewable' => false, 'size' => 'md', 'help' => null])
@php
    $id = $attributes->get('id', 'field-'.$name);
    $error = isset($errors) ? $errors->first($name) : null; // $errors is shared by the web middleware, not present when rendered elsewhere
    $secret = $type === 'password';
    $ltr = $secret || $type === 'email';
    $described = collect([$error ? "{$id}-error" : null, filled($help) ? "{$id}-help" : null])->filter()->implode(' ');
@endphp
<div class="flex flex-col gap-1.5">
    <label for="{{ $id }}" class="text-[15px] font-semibold">{{ $label }}</label>

    <div class="relative" @if ($ltr) dir="ltr" @endif @if ($viewable) x-data="{ show: false }" @endif>
        <input
            id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
            @if (! $secret) value="{{ old($name, $value) }}" @endif
            @if ($viewable) x-bind:type="show ? 'text' : 'password'" @endif
            @if ($error) aria-invalid="true" @endif
            @if ($described !== '') aria-describedby="{{ $described }}" @endif
            {{ $attributes->except('id')->class([
                'w-full rounded-input border-2 bg-card px-4 text-[17px] placeholder:text-ink-subtle',
                'h-12' => $size === 'md',
                'h-10 text-base' => $size === 'sm',
                'border-ink-muted' => ! $error,
                'border-coral-700' => $error,
                'pe-14' => $viewable,
            ]) }}
        >
        @if ($viewable)
            <button
                type="button" x-on:click="show = ! show"
                x-bind:aria-label="show ? {{ Js::from(__('Hide password')) }} : {{ Js::from(__('Show password')) }}"
                aria-label="{{ __('Show password') }}"
                class="absolute end-0.5 top-0.5 flex size-11 items-center justify-center rounded-input text-ink-muted hover:bg-paper-2"
            >
                <x-lamma.icon name="eye" x-show="! show" />
                <x-lamma.icon name="eye-off" x-show="show" x-cloak />
            </button>
        @endif
    </div>

    @if ($error)
        <x-lamma.error id="{{ $id }}-error" class="min-h-[1.6em]">{{ $error }}</x-lamma.error>
    @elseif (filled($help))
        <p id="{{ $id }}-help" class="min-h-[1.6em] text-sm text-ink-muted">{{ $help }}</p>
    @endif

    {{ $slot }}
</div>
