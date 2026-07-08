<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

use Sylius\InvoicingPlugin\Entity\InvoiceInterface;

class SummaryNormal
{
    private ?SummaryByVatRate $summaryByVatRate = null;

    private ?InvoiceNetAmount $invoiceNetAmount = null;

    private ?InvoiceVatAmount $invoiceVatAmount = null;

    private string $invoiceGrossAmount = '';

    private string $invoiceGrossAmountHUF = '';

    public static function createFromInvoice(InvoiceInterface $invoice): self
    {
        return (new self())
            ->setSummaryByVatRate(SummaryByVatRate::createFromInvoice($invoice))
            ->setInvoiceNetAmount(InvoiceNetAmount::create($invoice->subtotal()))
            ->setInvoiceVatAmount(InvoiceVatAmount::create($invoice->taxesTotal()))
            ->setInvoiceGrossAmount((string) $invoice->total())
            ->setInvoiceGrossAmountHUF((string) $invoice->total())
        ;
    }

    public function getSummaryByVatRate(): ?SummaryByVatRate
    {
        return $this->summaryByVatRate;
    }

    public function setSummaryByVatRate(SummaryByVatRate $summaryByVatRate): self
    {
        $this->summaryByVatRate = $summaryByVatRate;

        return $this;
    }

    public function getInvoiceNetAmount(): ?InvoiceNetAmount
    {
        return $this->invoiceNetAmount;
    }

    public function setInvoiceNetAmount(InvoiceNetAmount $invoiceNetAmount): self
    {
        $this->invoiceNetAmount = $invoiceNetAmount;

        return $this;
    }

    public function getInvoiceVatAmount(): ?InvoiceVatAmount
    {
        return $this->invoiceVatAmount;
    }

    public function setInvoiceVatAmount(InvoiceVatAmount $invoiceVatAmount): self
    {
        $this->invoiceVatAmount = $invoiceVatAmount;

        return $this;
    }

    public function getInvoiceGrossAmount(): string
    {
        return $this->invoiceGrossAmount;
    }

    public function setInvoiceGrossAmount(string $invoiceGrossAmount): self
    {
        $this->invoiceGrossAmount = $invoiceGrossAmount;

        return $this;
    }

    public function getInvoiceGrossAmountHUF(): string
    {
        return $this->invoiceGrossAmountHUF;
    }

    public function setInvoiceGrossAmountHUF(string $invoiceGrossAmountHUF): self
    {
        $this->invoiceGrossAmountHUF = $invoiceGrossAmountHUF;

        return $this;
    }
}
