<?php

declare(strict_types=1);

namespace Tests\SyliusInvoicingNav\EventListener;

use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Sylius\InvoicingPlugin\Entity\InvoiceInterface;
use SyliusInvoicingNav\Enum\NavInvoiceOperation;
use SyliusInvoicingNav\Event\InvoiceCancelled;
use SyliusInvoicingNav\Event\InvoiceCreated;
use SyliusInvoicingNav\EventListener\ReportInvoiceToNavListener;
use SyliusInvoicingNav\Reporter\NavInvoiceReporterInterface;

final class ReportInvoiceToNavListenerTest extends TestCase
{
    public function test_it_reports_created_invoice(): void
    {
        $invoice = $this->createMock(InvoiceInterface::class);
        $invoice->method('number')->willReturn('INV-001');

        $reporter = $this->createMock(NavInvoiceReporterInterface::class);
        $reporter
            ->expects(self::once())
            ->method('report')
            ->with($invoice, NavInvoiceOperation::Create)
            ->willReturn('transaction-id');

        $listener = new ReportInvoiceToNavListener($reporter, new NullLogger(), true);
        $listener->onInvoiceCreated(new InvoiceCreated($invoice));
    }

    public function test_it_reports_cancelled_invoice_as_storno(): void
    {
        $invoice = $this->createMock(InvoiceInterface::class);
        $invoice->method('number')->willReturn('INV-001');

        $reporter = $this->createMock(NavInvoiceReporterInterface::class);
        $reporter
            ->expects(self::once())
            ->method('report')
            ->with($invoice, NavInvoiceOperation::Storno)
            ->willReturn('transaction-id');

        $listener = new ReportInvoiceToNavListener($reporter, new NullLogger(), true);
        $listener->onInvoiceCancelled(new InvoiceCancelled($invoice));
    }
}
