<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Converter;

use Sylius\InvoicingPlugin\Entity\BillingDataInterface;
use Sylius\InvoicingPlugin\Entity\InvoiceInterface;
use Sylius\InvoicingPlugin\Entity\InvoiceShopBillingDataInterface;
use Sylius\InvoicingPlugin\Entity\LineItemInterface;
use SyliusInvoicingNav\Enum\NavInvoiceOperation;

final class InvoiceToNavXmlConverter
{
    private const NS_DATA = 'http://schemas.nav.gov.hu/OSA/3.0/data';
    private const NS_BASE = 'http://schemas.nav.gov.hu/OSA/3.0/base';

    /**
     * @param array{payment_method: string, invoice_appearance: string, unit_of_measure: string} $defaults
     */
    public function __construct(
        private readonly array $defaults,
    ) {
    }

    public function convert(InvoiceInterface $invoice, NavInvoiceOperation $operation): \SimpleXMLElement
    {
        $document = new \DOMDocument('1.0', 'UTF-8');
        $document->formatOutput = false;

        $invoiceData = $document->createElementNS(self::NS_DATA, 'InvoiceData');
        $invoiceData->setAttributeNS('http://www.w3.org/2001/XMLSchema-instance', 'xsi:schemaLocation', self::NS_DATA.' invoiceData.xsd');
        $document->appendChild($invoiceData);

        $this->appendTextElement($document, $invoiceData, 'invoiceNumber', $invoice->number());
        $this->appendTextElement($document, $invoiceData, 'invoiceIssueDate', $invoice->issuedAt()->format('Y-m-d'));
        $this->appendTextElement($document, $invoiceData, 'completenessIndicator', 'false');

        $invoiceMain = $document->createElement('invoiceMain');
        $invoiceData->appendChild($invoiceMain);

        $invoiceNode = $document->createElement('invoice');
        $invoiceMain->appendChild($invoiceNode);

        if ($operation === NavInvoiceOperation::Storno) {
            $invoiceReference = $document->createElement('invoiceReference');
            $invoiceNode->appendChild($invoiceReference);
            $this->appendTextElement($document, $invoiceReference, 'originalInvoiceNumber', $invoice->number());
            $this->appendTextElement($document, $invoiceReference, 'modifyWithoutMaster', 'false');
            $this->appendTextElement($document, $invoiceReference, 'modificationIndex', '1');
        }

        $invoiceHead = $document->createElement('invoiceHead');
        $invoiceNode->appendChild($invoiceHead);

        $this->appendSupplierInfo($document, $invoiceHead, $invoice->shopBillingData());
        $this->appendCustomerInfo($document, $invoiceHead, $invoice->billingData());
        $this->appendInvoiceDetail($document, $invoiceHead, $invoice);

        $invoiceLines = $document->createElement('invoiceLines');
        $invoiceNode->appendChild($invoiceLines);
        $this->appendTextElement($document, $invoiceLines, 'mergedItemIndicator', 'false');

        $lineNumber = 1;
        foreach ($invoice->lineItems() as $lineItem) {
            /** @var LineItemInterface $lineItem */
            $this->appendLine($document, $invoiceLines, $lineItem, $lineNumber++, $invoice->currencyCode());
        }

        $this->appendSummary($document, $invoiceNode, $invoice);

        $xml = $document->saveXML();
        if ($xml === false) {
            throw new \RuntimeException('Failed to build NAV invoice XML.');
        }

        $element = simplexml_load_string($xml);
        if ($element === false) {
            throw new \RuntimeException('Failed to parse generated NAV invoice XML.');
        }

        return $element;
    }

