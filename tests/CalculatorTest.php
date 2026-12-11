<?php

use PHPUnit\Framework\TestCase;
use Project_calculator\classes\Calculator;

class CalculatorTest extends TestCase
{
    private $calculator;

    protected function setUp(): void
    {
        $this->calculator = new Calculator();
    }

    // ADD TESTS

    public function testAddPositiveNumbers()
    {
        $this->assertEquals(10, $this->calculator->add(5, 5));
    }

    public function testAddNegativeNumbers()
    {
        $this->assertEquals(-10, $this->calculator->add(-5, -5));
    }

    public function testAddZero()
    {
        $this->assertEquals(5, $this->calculator->add(5, 0));
    }

    // SUBTRACT TESTS

    public function testSubtractPositiveNumbers()
    {
        $this->assertEquals(5, $this->calculator->subtract(10, 5));
    }

    public function testSubtractNegativeNumbers()
    {
        $this->assertEquals(0, $this->calculator->subtract(-5, -5));
    }

    public function testSubtractResultNegative()
    {
        $this->assertEquals(-5, $this->calculator->subtract(5, 10));
    }

    // MULTIPLY TESTS

    public function testMultiplyPositiveNumbers()
    {
        $this->assertEquals(20, $this->calculator->multiply(4, 5));
    }

    public function testMultiplyByZero()
    {
        $this->assertEquals(0, $this->calculator->multiply(5, 0));
    }

    public function testMultiplyNegativeNumber()
    {
        $this->assertEquals(-20, $this->calculator->multiply(-4, 5));
    }

    // DIVIDE TESTS

    public function testDividePositiveNumbers()
    {
        $this->assertEquals(5, $this->calculator->divide(10, 2));
    }

    public function testDivideNegativeNumber()
    {
        $this->assertEquals(-5, $this->calculator->divide(-10, 2));
    }

    public function testDivideByZero()
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Delen door nul is niet mogelijk!");

        $this->calculator->divide(10, 0);
    }

    // VALIDATIE TESTS

    public function testAddWithText()
    {
        $this->expectException(Exception::class);
        $this->calculator->add("test", 3);
    }

    public function testSubtractWithText()
    {
        $this->expectException(Exception::class);
        $this->calculator->subtract("test", 3);
    }

    public function testMultiplyWithText()
    {
        $this->expectException(Exception::class);
        $this->calculator->multiply("test", 3);
    }

    public function testDivideWithText()
    {
        $this->expectException(Exception::class);
        $this->calculator->divide("test", 3);
    }
}