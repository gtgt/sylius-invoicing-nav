<?php

declare(strict_types=1);

namespace Tests\SyliusInvoicingNav\Converter;

use PHPUnit\Framework\TestCase;
use SyliusInvoicingNav\Converter\TaxNumberParser;

final class TaxNumberParserTest extends TestCase
{
    public function test_it_parses_dashed_tax_number(): void
    {
        $parsed = TaxNumberParser::parse('12345678-2-41');

        self::assertSame('12345678', $parsed['taxpayerId']);
        self::assertSame('2', $parsed['vatCode']);
        self::assertSame('41', $parsed['countyCode']);
    }

    public function test_it_parses_compact_tax_number(): void
    {
        $parsed = TaxNumberParser::parse('12345678241');

        self::assertSame('12345678', $parsed['taxpayerId']);
        self::assertSame('2', $parsed['vatCode']);
        self::assertSame('41', $parsed['countyCode']);
    }

    public function test_it_rejects_invalid_tax_number(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        TaxNumberParser::parse('invalid');
    }
}
