<?php

// A player's form, and their record and average by year. Needs a paid plan.
// Run: DARTS_API_KEY=da_live_... php examples/player-report.php
declare(strict_types=1);

use DartsApi\Client;

require is_file(__DIR__ . '/../vendor/autoload.php') ? __DIR__ . '/../vendor/autoload.php' : __DIR__ . '/../src/autoload.php';

$darts = new Client();

$id = $argv[1] ?? 'pl_VEB8HM';
echo $darts->players->get($id)['name'], "\n";

$form = $darts->players->form($id, matches: 20);
echo "Last {$form['over']}: won {$form['won']}, lost {$form['lost']}, average {$form['three_dart_avg']}\n\n";

foreach ($darts->players->splits($id, by: 'year')['splits']['year'] as $year) {
    printf("%s  won %3d of %3d, average %s\n", $year['label'], $year['won'], $year['matches'], $year['three_dart_avg'] ?? 'unknown');
}
