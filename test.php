<?php

require_once __DIR__ . '/vendor/autoload.php';

use ChocolateApp\Factories\MyFactory;

echo "=== Тестирование шоколадной фабрики ===" . PHP_EOL . PHP_EOL;

$factory = new MyFactory();

echo "1. Создаем Candy:" . PHP_EOL;
$candy = $factory->orderSnack('Candy');

echo PHP_EOL . "2. Создаем ChocolateBar:" . PHP_EOL;
$chocolateBar = $factory->orderSnack('ChocolateBar');

echo PHP_EOL . "3. Создаем Cookie:" . PHP_EOL;
$cookie = $factory->orderSnack('Cookie');

echo PHP_EOL . "=== Успешно создано 3 снэка! ===" . PHP_EOL;