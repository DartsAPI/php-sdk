<?php

// php tests/run.php   The answers are made up here, so it needs no key, no network and nothing installed.
declare(strict_types=1);

use DartsApi\Client;
use DartsApi\Exception\{ApiException, AuthenticationException, ClientException, ConnectionException, NotFoundException, AllowanceUsedException, RateLimitException, ServerException, UpgradeRequiredException, ValidationException};

require __DIR__ . '/../src/autoload.php';
set_error_handler(static fn (int $n, string $s, string $f, int $l) => throw new ErrorException($s, 0, $n, $f, $l));

$bad = 0;
$asked = $waits = [];
function check(string $what, bool $ok, mixed $more = null): void
{
    global $bad;
    $bad += (int) !$ok;
    echo $ok ? 'ok    ' : 'BAD   ', $what, $ok || $more === null ? '' : '  ' . json_encode($more), "\n";
}
function ok(mixed $data, array $meta = [], array $headers = []): array
{
    return [200, $headers, json_encode(['data' => $data, 'meta' => (object) $meta])];
}
function no(int $status, string $code, array $more = [], array $headers = []): array
{
    return [$status, $headers, json_encode(['error' => ['code' => $code, 'message' => "Said $code."] + $more])];
}
/** A client that gets these answers in turn, and the last one from then on. Null is a lost connection. */
function client(?array ...$answers): Client
{
    global $asked, $waits;
    $asked = $waits = [];
    return new Client('test-key', 'https://x.test', transport: function (string $url, array $headers) use ($answers) {
        global $asked;
        $asked[] = [$url, $headers];
        return $answers[min(count($asked), count($answers)) - 1] ?? throw new ConnectionException('Connection was reset');
    }, sleep: function (float $s) {
        global $waits;
        $waits[] = $s;
    });
}
function thrown(callable $f): ?Throwable
{
    try {
        $f();
        return null;
    } catch (Throwable $e) {
        return $e;
    }
}
$urls = static function (): array {
    global $asked;
    return array_map(static fn ($a) => substr($a[0], 14), $asked);
};

$c = client(ok(['name' => 'Müller', 'n' => 1], ['count' => 2], ['x-ratelimit-remaining' => '9', 'x-allowance-remaining' => '49']));
$r = $c->competitions->get('id_1');
check('an answer reads like an array', $r['name'] === 'Müller' && isset($r['n']) && !isset($r['no']) && count($r) === 2 && $r->meta['count'] === 2 && json_encode($r) === json_encode($r->data));
check('the key goes in its header', in_array('Authorization: Bearer test-key', $asked[0][1], true) && !str_contains($asked[0][0], 'test-key'));
check('the limits of the last answer are kept', $c->limits()['remaining'] === 9 && $c->limits()['allowance_remaining'] === 49 && $c->limits()['limit'] === null, $c->limits());
check('the key does not show in a dump', !str_contains(print_r($c, true), 'test-key'));
check('an answer cannot be changed', thrown(function () use ($r) { $r['name'] = 'x'; }) instanceof LogicException);

$c = client(ok([]));
$c->get('/any/{id}', ['id' => 'a/b c', 'from' => new DateTimeImmutable('2026-01-02 23:00'), 'women' => false, 'line' => 6.5, 'many' => ['a', 'b'], 'none' => null]);
check('dates, true and false, lists and blanks', $urls() === ['/any/a%2Fb%20c?from=2026-01-02&women=false&line=6.5&many=a%2Cb'], $urls());
check('an empty id is refused before anything is sent', thrown(fn () => $c->competitions->get('')) instanceof InvalidArgumentException && count($asked) === 1);

