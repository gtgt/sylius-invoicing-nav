<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

class InvoiceReference
{
    private string $originalInvoiceNumber = '';

    private string $modifyWithoutMaster = 'false';

    private string $modificationIndex = '1';

    public static function createFromInvoiceNumber(string $invoiceNumber): self
    {
        return (new self())
            ->setOriginalInvoiceNumber($invoiceNumber)
        ;
    }

    public function getOriginalInvoiceNumber(): string
    {
        return $this->originalInvoiceNumber;
    }

    public function setOriginalInvoiceNumber(string $originalInvoiceNumber): self
    {
        $this->originalInvoiceNumber = $originalInvoiceNumber;

        return $this;
    }

    public function getModifyWithoutMaster(): string
    {
        return $this->modifyWithoutMaster;
    }

    public function setModifyWithoutMaster(string $modifyWithoutMaster): self
    {
        $this->modifyWithoutMaster = $modifyWithoutMaster;

        return $this;
    }

    public function getModificationIndex(): string
    {
        return $this->modificationIndex;
    }

    public function setModificationIndex(string $modificationIndex): self
    {
        $this->modificationIndex = $modificationIndex;

        return $this;
    }
}
