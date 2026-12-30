<?php

declare(strict_types=1);

namespace DartsApi\Resource;

use DartsApi\Client;
use DartsApi\Response;

/** Competitions, the calendar, the main tournaments and what is held. */
final class Competitions
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Every competition with its tier. Opens with a free key.
     *
     * GET /v1/competitions
     *
     * @param string|null $q part of a name
     * @param string|null $organiser whose events, such as pdc or wdf
     * @param string|null $tier the kind of event, such as players_championship, european_tour or world_series
     * @param int|null $limit rows a page, up to 200
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function list(
        ?string $q = null,
        ?string $organiser = null,
        ?string $tier = null,
        ?int $limit = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/competitions', [
            'q' => $q,
            'organiser' => $organiser,
            'tier' => $tier,
            'limit' => $limit,
            'cursor' => $cursor,
        ]);
    }

    /**
     * One competition and its editions.
     *
     * GET /v1/competitions/{competition_id}
     *
     * @param string $competition_id a competition id, such as cp_8MAGNP
     */
    public function get(string $competition_id): Response
    {
        return $this->client->get('/v1/competitions/{competition_id}', ['competition_id' => $competition_id]);
    }

    /**
     * Tour bodies and what each runs.
     *
     * GET /v1/organisers
     */
    public function organisers(): Response
    {
        return $this->client->get('/v1/organisers');
    }

    /**
     * Editions across a date range. `status` is `completed`, `scheduled` or `no_results_held`. Opens with a free key.
     *
     * GET /v1/calendar
     *
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param string|null $status keep to those with this status
     * @param string|null $organiser whose events, such as pdc or wdf
     * @param int|null $limit rows a page, up to 200
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function calendar(
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?string $status = null,
        ?string $organiser = null,
        ?int $limit = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/calendar', [
            'from' => $from,
            'to' => $to,
            'status' => $status,
            'organiser' => $organiser,
            'limit' => $limit,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Every edition of the main tournaments since 1994, with venue and prize pool. `major` is a key such as
     * `world-championship` or `premier-league`. Opens with a free key.
     *
     * GET /v1/major-editions
     *
     * @param string|null $major a main tournament by its key, such as world-championship or premier-league
     */
    public function majors(?string $major = null): Response
    {
        return $this->client->get('/v1/major-editions', ['major' => $major]);
    }

    /**
     * A year's main tournaments, with the prize for each stage.
     *
     * GET /v1/major-editions/{year}
     *
     * @param int $year a year, such as 2026
     * @param string|null $major a main tournament by its key, such as world-championship or premier-league
     */
    public function majorsIn(int $year, ?string $major = null): Response
    {
        return $this->client->get('/v1/major-editions/{year}', ['year' => $year, 'major' => $major]);
    }

    /**
     * What is held, measured season by season. Opens with a free key.
     *
     * GET /v1/coverage
     *
     * @param int|null $season a year, such as 2026
     * @param string|null $competition_id a competition id, such as cp_8MAGNP
     */
    public function coverage(?int $season = null, ?string $competition_id = null): Response
    {
        return $this->client->get('/v1/coverage', ['season' => $season, 'competition_id' => $competition_id]);
    }
}
