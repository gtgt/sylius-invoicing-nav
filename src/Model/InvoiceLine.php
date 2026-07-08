<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

use Sylius\InvoicingPlugin\Entity\LineItemInterface;

class InvoiceLine
{
    use FormatsNavAmounts;

    private string $lineNumber = '';

    private string $lineExpressionIndicator = '';

    private string $lineNatureIndicator = '';

    private string $lineDescription = '';

    private string $quantity = '';

    private string $unitOfMeasure = '';

    private string $unitPrice = '';

    private string $unitPriceHUF = '';

    private ?LineAmountsNormal $lineAmountsNormal = null;

    /**
     * @param array{payment_method: string, invoice_appearance: string, unit_of_measure: string} $defaults
     */
    public static function createFromLineItem(LineItemInterface $lineItem, int $lineNumber, string $currencyCode, array $defaults): self
    {
        $unitNetPrice = self::formatMoney($lineItem->discountedUnitNetPrice(), $currencyCode);

        return (new self())
            ->setLineNumber((string) $lineNumber)
            ->setLineExpressionIndicator('true')
            ->setLineNatureIndicator('PRODUCT')
            ->setLineDescription($lineItem->name())
            ->setQuantity(self::formatAmount($lineItem->quantity()))
            ->setUnitOfMeasure($defaults['unit_of_measure'])
            ->setUnitPrice($unitNetPrice)
            ->setUnitPriceHUF($unitNetPrice)
            ->setLineAmountsNormal(LineAmountsNormal::createFromLineItem($lineItem))
        ;
    }

    public function getLineNumber(): string
    {
        return $this->lineNumber;
    }

    public function setLineNumber(string $lineNumber): self
    {
        $this->lineNumber = $lineNumber;

        return $this;
    }

    public function getLineExpressionIndicator(): string
    {
        return $this->lineExpressionIndicator;
    }

    public function setLineExpressionIndicator(string $lineExpressionIndicator): self
    {
        $this->lineExpressionIndicator = $lineExpressionIndicator;

        return $this;
    }

    public function getLineNatureIndicator(): string
    {
        return $this->lineNatureIndicator;
    }

    public function setLineNatureIndicator(string $lineNatureIndicator): self
    {
        $this->lineNatureIndicator = $lineNatureIndicator;

        return $this;
    }

    public function getLineDescription(): string
    {
        return $this->lineDescription;
    }

    public function setLineDescription(string $lineDescription): self
    {
        $this->lineDescription = $lineDescription;

        return $this;
    }

    public function getQuantity(): string
    {
        return $this->quantity;
    }

    public function setQuantity(string $quantity): self
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function getUnitOfMeasure(): string
    {
        return $this->unitOfMeasure;
    }

    public function setUnitOfMeasure(string $unitOfMeasure): self
    {
        $this->unitOfMeasure = $unitOfMeasure;

        return $this;
    }

    public function getUnitPrice(): string
    {
        return $this->unitPrice;
    }

    public function setUnitPrice(string $unitPrice): self
    {
        $this->unitPrice = $unitPrice;

        return $this;
    }

    public function getUnitPriceHUF(): string
    {
        return $this->unitPriceHUF;
    }

    public function setUnitPriceHUF(string $unitPriceHUF): self
    {
        $this->unitPriceHUF = $unitPriceHUF;

        return $this;
    }

    public function getLineAmountsNormal(): ?LineAmountsNormal
    {
        return $this->lineAmountsNormal;
    }

    public function setLineAmountsNormal(LineAmountsNormal $lineAmountsNormal): self
    {
        $this->lineAmountsNormal = $lineAmountsNormal;

        return $this;
    }
}
