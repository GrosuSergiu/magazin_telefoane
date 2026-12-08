<?php
$catalog = require __DIR__ . '/catalog.php';
require __DIR__ . '/cautare.php';
$text = (string) ($_GET['q'] ?? '');
$pretIntrodus = $_GET['pret_max'] ?? '';
$pretMaxim = filter_var($pretIntrodus, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
$rezultate = filtreazaDupaPret(cauta($catalog, $text), $pretMaxim === false ? null : $pretMaxim);
?>
<!DOCTYPE html>
<html lang="ro">
<meta charset="UTF-8">
<title>Magazin de telefoane</title>
<h1><?= htmlspecialchars(trim(file_get_contents(__DIR__ . '/titlu.txt'))) ?></h1>
<form><label>Caută un telefon <input name="q" value="<?= htmlspecialchars($text) ?>"></label><label>Preț maxim <input name="pret_max" type="number" min="0" value="<?= $pretMaxim === false ? '' : $pretMaxim ?>"></label><button>Caută</button></form>
<ul>
<?php foreach ($rezultate as $model => $pret): ?>
<li><?= htmlspecialchars($model) ?> — <?= $pret ?> lei</li>
<?php endforeach; ?>
</ul>
</html>
