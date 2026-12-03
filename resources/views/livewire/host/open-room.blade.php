{{-- The dashboard's open-room card (App\Livewire\Host\OpenRoom): four states: loading (the lazy placeholder), error (Try again), empty (No open room) and the room itself. --}}
<section class="card-surface grid min-w-0 gap-4 p-6" aria-labelledby="open-room-title" data-test="open-room" wire:poll.10s>
    @if ($failed)
        <h2 id="open-room-title" class="font-display text-[1.44rem] font-extrabold leading-tight">{{ __('Your open room') }}</h2>
        <x-lamma.error-state wire:click="$refresh" data-test="open-room-error" />
    @elseif ($room === null)
        <h2 id="open-room-title" class="font-display text-[1.44rem] font-extrabold leading-tight">{{ __('No open room') }}</h2>
        <x-lamma.empty-state :title="__('Nothing is running right now')" :text="__('Rooms you create show up here.')" data-test="open-room-empty">
            <x-lamma.button href="#quick-start-title" variant="quiet" size="sm">{{ __('Create a room') }}</x-lamma.button>
        </x-lamma.empty-state>
    @else
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 id="open-room-title" class="font-display text-[1.44rem] font-extrabold leading-tight">{{ __('Your open room') }}</h2>
            <span class="inline-flex min-h-7 items-center whitespace-nowrap rounded-chip bg-tint-teal px-3 text-sm font-semibold shadow-[inset_0_0_0_2px_var(--color-teal)]" data-test="open-room-status">
                {{ $room->status === \App\Enums\RoomStatus::Lobby ? __('In the lobby') : __('Playing') }}
            </span>
        </div>

        <x-lamma.room-code :code="$room->code" size="card" class="justify-center py-2" />

        <p class="text-center text-sm text-ink-muted">{{ __('Players join at') }} <bdi dir="ltr" class="font-semibold">{{ $joinHost }}</bdi></p>

        <div class="flex items-center justify-between gap-4 border-y border-rule-soft py-3">
            <div class="flex" aria-hidden="true">
                @foreach ($players->take(4) as $player)
                    <x-lamma.avatar :name="$player->nickname" :color="$loop->index" :size="36" :photo="$room->settings->showPhotos ? $player->avatarUrl() : null" @class(['-ms-2' => ! $loop->first]) />
                @endforeach
            </div>
            <p class="font-semibold" data-test="open-room-ready">{{ __(':ready of :total ready', ['ready' => $ready, 'total' => $players->count()]) }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <x-lamma.button :href="route('host.lobby', $room->code)" variant="quiet" size="sm" data-test="resume-host">{{ __('Resume host screen') }}</x-lamma.button>
            <button
                type="button" id="close-room-ask" wire:click="askClose" aria-expanded="{{ $confirming ? 'true' : 'false' }}" aria-controls="close-room-confirm"
                class="relative min-h-10 font-semibold text-coral-700 underline underline-offset-4 after:absolute after:-inset-1" data-test="close-room"
            >{{ __('Close room') }}</button>
        </div>

        @if ($confirming)
            <div
                id="close-room-confirm" role="group" aria-labelledby="close-room-confirm-text" data-test="close-room-confirm"
                x-data x-init="$nextTick(() => $el.querySelector('button')?.focus())"
                x-on:keydown.escape.stop="$wire.keepOpen().then(() => document.getElementById('close-room-ask')?.focus())"
                class="grid gap-3 rounded-btn bg-tint-coral p-4"
            >
                <p id="close-room-confirm-text" class="font-semibold">{{ __('Close this room? Players are disconnected and the code stops working.') }}</p>
                <div class="flex flex-wrap items-center gap-3">
                    <x-lamma.button variant="danger" size="sm" wire:click="close" data-test="close-room-yes">{{ __('Close room') }}</x-lamma.button>
                    <x-lamma.button variant="quiet" size="sm" wire:click="keepOpen" data-test="close-room-no">{{ __('Keep it open') }}</x-lamma.button>
                </div>
            </div>
        @endif
    @endif
</section>
