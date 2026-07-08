<?php /** @noinspection PhpComposerExtensionStubsInspection */

declare(strict_types=1);

namespace SyliusInvoicingNav\Reporter;

use NavOnlineInvoice\Reporter;
use Sylius\InvoicingPlugin\Entity\InvoiceInterface;
use SyliusInvoicingNav\Enum\NavInvoiceOperation;
use SyliusInvoicingNav\Exception\NavReportingException;
use SyliusInvoicingNav\Model\InvoiceData;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Serializer\Encoder\XmlEncoder;
use Symfony\Component\Serializer\SerializerInterface;

class NavInvoiceReporter implements NavInvoiceReporterInterface
{
    /**
     * @param array{payment_method: string, invoice_appearance: string, unit_of_measure: string} $defaults
     */
    public function __construct(
        #[Autowire('%sylius_invoicing_nav.invoice_defaults%')]
        private readonly array $defaults,
        #[Autowire('@serializer')]
        private readonly SerializerInterface $serializer,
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
            $invoiceData = InvoiceData::createFromInvoice($invoice, $operation, $this->defaults);
            $invoiceXml = new \SimpleXMLElement($this->serializer->serialize($invoiceData, 'xml', [
                XmlEncoder::ROOT_NODE_NAME => 'InvoiceData',
                XmlEncoder::ENCODER_IGNORED_NODE_TYPES => [\XML_PI_NODE],
            ]));

            return $this->navReporter->manageInvoice($invoiceXml, $operation->value);
        } catch (\Throwable $exception) {
            throw NavReportingException::forInvoice($invoice->number(), $operation->value, $exception);
        }
    }
}
