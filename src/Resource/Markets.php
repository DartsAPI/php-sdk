<?php

declare(strict_types=1);

namespace DartsApi\Resource;

use DartsApi\Client;
use DartsApi\Response;

/** How past match prices compared with what happened, from 2016. */
final class Markets
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Implied probability against what happened, in bands of 5 or 10 points.
     *
     * GET /v1/markets/calibration
     *
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param int|null $bucket the width of the bands, 5 or 10 points
     * @param string|null $tier the kind of event, such as players_championship, european_tour or world_series
     */
    public function calibration(
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?int $bucket = null,
        ?string $tier = null,
    ): Response {
        return $this->client->get('/v1/markets/calibration', [
            'from' => $from,
            'to' => $to,
            'bucket' => $bucket,
            'tier' => $tier,
        ]);
    }

    /**
     * How often favourites won, by price and match length.
     *
     * GET /v1/markets/favourites
     *
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param string|null $tier the kind of event, such as players_championship, european_tour or world_series
     */
    public function favourites(
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?string $tier = null,
    ): Response {
        return $this->client->get('/v1/markets/favourites', ['from' => $from, 'to' => $to, 'tier' => $tier]);
    }

    /**
     * The longest-priced winners, and how often outsiders won.
     *
     * GET /v1/markets/upsets
     *
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param float|null $min_price keep to winners at this price or longer
     * @param int|null $limit rows a page, up to 200
     */
    public function upsets(
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?float $min_price = null,
        ?int $limit = null,
    ): Response {
        return $this->client->get('/v1/markets/upsets', [
            'from' => $from,
            'to' => $to,
            'min_price' => $min_price,
            'limit' => $limit,
        ]);
    }

    /**
     * Past matches where the model and the market disagreed, and which was right.
     *
     * GET /v1/markets/value
     *
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param float|null $edge how far apart the model and the market were, at least
     * @param int|null $limit rows a page, up to 200
     */
    public function disagreements(
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?float $edge = null,
        ?int $limit = null,
    ): Response {
        return $this->client->get('/v1/markets/value', [
            'from' => $from,
            'to' => $to,
            'edge' => $edge,
            'limit' => $limit,
        ]);
    }

    /**
     * How the length of a match changes how often the favourite wins.
     *
     * GET /v1/markets/formats
     *
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     */
    public function formats(
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
    ): Response {
        return $this->client->get('/v1/markets/formats', ['from' => $from, 'to' => $to]);
    }
}
