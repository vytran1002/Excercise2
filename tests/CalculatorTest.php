<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Calculator.php';

class CalculatorTest extends TestCase {

    public function testAdd() {
        $calc = new Calculator();
        $this->assertEquals(4, $calc->add(2, 2));
        $this->assertEquals(0, $calc->add(-2, 2));
        $this->assertEquals(-4, $calc->add(-2, -2));
        $this->assertEquals(5.5, $calc->add(2.5, 3.0));
        $this->assertEquals(10, $calc->add(1, 9));
        $this->assertEquals(0, $calc->add(0, 0));
        $this->assertEquals(1000000, $calc->add(999999, 1));
        $this->assertEquals(8, $calc->add(2**3, 0));
        $this->assertEquals(3.14, $calc->add(3.14, 0));
        $this->assertEquals(7777777777777, $calc->add(0, 7777777777777));
    }

    public function testSubtract() {
        $calc = new Calculator();
        $this->assertEquals(0, $calc->subtract(2, 2));
        $this->assertEquals(-4, $calc->subtract(-2, 2));
        $this->assertEquals(0, $calc->subtract(-2, -2));
        $this->assertEquals(-0.5, $calc->subtract(2.5, 3.0));
        $this->assertEquals(-8, $calc->subtract(1, 9));
        $this->assertEquals(0, $calc->subtract(0, 0));
        $this->assertEquals(-999998, $calc->subtract(1, 999999));
        $this->assertEquals(-8, $calc->subtract(0, 2**3));
        $this->assertEquals(-3.14, $calc->subtract(0, 3.14));
        $this->assertEquals(-7777777777777, $calc->subtract(0, 7777777777777));
    }

    public function testMultiply() {
        $calc = new Calculator();
        $this->assertEquals(4, $calc->multiply(2, 2));
        $this->assertEquals(-4, $calc->multiply(-2, 2));
        $this->assertEquals(4, $calc->multiply(-2, -2));
        $this->assertEquals(7.5, $calc->multiply(2.5, 3.0));
        $this->assertEquals(9, $calc->multiply(1, 9));
        $this->assertEquals(0, $calc->multiply(0, 0));
        $this->assertEquals(0, $calc->multiply(1, 0));
        $this->assertEquals(0, $calc->multiply(0, 999999));
        $this->assertEquals(16, $calc->multiply(2**3, 2));
        $this->assertEquals(9.859999999999998, $calc->multiply(3.14, 3.14));
       
    }

    public function testDivide() {
        $calc = new Calculator();
        $this->assertEquals(1, $calc->divide(2, 2));
        $this->assertEquals(-1, $calc->divide(-2, 2));
        $this->assertEquals(1, $calc->divide(-2, -2));
        $this->assertEquals(0.83333, $calc->divide(2.5, 3.0), '', 0.00001);
        $this->assertEquals(0.11111, $calc->divide(1, 9), '', 0.00001);
        $this->assertEquals(0, $calc->divide(0, 1));
        $this->assertEquals(999999, $calc->divide(999999, 1));
        $this->assertEquals(4, $calc->divide(2**3, 2));
        $this->assertEquals(1, $calc->divide(3.14, 3.14), 0.00001);
        $this->assertEquals(7777777777777, $calc->divide(7777777777777, 1));
        
        $calc->divide(1, 0);
    }
   
}