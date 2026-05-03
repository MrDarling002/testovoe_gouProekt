<?php
/**
 * Используется алгоритм Флойда–Уоршелла
 */

$input = [];
while (($line = fgets(STDIN)) !== false) {
    $line = trim($line);
    if ($line !== '') {
        $input[] = $line;
    }
}

if (count($input) === 0) {
    echo "NO\n";
    exit;
}

$firstLine = preg_split('/\s+/', $input[0]);
$n = (int)$firstLine[0];
$m = (int)$firstLine[1];

$INF = PHP_INT_MAX >> 2;

$dist = [];
$nxt  = [];
for ($i = 1; $i <= $n; $i++) {
    for ($j = 1; $j <= $n; $j++) {
        $dist[$i][$j] = ($i === $j) ? 0 : $INF;
        $nxt[$i][$j]  = null;
    }
}

for ($e = 1; $e <= $m; $e++) {
    if (!isset($input[$e])) {
        break;
    }
    $parts = preg_split('/\s+/', $input[$e]);
    if (count($parts) < 3) {
        continue;
    }
    $a = (int)$parts[0];
    $b = (int)$parts[1];
    $c = (int)$parts[2];

    if ($a < 1 || $a > $n || $b < 1 || $b > $n) {
        continue;
    }

    if ($c < $dist[$a][$b]) {
        $dist[$a][$b] = $c;
        $nxt[$a][$b]  = $b;
    }
}

for ($k = 1; $k <= $n; $k++) {
    for ($i = 1; $i <= $n; $i++) {
        $dik = $dist[$i][$k];
        if ($dik >= $INF) {
            continue;
        }
        for ($j = 1; $j <= $n; $j++) {
            $dkj = $dist[$k][$j];
            if ($dkj >= $INF) {
                continue;
            }
            $alt = $dik + $dkj;
            if ($alt < $dist[$i][$j]) {
                $dist[$i][$j] = $alt;
                $nxt[$i][$j]  = $nxt[$i][$k];
            }
        }
    }
}

$start = -1;
for ($v = 1; $v <= $n; $v++) {
    if ($dist[$v][$v] < 0) {
        $start = $v;
        break;
    }
}

if ($start === -1) {
    echo "NO\n";
    exit;
}

echo "YES\n";

$cycle   = [$start];
$cur     = $nxt[$start][$start];
$visited = [$start => 0];
$safety  = $n + 5;

while ($cur !== null && $cur !== $start && $safety-- > 0) {
    if (isset($visited[$cur])) {
        $cutFrom = $visited[$cur];
        $cycle = array_slice($cycle, $cutFrom);
        break;
    }
    $visited[$cur] = count($cycle);
    $cycle[] = $cur;
    $cur = $nxt[$cur][$start];
}

$cycle[] = $cycle[0];

echo implode(' ', $cycle) . "\n";
