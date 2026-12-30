<?php

declare(strict_types=1);

namespace DartsApi\Resource;

use DartsApi\Client;
use DartsApi\Response;

/** The key's own figures. */
final class Account
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * The plan, what it reaches, its limits and what is left of them. Opens with a free key.
     *
     * GET /v1/usage
     */
    public function usage(): Response
    {
        return $this->client->get('/v1/usage');
    }
}
