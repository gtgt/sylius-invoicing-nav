<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Reporter;

use NavOnlineInvoice\Reporter;
use Sylius\InvoicingPlugin\Entity\InvoiceInterface;
use SyliusInvoicingNav\Converter\InvoiceToNavXmlConverter;
use SyliusInvoicingNav\Enum\NavInvoiceOperation;
use SyliusInvoicingNav\Exception\NavReportingException;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class NavInvoiceReporter implements NavInvoiceReporterInterface
{
    public function __construct(
        private readonly InvoiceToNavXmlConverter $invoiceToNavXmlConverter,
        private readonly Reporter $navReporter,
        #[Autowire('%sylius_invoicing_nav.enabled%')]
        private readonly bool $enabled,
    ) {
    }

    public function report(InvoiceInterface $invoice, NavInvoiceOperation $operation): string
    {
        if (!$this->enabled) {
            return '';
        }

        try {
            $invoiceXml = $this->invoiceToNavXmlConverter->convert($invoice, $operation);

            return $this->navReporter->manageInvoice($invoiceXml, $operation->value);
        } catch (\Throwable $exception) {
            throw NavReportingException::forInvoice($invoice->number(), $operation->value, $exception);
        }
    }
}
