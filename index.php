<?php
$catalog = require __DIR__ . '/catalog.php';
require __DIR__ . '/cautare.php';
$text = (string) ($_GET['q'] ?? '');
$rezultate = cauta($catalog, $text);
?>
<!DOCTYPE html>
<html lang="ro">
<meta charset="UTF-8">
<title>Magazin de telefoane</title>
<h1><?= htmlspecialchars(trim(file_get_contents(__DIR__ . '/titlu.txt'))) ?></h1>
<form><label>Caută un telefon <input name="q" value="<?= htmlspecialchars($text) ?>"></label><button>Caută</button></form>
<ul>
<?php foreach ($rezultate as $model => $pret): ?>
<li><?= htmlspecialchars($model) ?> — <?= $pret ?> lei</li>
<?php endforeach; ?>
</ul>
</html>
