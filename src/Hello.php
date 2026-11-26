<?php

namespace LabComposer;

class Hello
{
    public function greet(string $name): string
    {
        return "Привіт, " . htmlspecialchars($name) . "! Ласкаво просимо до Composer.";
    }
}
