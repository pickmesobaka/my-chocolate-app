<?php

namespace ChocolateApp\Snacks;

use ChocolateCore\Snack;

class Cookie extends Snack
{
    public function cut(): void
    {
        echo "Печенье вырезается формочками" . PHP_EOL;
    }
}