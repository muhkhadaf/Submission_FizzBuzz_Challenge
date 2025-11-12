<?php
// Endpoint ekspor CSV
require_once __DIR__ . '/includes/fizzbuzz.php';

$number = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $number = validateInputNumber($_POST['number'] ?? null);
} else {

    $number = validateInputNumber($_GET['number'] ?? null);
}

if ($number === null) {
    header('HTTP/1.1 400 Bad Request');
    header('Content-Type: text/plain; charset=UTF-8');
    echo "Input tidak valid. Gunakan angka bulat minimal 1.";
    exit;
}

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="fizzbuzz_' . $number . '.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, ['Nomor', 'Output']);
for ($i = 1; $i <= $number; $i++) {
    fputcsv($out, [$i, fizzBuzz($i)]);
}
fclose($out);
exit;