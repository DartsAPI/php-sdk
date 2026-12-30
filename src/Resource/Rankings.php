<?php

declare(strict_types=1);

namespace DartsApi\Resource;

use DartsApi\Client;
use DartsApi\Response;

/** The Order of Merit and the other official ranking tables. */
final class Rankings
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * The table on a day, or the newest held. Opens with a free key.
     *
     * GET /v1/order-of-merit
     *
     * @param string|\DateTimeInterface|null $date a day, as YYYY-MM-DD or a date object
     */
    public function orderOfMerit(string|\DateTimeInterface|null $date = null): Response
    {
        return $this->client->get('/v1/order-of-merit', ['date' => $date]);
    }

    /**
     * The seasons whose starting list is held, from 2017. Opens with a free key.
     *
     * GET /v1/order-of-merit/seasons
     */
    public function seasons(): Response
    {
        return $this->client->get('/v1/order-of-merit/seasons');
    }

    /**
     * Every Tour Card holder at the start of a season.
     *
     * GET /v1/order-of-merit/seasons/{season}
     *
     * @param int $season a year, such as 2026
     */
    public function season(int $season): Response
    {
        return $this->client->get('/v1/order-of-merit/seasons/{season}', ['season' => $season]);
    }

    /**
     * Every other ranking table held, with its seasons. Opens with a free key.
     *
     * GET /v1/order-of-merit/lists
     */
    public function lists(): Response
    {
        return $this->client->get('/v1/order-of-merit/lists');
    }

    /**
     * One ranking table, such as `challenge_tour`.
     *
     * GET /v1/order-of-merit/lists/{list}
     *
     * @param string $list_id which table, such as challenge_tour. rankings->lists() has them all
     * @param int|null $season a year, such as 2026
     */
    public function list(string $list_id, ?int $season = null): Response
    {
        return $this->client->get('/v1/order-of-merit/lists/{list}', ['list' => $list_id, 'season' => $season]);
    }
}
