<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

use Symfony\Component\Serializer\Attribute\SerializedName;

class TaxNumber
{
    #[SerializedName('base:taxpayerId')]
    private string $taxpayerId = '';

    #[SerializedName('base:vatCode')]
    private string $vatCode = '';

    #[SerializedName('base:countyCode')]
    private string $countyCode = '';

    public static function createFromString(string $taxNumber): self
    {
        $normalized = preg_replace('/\s+/', '', $taxNumber) ?? $taxNumber;

        if (preg_match('/^(\d{8})-(\d)-(\d{2})$/', $normalized, $matches) === 1
            || preg_match('/^(\d{8})(\d)(\d{2})$/', $normalized, $matches) === 1
        ) {
            return (new self())
                ->setTaxpayerId($matches[1])
                ->setVatCode($matches[2])
                ->setCountyCode($matches[3])
            ;
        }

        throw new \InvalidArgumentException(sprintf('Unsupported Hungarian tax number format: "%s".', $taxNumber));
    }

    public function getTaxpayerId(): string
    {
        return $this->taxpayerId;
    }

    public function setTaxpayerId(string $taxpayerId): self
    {
        $this->taxpayerId = $taxpayerId;

        return $this;
    }

    public function getVatCode(): string
    {
        return $this->vatCode;
    }

    public function setVatCode(string $vatCode): self
    {
        $this->vatCode = $vatCode;

        return $this;
    }

    public function getCountyCode(): string
    {
        return $this->countyCode;
    }

    public function setCountyCode(string $countyCode): self
    {
        $this->countyCode = $countyCode;

        return $this;
    }
}