    private function appendSupplierInfo(
        \DOMDocument $document,
        \DOMElement $invoiceHead,
        InvoiceShopBillingDataInterface $shopBillingData,
    ): void {
        $supplierInfo = $document->createElement('supplierInfo');
        $invoiceHead->appendChild($supplierInfo);

        $taxId = $shopBillingData->getTaxId();
        if ($taxId === null || $taxId === '') {
            throw new \InvalidArgumentException('Shop tax ID is required for NAV reporting.');
        }

        $supplierTaxNumber = $document->createElement('supplierTaxNumber');
        $supplierInfo->appendChild($supplierTaxNumber);
        $this->appendTaxNumber($document, $supplierTaxNumber, TaxNumberParser::parse($taxId));

        $company = $shopBillingData->getCompany();
        $this->appendTextElement($document, $supplierInfo, 'supplierName', $company ?? '');

        $supplierAddress = $document->createElement('supplierAddress');
        $supplierInfo->appendChild($supplierAddress);
        $this->appendAddress(
            $document,
            $supplierAddress,
            $shopBillingData->getCountryCode() ?? 'HU',
            $shopBillingData->getPostcode() ?? '',
            $shopBillingData->getCity() ?? '',
            $shopBillingData->getStreet() ?? '',
        );
    }

    private function appendCustomerInfo(
        \DOMDocument $document,
        \DOMElement $invoiceHead,
        BillingDataInterface $billingData,
    ): void {
        $customerInfo = $document->createElement('customerInfo');
        $invoiceHead->appendChild($customerInfo);

        $company = $billingData->company();
        $customerName = trim($billingData->firstName().' '.$billingData->lastName());

        if ($company !== null && $company !== '') {
            $this->appendTextElement($document, $customerInfo, 'customerVatStatus', 'DOMESTIC');
            $customerVatData = $document->createElement('customerVatData');
            $customerInfo->appendChild($customerVatData);
            $customerTaxNumber = $document->createElement('customerTaxNumber');
            $customerVatData->appendChild($customerTaxNumber);
            $this->appendTaxNumber($document, $customerTaxNumber, $this->resolveCustomerTaxNumber($company));
            $this->appendTextElement($document, $customerInfo, 'customerName', $company);
        } else {
            $this->appendTextElement($document, $customerInfo, 'customerVatStatus', 'PRIVATE_PERSON');
            $this->appendTextElement($document, $customerInfo, 'customerName', $customerName);
        }

        $customerAddress = $document->createElement('customerAddress');
        $customerInfo->appendChild($customerAddress);
        $this->appendAddress(
            $document,
            $customerAddress,
            $billingData->countryCode(),
            $billingData->postcode(),
            $billingData->city(),
            $billingData->street(),
        );
    }

    /**
     * @return array{taxpayerId: string, vatCode: string, countyCode: string}
     */
    private function resolveCustomerTaxNumber(string $company): array
    {
        if (preg_match('/(\d{8}-\d-\d{2})/', $company, $matches) === 1) {
            return TaxNumberParser::parse($matches[1]);
        }

        return TaxNumberParser::parse($company);
    }

    private function appendInvoiceDetail(
        \DOMDocument $document,
        \DOMElement $invoiceHead,
        InvoiceInterface $invoice,
    ): void {
        $invoiceDetail = $document->createElement('invoiceDetail');
        $invoiceHead->appendChild($invoiceDetail);

        $this->appendTextElement($document, $invoiceDetail, 'invoiceCategory', 'NORMAL');
        $this->appendTextElement($document, $invoiceDetail, 'invoiceDeliveryDate', $invoice->issuedAt()->format('Y-m-d'));
        $this->appendTextElement($document, $invoiceDetail, 'currencyCode', $invoice->currencyCode());
        $this->appendTextElement($document, $invoiceDetail, 'exchangeRate', '1');
        $this->appendTextElement($document, $invoiceDetail, 'paymentMethod', $this->defaults['payment_method']);
        $this->appendTextElement($document, $invoiceDetail, 'paymentDate', $invoice->issuedAt()->format('Y-m-d'));
        $this->appendTextElement($document, $invoiceDetail, 'invoiceAppearance', $this->defaults['invoice_appearance']);
    }

