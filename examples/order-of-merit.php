<?php

// The top of the Order of Merit today. Works on the free key.
// Run: DARTS_API_KEY=da_live_... php examples/order-of-merit.php
declare(strict_types=1);

use DartsApi\Client;

require is_file(__DIR__ . '/../vendor/autoload.php') ? __DIR__ . '/../vendor/autoload.php' : __DIR__ . '/../src/autoload.php';

$darts = new Client();

$oom = $darts->rankings->orderOfMerit();
echo "Order of Merit, {$oom['date']}\n\n";
foreach (array_slice($oom['table'], 0, 32) as $row) {
    $change = $row['change'] ?? 0;
    $moved = $change > 0 ? "up $change" : ($change < 0 ? 'down ' . -$change : '');
    printf("%3d  £%10s  %s  %s\n", $row['position'], number_format($row['prize_money_gbp']), $row['name'], $moved);
}
