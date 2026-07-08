<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

use Sylius\InvoicingPlugin\Entity\InvoiceInterface;

class InvoiceDetail
{
    private string $invoiceCategory = '';

    private string $invoiceDeliveryDate = '';

    private string $currencyCode = '';

    private string $exchangeRate = '';

    private string $paymentMethod = '';

    private string $paymentDate = '';

    private string $invoiceAppearance = '';

    /**
     * @param array{payment_method: string, invoice_appearance: string, unit_of_measure: string} $defaults
     */
    public static function createFromInvoice(InvoiceInterface $invoice, string $issuedAt, array $defaults): self
    {
        return (new self())
            ->setInvoiceCategory('NORMAL')
            ->setInvoiceDeliveryDate($issuedAt)
            ->setCurrencyCode($invoice->currencyCode())
            ->setExchangeRate('1')
            ->setPaymentMethod($defaults['payment_method'])
            ->setPaymentDate($issuedAt)
            ->setInvoiceAppearance($defaults['invoice_appearance'])
        ;
    }

    public function getInvoiceCategory(): string
    {
        return $this->invoiceCategory;
    }

    public function setInvoiceCategory(string $invoiceCategory): self
    {
        $this->invoiceCategory = $invoiceCategory;

        return $this;
    }

    public function getInvoiceDeliveryDate(): string
    {
        return $this->invoiceDeliveryDate;
    }

    public function setInvoiceDeliveryDate(string $invoiceDeliveryDate): self
    {
        $this->invoiceDeliveryDate = $invoiceDeliveryDate;

        return $this;
    }

    public function getCurrencyCode(): string
    {
        return $this->currencyCode;
    }

    public function setCurrencyCode(string $currencyCode): self
    {
        $this->currencyCode = $currencyCode;

        return $this;
    }

    public function getExchangeRate(): string
    {
        return $this->exchangeRate;
    }

    public function setExchangeRate(string $exchangeRate): self
    {
        $this->exchangeRate = $exchangeRate;

        return $this;
    }

    public function getPaymentMethod(): string
    {
        return $this->paymentMethod;
    }

    public function setPaymentMethod(string $paymentMethod): self
    {
        $this->paymentMethod = $paymentMethod;

        return $this;
    }

    public function getPaymentDate(): string
    {
        return $this->paymentDate;
    }

    public function setPaymentDate(string $paymentDate): self
    {
        $this->paymentDate = $paymentDate;

        return $this;
    }

    public function getInvoiceAppearance(): string
    {
        return $this->invoiceAppearance;
    }

    public function setInvoiceAppearance(string $invoiceAppearance): self
    {
        $this->invoiceAppearance = $invoiceAppearance;

        return $this;
    }
}
