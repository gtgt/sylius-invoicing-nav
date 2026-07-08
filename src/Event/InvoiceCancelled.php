<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Event;

use Sylius\InvoicingPlugin\Entity\InvoiceInterface;

final class InvoiceCancelled
{
    public function __construct(
        private readonly InvoiceInterface $invoice,
    ) {
    }

    public function invoice(): InvoiceInterface
    {
        return $this->invoice;
    }
}
