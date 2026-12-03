{{-- The table of games a host ran to the end: the dashboard (five rows) and the Hosted tab of /me/games (ten a page). Included inside a Livewire view that uses the HostsAgain trait.
     $rows = App\Game\HostHistory::row() arrays, $hasOpenRoom = Host again is off (a room is open). --}}
@if ($hasOpenRoom)
    <p id="host-again-note" class="text-sm text-ink-muted" data-test="host-again-note">{{ __('Close your open room to host a game again.') }}</p>
@endif

@error('hostAgain')
    <x-lamma.error data-test="host-again-error">{{ $message }}</x-lamma.error>
@enderror

<x-lamma.table :columns="[__('Date'), __('Room code'), __('Categories'), __('Players'), __('Winner')]" :actions="__('Actions')" :caption="__('Games you hosted')" data-test="hosted-table">
    @foreach ($rows as $row)
        <tr wire:key="hosted-{{ $row['id'] }}" data-test="hosted-row">
            <td data-label="{{ __('Date') }}"><time datetime="{{ $row['finished_at']?->toDateString() }}" data-test="date">{{ $row['finished_at']?->locale(app()->getLocale())->translatedFormat('j M Y') }}</time></td>
            <td data-label="{{ __('Room code') }}"><bdi dir="ltr" class="font-semibold" data-test="code">{{ $row['code'] }}</bdi></td>
            <td data-label="{{ __('Categories') }}" class="min-w-0 sm:max-w-[28ch]"><span class="line-clamp-2" data-test="categories">{{ $row['categories'] }}</span></td>
            <td data-label="{{ __('Players') }}"><bdi dir="ltr" data-test="players">{{ $row['players'] }}</bdi></td>
            <td data-label="{{ __('Winner') }}" data-test="winner">@if ($row['winner'] !== null)<bdi>{{ $row['winner'] }}</bdi>@else<span class="text-ink-muted">{{ __('No winner') }}</span>@endif</td>
            <td class="act" data-label="">
                <x-lamma.button
                    variant="quiet" size="sm" wire:click="hostAgain({{ $row['id'] }})" wire:loading.attr="disabled" wire:target="hostAgain"
                    :disabled="$hasOpenRoom" :aria-describedby="$hasOpenRoom ? 'host-again-note' : null" data-test="host-again"
                >{{ __('Host again') }}</x-lamma.button>
            </td>
        </tr>
    @endforeach
</x-lamma.table>
