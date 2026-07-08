<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\EventListener;

use Psr\Log\LoggerInterface;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\InvoicingPlugin\Doctrine\ORM\InvoiceRepositoryInterface;
use SyliusInvoicingNav\Enum\NavInvoiceOperation;
use SyliusInvoicingNav\Reporter\NavInvoiceReporterInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Workflow\Event\CompletedEvent;

#[AsEventListener(event: 'workflow.sylius_order.completed.cancel')]
class ReportInvoiceOnOrderCancelListener
{
    public function __construct(
        private readonly InvoiceRepositoryInterface $invoiceRepository,
        private readonly NavInvoiceReporterInterface $navInvoiceReporter,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function __invoke(CompletedEvent $event): void
    {
        /** @var OrderInterface $order */
        $order = $event->getSubject();
        $invoice = $this->invoiceRepository->findOneByOrder($order);

        $this->report($invoice, NavInvoiceOperation::STORNO);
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
