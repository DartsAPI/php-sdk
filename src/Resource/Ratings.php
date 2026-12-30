<?php

declare(strict_types=1);

namespace DartsApi\Resource;

use DartsApi\Client;
use DartsApi\Response;

/** Player ratings worked out from results. */
final class Ratings
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * The current table, and how well it has forecast.
     *
     * GET /v1/ratings
     *
     * @param int|null $limit rows a page, up to 200
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function table(?int $limit = null, ?string $cursor = null): Response
    {
        return $this->client->get('/v1/ratings', ['limit' => $limit, 'cursor' => $cursor]);
    }

    /**
     * The table as it stood on a date, from matches before it only.
     *
     * GET /v1/ratings/snapshot
     *
     * @param string|\DateTimeInterface|null $on a day, as YYYY-MM-DD or a date object
     * @param int|null $limit rows a page, up to 200
     */
    public function snapshot(string|\DateTimeInterface|null $on = null, ?int $limit = null): Response
    {
        return $this->client->get('/v1/ratings/snapshot', ['on' => $on, 'limit' => $limit]);
    }

    /**
     * The biggest risers and fallers over 7 to 365 days (30 when left out).
     *
     * GET /v1/ratings/movers
     *
     * @param int|null $days over how many days, 7 to 365. 30 when left out
     * @param int|null $limit rows a page, up to 200
     */
    public function movers(?int $days = null, ?int $limit = null): Response
    {
        return $this->client->get('/v1/ratings/movers', ['days' => $days, 'limit' => $limit]);
    }
}
