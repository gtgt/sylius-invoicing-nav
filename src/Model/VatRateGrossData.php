<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

class VatRateGrossData
{
    private string $vatRateGrossAmount = '';

    private string $vatRateGrossAmountHUF = '';

    public static function create(int $amount): self
    {
        $value = (string) $amount;

        return (new self())
            ->setVatRateGrossAmount($value)
            ->setVatRateGrossAmountHUF($value)
        ;
    }

    public function getVatRateGrossAmount(): string
    {
        return $this->vatRateGrossAmount;
    }

    public function setVatRateGrossAmount(string $vatRateGrossAmount): self
    {
        $this->vatRateGrossAmount = $vatRateGrossAmount;

        return $this;
    }

    public function getVatRateGrossAmountHUF(): string
    {
        return $this->vatRateGrossAmountHUF;
    }

    public function setVatRateGrossAmountHUF(string $vatRateGrossAmountHUF): self
    {
        $this->vatRateGrossAmountHUF = $vatRateGrossAmountHUF;

        return $this;
    }
}
