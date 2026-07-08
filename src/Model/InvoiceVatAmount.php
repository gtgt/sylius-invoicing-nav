<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

class InvoiceVatAmount
{
    private string $invoiceVatAmount = '';

    private string $invoiceVatAmountHUF = '';

    public static function create(int $amount): self
    {
        $value = (string) $amount;

        return (new self())
            ->setInvoiceVatAmount($value)
            ->setInvoiceVatAmountHUF($value)
        ;
    }

    public function getInvoiceVatAmount(): string
    {
        return $this->invoiceVatAmount;
    }

    public function setInvoiceVatAmount(string $invoiceVatAmount): self
    {
        $this->invoiceVatAmount = $invoiceVatAmount;

        return $this;
    }

    public function getInvoiceVatAmountHUF(): string
    {
        return $this->invoiceVatAmountHUF;
    }

    public function setInvoiceVatAmountHUF(string $invoiceVatAmountHUF): self
    {
        $this->invoiceVatAmountHUF = $invoiceVatAmountHUF;

        return $this;
    }
}
