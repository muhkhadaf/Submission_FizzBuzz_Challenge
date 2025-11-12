<?php
// FizzBuzz Challenge - View only (logic di includes/fizzbuzz.php)
require_once __DIR__ . '/includes/fizzbuzz.php';

$error = null;
$results = [];
$submitted = ($_SERVER['REQUEST_METHOD'] === 'POST');
$number_value = '';
$output_choice = 'web';

if ($submitted) {
    $number_value = isset($_POST['number']) ? htmlspecialchars((string)$_POST['number']) : '';
    $output_choice = isset($_POST['output']) && $_POST['output'] === 'excel' ? 'excel' : 'web';
    $validated = validateInputNumber($_POST['number'] ?? null);

    if ($validated === null) {
        $error = 'Masukkan angka bulat minimal 1.';
    } else {
        // Jika output web, generate hasil untuk ditampilkan.
        // Jika output excel, form akan diarahkan ke export.php melalui JS (graceful fallback di bawah)
        if ($output_choice === 'web') {
            $results = generateFizzBuzz($validated);
            $number_value = (string)$validated;
        } else {
            // Fallback bila JS nonaktif: redirect ke export.php dengan POST simulasi tidak memungkinkan,
            // jadi gunakan GET sederhana untuk memberi tahu pengguna.
            header('Location: export.php?number=' . urlencode($validated));
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FizzBuzz Challenge</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/app.js" defer></script>
</head>
<body>
<div class="container">
    <h1>FizzBuzz Challenge</h1>
    <form method="post" action="" data-default-action="">
        <div class="form-row">
            <div class="field">
                <label for="number">Angka maksimum</label>
                <input type="number" id="number" name="number" min="1" required value="<?php echo htmlspecialchars($number_value); ?>" placeholder="Contoh: 30">
                <div class="note">Program akan mencetak dari 1 hingga angka ini.</div>
            </div>
            <div class="field" style="flex: 1 1 220px;">
                <label>Jenis output</label>
                <div class="radio-group">
                    <label><input type="radio" name="output" value="web" <?php echo ($output_choice === 'web' ? 'checked' : ''); ?>> Tampilkan di Web</label>
                    <label><input type="radio" name="output" value="excel" <?php echo ($output_choice === 'excel' ? 'checked' : ''); ?>> Export ke Excel (CSV)</label>
                </div>
            </div>
            <div class="field" style="flex: 0 0 auto;">
                <button type="submit" class="button">Proses</button>
            </div>
        </div>
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
    </form>

    <?php if (!$error && $submitted && $output_choice === 'web' && count($results) > 0): ?>
        <h2>Hasil</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Nomor</th>
                    <th>Output</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($results as $row): ?>
                <tr>
                    <td><?php echo $row['number']; ?></td>
                    <td><?php echo htmlspecialchars($row['result']); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <div class="footer">Ingin disimpan sebagai Excel? Pilih “Export ke Excel (CSV)” lalu klik Proses.</div>
    <?php endif; ?>
</div>
</body>
</html>