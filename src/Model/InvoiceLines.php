<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

use Sylius\InvoicingPlugin\Entity\InvoiceInterface;
use Sylius\InvoicingPlugin\Entity\LineItemInterface;

class InvoiceLines
{
    private string $mergedItemIndicator = '';

    /** @var InvoiceLine[] */
    private array $line = [];

    /**
     * @param array{payment_method: string, invoice_appearance: string, unit_of_measure: string} $defaults
     */
    public static function createFromInvoice(InvoiceInterface $invoice, array $defaults): self
    {
        $lines = [];
        $lineNumber = 1;

        foreach ($invoice->lineItems() as $lineItem) {
            /** @var LineItemInterface $lineItem */
            $lines[] = InvoiceLine::createFromLineItem($lineItem, $lineNumber++, $invoice->currencyCode(), $defaults);
        }

        return (new self())
            ->setMergedItemIndicator('false')
            ->setLine($lines)
        ;
    }

    public function getMergedItemIndicator(): string
    {
        return $this->mergedItemIndicator;
    }

    public function setMergedItemIndicator(string $mergedItemIndicator): self
    {
        $this->mergedItemIndicator = $mergedItemIndicator;

        return $this;
    }

    /**
     * @return InvoiceLine[]
     */
    public function getLine(): array
    {
        return $this->line;
    }

    /**
     * @param InvoiceLine[] $line
     */
    public function setLine(array $line): self
    {
        $this->line = $line;

        return $this;
    }
}
