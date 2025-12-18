<?php

namespace ChocolateApp\Snacks;

use ChocolateCore\Snack;

class ChocolateBar extends Snack
{
    public function cut(): void
    {
        echo "Шоколадный батончик режется на плитки" . PHP_EOL;
    }
}