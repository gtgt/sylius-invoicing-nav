<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

use Sylius\InvoicingPlugin\Entity\BillingDataInterface;

class CustomerInfo
{
    private string $customerVatStatus = '';

    private string $customerName = '';

    private ?Address $customerAddress = null;

    private ?CustomerVatData $customerVatData = null;

    public static function createFromBillingData(BillingDataInterface $billingData): self
    {
        $company = $billingData->company();
        $customerName = trim($billingData->firstName().' '.$billingData->lastName());
        $address = Address::create(
            $billingData->countryCode(),
            $billingData->postcode(),
            $billingData->city(),
            $billingData->street(),
        );

        if ($company !== null && $company !== '') {
            return (new self())
                ->setCustomerVatStatus('DOMESTIC')
                ->setCustomerName($company)
                ->setCustomerAddress($address)
                ->setCustomerVatData(CustomerVatData::createFromCompany($company))
            ;
        }

        return (new self())
            ->setCustomerVatStatus('PRIVATE_PERSON')
            ->setCustomerName($customerName)
            ->setCustomerAddress($address)
        ;
    }

    public function getCustomerVatStatus(): string
    {
        return $this->customerVatStatus;
    }

    public function setCustomerVatStatus(string $customerVatStatus): self
    {
        $this->customerVatStatus = $customerVatStatus;

        return $this;
    }

    public function getCustomerName(): string
    {
        return $this->customerName;
    }

    public function setCustomerName(string $customerName): self
    {
        $this->customerName = $customerName;

        return $this;
    }

    public function getCustomerAddress(): ?Address
    {
        return $this->customerAddress;
    }

    public function setCustomerAddress(Address $customerAddress): self
    {
        $this->customerAddress = $customerAddress;

        return $this;
    }

    public function getCustomerVatData(): ?CustomerVatData
    {
        return $this->customerVatData;
    }

    public function setCustomerVatData(CustomerVatData $customerVatData): self
    {
        $this->customerVatData = $customerVatData;

        return $this;
    }
}
