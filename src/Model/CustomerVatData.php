<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

class CustomerVatData
{
    private ?TaxNumber $customerTaxNumber = null;

    public static function createFromCompany(string $company): self
    {
        return (new self())
            ->setCustomerTaxNumber(TaxNumber::createFromString(self::resolveCustomerTaxNumber($company)))
        ;
    }

    public function getCustomerTaxNumber(): ?TaxNumber
    {
        return $this->customerTaxNumber;
    }

    public function setCustomerTaxNumber(TaxNumber $customerTaxNumber): self
    {
        $this->customerTaxNumber = $customerTaxNumber;

        return $this;
    }

    private static function resolveCustomerTaxNumber(string $company): string
    {
        if (preg_match('/(\d{8}-\d-\d{2})/', $company, $matches) === 1) {
            return $matches[1];
        }

        return $company;
    }
}
