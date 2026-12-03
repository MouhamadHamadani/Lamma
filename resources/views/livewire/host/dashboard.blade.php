{{-- /me: the host dashboard (App\Livewire\Host\Dashboard). One column on a phone (open room, new game, join), two from 60rem: the new game on the left, the open room and the join box on the right;
     the games table runs underneath. Each card is its own Livewire component with its own loading, empty, error and full states. --}}
<div class="paper min-h-dvh">
    @include('partials.account-header')

    <main class="mx-auto w-full max-w-[1280px] px-4 pb-16 pt-8 sm:px-6 min-[60rem]:px-10 min-[60rem]:pt-10" id="main">
        <div class="mb-10 grid min-w-0 gap-1">
            <h1 class="font-display text-[2.074rem] font-extrabold leading-tight [overflow-wrap:anywhere]" data-test="greeting">{!! __('Hello, :name', ['name' => '<bdi>'.e($user->name).'</bdi>']) !!}</h1>
            <p class="text-ink-muted">{{ __('Pick up your open room or start a new game.') }}</p>
        </div>

        <div class="grid items-start gap-10 min-[60rem]:grid-cols-[minmax(0,7fr)_minmax(0,5fr)] min-[60rem]:grid-rows-[auto_1fr] min-[60rem]:gap-x-16">
            <div class="min-w-0 min-[60rem]:col-start-2 min-[60rem]:row-start-1">
                <livewire:host.open-room lazy />
            </div>

            <div class="min-w-0 min-[60rem]:col-start-1 min-[60rem]:row-span-2 min-[60rem]:row-start-1">
                <livewire:host.quick-start lazy />
            </div>

            {{-- Joining a friend's game: the same box as the landing page. A GET to /join?code=, which does the finding and the errors. --}}
            <x-lamma.section :title="__('Joining a friend\'s game?')" id="join-title" class="min-[60rem]:col-start-2 min-[60rem]:row-start-2" data-test="join-box">
                <form method="GET" action="{{ route('join') }}" class="flex flex-wrap items-end gap-3">
                    <div class="min-w-0 flex-[1_1_9rem]">
                        <x-lamma.field name="code" :label="__('Room code')" size="sm" maxlength="6" autocomplete="off" autocapitalize="characters" spellcheck="false" dir="ltr" class="font-semibold uppercase" data-test="join-code" />
                    </div>
                    <x-lamma.button type="submit" size="sm" variant="quiet" data-test="join-button">{{ __('Join') }}</x-lamma.button>
                </form>
            </x-lamma.section>
        </div>

        <div class="mt-16 min-[60rem]:mt-16">
            <livewire:host.hosted-games lazy />
        </div>
    </main>
</div>
