<?php

// Yesterday's darts results, event by event. Works on the free key.
// Run: DARTS_API_KEY=da_live_... php examples/quickstart.php
declare(strict_types=1);

use DartsApi\Client;

require is_file(__DIR__ . '/../vendor/autoload.php') ? __DIR__ . '/../vendor/autoload.php' : __DIR__ . '/../src/autoload.php';

$darts = new Client();

$event = null;
foreach ($darts->matches->yesterday()->items() as $m) {
    if ($m['event']['name'] !== $event) {
        $event = $m['event']['name'];
        echo "\n$event\n";
    }
    printf("  %-16s %s %s - %s %s\n", strtr($m['round'] ?? '', '_', ' '), $m['winner']['name'], $m['winner']['score'], $m['loser']['score'], $m['loser']['name']);
}
if ($event === null) {
    echo "No matches finished yesterday.\n";
}