$pages = [ok([['n' => 1], ['n' => 2]], ['next_cursor' => 'b']), ok([['n' => 3]], ['next_cursor' => 'c']), ok([['n' => 4]], ['next_cursor' => null])];
$r = client(...$pages)->competitions->calendar(from: '2026-01-01');
check('items() goes through every page', array_column(iterator_to_array($r->items()), 'n') === [1, 2, 3, 4] && $urls()[1] === '/v1/calendar?cursor=b&from=2026-01-01', $urls());
$r = client(...$pages)->competitions->calendar();
check('and stops where it is told to', count(iterator_to_array($r->items(2))) === 2 && count($asked) === 1 && iterator_to_array($r->items(0)) === []);
$r = client(...$pages)->competitions->calendar();
check('pages() gives the pages', count(iterator_to_array($r->pages())) === 3 && count($r) === 2);
$r = client(ok([['n' => 1]], ['next_cursor' => 'y']), ok([], ['next_cursor' => 'y']))->competitions->calendar();
check('a cursor that never moves on does not loop for ever', count(iterator_to_array($r->items())) === 1 && count($asked) === 2);
$r = client(ok(['total' => 2, 'matches' => [['n' => 1]]], ['next_cursor' => 'b']), ok(['total' => 2, 'matches' => [['n' => 2]]]))->get('/v1/any');
check('rows beside other details are walked too', count(iterator_to_array($r->items())) === 2 && $r['total'] === 2);
$r = client(ok([['id' => 'a']], ['next_cursor' => 'b', 'has_more' => true]), ok([['id' => 'b']], ['next_cursor' => 'c', 'has_more' => false]))->matches->changes('a', kind: 'match');
check('the changes are walked by their own cursor, and stop when nothing waits', count(iterator_to_array($r->items())) === 2 && count($asked) === 2 && $urls()[1] === '/v1/changes?since=b&kind=match', $urls());
$c = client(no(503, 'ratings_building'));
check('ratings being rebuilt have an exception of their own', thrown(fn () => $c->ratings->table()) instanceof DartsApi\Exception\NotReadyException && count($asked) === 1);
foreach ([[401, 'unauthorized', AuthenticationException::class], [402, 'upgrade_required', UpgradeRequiredException::class], [404, 'not_found', NotFoundException::class], [400, 'bad_request', ValidationException::class],
    [422, 'invalid', ValidationException::class], [429, 'allowance_used', AllowanceUsedException::class], [302, 'moved', ApiException::class]] as [$status, $code, $class]) {
    $c = client(no($status, $code, ['needs' => 'pro', 'request_id' => 'req_1'], ['retry-after' => '1']));
    $e = thrown(fn () => $c->competitions->organisers());
    check("$status $code is thrown at once", $e !== null && $e::class === $class && [$e->status, $e->errorCode, $e->requestId, $e->getMessage()] === [$status, $code, 'req_1', "Said $code."] && count($asked) === 1);
}
check('a missing plan names the plan', thrown(fn () => client(no(402, 'upgrade_required', ['needs' => 'pro']))->competitions->organisers())->planNeeded() === 'pro' && thrown(fn () => client(no(402, 'x', ['needs' => ['a', 'b']]))->competitions->organisers())->planNeeded() === 'a, b');
client(no(429, 'rate_limited', [], ['retry-after' => '7']), ok([]))->competitions->organisers();
check('the minute\'s limit is waited out', $waits === [7.0] && count($asked) === 2);
$c = client(no(429, 'rate_limited', [], ['retry-after' => '120']));
check('unless that takes too long', thrown(fn () => $c->competitions->organisers()) instanceof RateLimitException && $waits === []);
client([502, [], '<html>'], null, ok([]))->competitions->organisers();
check('server errors and lost connections are tried twice more', count($asked) === 3 && $waits[0] >= 0.5 && $waits[1] >= 1);
$c = client(no(500, 'oops'));
check('and then thrown', thrown(fn () => $c->competitions->organisers()) instanceof ServerException && count($asked) === 3);
$c = client(null);
check('no answer at all', thrown(fn () => $c->competitions->organisers()) instanceof ConnectionException && count($asked) === 3);
foreach (['<html>', 'null', '[]', '{}'] as $body) {
    $c = client([200, [], $body]);
    check("an answer that is not the API: $body", thrown(fn () => $c->competitions->organisers()) instanceof ApiException);
}
$real = new Client('k', 'http://127.0.0.1:1', timeout: 2, maxRetries: 0);
check('the built-in transport says when nothing answers', thrown(fn () => $real->competitions->organisers()) instanceof ConnectionException);
$before = getenv('DARTS_API_KEY');
putenv('DARTS_API_KEY');
$e = thrown(fn () => new Client());
check('a missing key is said plainly', $e instanceof ClientException && str_contains($e->getMessage(), 'https://dartsapi.com/free-api-key'));
putenv('DARTS_API_KEY=from-env');
check('the key can come from the environment', thrown(fn () => new Client()) === null);
putenv($before === false ? 'DARTS_API_KEY' : "DARTS_API_KEY=$before");

$c = client(ok([]));
$seen = [];
foreach (json_decode((string) file_get_contents(__DIR__ . '/endpoints.json'), true) as $e) {
    [$group, $name] = explode('.', $e['call']);
    $seen[] = $e['call'];
    $takes = array_map(static fn ($p) => $p->getName(), (new ReflectionMethod($c->$group, $name))->getParameters());
    $given = $query = [];
    $path = $e['path'];
    foreach ($e['params'] as $n => [$own, $api, $type]) {
        $given[$own] = ['int' => $n + 5, 'float' => $n + 0.5, 'bool' => true][$type] ?? "v-$api";
        $text = $type === 'bool' ? 'true' : (string) $given[$own];
        str_contains($path, "{{$api}}") ? $path = str_replace("{{$api}}", $text, $path) : $query[$api] = $text;
    }
    $c->$group->$name(...$given);
    $url = end($asked)[0];
    parse_str((string) parse_url($url, PHP_URL_QUERY), $sent);
    ksort($sent);
    ksort($query);
    check($e['call'], $takes === array_column($e['params'], 0) && parse_url($url, PHP_URL_PATH) === $path && $sent === $query, [$url, $query]);
}
$has = [];
foreach ((new ReflectionClass($c))->getProperties(ReflectionProperty::IS_PUBLIC) as $p) {
    foreach ((new ReflectionClass($c->{$p->getName()}))->getMethods(ReflectionMethod::IS_PUBLIC) as $m) {
        $m->isConstructor() || $has[] = $p->getName() . '.' . $m->getName();
    }
}
check('no call is missing from the list above', !array_diff($has, $seen) && count($has) === count($seen));
echo $bad ? "$bad did not pass\n" : "all passed\n";
exit($bad ? 1 : 0);
