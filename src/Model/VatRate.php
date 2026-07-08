<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

class VatRate
{
    private string $vatPercentage = '';

    public static function create(string $vatPercentage): self
    {
        return (new self())
            ->setVatPercentage($vatPercentage)
        ;
    }

    public function getVatPercentage(): string
    {
        return $this->vatPercentage;
    }

    public function setVatPercentage(string $vatPercentage): self
    {
        $this->vatPercentage = $vatPercentage;

        return $this;
    }
}
