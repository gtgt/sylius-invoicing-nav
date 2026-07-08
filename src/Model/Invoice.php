<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

use Sylius\InvoicingPlugin\Entity\InvoiceInterface;
use SyliusInvoicingNav\Enum\NavInvoiceOperation;

class Invoice
{
    private ?InvoiceHead $invoiceHead = null;

    private ?InvoiceLines $invoiceLines = null;

    private ?SummaryNormal $summaryNormal = null;

    private ?InvoiceReference $invoiceReference = null;

    /**
     * @param array{payment_method: string, invoice_appearance: string, unit_of_measure: string} $defaults
     */
    public static function createFromInvoice(InvoiceInterface $invoice, NavInvoiceOperation $operation, array $defaults): self
    {
        $issuedAt = $invoice->issuedAt()->format('Y-m-d');

        $self = (new self())
            ->setInvoiceHead(
                (new InvoiceHead())
                    ->setSupplierInfo(SupplierInfo::createFromShopBillingData($invoice->shopBillingData()))
                    ->setCustomerInfo(CustomerInfo::createFromBillingData($invoice->billingData()))
                    ->setInvoiceDetail(InvoiceDetail::createFromInvoice($invoice, $issuedAt, $defaults)),
            )
            ->setInvoiceLines(InvoiceLines::createFromInvoice($invoice, $defaults))
            ->setSummaryNormal(SummaryNormal::createFromInvoice($invoice))
        ;

        if ($operation === NavInvoiceOperation::STORNO) {
            $self->setInvoiceReference(InvoiceReference::createFromInvoiceNumber($invoice->number()));
        }

        return $self;
    }

    public function getInvoiceHead(): ?InvoiceHead
    {
        return $this->invoiceHead;
    }

    public function setInvoiceHead(InvoiceHead $invoiceHead): self
    {
        $this->invoiceHead = $invoiceHead;

        return $this;
    }

    public function getInvoiceLines(): ?InvoiceLines
    {
        return $this->invoiceLines;
    }

    public function setInvoiceLines(InvoiceLines $invoiceLines): self
    {
        $this->invoiceLines = $invoiceLines;

        return $this;
    }

    public function getSummaryNormal(): ?SummaryNormal
    {
        return $this->summaryNormal;
    }

    public function setSummaryNormal(SummaryNormal $summaryNormal): self
    {
        $this->summaryNormal = $summaryNormal;

        return $this;
    }

    public function getInvoiceReference(): ?InvoiceReference
    {
        return $this->invoiceReference;
    }

    public function setInvoiceReference(InvoiceReference $invoiceReference): self
    {
        $this->invoiceReference = $invoiceReference;

        return $this;
    }
}
