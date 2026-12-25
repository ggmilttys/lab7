<?php
$maze = [
    '########',
    '#S.....#',
    '#..##..#',
    '#..G...#',
    '#......#',
    '########',
];

function findChar(array $maze, string $char): ?array {
    foreach ($maze as $r => $row) {
        $c = strpos($row, $char);
        if ($c !== false) return [$r, $c];
    }
    return null;
}

function isWall(array $maze, int $r, int $c): bool {
    if ($r < 0 || $r >= count($maze)) return true;
    if ($c < 0 || $c >= strlen($maze[0])) return true;
    return $maze[$r][$c] === '#';
}

function rightHandRule(array $maze): array {
    $start = findChar($maze, 'S');
    $goal  = findChar($maze, 'G');
    [$r, $c] = $start;

    $dr = [-1, 0, 1, 0];
    $dc = [0, 1, 0, -1];

    // выбираем первое свободное направление от старта
    $dir = 0;
    for ($d = 0; $d < 4; $d++) {
        $nr = $r + $dr[$d];
        $nc = $c + $dc[$d];
        if (!isWall($maze, $nr, $nc)) {
            $dir = $d;
            break;
        }
    }

    $visited = [];
    $checks = 0;
    $moves = 0;
    $maxSteps = 100000;

    while ($maxSteps-- > 0) {
        $stateKey = "$r,$c,$dir";
        if (isset($visited[$stateKey])) {
            return ['status' => 'cycle', 'checks' => $checks, 'moves' => $moves];
        }
        $visited[$stateKey] = true;

        if ($r === $goal[0] && $c === $goal[1]) {
            return ['status' => 'found', 'checks' => $checks, 'moves' => $moves];
        }

        $tryDirs = [($dir + 1) % 4, $dir, ($dir + 3) % 4, ($dir + 2) % 4];

        $moved = false;
        foreach ($tryDirs as $d) {
            $nr = $r + $dr[$d];
            $nc = $c + $dc[$d];
            $checks++;
            if (!isWall($maze, $nr, $nc)) {
                $r = $nr;
                $c = $nc;
                $dir = $d;
                $moves++;
                $moved = true;
                break;
            }
        }

        if (!$moved) {
            return ['status' => 'dead_end', 'checks' => $checks, 'moves' => $moves];
        }
    }

    return ['status' => 'cycle', 'checks' => $checks, 'moves' => $moves];
}

$result = rightHandRule($maze);

echo "=== Правило правой руки ===\n";
echo "Статус: {$result['status']}\n";
echo "Проверок соседей: {$result['checks']}\n";
echo "Длина пути: {$result['moves']}\n";
