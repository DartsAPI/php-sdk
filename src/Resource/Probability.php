<?php

declare(strict_types=1);

namespace DartsApi\Resource;

use DartsApi\Client;
use DartsApi\Response;

/** The model: what each player's results say about a match. */
final class Probability
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Any two players over any length: `legs: 6`, or `format: 'sets', sets: 4, legs: 3`.
     *
     * GET /v1/probability
     *
     * @param string $player_id a player id, such as pl_VEB8HM
     * @param string $opponent_id the other player's id
     * @param int|null $legs the legs that win the match, or each set
     * @param int|null $sets the sets that win the match
     * @param string|null $format legs or sets
     */
    public function pairing(
        string $player_id,
        string $opponent_id,
        ?int $legs = null,
        ?int $sets = null,
        ?string $format = null,
    ): Response {
        return $this->client->get('/v1/probability', [
            'player_id' => $player_id,
            'opponent_id' => $opponent_id,
            'legs' => $legs,
            'sets' => $sets,
            'format' => $format,
        ]);
    }

    /**
     * The same for a real match, as things stood before it.
     *
     * GET /v1/matches/{match_id}/probability
     *
     * @param string $match_id a match id, such as mt_1MR7V3D39Q5CF7P0T4RV
     */
    public function match(string $match_id): Response
    {
        return $this->client->get('/v1/matches/{match_id}/probability', ['match_id' => $match_id]);
    }

    /**
     * How many 180s a pairing is expected to bring.
     *
     * GET /v1/props/180s
     *
     * @param string $player_id a player id, such as pl_VEB8HM
     * @param string $opponent_id the other player's id
     * @param float|null $line a number of 180s, such as 6.5
     * @param int|null $legs the legs that win the match, or each set
     * @param int|null $sets the sets that win the match
     * @param string|null $format legs or sets
     */
    public function maximums(
        string $player_id,
        string $opponent_id,
        ?float $line = null,
        ?int $legs = null,
        ?int $sets = null,
        ?string $format = null,
    ): Response {
        return $this->client->get('/v1/props/180s', [
            'player_id' => $player_id,
            'opponent_id' => $opponent_id,
            'line' => $line,
            'legs' => $legs,
            'sets' => $sets,
            'format' => $format,
        ]);
    }

    /**
     * The chance of a big checkout or a nine-darter.
     *
     * GET /v1/props/finishing
     *
     * @param string $player_id a player id, such as pl_VEB8HM
     * @param string $opponent_id the other player's id
     * @param int|null $legs the legs that win the match, or each set
     * @param int|null $sets the sets that win the match
     * @param string|null $format legs or sets
     */
    public function finishing(
        string $player_id,
        string $opponent_id,
        ?int $legs = null,
        ?int $sets = null,
        ?string $format = null,
    ): Response {
        return $this->client->get('/v1/props/finishing', [
            'player_id' => $player_id,
            'opponent_id' => $opponent_id,
            'legs' => $legs,
            'sets' => $sets,
            'format' => $format,
        ]);
    }
}
