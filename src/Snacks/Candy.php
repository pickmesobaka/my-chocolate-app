<?php

namespace ChocolateApp\Snacks;

use ChocolateCore\Snack;

class Candy extends Snack
{
    public function cut(): void
    {
        echo "Конфеты формируются на конвейере" . PHP_EOL;
    }
}