    private function appendLine(
        \DOMDocument $document,
        \DOMElement $invoiceLines,
        LineItemInterface $lineItem,
        int $lineNumber,
        string $currencyCode,
    ): void {
        $line = $document->createElement('line');
        $invoiceLines->appendChild($line);

        $this->appendTextElement($document, $line, 'lineNumber', (string) $lineNumber);
        $this->appendTextElement($document, $line, 'lineExpressionIndicator', 'true');
        $this->appendTextElement($document, $line, 'lineNatureIndicator', 'PRODUCT');
        $this->appendTextElement($document, $line, 'lineDescription', $lineItem->name());
        $this->appendTextElement($document, $line, 'quantity', $this->formatAmount($lineItem->quantity()));
        $this->appendTextElement($document, $line, 'unitOfMeasure', $this->defaults['unit_of_measure']);

        $unitNetPrice = $lineItem->discountedUnitNetPrice();
        $this->appendTextElement($document, $line, 'unitPrice', $this->formatMoney($unitNetPrice, $currencyCode));
        $this->appendTextElement($document, $line, 'unitPriceHUF', $this->formatMoney($unitNetPrice, $currencyCode));

        $lineAmountsNormal = $document->createElement('lineAmountsNormal');
        $line->appendChild($lineAmountsNormal);

        $lineNetAmountData = $document->createElement('lineNetAmountData');
        $lineAmountsNormal->appendChild($lineNetAmountData);
        $this->appendTextElement($document, $lineNetAmountData, 'lineNetAmount', (string) $lineItem->subtotal());
        $this->appendTextElement($document, $lineNetAmountData, 'lineNetAmountHUF', (string) $lineItem->subtotal());

        $lineVatRate = $document->createElement('lineVatRate');
        $lineAmountsNormal->appendChild($lineVatRate);
        $this->appendTextElement($document, $lineVatRate, 'vatPercentage', $this->formatVatRate($lineItem->taxRate()));

        $lineVatData = $document->createElement('lineVatData');
        $lineAmountsNormal->appendChild($lineVatData);
        $this->appendTextElement($document, $lineVatData, 'lineVatAmount', (string) $lineItem->taxTotal());
        $this->appendTextElement($document, $lineVatData, 'lineVatAmountHUF', (string) $lineItem->taxTotal());

        $lineGrossAmountData = $document->createElement('lineGrossAmountData');
        $lineAmountsNormal->appendChild($lineGrossAmountData);
        $this->appendTextElement($document, $lineGrossAmountData, 'lineGrossAmountNormal', (string) $lineItem->total());
        $this->appendTextElement($document, $lineGrossAmountData, 'lineGrossAmountNormalHUF', (string) $lineItem->total());
    }

    private function appendSummary(\DOMDocument $document, \DOMElement $invoiceNode, InvoiceInterface $invoice): void
    {
        $summaryNormal = $document->createElement('summaryNormal');
        $invoiceNode->appendChild($summaryNormal);

        $summaryByVatRate = $document->createElement('summaryByVatRate');
        $summaryNormal->appendChild($summaryByVatRate);

        $vatRate = $document->createElement('vatRate');
        $summaryByVatRate->appendChild($vatRate);
        $this->appendTextElement($document, $vatRate, 'vatPercentage', $this->resolveSummaryVatRate($invoice));

        $vatRateNetData = $document->createElement('vatRateNetData');
        $summaryByVatRate->appendChild($vatRateNetData);
        $this->appendTextElement($document, $vatRateNetData, 'vatRateNetAmount', (string) $invoice->subtotal());
        $this->appendTextElement($document, $vatRateNetData, 'vatRateNetAmountHUF', (string) $invoice->subtotal());

        $vatRateVatData = $document->createElement('vatRateVatData');
        $summaryByVatRate->appendChild($vatRateVatData);
        $this->appendTextElement($document, $vatRateVatData, 'vatRateVatAmount', (string) $invoice->taxesTotal());
        $this->appendTextElement($document, $vatRateVatData, 'vatRateVatAmountHUF', (string) $invoice->taxesTotal());

        $vatRateGrossData = $document->createElement('vatRateGrossData');
        $summaryByVatRate->appendChild($vatRateGrossData);
        $this->appendTextElement($document, $vatRateGrossData, 'vatRateGrossAmount', (string) $invoice->total());
        $this->appendTextElement($document, $vatRateGrossData, 'vatRateGrossAmountHUF', (string) $invoice->total());

        $invoiceNetAmount = $document->createElement('invoiceNetAmount');
        $summaryNormal->appendChild($invoiceNetAmount);
        $this->appendTextElement($document, $invoiceNetAmount, 'invoiceNetAmount', (string) $invoice->subtotal());
        $this->appendTextElement($document, $invoiceNetAmount, 'invoiceNetAmountHUF', (string) $invoice->subtotal());

        $invoiceVatAmount = $document->createElement('invoiceVatAmount');
        $summaryNormal->appendChild($invoiceVatAmount);
        $this->appendTextElement($document, $invoiceVatAmount, 'invoiceVatAmount', (string) $invoice->taxesTotal());
        $this->appendTextElement($document, $invoiceVatAmount, 'invoiceVatAmountHUF', (string) $invoice->taxesTotal());

        $this->appendTextElement($document, $summaryNormal, 'invoiceGrossAmount', (string) $invoice->total());
        $this->appendTextElement($document, $summaryNormal, 'invoiceGrossAmountHUF', (string) $invoice->total());
    }

