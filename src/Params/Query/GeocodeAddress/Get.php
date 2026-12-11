<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\GeocodeAddress;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public ?string $address;
    public ?string $city;
    #[\SDKGenerator\Runtime\Wire('country-code')]
    public ?string $countryCode;
    public ?string $county;
    #[\SDKGenerator\Runtime\Wire('fuzzy-search')]
    public ?bool $fuzzySearch;
    #[\SDKGenerator\Runtime\Wire('house-number')]
    public ?string $houseNumber;
    #[\SDKGenerator\Runtime\Wire('language-code')]
    public ?string $languageCode;
    #[\SDKGenerator\Runtime\Wire('postal-code')]
    public ?string $postalCode;
    public ?string $state;
    public ?string $street;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $address = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $city = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $countryCode = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $county = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $fuzzySearch = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $houseNumber = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $languageCode = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $postalCode = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $state = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $street = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($address !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->address = $address;
        }
        if ($city !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->city = $city;
        }
        if ($countryCode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->countryCode = $countryCode;
        }
        if ($county !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->county = $county;
        }
        if ($fuzzySearch !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->fuzzySearch = $fuzzySearch;
        }
        if ($houseNumber !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->houseNumber = $houseNumber;
        }
        if ($languageCode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->languageCode = $languageCode;
        }
        if ($postalCode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->postalCode = $postalCode;
        }
        if ($state !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->state = $state;
        }
        if ($street !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->street = $street;
        }
        $this->validateLevel('request');
    }
}
