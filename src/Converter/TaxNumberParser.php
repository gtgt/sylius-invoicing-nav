<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Converter;

final class TaxNumberParser
{
    /**
     * @return array{taxpayerId: string, vatCode: string, countyCode: string}
     */
    public static function parse(string $taxNumber): array
    {
        $normalized = preg_replace('/\s+/', '', $taxNumber) ?? $taxNumber;

        if (preg_match('/^(\d{8})-(\d)-(\d{2})$/', $normalized, $matches) === 1) {
            return [
                'taxpayerId' => $matches[1],
                'vatCode' => $matches[2],
                'countyCode' => $matches[3],
            ];
        }

        if (preg_match('/^(\d{8})(\d)(\d{2})$/', $normalized, $matches) === 1) {
            return [
                'taxpayerId' => $matches[1],
                'vatCode' => $matches[2],
                'countyCode' => $matches[3],
            ];
        }

        throw new \InvalidArgumentException(sprintf('Unsupported Hungarian tax number format: "%s".', $taxNumber));
    }
}
