{{-- The top bar every logged-in page shares (dashboard, My games, Settings): logo (home = the dashboard), three tabs, the language switch and the account menu.
     No sidebar. Under 60rem the tabs fold into the account menu (they are its first links). A paper strip with one hairline under it, full width; the page puts its own container below. --}}
@php
    $tabs = [
        ['me.home', __('Dashboard'), request()->routeIs('me.home')],
        ['me.games', __('Past games'), request()->routeIs('me.games')],
        ['profile.edit', __('Account'), request()->is('settings', 'settings/*')],
    ];
@endphp
<header class="paper shadow-[0_1px_0_var(--color-edge)]" data-test="account-header">
    <div class="mx-auto flex h-[60px] w-full max-w-[1280px] items-center gap-10 px-4 sm:px-6 min-[60rem]:h-[68px] min-[60rem]:px-10">
        <a href="{{ route('me.home') }}" class="rounded-input" aria-label="{{ config('app.name') }}" data-test="logo-home"><x-lamma.logo size="sm" /></a>

        <nav class="hidden self-stretch min-[60rem]:flex" aria-label="{{ __('Main') }}">
            @foreach ($tabs as [$route, $label, $current])
                <a
                    href="{{ route($route) }}" @if ($current) aria-current="page" @endif data-test="tab-{{ $route }}"
                    @class([
                        'flex items-center px-4 hover:bg-paper-2',
                        'font-semibold shadow-[inset_0_-3px_0_var(--color-coral)]' => $current,
                    ])
                >{{ $label }}</a>
            @endforeach
        </nav>

        <div class="ms-auto flex items-center gap-3 sm:gap-4">
            <x-lamma.language-switcher />
            <x-lamma.user-menu />
        </div>
    </div>
</header>
