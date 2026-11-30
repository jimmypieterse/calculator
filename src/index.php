<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Project_calculator\classes\Calculator;

$calculator = new Calculator();

echo $calculator->add(5, 7);