<?php

declare(strict_types=1);

namespace DartsApi\Resource;

use DartsApi\Client;
use DartsApi\Response;

/** Results, fixtures, live scores and everything held about one match. */
final class Matches
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Every match finished yesterday in UTC. Opens with a free key.
     *
     * GET /v1/results/yesterday
     *
     * @param string|null $competition_id a competition id, such as cp_8MAGNP
     * @param string|null $organiser whose events, such as pdc or wdf
     * @param string|null $player_id a player id, such as pl_VEB8HM
     * @param int|null $limit rows a page, up to 200
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function yesterday(
        ?string $competition_id = null,
        ?string $organiser = null,
        ?string $player_id = null,
        ?int $limit = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/results/yesterday', [
            'competition_id' => $competition_id,
            'organiser' => $organiser,
            'player_id' => $player_id,
            'limit' => $limit,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Finished matches by date. A free key reads yesterday's, and a paid plan reads further.
     *
     * GET /v1/results
     *
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param string|null $competition_id a competition id, such as cp_8MAGNP
     * @param string|null $organiser whose events, such as pdc or wdf
     * @param string|null $player_id a player id, such as pl_VEB8HM
     * @param int|null $limit rows a page, up to 200
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function results(
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?string $competition_id = null,
        ?string $organiser = null,
        ?string $player_id = null,
        ?int $limit = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/results', [
            'from' => $from,
            'to' => $to,
            'competition_id' => $competition_id,
            'organiser' => $organiser,
            'player_id' => $player_id,
            'limit' => $limit,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * The matches to come. `player_id` with `limit: 1` gives a player's next match.
     *
     * GET /v1/fixtures
     *
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param string|null $competition_id a competition id, such as cp_8MAGNP
     * @param string|null $player_id a player id, such as pl_VEB8HM
     * @param int|null $limit rows a page, up to 200
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function fixtures(
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?string $competition_id = null,
        ?string $player_id = null,
        ?int $limit = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/fixtures', [
            'from' => $from,
            'to' => $to,
            'competition_id' => $competition_id,
            'player_id' => $player_id,
            'limit' => $limit,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Matches in play, with scores, averages and how fresh they are.
     *
     * GET /v1/live
     *
     * @param string|null $competition_id a competition id, such as cp_8MAGNP
     */
    public function live(?string $competition_id = null): Response
    {
        return $this->client->get('/v1/live', ['competition_id' => $competition_id]);
    }

    /**
     * The biggest upsets of a day, or of a range of up to 31 days, and why each was one.
     *
     * GET /v1/upsets
     *
     * @param string|\DateTimeInterface|null $date a day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param string|null $competition_id a competition id, such as cp_8MAGNP
     * @param int|null $max_chance keep to winners who had this chance or less beforehand, in percent
     * @param int|null $limit rows a page, up to 200
     */
    public function upsets(
        string|\DateTimeInterface|null $date = null,
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?string $competition_id = null,
        ?int $max_chance = null,
        ?int $limit = null,
    ): Response {
        return $this->client->get('/v1/upsets', [
            'date' => $date,
            'from' => $from,
            'to' => $to,
            'competition_id' => $competition_id,
            'max_chance' => $max_chance,
            'limit' => $limit,
        ]);
    }

    /**
     * One match in full.
     *
     * GET /v1/matches/{match_id}
     *
     * @param string $match_id a match id, such as mt_1MR7V3D39Q5CF7P0T4RV
     */
    public function get(string $match_id): Response
    {
        return $this->client->get('/v1/matches/{match_id}', ['match_id' => $match_id]);
    }

    /**
     * Form, averages and head to head as they stood before the match.
     *
     * GET /v1/matches/{match_id}/preview
     *
     * @param string $match_id a match id, such as mt_1MR7V3D39Q5CF7P0T4RV
     */
    public function preview(string $match_id): Response
    {
        return $this->client->get('/v1/matches/{match_id}/preview', ['match_id' => $match_id]);
    }

    /**
     * Each player's averages, 180s, checkouts and legs.
     *
     * GET /v1/matches/{match_id}/statistics
     *
     * @param string $match_id a match id, such as mt_1MR7V3D39Q5CF7P0T4RV
     */
    public function statistics(string $match_id): Response
    {
        return $this->client->get('/v1/matches/{match_id}/statistics', ['match_id' => $match_id]);
    }

    /**
     * Every price reading held for a match, from 2016.
     *
     * GET /v1/matches/{match_id}/prices
     *
     * @param string $match_id a match id, such as mt_1MR7V3D39Q5CF7P0T4RV
     * @param string|null $market keep to one market
     */
    public function prices(string $match_id, ?string $market = null): Response
    {
        return $this->client->get('/v1/matches/{match_id}/prices', ['match_id' => $match_id, 'market' => $market]);
    }

    /**
     * Everything added or changed since a cursor, oldest first; the last day without one. `kind` is `match`, `player`,
     * `event` or `correction`. Keep the last page's `next_cursor` and pass it as `since` next time.
     *
     * GET /v1/changes
     *
     * @param string|null $since the cursor of the last answer. The last day when left out
     * @param string|null $kind match, player, event or correction
     * @param int|null $limit rows a page, up to 200
     */
    public function changes(?string $since = null, ?string $kind = null, ?int $limit = null): Response
    {
        return $this->client->get('/v1/changes', ['since' => $since, 'kind' => $kind, 'limit' => $limit]);
    }
}
