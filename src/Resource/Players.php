<?php

declare(strict_types=1);

namespace DartsApi\Resource;

use DartsApi\Client;
use DartsApi\Response;

/** Players: search, profiles, results, form, statistics and head to head. */
final class Players
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Search and list. Accents are folded, and home nations are `gb-eng`, `gb-sct`, `gb-wls` and `gb-nir`. Opens with
     * a free key.
     *
     * GET /v1/players
     *
     * @param string|null $q part of a name
     * @param string|null $country_code a country, such as nl or gb-eng
     * @param bool|null $active true for players still active only
     * @param int|null $limit rows a page, up to 200
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function search(
        ?string $q = null,
        ?string $country_code = null,
        ?bool $active = null,
        ?int $limit = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/players', [
            'q' => $q,
            'country_code' => $country_code,
            'active' => $active,
            'limit' => $limit,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * A player's profile and record. Opens with a free key.
     *
     * GET /v1/players/{player_id}
     *
     * @param string $player_id a player id, such as pl_VEB8HM
     */
    public function get(string $player_id): Response
    {
        return $this->client->get('/v1/players/{player_id}', ['player_id' => $player_id]);
    }

    /**
     * Every finished match, newest first. `include: 'statistics'` puts both players' figures on every match.
     *
     * GET /v1/players/{player_id}/matches
     *
     * @param string $player_id a player id, such as pl_VEB8HM
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param string|null $competition_id a competition id, such as cp_8MAGNP
     * @param string|null $organiser whose events, such as pdc or wdf
     * @param string|null $opponent_id the other player's id
     * @param string|null $edition_id an edition id, such as ev_EWBK3V
     * @param string|null $tier the kind of event, such as players_championship, european_tour or world_series
     * @param string|null $include statistics for both players' figures on every match
     * @param int|null $limit rows a page, up to 200
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function matches(
        string $player_id,
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?string $competition_id = null,
        ?string $organiser = null,
        ?string $opponent_id = null,
        ?string $edition_id = null,
        ?string $tier = null,
        ?string $include = null,
        ?int $limit = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/players/{player_id}/matches', [
            'player_id' => $player_id,
            'from' => $from,
            'to' => $to,
            'competition_id' => $competition_id,
            'organiser' => $organiser,
            'opponent_id' => $opponent_id,
            'edition_id' => $edition_id,
            'tier' => $tier,
            'include' => $include,
            'limit' => $limit,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Recent form over 5 to 100 matches (20 when left out), or as it stood on a day with `as_of`.
     *
     * GET /v1/players/{player_id}/form
     *
     * @param string $player_id a player id, such as pl_VEB8HM
     * @param int|null $matches how many matches, 5 to 100. 20 when left out
     * @param string|null $tier the kind of event, such as players_championship, european_tour or world_series
     * @param string|null $competition_id a competition id, such as cp_8MAGNP
     * @param string|\DateTimeInterface|null $as_of the form as it stood on this day, as YYYY-MM-DD or a date object
     */
    public function form(
        string $player_id,
        ?int $matches = null,
        ?string $tier = null,
        ?string $competition_id = null,
        string|\DateTimeInterface|null $as_of = null,
    ): Response {
        return $this->client->get('/v1/players/{player_id}/form', [
            'player_id' => $player_id,
            'matches' => $matches,
            'tier' => $tier,
            'competition_id' => $competition_id,
            'as_of' => $as_of,
        ]);
    }

    /**
     * The record split by `year`, `tier`, `race_to` or `round`.
     *
     * GET /v1/players/{player_id}/splits
     *
     * @param string $player_id a player id, such as pl_VEB8HM
     * @param string|null $by year, tier, race_to or round
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     */
    public function splits(
        string $player_id,
        ?string $by = null,
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
    ): Response {
        return $this->client->get('/v1/players/{player_id}/splits', [
            'player_id' => $player_id,
            'by' => $by,
            'from' => $from,
            'to' => $to,
        ]);
    }

    /**
     * Averages, 180s, checkouts and legs on and against the throw.
     *
     * GET /v1/players/{player_id}/scoring
     *
     * @param string $player_id a player id, such as pl_VEB8HM
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     */
    public function scoring(
        string $player_id,
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
    ): Response {
        return $this->client->get('/v1/players/{player_id}/scoring', [
            'player_id' => $player_id,
            'from' => $from,
            'to' => $to,
        ]);
    }

    /**
     * A player's rating, match by match.
     *
     * GET /v1/players/{player_id}/ratings
     *
     * @param string $player_id a player id, such as pl_VEB8HM
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     */
    public function ratings(
        string $player_id,
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
    ): Response {
        return $this->client->get('/v1/players/{player_id}/ratings', [
            'player_id' => $player_id,
            'from' => $from,
            'to' => $to,
        ]);
    }

    /**
     * Two players' record and meetings. `items()` goes through the meetings. Opens with a free key.
     *
     * GET /v1/head-to-head
     *
     * @param string $player_id a player id, such as pl_VEB8HM
     * @param string $opponent_id the other player's id
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param int|null $limit rows a page, up to 200
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function headToHead(
        string $player_id,
        string $opponent_id,
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?int $limit = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/head-to-head', [
            'player_id' => $player_id,
            'opponent_id' => $opponent_id,
            'from' => $from,
            'to' => $to,
            'limit' => $limit,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Every tournament a player has won and every final lost, newest first, with totals by kind of event and by year.
     * `result` is `won` or `runner_up`.
     *
     * GET /v1/players/{player_id}/titles
     *
     * @param string $player_id a player id, such as pl_VEB8HM
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param string|null $tier the kind of event, such as players_championship, european_tour or world_series
     * @param string|null $result won or runner_up
     * @param int|null $limit rows a page, up to 200
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function titles(
        string $player_id,
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?string $tier = null,
        ?string $result = null,
        ?int $limit = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/players/{player_id}/titles', [
            'player_id' => $player_id,
            'from' => $from,
            'to' => $to,
            'tier' => $tier,
            'result' => $result,
            'limit' => $limit,
            'cursor' => $cursor,
        ]);
    }

    /**
     * A leaderboard. `metric` is `wins`, `matches` or a statistic such as `three_dart_avg`, `count_180` or
     * `checkout_pct`.
     *
     * GET /v1/leaders
     *
     * @param string|null $metric the figure, such as three_dart_avg, count_180 or checkout_pct
     * @param int|null $season a year, such as 2026
     * @param string|null $tier the kind of event, such as players_championship, european_tour or world_series
     * @param string|null $edition_id an edition id, such as ev_EWBK3V
     * @param string|null $round a round, such as final or last_16
     * @param int|null $min_matches matches a player needs to be listed
     * @param int|null $limit rows a page, up to 200
     */
    public function leaders(
        ?string $metric = null,
        ?int $season = null,
        ?string $tier = null,
        ?string $edition_id = null,
        ?string $round = null,
        ?int $min_matches = null,
        ?int $limit = null,
    ): Response {
        return $this->client->get('/v1/leaders', [
            'metric' => $metric,
            'season' => $season,
            'tier' => $tier,
            'edition_id' => $edition_id,
            'round' => $round,
            'min_matches' => $min_matches,
            'limit' => $limit,
        ]);
    }

    /**
     * The best single match performances, highest first. `metric` is `three_dart_avg` when left out, and also
     * `count_180`, `highest_checkout`, `checkout_pct` and others.
     *
     * GET /v1/performances
     *
     * @param string|null $metric the figure, such as three_dart_avg, count_180 or checkout_pct
     * @param float|null $min_value keep to performances of this much or more
     * @param string|null $player_id a player id, such as pl_VEB8HM
     * @param string|null $competition_id a competition id, such as cp_8MAGNP
     * @param string|null $edition_id an edition id, such as ev_EWBK3V
     * @param string|null $tier the kind of event, such as players_championship, european_tour or world_series
     * @param string|null $round a round, such as final or last_16
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param int|null $min_legs keep to matches of this many legs or more
     * @param int|null $limit rows a page, up to 200
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function performances(
        ?string $metric = null,
        ?float $min_value = null,
        ?string $player_id = null,
        ?string $competition_id = null,
        ?string $edition_id = null,
        ?string $tier = null,
        ?string $round = null,
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?int $min_legs = null,
        ?int $limit = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/performances', [
            'metric' => $metric,
            'min_value' => $min_value,
            'player_id' => $player_id,
            'competition_id' => $competition_id,
            'edition_id' => $edition_id,
            'tier' => $tier,
            'round' => $round,
            'from' => $from,
            'to' => $to,
            'min_legs' => $min_legs,
            'limit' => $limit,
            'cursor' => $cursor,
        ]);
    }
}
