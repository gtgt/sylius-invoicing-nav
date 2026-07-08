<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

class VatRateVatData
{
    private string $vatRateVatAmount = '';

    private string $vatRateVatAmountHUF = '';

    public static function create(int $amount): self
    {
        $value = (string) $amount;

        return (new self())
            ->setVatRateVatAmount($value)
            ->setVatRateVatAmountHUF($value)
        ;
    }

    public function getVatRateVatAmount(): string
    {
        return $this->vatRateVatAmount;
    }

    public function setVatRateVatAmount(string $vatRateVatAmount): self
    {
        $this->vatRateVatAmount = $vatRateVatAmount;

        return $this;
    }

    public function getVatRateVatAmountHUF(): string
    {
        return $this->vatRateVatAmountHUF;
    }

    public function setVatRateVatAmountHUF(string $vatRateVatAmountHUF): self
    {
        $this->vatRateVatAmountHUF = $vatRateVatAmountHUF;

        return $this;
    }
}
