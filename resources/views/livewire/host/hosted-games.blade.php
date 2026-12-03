{{-- The dashboard's "Games you hosted" table (App\Livewire\Host\HostedGames): loading (the lazy placeholder), error (Try again), empty (one action) and the rows. --}}
<x-lamma.section :title="__('Games you hosted')" id="hosted-games-title" data-test="hosted-games">
    <x-slot:action>
        @if ($rows !== [])
            <a href="{{ route('me.games') }}" class="relative min-h-10 content-center font-semibold underline underline-offset-4 hover:no-underline after:absolute after:-inset-1" data-test="see-all">{{ __('See all') }}</a>
        @endif
    </x-slot:action>

    @if ($failed)
        <x-lamma.error-state wire:click="$refresh" data-test="hosted-games-error" />
    @elseif ($rows === [])
        <x-lamma.empty-state :title="__('No games hosted yet')" :text="__('Games you host to the end show up here, with who won.')" data-test="hosted-games-empty">
            <x-lamma.button href="#quick-start-title" variant="quiet" size="sm">{{ __('Start a new game') }}</x-lamma.button>
        </x-lamma.empty-state>
    @else
        @include('partials.hosted-table')
    @endif
</x-lamma.section>
