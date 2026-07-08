<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

use Sylius\InvoicingPlugin\Entity\LineItemInterface;

class LineAmountsNormal
{
    private ?LineNetAmountData $lineNetAmountData = null;

    private ?LineVatRate $lineVatRate = null;

    private ?LineVatData $lineVatData = null;

    private ?LineGrossAmountData $lineGrossAmountData = null;

    public static function createFromLineItem(LineItemInterface $lineItem): self
    {
        return (new self())
            ->setLineNetAmountData(LineNetAmountData::create($lineItem->subtotal()))
            ->setLineVatRate(LineVatRate::create($lineItem->taxRate()))
            ->setLineVatData(LineVatData::create($lineItem->taxTotal()))
            ->setLineGrossAmountData(LineGrossAmountData::create($lineItem->total()))
        ;
    }

    public function getLineNetAmountData(): ?LineNetAmountData
    {
        return $this->lineNetAmountData;
    }

    public function setLineNetAmountData(LineNetAmountData $lineNetAmountData): self
    {
        $this->lineNetAmountData = $lineNetAmountData;

        return $this;
    }

    public function getLineVatRate(): ?LineVatRate
    {
        return $this->lineVatRate;
    }

    public function setLineVatRate(LineVatRate $lineVatRate): self
    {
        $this->lineVatRate = $lineVatRate;

        return $this;
    }

    public function getLineVatData(): ?LineVatData
    {
        return $this->lineVatData;
    }

    public function setLineVatData(LineVatData $lineVatData): self
    {
        $this->lineVatData = $lineVatData;

        return $this;
    }

    public function getLineGrossAmountData(): ?LineGrossAmountData
    {
        return $this->lineGrossAmountData;
    }

    public function setLineGrossAmountData(LineGrossAmountData $lineGrossAmountData): self
    {
        $this->lineGrossAmountData = $lineGrossAmountData;

        return $this;
    }
}
