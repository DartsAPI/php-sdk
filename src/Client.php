<?php

declare(strict_types=1);

namespace DartsApi;

use DartsApi\Exception\ApiException;
use DartsApi\Exception\ClientException;
use DartsApi\Exception\ConnectionException;
use DartsApi\Exception\AllowanceUsedException;
use DartsApi\Exception\RateLimitException;
use DartsApi\Exception\ServerException;

/**
 * The Darts API client. Every endpoint hangs off one of the resources below, and get() reaches any path directly.
 *
 *     $darts = new DartsApi\Client('da_live_...');   // or set DARTS_API_KEY
 *     foreach ($darts->matches->yesterday()->items() as $match) {
 *         echo $match['winner']['name'], ' beat ', $match['loser']['name'], "\n";
 *     }
 */
final class Client
{
    public const VERSION = '1.0.0';
    public const BASE_URL = 'https://api.dartsapi.com';

    public readonly Resource\Competitions $competitions;
    public readonly Resource\Editions $editions;
    public readonly Resource\Players $players;
    public readonly Resource\Matches $matches;
    public readonly Resource\Rankings $rankings;
    public readonly Resource\Ratings $ratings;
    public readonly Resource\History $history;
    public readonly Resource\Probability $probability;
    public readonly Resource\Markets $markets;
    public readonly Resource\Account $account;

    /** @var array<string, int|null>|null */
    private ?array $limits = null;
    private readonly string $apiKey;
    /** @var \Closure(string, list<string>, float): array{0: int, 1: array<string, string>, 2: string} */
    private readonly \Closure $transport;
    /** @var \Closure(float): void */
    private readonly \Closure $sleep;

    /**
     * @param string|null   $apiKey        when left out, the environment variable DARTS_API_KEY
     * @param float         $timeout       seconds for one call
     * @param int           $maxRetries    how often to try again after the minute's limit, a server error or a lost connection
     * @param float         $maxRetryDelay the longest wait in seconds. A longer one is an exception instead
     * @param callable|null $transport     sends the call by other means: given the address, the headers and the timeout, it
     *                                     returns [status, headers with lower case names, body]
     * @param callable|null $sleep         waits a number of seconds
     */
    public function __construct(
        #[\SensitiveParameter] ?string $apiKey = null,
        private readonly string $baseUrl = self::BASE_URL,
        private readonly float $timeout = 30.0,
        private readonly int $maxRetries = 2,
        private readonly float $maxRetryDelay = 60.0,
        ?callable $transport = null,
        ?callable $sleep = null,
    ) {
        $key = trim($apiKey ?? (string) getenv('DARTS_API_KEY'));
        if ($key === '') {
            throw new ClientException('No API key: pass it to new Client(\'da_live_...\'), or set DARTS_API_KEY. Get a free key at https://dartsapi.com/free-api-key');
        }
        $this->apiKey = $key;
        $this->transport = $transport !== null ? $transport(...) : self::curl(...);
        $this->sleep = $sleep !== null ? $sleep(...) : static fn (float $s) => usleep((int) ($s * 1_000_000));
        $this->competitions = new Resource\Competitions($this);
        $this->editions = new Resource\Editions($this);
        $this->players = new Resource\Players($this);
        $this->matches = new Resource\Matches($this);
        $this->rankings = new Resource\Rankings($this);
        $this->ratings = new Resource\Ratings($this);
        $this->history = new Resource\History($this);
        $this->probability = new Resource\Probability($this);
        $this->markets = new Resource\Markets($this);
        $this->account = new Resource\Account($this);
    }

    /** The key never shows in a dump. */
    public function __debugInfo(): array
    {
        return ['baseUrl' => $this->baseUrl, 'limits' => $this->limits];
    }

    /**
     * Any path of the API. Names in braces are filled from the parameters, and null is never sent.
     *
     * @param array<string, mixed> $params
     */
    public function get(string $path, array $params = []): Response
    {
        $url = $this->url($path, $params);
        for ($attempt = 0; ; $attempt++) {
            try {
                [$headers, $body] = $this->send($url);
                return new Response($body['data'], is_array($body['meta'] ?? null) ? $body['meta'] : [], $headers, $this, $path, $params);
            } catch (ClientException $e) {
                $wait = $attempt < $this->maxRetries ? $this->retryIn($e, $attempt) : null;
                if ($wait === null) {
                    throw $e;
                }
                ($this->sleep)($wait);
            }
        }
    }

