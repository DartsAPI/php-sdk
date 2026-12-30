<?php

declare(strict_types=1);

namespace DartsApi\Exception;

/** No answer came back. Tried again before it is thrown. */
class ConnectionException extends ClientException
{
}
