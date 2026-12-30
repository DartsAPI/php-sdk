<?php

// Two players' record against each other. The free key opens the call, and a paid plan reads the whole rivalry.
// Run: DARTS_API_KEY=da_live_... php examples/head-to-head.php
declare(strict_types=1);

use DartsApi\Client;

require is_file(__DIR__ . '/../vendor/autoload.php') ? __DIR__ . '/../vendor/autoload.php' : __DIR__ . '/../src/autoload.php';

$darts = new Client();

$names = count($argv) > 2 ? [$argv[1], $argv[2]] : ['Luke Littler', 'Luke Humphries'];

// Of the players with that name, the one with the most matches held.
$find = function (string $name) use ($darts): string {
    $found = $darts->players->search($name, limit: 20)->rows();
    if (!$found) {
        throw new RuntimeException("No player found for $name");
    }
    usort($found, fn ($a, $b) => ($b['matches'] ?? 0) <=> ($a['matches'] ?? 0));
    return $found[0]['player_id'];
};

$rivalry = $darts->players->headToHead($find($names[0]), $find($names[1]));
foreach ($rivalry['players'] as $p) {
    echo "{$p['name']}: {$p['wins']} wins, {$p['legs']} legs\n";
}
echo "\n";
foreach ($rivalry->items(10) as $m) {
    echo "{$m['played_on']}  {$m['winner']['name']} {$m['winner']['score']} - {$m['loser']['score']}  {$m['event']['name']}\n";
}
