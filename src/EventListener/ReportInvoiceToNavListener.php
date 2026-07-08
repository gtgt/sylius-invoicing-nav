<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\EventListener;

use Psr\Log\LoggerInterface;
use SyliusInvoicingNav\Enum\NavInvoiceOperation;
use SyliusInvoicingNav\Event\InvoiceCancelled;
use SyliusInvoicingNav\Event\InvoiceCreated;
use SyliusInvoicingNav\Reporter\NavInvoiceReporterInterface;

final class ReportInvoiceToNavListener
{
    public function __construct(
        private readonly NavInvoiceReporterInterface $navInvoiceReporter,
        private readonly LoggerInterface $logger,
        private readonly bool $enabled,
    ) {
    }

    public function onInvoiceCreated(InvoiceCreated $event): void
    {
        if (!$this->enabled) {
            return;
        }

        $this->report($event->invoice(), NavInvoiceOperation::Create);
    }

    public function onInvoiceCancelled(InvoiceCancelled $event): void
    {
        if (!$this->enabled) {
            return;
        }

        $this->report($event->invoice(), NavInvoiceOperation::Storno);
    }

    private function report(\Sylius\InvoicingPlugin\Entity\InvoiceInterface $invoice, NavInvoiceOperation $operation): void
    {
        try {
            $transactionId = $this->navInvoiceReporter->report($invoice, $operation);

            $this->logger->info('Invoice reported to NAV.', [
                'invoice_number' => $invoice->number(),
                'operation' => $operation->value,
                'transaction_id' => $transactionId,
            ]);
        } catch (\Throwable $exception) {
            $this->logger->error('Failed to report invoice to NAV.', [
                'invoice_number' => $invoice->number(),
                'operation' => $operation->value,
                'exception' => $exception,
            ]);

            throw $exception;
        }
    }
}
