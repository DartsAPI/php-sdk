<?php

declare(strict_types=1);

namespace DartsApi\Resource;

use DartsApi\Client;
use DartsApi\Response;

/** One staging of a competition: the 2026 World Championship, say. */
final class Editions
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * The field, the winner and how complete it is.
     *
     * GET /v1/editions/{edition_id}
     *
     * @param string $edition_id an edition id, such as ev_EWBK3V
     */
    public function get(string $edition_id): Response
    {
        return $this->client->get('/v1/editions/{edition_id}', ['edition_id' => $edition_id]);
    }

    /**
     * League and group tables, Premier League nights included.
     *
     * GET /v1/editions/{edition_id}/standings
     *
     * @param string $edition_id an edition id, such as ev_EWBK3V
     */
    public function standings(string $edition_id): Response
    {
        return $this->client->get('/v1/editions/{edition_id}/standings', ['edition_id' => $edition_id]);
    }

    /**
     * Each player's chance of the title and of reaching each round.
     *
     * GET /v1/editions/{edition_id}/outrights
     *
     * @param string $edition_id an edition id, such as ev_EWBK3V
     */
    public function titleChances(string $edition_id): Response
    {
        return $this->client->get('/v1/editions/{edition_id}/outrights', ['edition_id' => $edition_id]);
    }
}
