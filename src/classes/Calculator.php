<?php

namespace Project_calculator\classes;

use Exception;

class Calculator
{
    private function validateNumbers($a, $b)
    {
        if (!is_numeric($a) || !is_numeric($b)) {
            throw new Exception("Alleen numerieke waarden zijn toegestaan!");
        }
    }

    public function add($a, $b)
    {
        $this->validateNumbers($a, $b);
        return $a + $b;
    }

    public function subtract($a, $b)
    {
        $this->validateNumbers($a, $b);
        return $a - $b;
    }

    public function multiply($a, $b)
    {
        $this->validateNumbers($a, $b);
        return $a * $b;
    }

    public function divide($a, $b)
    {
        $this->validateNumbers($a, $b);

        if ($b == 0) {
            throw new Exception("Delen door nul is niet mogelijk!");
        }

        return $a / $b;
    }
}




