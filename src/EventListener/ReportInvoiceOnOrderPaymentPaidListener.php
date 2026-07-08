<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\EventListener;

use Psr\Log\LoggerInterface;
use Sylius\InvoicingPlugin\Doctrine\ORM\InvoiceRepositoryInterface;
use Sylius\InvoicingPlugin\Event\OrderPaymentPaid;
use SyliusInvoicingNav\Enum\NavInvoiceOperation;
use SyliusInvoicingNav\Exception\NavReportingException;
use SyliusInvoicingNav\Reporter\NavInvoiceReporterInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'sylius.event_bus')]
class ReportInvoiceOnOrderPaymentPaidListener
{
    public function __construct(
        private readonly InvoiceRepositoryInterface $invoiceRepository,
        private readonly NavInvoiceReporterInterface $navInvoiceReporter,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function __invoke(OrderPaymentPaid $event): void
    {
        $invoice = $this->invoiceRepository->findByOrderNumber($event->orderNumber())[0];

        try {
            $transactionId = $this->navInvoiceReporter->report($invoice, NavInvoiceOperation::CREATE);

            $this->logger->info('Invoice reported to NAV.', [
                'invoice_number' => $invoice->number(),
                'operation' => NavInvoiceOperation::CREATE->value,
                'transaction_id' => $transactionId,
            ]);
        } catch (NavReportingException $exception) {
            $this->logger->error('Failed to report invoice to NAV.', [
                'invoice_number' => $invoice->number(),
                'operation' => NavInvoiceOperation::CREATE->value,
                'exception' => $exception,
            ]);

            throw $exception;
        }
    }
}