    /**
     * @param array{taxpayerId: string, vatCode: string, countyCode: string} $taxNumber
     */
    private function appendTaxNumber(\DOMDocument $document, \DOMElement $parent, array $taxNumber): void
    {
        $this->appendNamespacedTextElement($document, $parent, self::NS_BASE, 'taxpayerId', $taxNumber['taxpayerId']);
        $this->appendNamespacedTextElement($document, $parent, self::NS_BASE, 'vatCode', $taxNumber['vatCode']);
        $this->appendNamespacedTextElement($document, $parent, self::NS_BASE, 'countyCode', $taxNumber['countyCode']);
    }

    private function appendAddress(
        \DOMDocument $document,
        \DOMElement $parent,
        string $countryCode,
        string $postalCode,
        string $city,
        string $street,
    ): void {
        $detailedAddress = $document->createElementNS(self::NS_BASE, 'base:detailedAddress');
        $parent->appendChild($detailedAddress);

        $this->appendNamespacedTextElement($document, $detailedAddress, self::NS_BASE, 'countryCode', strtoupper($countryCode));
        $this->appendNamespacedTextElement($document, $detailedAddress, self::NS_BASE, 'postalCode', $postalCode);
        $this->appendNamespacedTextElement($document, $detailedAddress, self::NS_BASE, 'city', $city);
        $this->appendNamespacedTextElement($document, $detailedAddress, self::NS_BASE, 'streetName', $street);
        $this->appendNamespacedTextElement($document, $detailedAddress, self::NS_BASE, 'publicPlaceCategory', 'egyéb');
        $this->appendNamespacedTextElement($document, $detailedAddress, self::NS_BASE, 'number', 'NA');
    }

    private function appendTextElement(\DOMDocument $document, \DOMElement $parent, string $name, string $value): void
    {
        $parent->appendChild($document->createElement($name, htmlspecialchars($value, \ENT_XML1)));
    }

    private function appendNamespacedTextElement(
        \DOMDocument $document,
        \DOMElement $parent,
        string $namespace,
        string $name,
        string $value,
    ): void {
        $parent->appendChild($document->createElementNS($namespace, 'base:'.$name, htmlspecialchars($value, \ENT_XML1)));
    }

    private function formatVatRate(?string $taxRate): string
    {
        if ($taxRate === null || $taxRate === '') {
            return '0';
        }

        if (preg_match('/(\d+(?:\.\d+)?)/', $taxRate, $matches) !== 1) {
            return '0';
        }

        return (string) ((float) $matches[1] / 100);
    }

    private function resolveSummaryVatRate(InvoiceInterface $invoice): string
    {
        foreach ($invoice->lineItems() as $lineItem) {
            /** @var LineItemInterface $lineItem */
            if ($lineItem->taxRate() !== null) {
                return $this->formatVatRate($lineItem->taxRate());
            }
        }

        return '0';
    }

    private function formatAmount(int $quantity): string
    {
        return number_format((float) $quantity, 2, '.', '');
    }

    private function formatMoney(int $amount, string $currencyCode): string
    {
        if (strtoupper($currencyCode) === 'HUF') {
            return (string) $amount;
        }

        return number_format($amount / 100, 2, '.', '');
    }
}
