<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

use Sylius\InvoicingPlugin\Entity\InvoiceShopBillingDataInterface;

class SupplierInfo
{
    private ?TaxNumber $supplierTaxNumber = null;

    private string $supplierName = '';

    private ?Address $supplierAddress = null;

    public static function createFromShopBillingData(InvoiceShopBillingDataInterface $shopBillingData): self
    {
        $taxId = $shopBillingData->getTaxId();
        if ($taxId === null || $taxId === '') {
            throw new \InvalidArgumentException('Shop tax ID is required for NAV reporting.');
        }

        return (new self())
            ->setSupplierTaxNumber(TaxNumber::createFromString($taxId))
            ->setSupplierName($shopBillingData->getCompany() ?? '')
            ->setSupplierAddress(Address::create(
                $shopBillingData->getCountryCode() ?? 'HU',
                $shopBillingData->getPostcode() ?? '',
                $shopBillingData->getCity() ?? '',
                $shopBillingData->getStreet() ?? '',
            ))
        ;
    }

    public function getSupplierTaxNumber(): ?TaxNumber
    {
        return $this->supplierTaxNumber;
    }

    public function setSupplierTaxNumber(TaxNumber $supplierTaxNumber): self
    {
        $this->supplierTaxNumber = $supplierTaxNumber;

        return $this;
    }

    public function getSupplierName(): string
    {
        return $this->supplierName;
    }

    public function setSupplierName(string $supplierName): self
    {
        $this->supplierName = $supplierName;

        return $this;
    }

    public function getSupplierAddress(): ?Address
    {
        return $this->supplierAddress;
    }

    public function setSupplierAddress(Address $supplierAddress): self
    {
        $this->supplierAddress = $supplierAddress;

        return $this;
    }
}
