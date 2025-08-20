<?php

$a = new Fiber(static function () {
    for ($i = 0; $i < 1_000_000; $i++) {
        echo "[a] $i" . PHP_EOL;
        Fiber::suspend($i);
    }
});

$b = new Fiber(static function () {
    for ($i = 1_000_000; $i > 0; $i--) {
        echo "[b] $i" . PHP_EOL;
        Fiber::suspend($i);
    }
});

$processes = [$a, $b];

while (true) {
    $process = next($processes) ?: reset($processes);

    if ($process === false) {
        break;
    }

    if ($process->isTerminated()) {
        $processIndex = array_search($process, $processes);
        unset($processes[$processIndex]);

        continue;
    }

    if ($process->isStarted()) {
        $process->resume();
    } else {
        $process->start();
    }
}
