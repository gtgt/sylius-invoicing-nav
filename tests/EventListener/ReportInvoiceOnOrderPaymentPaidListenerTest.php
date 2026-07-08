<?php

declare(strict_types=1);

namespace Tests\SyliusInvoicingNav\EventListener;

use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\InvoicingPlugin\Doctrine\ORM\InvoiceRepositoryInterface;
use Sylius\InvoicingPlugin\Entity\InvoiceInterface;
use Sylius\InvoicingPlugin\Event\OrderPaymentPaid;
use SyliusInvoicingNav\Enum\NavInvoiceOperation;
use SyliusInvoicingNav\EventListener\ReportInvoiceOnOrderCancelListener;
use SyliusInvoicingNav\EventListener\ReportInvoiceOnOrderPaymentPaidListener;
use SyliusInvoicingNav\Reporter\NavInvoiceReporterInterface;
use Symfony\Component\Workflow\Event\CompletedEvent;

class ReportInvoiceOnOrderPaymentPaidListenerTest extends TestCase
{
    public function testItReportsInvoiceOnOrderPaymentPaid(): void
    {
        $invoice = $this->createMock(InvoiceInterface::class);
        $invoice->method('number')->willReturn('INV-001');

        $invoiceRepository = $this->createMock(InvoiceRepositoryInterface::class);
        $invoiceRepository
            ->expects(self::once())
            ->method('findByOrderNumber')
            ->with('000000001')
            ->willReturn([$invoice]);

        $reporter = $this->createMock(NavInvoiceReporterInterface::class);
        $reporter
            ->expects(self::once())
            ->method('report')
            ->with($invoice, NavInvoiceOperation::CREATE)
            ->willReturn('transaction-id');

        $listener = new ReportInvoiceOnOrderPaymentPaidListener(
            $invoiceRepository,
            $reporter,
            new NullLogger(),
        );

        $listener(new OrderPaymentPaid('000000001', new \DateTimeImmutable()));
    }
}

class ReportInvoiceOnOrderCancelListenerTest extends TestCase
{
    public function testItReportsInvoiceAsStornoOnOrderCancel(): void
    {
        $order = $this->createMock(OrderInterface::class);
        $invoice = $this->createMock(InvoiceInterface::class);
        $invoice->method('number')->willReturn('INV-001');

        $invoiceRepository = $this->createMock(InvoiceRepositoryInterface::class);
        $invoiceRepository
            ->expects(self::once())
            ->method('findOneByOrder')
            ->with($order)
            ->willReturn($invoice);

        $reporter = $this->createMock(NavInvoiceReporterInterface::class);
        $reporter
            ->expects(self::once())
            ->method('report')
            ->with($invoice, NavInvoiceOperation::STORNO)
            ->willReturn('transaction-id');

        $event = $this->createMock(CompletedEvent::class);
        $event->method('getSubject')->willReturn($order);

        $listener = new ReportInvoiceOnOrderCancelListener(
            $invoiceRepository,
            $reporter,
            new NullLogger(),
        );

        $listener($event);
    }
}
