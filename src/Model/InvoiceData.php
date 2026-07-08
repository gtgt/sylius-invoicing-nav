<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

use Sylius\InvoicingPlugin\Entity\InvoiceInterface;
use SyliusInvoicingNav\Enum\NavInvoiceOperation;
use Symfony\Component\Serializer\Attribute\SerializedName;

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

    #[SerializedName('@xmlns')]
    public function getXmlns(): string
    {
        return self::NAMESPACE;
    }

    #[SerializedName('@xmlns:xsi')]
    public function getXmlnsXsi(): string
    {
        return 'http://www.w3.org/2001/XMLSchema-instance';
    }

    #[SerializedName('@xmlns:base')]
    public function getXmlnsBase(): string
    {
        return DetailedAddress::NAMESPACE;
    }

    #[SerializedName('@xsi:schemaLocation')]
    public function getXsiSchemaLocation(): string
    {
        return self::NAMESPACE.' invoiceData.xsd';
    }
}
