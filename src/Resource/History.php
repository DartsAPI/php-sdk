<?php

declare(strict_types=1);

namespace DartsApi\Resource;

use DartsApi\Client;
use DartsApi\Response;

/** Older championships and majors, from before or beside the match archive. */
final class History
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * The BDO's from 1978 to 2020 and the WDF's of 2023 and 2024. `draw` is `men` (when left out) or `women`. Opens
     * with a free key.
     *
     * GET /v1/history/world-championships
     *
     * @param string|null $draw men or women
     */
    public function worldChampionships(?string $draw = null): Response
    {
        return $this->client->get('/v1/history/world-championships', ['draw' => $draw]);
    }

    /**
     * One of them in full, round by round.
     *
     * GET /v1/history/world-championships/{year}
     *
     * @param int $year a year, such as 2026
     * @param string|null $draw men or women
     */
    public function worldChampionship(int $year, ?string $draw = null): Response
    {
        return $this->client->get('/v1/history/world-championships/{year}', ['year' => $year, 'draw' => $draw]);
    }

    /**
     * Older televised majors, with their dates. Opens with a free key.
     *
     * GET /v1/history/majors
     *
     * @param string|null $major a main tournament by its key, such as world-championship or premier-league
     */
    public function majors(?string $major = null): Response
    {
        return $this->client->get('/v1/history/majors', ['major' => $major]);
    }

    /**
     * A year's older majors in full, with averages where published.
     *
     * GET /v1/history/majors/{year}
     *
     * @param int $year a year, such as 2026
     * @param string|null $major a main tournament by its key, such as world-championship or premier-league
     */
    public function majorsIn(int $year, ?string $major = null): Response
    {
        return $this->client->get('/v1/history/majors/{year}', ['year' => $year, 'major' => $major]);
    }
}
