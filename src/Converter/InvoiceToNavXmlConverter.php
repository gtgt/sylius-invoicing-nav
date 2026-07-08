<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Converter;

use Sylius\InvoicingPlugin\Entity\InvoiceInterface;
use SyliusInvoicingNav\Enum\NavInvoiceOperation;
use SyliusInvoicingNav\Model\DetailedAddress;
use SyliusInvoicingNav\Model\InvoiceData;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Serializer\Encoder\XmlEncoder;
use Symfony\Component\Serializer\SerializerInterface;

class InvoiceToNavXmlConverter
{
    /**
     * @param array{payment_method: string, invoice_appearance: string, unit_of_measure: string} $defaults
     */
    public function __construct(
        #[Autowire('%sylius_invoicing_nav.invoice_defaults%')]
        private readonly array $defaults,
        #[Autowire('@serializer')]
        private readonly SerializerInterface $serializer,
    ) {
    }

    public function convert(InvoiceInterface $invoice, NavInvoiceOperation $operation): \SimpleXMLElement
    {
        $invoiceData = InvoiceData::createFromInvoice($invoice, $operation, $this->defaults);

        $normalized = $this->serializer->normalize($invoiceData, 'xml');
        if (!\is_array($normalized)) {
            throw new \RuntimeException('Failed to normalize NAV invoice data.');
        }

        $normalized = array_merge([
            '@xmlns' => InvoiceData::NAMESPACE,
            '@xmlns:xsi' => 'http://www.w3.org/2001/XMLSchema-instance',
            '@xmlns:base' => DetailedAddress::NAMESPACE,
            '@xsi:schemaLocation' => InvoiceData::NAMESPACE.' invoiceData.xsd',
        ], $normalized);

        $xml = $this->serializer->encode($normalized, 'xml', [
            XmlEncoder::ROOT_NODE_NAME => 'InvoiceData',
            XmlEncoder::ENCODER_IGNORED_NODE_TYPES => [\XML_PI_NODE],
        ]);

        $element = simplexml_load_string($xml);
        if ($element === false) {
            throw new \RuntimeException('Failed to parse generated NAV invoice XML.');
        }

        return $element;
    }
}
