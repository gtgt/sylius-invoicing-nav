<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

class InvoiceMain
{
    private ?Invoice $invoice = null;

    public function getInvoice(): ?Invoice
    {
        return $this->invoice;
    }

    public function setInvoice(Invoice $invoice): self
    {
        $this->invoice = $invoice;

        return $this;
    }
}
