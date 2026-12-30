<?php

declare(strict_types=1);

namespace DartsApi\Exception;

/** Too many calls this minute, and the retries ran out. */
class RateLimitException extends ApiException
{
}
