<?php

function functionValue($argument)
{
    if ($argument <= 10) {
        return 3 / $argument + $argument / 3 - 5;
    }

    if ($argument < 20) {
        return $argument - 7 * ($argument / 8);
    }

    return 3 * $argument + 2;
}

function indexes($count, $loop)
{
    if ($count <= 0) {
        return;
    }

    if ($loop === 'while') {
        $index = 0;
        while ($index < $count) {
            yield $index;
            $index++;
        }
    } elseif ($loop === 'do-while') {
        $index = 0;
        do {
            yield $index;
            $index++;
        } while ($index < $count);
    } else {
        for ($index = 0; $index < $count; $index++) {
            yield $index;
        }
    }
}

function tabulate($start, $count, $step, $minValue, $maxValue, $loop)
{
    $rows = [];
    $values = [];
    $stoppedAtLimit = false;
    foreach (indexes($count, $loop) as $index) {
        $argument = round($start + $index * $step, 12);
        try {
            $value = functionValue($argument);
        } catch (DivisionByZeroError) {
            $value = null;
        }

        $rows[] = ['argument' => $argument, 'value' => $value];
        if ($value === null) {
            continue;
        }

        $values[] = $value;
        if ($value < $minValue || $value >= $maxValue) {
            $stoppedAtLimit = true;
            break;
        }
    }

    return ['rows' => $rows, 'values' => $values, 'stoppedAtLimit' => $stoppedAtLimit];
}

function formatValue($value)
{
    return $value === null ? 'error' : number_format($value, 3, '.', '');
}

function formatEquation($row)
{
    return 'f(' . $row['argument'] . ')=' . formatValue($row['value']);
}
