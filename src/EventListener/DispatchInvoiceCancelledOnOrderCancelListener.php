<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\EventListener;

use Sylius\Component\Core\Model\OrderInterface;
use Sylius\InvoicingPlugin\Doctrine\ORM\InvoiceRepositoryInterface;
use SyliusInvoicingNav\Event\InvoiceCancelled;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Workflow\Event\CompletedEvent;

final class DispatchInvoiceCancelledOnOrderCancelListener
{
    public function __construct(
        private readonly InvoiceRepositoryInterface $invoiceRepository,
        private readonly MessageBusInterface $eventBus,
        private readonly bool $enabled,
    ) {
    }

    public function __invoke(CompletedEvent $event): void
    {
        if (!$this->enabled) {
            return;
        }

        $order = $event->getSubject();
        if (!$order instanceof OrderInterface) {
            return;
        }

        $invoice = $this->invoiceRepository->findOneByOrder($order);
        if ($invoice === null) {
            return;
        }

        $this->eventBus->dispatch(new InvoiceCancelled($invoice));
    }
}
