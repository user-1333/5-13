<?php
use PHPUnit\Framework\TestCase;
require_once dirname(__DIR__) . '/InvoiceCalculator.php';

class InvoiceCalculatorTest extends TestCase {

    public function testCalculateTotal() {
        $invoice = new InvoiceCalculator();
        $invoice->addItem('Item1', 100);
        $invoice->addItem('Item2', 200);
        $this->assertEquals(300, $invoice->calculateTotal());
    }

    public function testApplyDiscount() {
        $invoice = new InvoiceCalculator();
        $invoice->addItem('Item1', 100);
        $invoice->addItem('Item2', 100);
        // 合計200円 → DISCOUNT10なら180円
        $this->assertEquals(180, $invoice->applyDiscount('DISCOUNT10'));
        // 合計200円 → DISCOUNT20なら160円
        $this->assertEquals(160, $invoice->applyDiscount('DISCOUNT20'));
    }

    public function testApplyInvalidDiscount() {
        $invoice = new InvoiceCalculator();
        $invoice->addItem('Item1', 100);
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Invalid discount code");
        $invoice->applyDiscount('INVALID');
    }
}

// 結果
// PHPUnit 9.6.19 by Sebastian Bergmann and contributors.
// ...                                                                 3 / 3 (100%)
// Time: 00:01.800, Memory: 4.00 MB
// OK (3 tests, 5 assertions)
