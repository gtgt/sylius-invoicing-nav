<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

class VatRateNetData
{
    private string $vatRateNetAmount = '';

    private string $vatRateNetAmountHUF = '';

    public static function create(int $amount): self
    {
        $value = (string) $amount;

        return (new self())
            ->setVatRateNetAmount($value)
            ->setVatRateNetAmountHUF($value)
        ;
    }

    public function getVatRateNetAmount(): string
    {
        return $this->vatRateNetAmount;
    }

    public function setVatRateNetAmount(string $vatRateNetAmount): self
    {
        $this->vatRateNetAmount = $vatRateNetAmount;

        return $this;
    }

    public function getVatRateNetAmountHUF(): string
    {
        return $this->vatRateNetAmountHUF;
    }

    public function setVatRateNetAmountHUF(string $vatRateNetAmountHUF): self
    {
        $this->vatRateNetAmountHUF = $vatRateNetAmountHUF;

        return $this;
    }
}
