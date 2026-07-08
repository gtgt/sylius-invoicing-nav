<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

use Symfony\Component\Serializer\Attribute\SerializedName;

class DetailedAddress
{
    public const NAMESPACE = 'http://schemas.nav.gov.hu/OSA/3.0/base';

    #[SerializedName('base:countryCode')]
    private string $countryCode = '';

    #[SerializedName('base:postalCode')]
    private string $postalCode = '';

    #[SerializedName('base:city')]
    private string $city = '';

    #[SerializedName('base:streetName')]
    private string $streetName = '';

    #[SerializedName('base:publicPlaceCategory')]
    private string $publicPlaceCategory = '';

    #[SerializedName('base:number')]
    private string $number = '';

    public static function create(
        string $countryCode,
        string $postalCode,
        string $city,
        string $streetName,
        string $publicPlaceCategory = 'egyéb',
        string $number = 'NA',
    ): self {
        return (new self())
            ->setCountryCode(strtoupper($countryCode))
            ->setPostalCode($postalCode)
            ->setCity($city)
            ->setStreetName($streetName)
            ->setPublicPlaceCategory($publicPlaceCategory)
            ->setNumber($number)
        ;
    }

    public function getCountryCode(): string
    {
        return $this->countryCode;
    }

    public function setCountryCode(string $countryCode): self
    {
        $this->countryCode = $countryCode;

        return $this;
    }

    public function getPostalCode(): string
    {
        return $this->postalCode;
    }

    public function setPostalCode(string $postalCode): self
    {
        $this->postalCode = $postalCode;

        return $this;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function setCity(string $city): self
    {
        $this->city = $city;

        return $this;
    }

    public function getStreetName(): string
    {
        return $this->streetName;
    }

    public function setStreetName(string $streetName): self
    {
        $this->streetName = $streetName;

        return $this;
    }

    public function getPublicPlaceCategory(): string
    {
        return $this->publicPlaceCategory;
    }

    public function setPublicPlaceCategory(string $publicPlaceCategory): self
    {
        $this->publicPlaceCategory = $publicPlaceCategory;

        return $this;
    }

    public function getNumber(): string
    {
        return $this->number;
    }

    public function setNumber(string $number): self
    {
        $this->number = $number;

        return $this;
    }
}
