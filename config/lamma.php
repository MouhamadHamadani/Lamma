<?php

return [

    // Encrypted, httpOnly cookie holding a guest's random token (see App\Game\PlayerIdentity).
    'guest_cookie' => 'lamma_guest',
    'guest_cookie_days' => 30,

    // A guest's results can be attached to an account that logs in or registers on the same device
    // within this many hours of the guest joining a room (see App\Listeners\ClaimGuestResults).
    'guest_claim_hours' => (int) env('LAMMA_GUEST_CLAIM_HOURS', 24),

    // Join attempts per IP per minute (stops room-code guessing).
    'join_attempts_per_minute' => 10,

    // Player selfies (App\Game\PlayerPhoto) are kept this many hours after their room finished, then `lamma:prune` deletes the files. Uploads allowed
    // per player and per IP per minute (a family on one Wi-Fi shares an address, so that limit is wider).
    'photo_retention_hours' => (int) env('LAMMA_PHOTO_RETENTION_HOURS', 24),
    'photo_uploads_per_minute' => 6,
    'photo_uploads_per_ip_per_minute' => 30,

    // Destructive artisan commands (migrate:fresh, migrate:refresh, migrate:reset, migrate:rollback, db:wipe) refuse to run in production, and on a development machine
    // unless this is true. Set LAMMA_ALLOW_DESTRUCTIVE=true in .env (or in the shell, for one command) to reset a local database on purpose. Never in production.
    'allow_destructive' => (bool) env('LAMMA_ALLOW_DESTRUCTIVE', false),

    // `php artisan lamma:backup-local` looks for mysqldump here first (MYSQLDUMP_PATH in .env), then in a WAMP install next to this PHP, then on the PATH.
    'mysqldump_path' => env('MYSQLDUMP_PATH'),

    // The no-signup demo (App\Game\DemoRoom). The host of a demo has no account: an encrypted, httpOnly cookie holds a random token and the room stores its
    // sha256. Two limits on demos started in an hour (Phase 14.1): per IP address (generous: a school, an office or a mobile carrier puts many people behind one
    // address) and per demo-host cookie (strict: one browser has no reason to start more than a few; the IP limit is what catches someone who clears their cookies).
    // Then how long a demo room lives before `lamma:prune` closes and deletes it, and how long the host screen waits for a real player before it says "Waiting for
    // you? Scan the code".
    'demo' => [
        'cookie' => 'lamma_demo_host',
        'cookie_days' => 1,
        'per_ip_per_hour' => 30,
        'per_cookie_per_hour' => 5,
        'lifetime_hours' => 2,
        'waiting_seconds' => 90,
    ],

    // The landing page. `show_free_line`: the line under "Host a game" that says hosting and playing are free for now (the words are in lang/*.json). Turn it
    // off with LAMMA_LANDING_FREE_LINE=false when that stops being true.
    'landing' => [
        'show_free_line' => (bool) env('LAMMA_LANDING_FREE_LINE', true),
    ],

    // Nicknames we do not allow (App\Game\NicknameFilter). The list lives in its own file, with a header that says how to extend it.
    'blocked_words' => require __DIR__.'/../resources/blocklist/nicknames.php',

    // A closest-number question takes longer to answer than a tap: it is open this many seconds longer than the room's time per question (Phase 14.1). Nothing else about it
    // changes (the early reveal when everyone has answered, the 500 ms grace, scoring: a number has no speed bonus).
    'number_question_extra_seconds' => 5,

    // How long the answer stays on screen before the next question: 5 s, and 8 s when there is something to read (a closest-number reveal or a fun fact). GameEngine::revealSecondsFor.
    'reveal_seconds' => 5,
    'reveal_seconds_long' => 8,

    // Vote mode (App\Game\CategoryVote): how long a category vote stays open, and how long its result shows before the next question. Seconds.
    'vote_seconds' => 15,
    'vote_result_seconds' => 3,

    // `php artisan lamma:prune` (scheduled daily) leaves a timestamp here every time it runs, and `lamma:doctor` fails when it is older than
    // scheduler_max_hours: the sign that the `schedule:run` cron line is missing.
    'heartbeat_key' => 'lamma.scheduler.last_run',
    'scheduler_max_hours' => 26,

    // How many playable questions (active, in Arabic and English) a category needs, so no game on any difficulty runs out. A subcategory needs
    // `total` questions with at least `each` on every difficulty; a top-level category WITHOUT subcategories needs its own (larger) numbers. `hard` is
    // a floor for the hard tier alone (Phase 15: the bank skewed easy). A top-level category that has subcategories has no total of its own (its direct
    // questions are a bonus), only the `parent` hard floor. `lamma:questions-report` flags anything under these, `lamma:doctor` fails under them and warns
    // within `warn_margin` of `total` and `each` (not of the `hard` floors). Phase 15 raised them from 40 / 10 and 80 / 20.
    'content' => [
        'subcategory' => ['total' => 60, 'each' => 15, 'hard' => 20],
        'category' => ['total' => 100, 'each' => 25, 'hard' => 28],
        'parent' => ['hard' => 28],
        'warn_margin' => 3,
    ],

    // Google Analytics (GA4). Off unless GOOGLE_ANALYTICS_ID is a measurement ID like G-ABC123DEF4 AND the app runs in production (App\Support\Analytics).
    // Nothing is sent before the visitor accepts the notice, and no names, codes or accounts are ever sent: see CLAUDE.md and docs/deployment.md.
    'analytics' => [
        'id' => env('GOOGLE_ANALYTICS_ID'),
    ],

    // Files that are still PLACEHOLDERS: path under public/ => sha256 of the placeholder (see App\Support\BrandFiles). The official files replace them under the same
    // names; until they do, `lamma:doctor` warns. When you replace one, delete its line here. The official brand files (the logos, the icons, the favicons and the
    // 1200x630 link picture) are in place, so only the four sounds are left.
    'placeholders' => [
        'sounds/podium.wav' => '96464c8cf985179238cb481aa7285ac8c01d5263a6921f2bc0700f3793a9afff',
        'sounds/question-start.wav' => 'abdd1dad5ccafed9c22bacabd65e4c9088f5404dd5cf12e43e812f2cee1db966',
        'sounds/reveal.wav' => '9fd77885509c4d390e1eb61a3419d328096856ba1a9558e3609a2ba4e8f0b3a9',
        'sounds/tick.wav' => '3d939c6d1560985805609429d8e5cbae3b83648b031586dbdc870232f855cf5e',
    ],

];
