<?php

namespace ChocolateApp\Factories;

use ChocolateCore\ChocolateFactory;
use ChocolateCore\Snack;
use ChocolateApp\Snacks\Candy;
use ChocolateApp\Snacks\ChocolateBar;
use ChocolateApp\Snacks\Cookie;

class MyFactory extends ChocolateFactory
{
    public function createSnack(string $type): Snack
    {
        switch ($type) {
            case 'Candy':
                return new Candy('Шоколадная конфета', 'Молочный шоколад', ['карамель']);
            case 'ChocolateBar':
                return new ChocolateBar('Шоколадный батончик', 'Темный шоколад', ['орехи', 'изюм']);
            case 'Cookie':
                return new Cookie('Шоколадное печенье', 'Белый шоколад', ['крошка']);
            default:
                throw new \InvalidArgumentException("Неизвестный тип снэка: {$type}");
        }
    }
}