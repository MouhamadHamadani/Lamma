<?php

namespace App\Game;

use App\Enums\Difficulty;
use App\Enums\HostScreenLocale;
use Illuminate\Validation\Rule;

/** The validation of a Classic game's setup, shared by Create room and the dashboard's quick form (Host\QuickStart). */
final class SetupRules
{
    /**
     * Livewire property name => rules for a Classic game. The property names are the same on both screens.
     *
     * @return array<string, mixed>
     */
    public static function classic(): array
    {
        return [...self::categories(), ...self::common()];
    }

    /**
     * The category choice of a Classic game (a Vote game has its own: first category and pool).
     *
     * @return array<string, mixed>
     */
    public static function categories(): array
    {
        return [
            'categoryIds' => ['required', 'array', 'min:1'],
            'categoryIds.*' => [Rule::exists('categories', 'id')->where('is_active', true)],
        ];
    }

    /**
     * What every mode chooses the same way.
     *
     * @return array<string, mixed>
     */
    public static function common(): array
    {
        return [
            'questionCount' => [Rule::in(RoomSettings::QUESTION_COUNTS)],
            'secondsPerQuestion' => [Rule::in(RoomSettings::SECONDS_PER_QUESTION)],
            'difficulty' => [Rule::in([...array_column(Difficulty::cases(), 'value'), 'mixed'])],
            'hostScreenLocale' => [Rule::enum(HostScreenLocale::class)],
        ];
    }

    /**
     * What a screen starts with: Classic, 10 questions, 15 seconds, Mixed, both languages on the big screen. Create room and the dashboard's quick form
     * declare the same defaults as properties; SetupRulesTest pins that they agree with this list.
     *
     * @return array{questionCount: int, secondsPerQuestion: int, difficulty: string, hostScreenLocale: string}
     */
    public static function defaults(): array
    {
        $settings = new RoomSettings;

        return [
            'questionCount' => $settings->questionCount,
            'secondsPerQuestion' => $settings->secondsPerQuestion,
            'difficulty' => 'mixed',
            'hostScreenLocale' => $settings->hostScreenLocale->value,
        ];
    }

    /**
     * The room settings a Classic form describes: the one place a choice of categories, length, time, difficulty and screen language becomes a
     * RoomSettings (a "mixed" difficulty is null). Photos and the double last question are on unless the full form switches them off.
     *
     * @param  array<int, int|string>  $categoryIds
     */
    public static function settings(array $categoryIds, int $questionCount, int $secondsPerQuestion, string $difficulty, string $hostScreenLocale, bool $photos = true, bool $doubleFinal = true): RoomSettings
    {
        return new RoomSettings(
            categoryIds: CategorySelection::normalize(array_values(array_map('intval', $categoryIds))),   // a form posts them as strings
            questionCount: $questionCount,
            secondsPerQuestion: $secondsPerQuestion,
            difficulty: Difficulty::tryFrom($difficulty),
            hostScreenLocale: HostScreenLocale::tryFrom($hostScreenLocale) ?? HostScreenLocale::Both,
            showPhotos: $photos,
            doubleFinal: $doubleFinal,
        );
    }

    /** @return array<string, string> */
    public static function messages(): array
    {
        return [
            'categoryIds.required' => __('Pick at least one category.'),
            'categoryIds.min' => __('Pick at least one category.'),
        ];
    }
}
