<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

class LineVatRate
{
    private string $vatPercentage = '';

    public static function create(?string $taxRate): self
    {
        return (new self())
            ->setVatPercentage(self::formatVatRate($taxRate))
        ;
    }

    public function getVatPercentage(): string
    {
        return $this->vatPercentage;
    }

    public function setVatPercentage(string $vatPercentage): self
    {
        $this->vatPercentage = $vatPercentage;

        return $this;
    }

    private static function formatVatRate(?string $taxRate): string
    {
        if ($taxRate === null || $taxRate === '') {
            return '0';
        }

        if (preg_match('/(\d+(?:\.\d+)?)/', $taxRate, $matches) !== 1) {
            return '0';
        }

        return (string) ((float) $matches[1] / 100);
    }
}
