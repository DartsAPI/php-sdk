<?php

declare(strict_types=1);

namespace DartsApi\Exception;

/** The day's calls of a free key, or the month's of a plan, are spent. Never tried again. */
class AllowanceUsedException extends RateLimitException
{
}
