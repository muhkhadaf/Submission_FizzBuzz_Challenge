<?php

function fizzBuzz(int $i): string {
    $div3 = ($i % 3 === 0);
    $div5 = ($i % 5 === 0);
    if ($div3 && $div5) return 'FizzBuzz';
    if ($div3) return 'Fizz';
    if ($div5) return 'Buzz';
    return (string)$i;
}

function generateFizzBuzz(int $max): array {
    $out = [];
    for ($i = 1; $i <= $max; $i++) {
        $out[] = ['number' => $i, 'result' => fizzBuzz($i)];
    }
    return $out;
}

function validateInputNumber($value): ?int {
    $n = filter_var($value, FILTER_VALIDATE_INT);
    if ($n === false || $n === null || $n < 1) {
        return null;
    }
    return (int)$n;
}