<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Address
{
    #[SerializedName('base:detailedAddress')]
    private ?DetailedAddress $detailedAddress = null;

    public static function create(
        string $countryCode,
        string $postalCode,
        string $city,
        string $street,
    ): self {
        return (new self())
            ->setDetailedAddress(DetailedAddress::create($countryCode, $postalCode, $city, $street))
        ;
    }

    public function getDetailedAddress(): ?DetailedAddress
    {
        return $this->detailedAddress;
    }

    public function setDetailedAddress(DetailedAddress $detailedAddress): self
    {
        $this->detailedAddress = $detailedAddress;

        return $this;
    }
}
