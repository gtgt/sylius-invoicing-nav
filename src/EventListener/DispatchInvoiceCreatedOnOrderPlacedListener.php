<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\EventListener;

use Sylius\Component\Core\Model\OrderInterface;
use Sylius\Component\Core\Repository\OrderRepositoryInterface;
use Sylius\InvoicingPlugin\Doctrine\ORM\InvoiceRepositoryInterface;
use Sylius\InvoicingPlugin\Event\OrderPlaced;
use SyliusInvoicingNav\Event\InvoiceCreated;
use Symfony\Component\Messenger\MessageBusInterface;

final class DispatchInvoiceCreatedOnOrderPlacedListener
{
    public function __construct(
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly InvoiceRepositoryInterface $invoiceRepository,
        private readonly MessageBusInterface $eventBus,
        private readonly bool $enabled,
    ) {
    }

    public function __invoke(OrderPlaced $event): void
    {
        if (!$this->enabled) {
            return;
        }

        /** @var OrderInterface|null $order */
        $order = $this->orderRepository->findOneByNumber($event->orderNumber());
        if ($order === null) {
            return;
        }

        $invoice = $this->invoiceRepository->findOneByOrder($order);
        if ($invoice === null) {
            return;
        }

        $this->eventBus->dispatch(new InvoiceCreated($invoice));
    }
}
