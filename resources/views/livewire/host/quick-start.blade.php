{{-- The dashboard's "Start a new game" card (App\Livewire\Host\QuickStart): loading (the lazy placeholder), error (Try again), empty (no categories) and the form. --}}
@use('App\Game\RoomSettings')
@use('App\Support\Isolate')
<x-lamma.section :title="__('Start a new game')" id="quick-start-title" data-test="quick-start">
    <x-slot:action>
        <a href="{{ route('rooms.create') }}" class="relative min-h-10 content-center font-semibold underline underline-offset-4 hover:no-underline after:absolute after:-inset-1" data-test="more-options">{{ __('More options') }}</a>
    </x-slot:action>

    @if ($failed)
        <x-lamma.error-state wire:click="$refresh" data-test="quick-start-error" />
    @elseif ($categories->isEmpty())
        <x-lamma.empty-state :title="__('No categories yet')" :text="__('Games need questions. Check back soon.')" data-test="quick-start-empty" />
    @else
        <form wire:submit="create" class="grid gap-6" novalidate>
            <fieldset class="min-w-0">
                <legend class="mb-2 font-semibold">{{ __('Categories') }}</legend>
                <div class="grid grid-cols-2 gap-3 min-[60rem]:grid-cols-3" data-test="quick-categories">
                    @foreach ($categories as $category)
                        <x-lamma.category-toggle
                            :category="$category" :selected="in_array($category->id, $categoryIds, true)" :icon="false"
                            wire:key="quick-category-{{ $category->id }}" wire:click="toggleCategory({{ $category->id }})"
                            data-test="quick-category-{{ $category->slug }}"
                        />
                    @endforeach
                </div>
                <div class="min-h-[1.6em]">
                    @error('categoryIds')
                        <x-lamma.error data-test="quick-categories-error">{{ $message }}</x-lamma.error>
                    @enderror
                </div>
            </fieldset>

            <div class="grid gap-6 sm:grid-cols-2">
                <div class="grid content-start gap-2">
                    <span class="font-semibold" id="quick-count-label">{{ __('Number of questions') }}</span>
                    <x-lamma.segmented wire:model.live="questionCount" :label="__('Number of questions')" :options="array_combine(RoomSettings::QUESTION_COUNTS, RoomSettings::QUESTION_COUNTS)" data-test="quick-count" />
                </div>

                <div class="grid content-start gap-2">
                    <span class="font-semibold">{{ __('Time per question') }}</span>
                    <x-lamma.segmented
                        wire:model.live="secondsPerQuestion" :label="__('Time per question')" data-test="quick-seconds"
                        :options="collect(RoomSettings::SECONDS_PER_QUESTION)->mapWithKeys(fn ($s) => [$s => __(':seconds s', ['seconds' => $s])])->all()"
                    />
                </div>

                <div class="grid content-start gap-2">
                    <span class="font-semibold">{{ __('Difficulty') }}</span>
                    <x-lamma.segmented
                        wire:model.live="difficulty" :label="__('Difficulty')" data-test="quick-difficulty"
                        :options="['easy' => \App\Enums\Difficulty::Easy->getLabel(), 'medium' => \App\Enums\Difficulty::Medium->getLabel(), 'hard' => \App\Enums\Difficulty::Hard->getLabel(), 'mixed' => __('Mixed')]"
                    />
                </div>

                <div class="grid content-start gap-2">
                    <span class="font-semibold">{{ __('Big-screen language') }}</span>
                    <x-lamma.segmented
                        wire:model.live="hostScreenLocale" :label="__('Big-screen language')" data-test="quick-language"
                        :options="['en' => ['label' => 'English', 'lang' => 'en'], 'ar' => ['label' => 'العربية', 'lang' => 'ar'], 'both' => __('Both')]"
                    />
                </div>
            </div>

            {{-- The live summary: what the game will be, and whether there are questions enough for it. --}}
            <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-4 border-y border-edge py-4" data-test="quick-summary">
                <dl class="grid min-w-0 flex-[1_1_20rem] grid-cols-[repeat(auto-fit,minmax(7rem,1fr))] gap-x-6 gap-y-3">
                    <div class="col-span-full min-w-0">
                        <dt class="text-sm text-ink-muted">{{ __('Categories') }}</dt>
                        <dd class="font-semibold" data-test="quick-summary-categories">{{ $chosen ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-ink-muted">{{ __('Questions') }}</dt>
                        <dd class="font-semibold" dir="ltr" data-test="quick-summary-questions">{{ $questionCount }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-ink-muted">{{ __('Time') }}</dt>
                        <dd class="font-semibold">{{ __(':seconds s each', ['seconds' => $secondsPerQuestion]) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-ink-muted">{{ __('Difficulty') }}</dt>
                        <dd class="font-semibold">{{ $difficultyLabel }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-ink-muted">{{ __('Big screen') }}</dt>
                        <dd class="font-semibold">
                            @if ($hostScreenLocale === 'both')
                                English + <span lang="ar">العربية</span>
                            @else
                                <span lang="{{ $hostScreenLocale }}">{{ $hostScreenLocale === 'ar' ? 'العربية' : 'English' }}</span>
                            @endif
                        </dd>
                    </div>
                </dl>

                <x-lamma.button
                    type="submit" size="sm" class="max-sm:w-full"
                    :disabled="$openRoom !== null || ! $picked || $short" wire:loading.attr="disabled" wire:target="create"
                    aria-describedby="quick-status" data-test="quick-create"
                >{{ __('Create room') }}</x-lamma.button>
            </div>

            {{-- One line that is always there (so nothing jumps): why the button is off, or what the game has. --}}
            <p id="quick-status" role="status" aria-live="polite" @class(['min-h-[1.6em] text-sm', 'font-semibold text-coral-700' => $openRoom !== null || $short || $errors->has('questionCount'), 'text-ink-muted' => ! ($openRoom !== null || $short || $errors->has('questionCount'))]) data-test="quick-status">
                @if ($openRoom !== null)
                    {{ __('You already have a room open. Close it first (Close room, above), then start a new one.') }}
                @elseif ($errors->has('questionCount'))
                    {{ $errors->first('questionCount') }}
                @elseif ($short)
                    {{ __('Only :available questions match this choice, but you picked :count.', ['available' => $available, 'count' => $questionCount]) }}
                    {{ __('Pick more categories, another difficulty, or fewer questions.') }}
                @elseif ($picked)
                    {!! __(':count available', ['count' => Isolate::ltr($available)]) !!} · {{ __("You'll get a room code to share.") }}
                @else
                    {{ __('Pick at least one category to continue.') }}
                @endif
            </p>
        </form>
    @endif
</x-lamma.section>
