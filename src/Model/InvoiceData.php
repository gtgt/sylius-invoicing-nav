<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

use Sylius\InvoicingPlugin\Entity\InvoiceInterface;
use SyliusInvoicingNav\Enum\NavInvoiceOperation;

class InvoiceData
{
    public const NAMESPACE = 'http://schemas.nav.gov.hu/OSA/3.0/data';

    private string $invoiceNumber = '';

    private string $invoiceIssueDate = '';

    private string $completenessIndicator = '';

    private ?InvoiceMain $invoiceMain = null;

    /**
     * @param array{payment_method: string, invoice_appearance: string, unit_of_measure: string} $defaults
     */
    public static function createFromInvoice(InvoiceInterface $invoice, NavInvoiceOperation $operation, array $defaults): self
    {
        $issuedAt = $invoice->issuedAt()->format('Y-m-d');

        return (new self())
            ->setInvoiceNumber($invoice->number())
            ->setInvoiceIssueDate($issuedAt)
            ->setCompletenessIndicator('false')
            ->setInvoiceMain(
                (new InvoiceMain())
                    ->setInvoice(Invoice::createFromInvoice($invoice, $operation, $defaults)),
            )
        ;
    }

    public function getInvoiceNumber(): string
    {
        return $this->invoiceNumber;
    }

    public function setInvoiceNumber(string $invoiceNumber): self
    {
        $this->invoiceNumber = $invoiceNumber;

        return $this;
    }

    public function getInvoiceIssueDate(): string
    {
        return $this->invoiceIssueDate;
    }

    public function setInvoiceIssueDate(string $invoiceIssueDate): self
    {
        $this->invoiceIssueDate = $invoiceIssueDate;

        return $this;
    }

    public function getCompletenessIndicator(): string
    {
        return $this->completenessIndicator;
    }

    public function setCompletenessIndicator(string $completenessIndicator): self
    {
        $this->completenessIndicator = $completenessIndicator;

        return $this;
    }

    public function getInvoiceMain(): ?InvoiceMain
    {
        return $this->invoiceMain;
    }

    public function setInvoiceMain(InvoiceMain $invoiceMain): self
    {
        $this->invoiceMain = $invoiceMain;

        return $this;
    }
}
