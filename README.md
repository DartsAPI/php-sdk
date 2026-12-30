# Darts API: PHP client

The official PHP client for the [Darts API](https://dartsapi.com): darts results back to 1994, with three-dart averages, 180s, checkouts, player statistics, head to head, ratings, the Order of Merit, fixtures and live scores.

[Website](https://dartsapi.com) · [Documentation](https://dartsapi.com/documentation) · [Get a free key](https://dartsapi.com/free-api-key) · [Plans](https://dartsapi.com/pricing) · [Support](https://dartsapi.com/support)

```php
require 'vendor/autoload.php';

$darts = new DartsApi\Client('da_live_...');

foreach ($darts->matches->yesterday()->items() as $match) {
    echo $match['winner']['name'], ' beat ', $match['loser']['name'], ' in the ', $match['event']['name'], "\n";
}
```

That runs on the free key.

## Contents

- [What the data covers](#what-the-data-covers)
- [Install](#install)
- [Quick start](#quick-start)
- [What the free key opens](#what-the-free-key-opens)
- [Recipes](#recipes): [find a player](#find-a-player) · [head to head](#head-to-head) · [averages, 180s and checkouts](#averages-180s-and-checkouts) · [the Order of Merit](#the-order-of-merit) · [fixtures and live scores](#fixtures-and-live-scores) · [on a web page](#on-a-web-page) · [keep a copy in sync](#keep-a-copy-in-sync)
- [Every endpoint](#every-endpoint)
- [Paging](#paging)
- [Errors](#errors)
- [Limits and retries](#limits-and-retries)
- [Settings](#settings)
- [Questions](#questions)

## What the data covers

| | |
|---|---|
| **Results** | Matches from 1994 to yesterday: the tour, the World Championship and other majors, the women's, youth, development and regional events |
| **Statistics** | Three-dart average, first nine, 180s, 140s, checkout percentage, highest checkout, legs won with and against the throw |
| **Players** | Profiles, records, form, splits by year, event level, match length and round, and head to head |
| **Rankings** | The Order of Merit day by day, each season's starting list, and the other ranking tables |
| **Ratings** | A rating for every established player, its history, and the table as it stood on any date |
| **Tournaments** | Every edition of the main tournaments since 1994, with dates, venue, field and prize money |
| **History** | World championships back to 1978 and older televised majors, round by round |
| **Now** | Fixtures with start times, and live scores with averages |

The [coverage page](https://dartsapi.com/documentation/endpoints/coverage) says what is held, season by season.

## Install

```bash
composer require dartsapi/php-sdk
```

PHP 8.1 or newer with curl, which almost every host has. It uses nothing else.

Without Composer, copy the `src` folder to your site and `require 'src/autoload.php';`.

## Quick start

1. Get a [free key](https://dartsapi.com/free-api-key). No card is needed.
2. Set it as `DARTS_API_KEY`, or pass it to `new Client('da_live_...')`. Keep it on your server, out of the page and out of your repository.
3. Ask for something:

```php
use DartsApi\Client;

$darts = new Client();
$oom = $darts->rankings->orderOfMerit();
foreach (array_slice($oom['table'], 0, 16) as $row) {
    echo $row['position'], ' ', $row['name'], ' £', number_format($row['prize_money_gbp']), "\n";
}
```

An answer reads like an array, and holds what the API said about the call:

```php
$player = $darts->players->get('pl_VEB8HM');
$player['name'];                             // Luke Littler
$player['record']['win_pct'];
$player->meta;                               // paging, and what your plan reaches
$player->data;                               // the whole answer as a plain array
$darts->limits()['allowance_remaining'];     // calls left
```

What a call must have goes first. Everything else is a named argument with the API's own name, such as `from: '2026-01-01'`. Dates can be text or a `DateTime`.

There are more ready-to-run scripts in [`examples/`](examples).

## What the free key opens

15 of the 53 endpoints here, marked **Free** in [the table below](#every-endpoint), at 60 calls a minute and 50 a day. Match results on it are yesterday's (UTC). Rankings, tournaments, history lists and player search are open too.

A call your plan does not reach throws `UpgradeRequiredException`, which says which plan opens it, and is not counted.

## Recipes

### Find a player

```php
foreach ($darts->players->search('van gerwen') as $p) {
    echo $p['player_id'], ' ', $p['name'], ' ', $p['country_code'], "\n";
}
```

Accents and spellings such as "van" are handled for you. Every list and match gives the same `player_id`, so you only look it up once.

### Head to head

```php
$rivalry = $darts->players->headToHead('pl_VEB8HM', 'pl_PMAW5J');
foreach ($rivalry['players'] as $p) {
    echo $p['name'], ': ', $p['wins'], " wins\n";
}
foreach ($rivalry->items() as $m) {
    echo $m['played_on'], ' ', $m['winner']['name'], ' ', $m['winner']['score'], '-', $m['loser']['score'], ' ', $m['event']['name'], "\n";
}
```

### Averages, 180s and checkouts

```php
$figures = $darts->players->scoring('pl_VEB8HM', from: '2026-01-01')['statistics'];
echo $figures['scoring']['three_dart_avg']['value'], ' ', $figures['big_scores']['count_180']['per_match'], ' ', $figures['finishing']['checkout_pct']['value'], "\n";

// One match
foreach ($darts->matches->statistics('mt_1MR7V3D39Q5CF7P0T4RV')['players'] as $p) {
    echo $p['name'], ' ', $p['statistics']['scoring']['three_dart_avg'], "\n";
}

// The season's best averages, and the most 180s in one match
foreach ($darts->players->leaders('three_dart_avg', season: 2026, limit: 10) as $row) {
    echo $row['position'], ' ', $row['name'], ' ', $row['three_dart_avg'], "\n";
}
foreach ($darts->players->performances('count_180', limit: 10) as $row) {
    echo $row['value'], ' on ', $row['played_on'], "\n";
}
```

### The Order of Merit

```php
$now = $darts->rankings->orderOfMerit();   // the newest; add a day for an earlier one that is held
echo $now['date'], ': ', $now['table'][0]['name'], "\n";

$challenge = $darts->rankings->list('challenge_tour', season: 2026);  // one of the other tables
```

### Fixtures and live scores

```php
$next = $darts->matches->fixtures(player_id: 'pl_VEB8HM', limit: 1);
echo count($next) ? 'A match is coming up' : 'Nothing planned yet', "\n";

$live = $darts->matches->live();
echo count($live), " in play\n";
$live->meta['freshness'] ?? null;            // when the scores were last read
```

### On a web page

Ask once, keep the answer for a while, and show every visitor the same copy. Your key stays on the server, and a busy page costs one call an hour:

```php
$file = __DIR__ . '/order-of-merit.json';
if (!is_file($file) || filemtime($file) < time() - 3600) {
    file_put_contents($file, json_encode($darts->rankings->orderOfMerit()), LOCK_EX);
}
$oom = json_decode(file_get_contents($file), true);

echo "<ol>\n";
foreach (array_slice($oom['table'], 0, 16) as $row) {
    echo '<li>', htmlspecialchars($row['name']), "</li>\n";
}
echo "</ol>\n";
```

### Keep a copy in sync

`changes` gives everything added or corrected since you last asked:

```php
$since = null;                               // the cursor you kept last time
foreach ($darts->matches->changes($since, limit: 200)->pages() as $page) {
    foreach ($page as $change) {
        // $change['kind'], $change['change'] and $change['id'] go into your own database here
    }
    $since = $page->meta['next_cursor'];     // keep it once the page is dealt with
}
```

## Every endpoint

Each endpoint links to its own page in the documentation, with every parameter and a real answer. **Paid** is any plan, **Live** any plan with live scores, **Analyst** the Analyst plan, which adds the probability model.

### Competitions and calendar

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `competitions->list()` | [`GET /v1/competitions`](https://dartsapi.com/documentation/endpoints/competitions) | Every competition with its tier | Free |
| `competitions->get()` | [`GET /v1/competitions/{competition_id}`](https://dartsapi.com/documentation/endpoints/competition) | One competition and its editions | Paid |
| `competitions->organisers()` | [`GET /v1/organisers`](https://dartsapi.com/documentation/endpoints/organisers) | Tour bodies and what each runs | Paid |
| `competitions->calendar()` | [`GET /v1/calendar`](https://dartsapi.com/documentation/endpoints/calendar) | Editions across a date range | Free |
| `competitions->majors()` | [`GET /v1/major-editions`](https://dartsapi.com/documentation/endpoints/major-editions) | Every edition of the main tournaments since 1994, with venue and prize pool | Free |
| `competitions->majorsIn()` | [`GET /v1/major-editions/{year}`](https://dartsapi.com/documentation/endpoints/major-edition-year) | A year's main tournaments, with the prize for each stage | Paid |
| `competitions->coverage()` | [`GET /v1/coverage`](https://dartsapi.com/documentation/endpoints/coverage) | What is held, measured season by season | Free |

### Matches, results and live scores

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `matches->yesterday()` | [`GET /v1/results/yesterday`](https://dartsapi.com/documentation/endpoints/results-yesterday) | Every match finished yesterday in UTC | Free |
| `matches->results()` | [`GET /v1/results`](https://dartsapi.com/documentation/endpoints/results) | Finished matches by date | Free |
| `matches->fixtures()` | [`GET /v1/fixtures`](https://dartsapi.com/documentation/endpoints/fixtures) | The matches to come | Paid |
| `matches->live()` | [`GET /v1/live`](https://dartsapi.com/documentation/endpoints/live) | Matches in play, with scores, averages and how fresh they are | Live |
| `matches->upsets()` | [`GET /v1/upsets`](https://dartsapi.com/documentation/endpoints/upsets) | The biggest upsets of a day, or of a range of up to 31 days, and why each was one | Analyst |
| `matches->get()` | [`GET /v1/matches/{match_id}`](https://dartsapi.com/documentation/endpoints/match) | One match in full | Paid |
| `matches->preview()` | [`GET /v1/matches/{match_id}/preview`](https://dartsapi.com/documentation/endpoints/match-preview) | Form, averages and head to head as they stood before the match | Paid |
| `matches->statistics()` | [`GET /v1/matches/{match_id}/statistics`](https://dartsapi.com/documentation/endpoints/match-statistics) | Each player's averages, 180s, checkouts and legs | Paid |
| `matches->prices()` | [`GET /v1/matches/{match_id}/prices`](https://dartsapi.com/documentation/endpoints/match-prices) | Every price reading held for a match, from 2016 | Paid |
| `matches->changes()` | [`GET /v1/changes`](https://dartsapi.com/documentation/endpoints/changes) | Everything added or changed since a cursor, oldest first; the last day without one | Paid |

### Players

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `players->search()` | [`GET /v1/players`](https://dartsapi.com/documentation/endpoints/players) | Search and list | Free |
| `players->get()` | [`GET /v1/players/{player_id}`](https://dartsapi.com/documentation/endpoints/player) | A player's profile and record | Free |
| `players->matches()` | [`GET /v1/players/{player_id}/matches`](https://dartsapi.com/documentation/endpoints/player-matches) | Every finished match, newest first | Paid |
| `players->form()` | [`GET /v1/players/{player_id}/form`](https://dartsapi.com/documentation/endpoints/player-form) | Recent form over 5 to 100 matches (20 when left out) | Paid |
| `players->splits()` | [`GET /v1/players/{player_id}/splits`](https://dartsapi.com/documentation/endpoints/player-splits) | The record split by `year`, `tier`, `race_to` or `round` | Paid |
| `players->scoring()` | [`GET /v1/players/{player_id}/scoring`](https://dartsapi.com/documentation/endpoints/player-scoring) | Averages, 180s, checkouts and legs on and against the throw | Paid |
| `players->ratings()` | [`GET /v1/players/{player_id}/ratings`](https://dartsapi.com/documentation/endpoints/player-ratings) | A player's rating, match by match | Paid |
| `players->headToHead()` | [`GET /v1/head-to-head`](https://dartsapi.com/documentation/endpoints/head-to-head) | Two players' record and meetings | Free |
| `players->titles()` | [`GET /v1/players/{player_id}/titles`](https://dartsapi.com/documentation/endpoints/player-titles) | Every tournament a player has won and every final lost, with totals by kind of event and by year | Paid |
| `players->leaders()` | [`GET /v1/leaders`](https://dartsapi.com/documentation/endpoints/leaders) | A leaderboard | Paid |
| `players->performances()` | [`GET /v1/performances`](https://dartsapi.com/documentation/endpoints/performances) | The best single match performances: averages, 180s, checkouts and more | Paid |

### Rankings

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `rankings->orderOfMerit()` | [`GET /v1/order-of-merit`](https://dartsapi.com/documentation/endpoints/oom-table) | The table on a day, or the newest held | Free |
| `rankings->seasons()` | [`GET /v1/order-of-merit/seasons`](https://dartsapi.com/documentation/endpoints/oom-seasons) | The seasons whose starting list is held, from 2017 | Free |
| `rankings->season()` | [`GET /v1/order-of-merit/seasons/{season}`](https://dartsapi.com/documentation/endpoints/oom-season) | Every Tour Card holder at the start of a season | Paid |
| `rankings->lists()` | [`GET /v1/order-of-merit/lists`](https://dartsapi.com/documentation/endpoints/oom-lists) | Every other ranking table held, with its seasons | Free |
| `rankings->list()` | [`GET /v1/order-of-merit/lists/{list}`](https://dartsapi.com/documentation/endpoints/oom-list) | One ranking table, such as `challenge_tour` | Paid |

### Ratings

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `ratings->table()` | [`GET /v1/ratings`](https://dartsapi.com/documentation/endpoints/ratings) | The current table, and how well it has forecast | Paid |
| `ratings->snapshot()` | [`GET /v1/ratings/snapshot`](https://dartsapi.com/documentation/endpoints/ratings-snapshot) | The table as it stood on a date, from matches before it only | Analyst |
| `ratings->movers()` | [`GET /v1/ratings/movers`](https://dartsapi.com/documentation/endpoints/ratings-movers) | The biggest risers and fallers over 7 to 365 days (30 when left out) | Paid |

### Editions

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `editions->get()` | [`GET /v1/editions/{edition_id}`](https://dartsapi.com/documentation/endpoints/edition) | The field, the winner and how complete it is | Paid |
| `editions->standings()` | [`GET /v1/editions/{edition_id}/standings`](https://dartsapi.com/documentation/endpoints/edition-standings) | League and group tables, Premier League nights included | Paid |
| `editions->titleChances()` | [`GET /v1/editions/{edition_id}/outrights`](https://dartsapi.com/documentation/endpoints/edition-outrights) | Each player's chance of the title and of reaching each round | Analyst |

### History

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `history->worldChampionships()` | [`GET /v1/history/world-championships`](https://dartsapi.com/documentation/endpoints/history-championships) | The BDO's from 1978 to 2020 and the WDF's of 2023 and 2024 | Free |
| `history->worldChampionship()` | [`GET /v1/history/world-championships/{year}`](https://dartsapi.com/documentation/endpoints/history-championship) | One of them in full, round by round | Paid |
| `history->majors()` | [`GET /v1/history/majors`](https://dartsapi.com/documentation/endpoints/history-majors) | Older televised majors, with their dates | Free |
| `history->majorsIn()` | [`GET /v1/history/majors/{year}`](https://dartsapi.com/documentation/endpoints/history-major) | A year's older majors in full, with averages where published | Paid |

### Probability

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `probability->pairing()` | [`GET /v1/probability`](https://dartsapi.com/documentation/endpoints/probability) | Any two players over any length: `legs: 6`, or `format: 'sets', sets: 4, legs: 3` | Analyst |
| `probability->match()` | [`GET /v1/matches/{match_id}/probability`](https://dartsapi.com/documentation/endpoints/match-probability) | The same for a real match, as things stood before it | Analyst |
| `probability->maximums()` | [`GET /v1/props/180s`](https://dartsapi.com/documentation/endpoints/props-180s) | How many 180s a pairing is expected to bring | Analyst |
| `probability->finishing()` | [`GET /v1/props/finishing`](https://dartsapi.com/documentation/endpoints/props-finishing) | The chance of a big checkout or a nine-darter | Analyst |

### Past prices

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `markets->calibration()` | [`GET /v1/markets/calibration`](https://dartsapi.com/documentation/endpoints/markets-calibration) | Implied probability against what happened, in bands of 5 or 10 points | Paid |
| `markets->favourites()` | [`GET /v1/markets/favourites`](https://dartsapi.com/documentation/endpoints/markets-favourites) | How often favourites won, by price and match length | Paid |
| `markets->upsets()` | [`GET /v1/markets/upsets`](https://dartsapi.com/documentation/endpoints/markets-upsets) | The longest-priced winners, and how often outsiders won | Paid |
| `markets->disagreements()` | [`GET /v1/markets/value`](https://dartsapi.com/documentation/endpoints/markets-value) | Past matches where the model and the market disagreed, and which was right | Analyst |
| `markets->formats()` | [`GET /v1/markets/formats`](https://dartsapi.com/documentation/endpoints/markets-formats) | How the length of a match changes how often the favourite wins | Paid |

### Your key

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `account->usage()` | [`GET /v1/usage`](https://dartsapi.com/documentation/endpoints/usage) | The plan, what it reaches, its limits and what is left of them | Free |

## Paging

Lists come a page at a time, 50 rows each, or up to 200 with `limit`. `foreach` on an answer goes through its own page, and `items()` through every page, each asked for as it is reached:

```php
$matches = $darts->players->matches('pl_VEB8HM');
foreach ($matches as $m) { }                 // this page
foreach ($matches->items(100) as $m) { }     // the last 100 matches
foreach ($matches->items() as $m) { }        // every match
$older = $matches->next();                   // or one page at a time, null after the last
```

Each page is one call.

## Errors

Every exception extends `ClientException`. Those the API sends are an `ApiException`, with `status`, `errorCode` and `requestId`.

| Exception | When |
|---|---|
| `AuthenticationException` | No key, or one the API does not know |
| `UpgradeRequiredException` | The endpoint is on a bigger plan (`planNeeded()` names it), or the date is outside your plan's window |
| `NotFoundException` | No such player, match, competition or edition |
| `ValidationException` | A parameter is missing, malformed or unknown; the message names it |
| `RateLimitException` | Too many calls this minute, and the retries ran out |
| `AllowanceUsedException` | The day's or month's calls are spent |
| `NotReadyException` | The ratings are being rebuilt |
| `ServerException` | Something went wrong on the API's side |
| `ConnectionException` | No answer came back |

```php
use DartsApi\Exception\{ClientException, NotFoundException, UpgradeRequiredException};

try {
    $match = $darts->matches->get('mt_1MR7V3D39Q5CF7P0T4RV');
} catch (NotFoundException) {
    $match = null;
} catch (UpgradeRequiredException $e) {
    echo $e->getMessage(), ' Plan needed: ', $e->planNeeded(), "\n";
} catch (ClientException $e) {
    error_log($e->getMessage());             // anything else, a lost connection included
}
```

The API's own list is on the [errors page](https://dartsapi.com/documentation/guides/errors).

## Limits and retries

- Over the minute's limit, the client waits as long as the API asks, then tries again.
- Server errors and lost connections are tried twice more, with a growing wait.
- A spent allowance, a bad request or a missing plan is thrown at once.
- `$darts->limits()` holds the limits from the last answer, and `$darts->account->usage()` reads them in full.

The limits for each plan are on the [rate limits page](https://dartsapi.com/documentation/guides/rate-limits).

## Settings

```php
$darts = new Client(
    'da_live_...',
    timeout: 30,          // seconds for one call
    maxRetries: 2,
    maxRetryDelay: 60,    // a longer wait is an exception instead
);
```

`transport` sends the calls by other means, such as your framework's own HTTP client or a test.

Any path can also be asked for directly: `$darts->get('/v1/players/{player_id}/form', ['player_id' => 'pl_VEB8HM'])`.

## Questions

**Is there a free darts API?** Yes. A [free key](https://dartsapi.com/free-api-key) reads yesterday's results, the Order of Merit, player profiles, tournaments and history lists, with no card.

**Does it have live darts scores?** Yes, on the plans with live scores, through `$darts->matches->live()` or [webhooks](https://dartsapi.com/documentation/webhooks). Each answer says how old the scores are.

**How far back do results go?** To 1994 for matches, and to 1978 for world championships.

**Does it work in WordPress and Laravel?** Yes. It is plain PHP with no other packages, so it fits any site. Keep the answers for a while, as [on a web page](#on-a-web-page) shows.

**Is there a Python, JavaScript or R version?** Yes: [Python](https://github.com/DartsAPI/python-sdk), [JavaScript](https://github.com/DartsAPI/javascript-sdk) and [R](https://github.com/DartsAPI/r-sdk).

**Can an AI assistant use it?** Yes. The API has its own [MCP server](https://dartsapi.com/documentation/mcp) for Claude and other assistants.

**Something is wrong or missing.** For the data or your account, use the [support page](https://dartsapi.com/support) and quote the `requestId`. For this client, open an [issue](https://github.com/DartsAPI/php-sdk/issues).

## Licence

The code is MIT licensed, see [LICENSE](LICENSE). The data is under the [API's terms](https://dartsapi.com/terms).
