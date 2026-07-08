<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Reporter;

use Sylius\InvoicingPlugin\Entity\InvoiceInterface;
use SyliusInvoicingNav\Enum\NavInvoiceOperation;

interface NavInvoiceReporterInterface
{
    public function report(InvoiceInterface $invoice, NavInvoiceOperation $operation): string;
}
