<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

class InvoiceNetAmount
{
    private string $invoiceNetAmount = '';

    private string $invoiceNetAmountHUF = '';

    public static function create(int $amount): self
    {
        $value = (string) $amount;

        return (new self())
            ->setInvoiceNetAmount($value)
            ->setInvoiceNetAmountHUF($value)
        ;
    }

    public function getInvoiceNetAmount(): string
    {
        return $this->invoiceNetAmount;
    }

    public function setInvoiceNetAmount(string $invoiceNetAmount): self
    {
        $this->invoiceNetAmount = $invoiceNetAmount;

        return $this;
    }

    public function getInvoiceNetAmountHUF(): string
    {
        return $this->invoiceNetAmountHUF;
    }

    public function setInvoiceNetAmountHUF(string $invoiceNetAmountHUF): self
    {
        $this->invoiceNetAmountHUF = $invoiceNetAmountHUF;

        return $this;
    }
}
