<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

class LineGrossAmountData
{
    private string $lineGrossAmountNormal = '';

    private string $lineGrossAmountNormalHUF = '';

    public static function create(int $amount): self
    {
        $value = (string) $amount;

        return (new self())
            ->setLineGrossAmountNormal($value)
            ->setLineGrossAmountNormalHUF($value)
        ;
    }

    public function getLineGrossAmountNormal(): string
    {
        return $this->lineGrossAmountNormal;
    }

    public function setLineGrossAmountNormal(string $lineGrossAmountNormal): self
    {
        $this->lineGrossAmountNormal = $lineGrossAmountNormal;

        return $this;
    }

    public function getLineGrossAmountNormalHUF(): string
    {
        return $this->lineGrossAmountNormalHUF;
    }

    public function setLineGrossAmountNormalHUF(string $lineGrossAmountNormalHUF): self
    {
        $this->lineGrossAmountNormalHUF = $lineGrossAmountNormalHUF;

        return $this;
    }
}