    /**
     * The limits as the last answer reported them, or null before the first call. A figure the API did not give is null.
     *
     * @return array<string, int|null>|null
     */
    public function limits(): ?array
    {
        return $this->limits;
    }

    /** @param array<string, mixed> $params */
    private function url(string $path, array $params): string
    {
        $path = (string) preg_replace_callback('/\{(\w+)\}/', static function (array $m) use (&$params): string {
            $v = $params[$m[1]] ?? null;
            unset($params[$m[1]]);
            if ($v === null || $v === '') {
                throw new \InvalidArgumentException("$m[1] is required for this call.");
            }
            return rawurlencode(self::text($v));
        }, $path);
        $query = array_map(self::text(...), array_filter($params, static fn ($v) => $v !== null));
        return rtrim($this->baseUrl, '/') . '/' . ltrim($path, '/') . ($query ? '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986) : '');
    }

    private static function text(mixed $v): string
    {
        return match (true) {
            $v instanceof \DateTimeInterface => $v->format('Y-m-d'),
            is_bool($v) => $v ? 'true' : 'false',
            is_array($v) => implode(',', array_map(self::text(...), $v)),
            default => (string) $v,
        };
    }

    /** @return array{0: array<string, string>, 1: array<string, mixed>} */
    private function send(string $url): array
    {
        [$status, $headers, $text] = ($this->transport)($url, [
            'Authorization: Bearer ' . $this->apiKey,
            'Accept: application/json',
            'User-Agent: dartsapi-php/' . self::VERSION . ' php/' . PHP_VERSION,
        ], $this->timeout);
        $number = static fn (string $name): ?int => is_numeric($headers[$name] ?? null) ? (int) $headers[$name] : null;
        $this->limits = [
            'limit' => $number('x-ratelimit-limit'),
            'remaining' => $number('x-ratelimit-remaining'),
            'reset' => $number('x-ratelimit-reset'),
            'allowance' => $number('x-allowance-limit'),
            'allowance_remaining' => $number('x-allowance-remaining'),
            'allowance_resets_in' => $number('x-allowance-reset'),
        ];
        $body = json_decode($text, true);
        if ($status >= 300) {
            throw ApiException::from($status, $headers, is_array($body) ? $body : []);
        }
        if (!is_array($body) || !array_key_exists('data', $body)) {
            throw new ApiException("The API sent an answer this client could not read (HTTP $status).", $status, 'bad_answer');
        }
        return [$headers, $body];
    }

    /** Seconds to wait before the next try, or null to give up. Never for a spent allowance, a bad request or a missing plan. */
    private function retryIn(ClientException $e, int $attempt): ?float
    {
        if ($e instanceof AllowanceUsedException || !($e instanceof RateLimitException || $e instanceof ServerException || $e instanceof ConnectionException)) {
            return null;
        }
        if ($e instanceof ApiException && $e->retryAfter !== null) {
            return $e->retryAfter <= $this->maxRetryDelay ? $e->retryAfter : null;
        }
        return min($this->maxRetryDelay, 0.5 * 2 ** $attempt * (1 + mt_rand() / mt_getrandmax() / 4));
    }

    /**
     * @param list<string> $headers
     *
     * @return array{0: int, 1: array<string, string>, 2: string}
     */
    private static function curl(string $url, array $headers, float $timeout): array
    {
        $got = [];
        $h = curl_init($url);
        curl_setopt_array($h, [
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            // A redirect is never followed, so the key only ever goes to the API.
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_ENCODING => '',
            CURLOPT_NOSIGNAL => true,
            CURLOPT_TIMEOUT_MS => (int) ($timeout * 1000),
            CURLOPT_HEADERFUNCTION => static function ($h, string $line) use (&$got): int {
                if (str_contains($line, ':')) {
                    [$name, $value] = explode(':', $line, 2);
                    $got[strtolower(trim($name))] = trim($value);
                }
                return strlen($line);
            },
        ]);
        $body = curl_exec($h);
        if (!is_string($body)) {
            throw new ConnectionException('The Darts API could not be reached: ' . curl_error($h));
        }
        return [(int) curl_getinfo($h, CURLINFO_RESPONSE_CODE), $got, $body];
    }
}
