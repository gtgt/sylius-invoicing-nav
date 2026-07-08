<?php

declare(strict_types=1);

namespace Tests\SyliusInvoicingNav\Model;

use PHPUnit\Framework\TestCase;
use SyliusInvoicingNav\Model\TaxNumber;

class TaxNumberTest extends TestCase
{
    public function testItParsesDashedTaxNumber(): void
    {
        $taxNumber = TaxNumber::createFromString('12345678-2-41');

        self::assertSame('12345678', $taxNumber->getTaxpayerId());
        self::assertSame('2', $taxNumber->getVatCode());
        self::assertSame('41', $taxNumber->getCountyCode());
    }

    public function testItParsesCompactTaxNumber(): void
    {
        $taxNumber = TaxNumber::createFromString('12345678241');

        self::assertSame('12345678', $taxNumber->getTaxpayerId());
        self::assertSame('2', $taxNumber->getVatCode());
        self::assertSame('41', $taxNumber->getCountyCode());
    }

    public function testItRejectsInvalidTaxNumber(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        TaxNumber::createFromString('invalid');
    }
}
