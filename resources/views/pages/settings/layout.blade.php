{{-- Shell for the settings pages (Hum look): the shared account header (full width), then a page title, Profile / Security link tabs and the page's cards on paper.
     Phone first, centred at ~640px on a desktop. `current` is the tab that is open: profile | security. --}}
@props(['current', 'subtitle'])
<div class="paper min-h-dvh">
    @include('partials.account-header')

    <main class="mx-auto flex w-full max-w-[640px] flex-col gap-6 px-5 pb-12 pt-8">
        <div class="flex flex-col gap-1">
            <h1 class="font-display text-[clamp(34px,6vw,44px)] font-extrabold leading-tight">{{ __('Settings') }}</h1>
            <p class="text-lg text-ink-muted">{{ $subtitle }}</p>
        </div>

        <x-lamma.segmented
            :label="__('Settings')"
            :selected="$current"
            :options="[
                'profile' => ['label' => __('Profile'), 'href' => route('profile.edit')],
                'security' => ['label' => __('Security'), 'href' => route('security.edit')],
            ]"
        />

        {{ $slot }}
    </main>
</div>
