<?php

declare(strict_types=1);

namespace Tests\SyliusInvoicingNav\Reporter;

use Doctrine\Common\Collections\ArrayCollection;
use NavOnlineInvoice\Reporter;
use PHPUnit\Framework\TestCase;
use Sylius\Component\Core\Model\ChannelInterface;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\InvoicingPlugin\Entity\BillingDataInterface;
use Sylius\InvoicingPlugin\Entity\InvoiceInterface;
use Sylius\InvoicingPlugin\Entity\InvoiceShopBillingDataInterface;
use Sylius\InvoicingPlugin\Entity\LineItemInterface;
use SyliusInvoicingNav\Enum\NavInvoiceOperation;
use SyliusInvoicingNav\Reporter\NavInvoiceReporter;
use Symfony\Component\Serializer\Encoder\XmlEncoder;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\SerializerInterface;

class NavInvoiceReporterTest extends TestCase
{
    private NavInvoiceReporter $reporter;

    protected function setUp(): void
    {
        $this->reporter = new NavInvoiceReporter(
            [
                'payment_method' => 'TRANSFER',
                'invoice_appearance' => 'ELECTRONIC',
                'unit_of_measure' => 'PIECE',
            ],
            $this->createSerializer(),
            $this->createNavReporter(),
            true,
        );
    }

    public function testItBuildsCreateInvoiceXml(): void
    {
        $this->reporter->report($this->createInvoice(), NavInvoiceOperation::CREATE);
    }

    public function testItBuildsStornoInvoiceReference(): void
    {
        $this->reporter->report($this->createInvoice(), NavInvoiceOperation::STORNO);
    }

    private function createNavReporter(): Reporter
    {
        $reporter = $this->createMock(Reporter::class);
        $reporter
            ->method('manageInvoice')
            ->willReturnCallback(function (\SimpleXMLElement $xml, string $operation): string {
                if ($operation === NavInvoiceOperation::CREATE->value) {
                    self::assertSame('INV-001', (string) $xml->invoiceNumber);
                    self::assertSame('2026-07-08', (string) $xml->invoiceIssueDate);
                    self::assertSame('false', (string) $xml->completenessIndicator);
                    self::assertCount(1, $xml->invoiceMain->invoice->invoiceLines->line);
                    self::assertSame('Sample product', (string) $xml->invoiceMain->invoice->invoiceLines->line[0]->lineDescription);
                }

                if ($operation === NavInvoiceOperation::STORNO->value) {
                    self::assertSame('INV-001', (string) $xml->invoiceMain->invoice->invoiceReference->originalInvoiceNumber);
                    self::assertSame('1', (string) $xml->invoiceMain->invoice->invoiceReference->modificationIndex);
                }

                return 'transaction-id';
            });

        return $reporter;
    }

    private function createSerializer(): SerializerInterface
    {
        return new Serializer(
            [new ObjectNormalizer(new ClassMetadataFactory(new AttributeLoader()))],
            [new XmlEncoder([
                XmlEncoder::ENCODING => 'UTF-8',
                XmlEncoder::VERSION => '1.0',
            ])],
        );
    }

    private function createInvoice(): InvoiceInterface
    {
        $shopBillingData = $this->createMock(InvoiceShopBillingDataInterface::class);
        $shopBillingData->method('getTaxId')->willReturn('12345678-2-41');
        $shopBillingData->method('getCompany')->willReturn('Seller Kft');
        $shopBillingData->method('getCountryCode')->willReturn('HU');
        $shopBillingData->method('getPostcode')->willReturn('1011');
        $shopBillingData->method('getCity')->willReturn('Budapest');
        $shopBillingData->method('getStreet')->willReturn('Example street 1');

        $billingData = $this->createMock(BillingDataInterface::class);
        $billingData->method('firstName')->willReturn('John');
        $billingData->method('lastName')->willReturn('Doe');
        $billingData->method('countryCode')->willReturn('HU');
        $billingData->method('postcode')->willReturn('7600');
        $billingData->method('city')->willReturn('Pécs');
        $billingData->method('street')->willReturn('Customer street 2');
        $billingData->method('company')->willReturn(null);

        $lineItem = $this->createMock(LineItemInterface::class);
        $lineItem->method('name')->willReturn('Sample product');
        $lineItem->method('quantity')->willReturn(1);
        $lineItem->method('discountedUnitNetPrice')->willReturn(100000);
        $lineItem->method('subtotal')->willReturn(100000);
        $lineItem->method('taxRate')->willReturn('27%');
        $lineItem->method('taxTotal')->willReturn(27000);
        $lineItem->method('total')->willReturn(127000);

        $order = $this->createMock(OrderInterface::class);
        $channel = $this->createMock(ChannelInterface::class);

        $invoice = $this->createMock(InvoiceInterface::class);
        $invoice->method('number')->willReturn('INV-001');
        $invoice->method('issuedAt')->willReturn(new \DateTimeImmutable('2026-07-08'));
        $invoice->method('shopBillingData')->willReturn($shopBillingData);
        $invoice->method('billingData')->willReturn($billingData);
        $invoice->method('currencyCode')->willReturn('HUF');
        $invoice->method('lineItems')->willReturn(new ArrayCollection([$lineItem]));
        $invoice->method('subtotal')->willReturn(100000);
        $invoice->method('taxesTotal')->willReturn(27000);
        $invoice->method('total')->willReturn(127000);
        $invoice->method('order')->willReturn($order);
        $invoice->method('channel')->willReturn($channel);

        return $invoice;
    }
}
