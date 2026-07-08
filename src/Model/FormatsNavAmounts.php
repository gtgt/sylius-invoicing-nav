<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

use Sylius\InvoicingPlugin\Entity\InvoiceInterface;
use Sylius\InvoicingPlugin\Entity\LineItemInterface;

trait FormatsNavAmounts
{
    protected static function formatVatRate(?string $taxRate): string
    {
        if ($taxRate === null || $taxRate === '') {
            return '0';
        }

        if (preg_match('/(\d+(?:\.\d+)?)/', $taxRate, $matches) !== 1) {
            return '0';
        }

        return (string) ((float) $matches[1] / 100);
    }

    protected static function resolveSummaryVatRate(InvoiceInterface $invoice): string
    {
        foreach ($invoice->lineItems() as $lineItem) {
            /** @var LineItemInterface $lineItem */
            if ($lineItem->taxRate() !== null) {
                return self::formatVatRate($lineItem->taxRate());
            }
        }

        return '0';
    }

    protected static function formatAmount(int $quantity): string
    {
        return number_format((float) $quantity, 2, '.', '');
    }

    protected static function formatMoney(int $amount, string $currencyCode): string
    {
        if (strtoupper($currencyCode) === 'HUF') {
            return (string) $amount;
        }

        return number_format($amount / 100, 2, '.', '');
    }

    protected static function resolveCustomerTaxNumber(string $company): string
    {
        if (preg_match('/(\d{8}-\d-\d{2})/', $company, $matches) === 1) {
            return $matches[1];
        }

        return $company;
    }
}
