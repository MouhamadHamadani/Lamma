{{-- /me/games: two link tabs. Hosted: the games you ran to the end, ten a page, with Host again. Played: totals, then the games you played and saved (newest first).
     Only games tied to the account are listed. Each tab has an error state (Try again) and an empty state with the one action that fills it. --}}
@use('App\Game\CategorySelection')
@use('App\Game\Scoreboard')
@use('App\Support\Isolate')
<div class="paper min-h-dvh">
    @include('partials.account-header')

    <main class="mx-auto flex w-full max-w-[1280px] flex-col gap-8 px-4 pb-16 pt-8 sm:px-6 min-[60rem]:px-10 min-[60rem]:pt-10" id="main">
        <div class="flex min-w-0 flex-col gap-1">
            <h1 class="font-display text-[2.074rem] font-extrabold leading-tight">{{ __('My games') }}</h1>
            <p class="text-ink-muted"><bdi>{{ $user->name }}</bdi></p>
        </div>

        <x-lamma.segmented
            :label="__('My games')" :selected="$tab" class="max-w-sm" data-test="games-tabs"
            :options="[
                'hosted' => ['label' => __('Hosted'), 'href' => route('me.games')],
                'played' => ['label' => __('Played'), 'href' => route('me.games', ['tab' => 'played'])],
            ]"
        />

        @if ($failed)
            <x-lamma.error-state wire:click="$refresh" data-test="games-error" />
        @elseif ($tab === 'hosted')
            {{-- ───────── Hosted ───────── --}}
            @if ($rows === [])
                <x-lamma.empty-state :title="__('No games hosted yet')" :text="__('Games you host to the end show up here, with who won.')" data-test="empty-hosted">
                    <x-lamma.button :href="route('me.home').'#quick-start-title'" size="sm" icon="play">{{ __('Start a new game') }}</x-lamma.button>
                </x-lamma.empty-state>
            @else
                <section aria-label="{{ __('Games you hosted') }}" class="flex min-w-0 flex-col gap-5" data-test="hosted">
                    @include('partials.hosted-table')
                </section>
            @endif
        @else
            {{-- ───────── Played ───────── --}}
            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-3" data-test="totals">
                <div class="card-surface flex flex-col gap-1 px-5 py-4">
                    <dt class="text-sm text-ink-muted">{{ __('Games played') }}</dt>
                    <dd class="font-display text-[2.074rem] font-extrabold leading-none" dir="ltr" data-test="total-played">{{ $totals['played'] }}</dd>
                </div>
                <div class="card-surface flex flex-col gap-1 px-5 py-4">
                    <dt class="text-sm text-ink-muted">{{ __('Wins') }}</dt>
                    <dd class="font-display text-[2.074rem] font-extrabold leading-none" dir="ltr" data-test="total-wins">{{ $totals['wins'] }}</dd>
                </div>
                <div class="card-surface flex flex-col gap-1 px-5 py-4">
                    <dt class="text-sm text-ink-muted">{{ __('Correct answers') }}</dt>
                    <dd class="font-display text-[2.074rem] font-extrabold leading-none" dir="ltr" data-test="total-rate">{{ $totals['rate'] === null ? '—' : $totals['rate'].'%' }}</dd>
                    @if ($totals['questions'] > 0)
                        <dd class="text-sm text-ink-muted" data-test="total-correct">{!! __(':correct of :total', ['correct' => Isolate::ltr($totals['correct']), 'total' => Isolate::ltr($totals['questions'])]) !!}</dd>
                    @endif
                </div>
            </dl>

            @if ($games->isEmpty())
                <x-lamma.empty-state :title="__('No saved games yet')" :text="__('Games you play while logged in, or save from the results screen, appear here.')" data-test="empty">
                    <x-lamma.button :href="route('join')" size="sm" icon="play">{{ __('Join a game') }}</x-lamma.button>
                </x-lamma.empty-state>
            @else
                <x-lamma.table :columns="[__('Date'), __('Place'), __('Score'), __('Correct'), __('Categories'), __('Players')]" :caption="__('Games you played')" data-test="games">
                    @foreach ($games as $game)
                        @php
                            $rank = (int) $game->rank;
                            $tile = $rank === 1 ? 'bg-sun [--e:var(--color-sun-deep)]' : ($rank === 2 ? 'bg-teal [--e:var(--color-teal-deep)]' : 'bg-coral [--e:var(--color-coral-700)]');
                            // Vote mode: the categories that were played, not the pool.
                            $names = CategorySelection::label($game->room->categoryIds());
                        @endphp
                        <tr wire:key="game-{{ $game->id }}" data-test="game" data-rank="{{ $rank }}">
                            <td data-label="{{ __('Date') }}"><time datetime="{{ $game->room->finished_at?->toDateString() }}" data-test="date">{{ $game->room->finished_at?->locale(app()->getLocale())->translatedFormat('j F Y') }}</time></td>
                            <td data-label="{{ __('Place') }}">
                                <span class="{{ $tile }} inline-flex h-10 min-w-10 items-center justify-center rounded-input px-2 font-display text-lg font-extrabold shadow-[inset_0_0_0_2px_var(--color-navy),0_3px_0_0_var(--e)]" dir="ltr" role="img" aria-label="{{ __('Your place: :rank', ['rank' => Scoreboard::ordinal($rank)]) }}">{{ $rank }}<span class="text-xs">{{ Scoreboard::suffix($rank) }}</span></span>
                            </td>
                            <td data-label="{{ __('Score') }}"><span class="font-semibold" data-test="score">{!! __(':points pts', ['points' => Isolate::ltr($game->score)]) !!}</span></td>
                            <td data-label="{{ __('Correct') }}">{!! __(':correct of :total', ['correct' => Isolate::ltr($game->correct_count), 'total' => Isolate::ltr($game->questions_count)]) !!}</td>
                            <td data-label="{{ __('Categories') }}" class="min-w-0 sm:max-w-[28ch]"><span class="line-clamp-2" data-test="categories">{{ $names }}</span></td>
                            <td data-label="{{ __('Players') }}"><bdi dir="ltr" data-test="players">{{ $game->players_count }}</bdi></td>
                        </tr>
                    @endforeach
                </x-lamma.table>
            @endif
        @endif

        @if (! $failed && $games !== null && $games->hasPages())
            <div class="flex items-center justify-between gap-3">
                <x-lamma.button variant="quiet" size="sm" wire:click="previousPage" :disabled="$games->onFirstPage()" data-test="previous-page">{{ __('Previous') }}</x-lamma.button>
                <span class="text-sm font-semibold text-ink-muted" dir="ltr">{{ $games->currentPage() }} / {{ $games->lastPage() }}</span>
                <x-lamma.button variant="quiet" size="sm" wire:click="nextPage" :disabled="! $games->hasMorePages()" data-test="next-page">{{ __('Next') }}</x-lamma.button>
            </div>
        @endif
    </main>
</div>
