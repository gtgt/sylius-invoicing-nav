<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

class LineNetAmountData
{
    private string $lineNetAmount = '';

    private string $lineNetAmountHUF = '';

    public static function create(int $amount): self
    {
        $value = (string) $amount;

        return (new self())
            ->setLineNetAmount($value)
            ->setLineNetAmountHUF($value)
        ;
    }

    public function getLineNetAmount(): string
    {
        return $this->lineNetAmount;
    }

    public function setLineNetAmount(string $lineNetAmount): self
    {
        $this->lineNetAmount = $lineNetAmount;

        return $this;
    }

    public function getLineNetAmountHUF(): string
    {
        return $this->lineNetAmountHUF;
    }

    public function setLineNetAmountHUF(string $lineNetAmountHUF): self
    {
        $this->lineNetAmountHUF = $lineNetAmountHUF;

        return $this;
    }
}
