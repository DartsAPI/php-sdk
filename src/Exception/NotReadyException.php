<?php

declare(strict_types=1);

namespace DartsApi\Exception;

/** The ratings are being rebuilt. Ask again in a few minutes. */
class NotReadyException extends ApiException
{
}
