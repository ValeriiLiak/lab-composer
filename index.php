<?php
require __DIR__ . '/vendor/autoload.php';

use LabComposer\Hello;
use LabComposer\TimeApp;
use LabComposer\MathApp;

$hello = new Hello();
$time  = new TimeApp();
$math  = new MathApp();

$a = (float)($_GET['a'] ?? 7);
$b = (float)($_GET['b'] ?? 5);
$n = (int)($_GET['n'] ?? 5);

try {
    $fact = $math->factorial($n);
} catch (InvalidArgumentException $e) {
    $fact = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Lab Composer</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 720px; margin: 30px auto; }
        section { border: 1px solid #ccc; border-radius: 6px; padding: 10px 18px; margin-bottom: 16px; }
        h2 { margin-top: 0; font-size: 18px; color: #1a4d8f; }
    </style>
</head>
<body>
    <h1>Лабораторна робота 13: Composer</h1>

    <section>
        <h2>Клас Hello</h2>
        <?php foreach (['Валерій', 'Олена', 'Андрій'] as $name): ?>
            <p><?= $hello->greet($name) ?></p>
        <?php endforeach; ?>
    </section>

    <section>
        <h2>Клас TimeApp (бібліотека Carbon)</h2>
        <p>Зараз: <?= $time->now() ?></p>
        <p>Новий рік: <?= $time->until('2027-01-01') ?></p>
        <p>Дата через 30 днів: <?= $time->addDays(30) ?></p>
    </section>

    <section>
        <h2>Клас MathApp</h2>
        <form method="get">
            a = <input name="a" value="<?= $a ?>" size="4">
            b = <input name="b" value="<?= $b ?>" size="4">
            n = <input name="n" value="<?= $n ?>" size="4">
            <button>Обчислити</button>
        </form>
        <p>Сума: <?= $a ?> + <?= $b ?> = <b><?= $math->sum($a, $b) ?></b></p>
        <p>Факторіал: <?= $n ?>! = <b><?= $fact ?></b></p>
    </section>
</body>
</html>
