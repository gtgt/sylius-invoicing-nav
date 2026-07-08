<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

class LineVatData
{
    private string $lineVatAmount = '';

    private string $lineVatAmountHUF = '';

    public static function create(int $amount): self
    {
        $value = (string) $amount;

        return (new self())
            ->setLineVatAmount($value)
            ->setLineVatAmountHUF($value)
        ;
    }

    public function getLineVatAmount(): string
    {
        return $this->lineVatAmount;
    }

    public function setLineVatAmount(string $lineVatAmount): self
    {
        $this->lineVatAmount = $lineVatAmount;

        return $this;
    }

    public function getLineVatAmountHUF(): string
    {
        return $this->lineVatAmountHUF;
    }

    public function setLineVatAmountHUF(string $lineVatAmountHUF): self
    {
        $this->lineVatAmountHUF = $lineVatAmountHUF;

        return $this;
    }
}
