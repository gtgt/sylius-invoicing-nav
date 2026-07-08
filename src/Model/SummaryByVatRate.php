<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

use Sylius\InvoicingPlugin\Entity\InvoiceInterface;

class SummaryByVatRate
{
    use FormatsNavAmounts;

    private ?VatRate $vatRate = null;

    private ?VatRateNetData $vatRateNetData = null;

    private ?VatRateVatData $vatRateVatData = null;

    private ?VatRateGrossData $vatRateGrossData = null;

    public static function createFromInvoice(InvoiceInterface $invoice): self
    {
        return (new self())
            ->setVatRate(VatRate::create(self::resolveSummaryVatRate($invoice)))
            ->setVatRateNetData(VatRateNetData::create($invoice->subtotal()))
            ->setVatRateVatData(VatRateVatData::create($invoice->taxesTotal()))
            ->setVatRateGrossData(VatRateGrossData::create($invoice->total()))
        ;
    }

    public function getVatRate(): ?VatRate
    {
        return $this->vatRate;
    }

    public function setVatRate(VatRate $vatRate): self
    {
        $this->vatRate = $vatRate;

        return $this;
    }

    public function getVatRateNetData(): ?VatRateNetData
    {
        return $this->vatRateNetData;
    }

    public function setVatRateNetData(VatRateNetData $vatRateNetData): self
    {
        $this->vatRateNetData = $vatRateNetData;

        return $this;
    }

    public function getVatRateVatData(): ?VatRateVatData
    {
        return $this->vatRateVatData;
    }

    public function setVatRateVatData(VatRateVatData $vatRateVatData): self
    {
        $this->vatRateVatData = $vatRateVatData;

        return $this;
    }

    public function getVatRateGrossData(): ?VatRateGrossData
    {
        return $this->vatRateGrossData;
    }

    public function setVatRateGrossData(VatRateGrossData $vatRateGrossData): self
    {
        $this->vatRateGrossData = $vatRateGrossData;

        return $this;
    }
}
