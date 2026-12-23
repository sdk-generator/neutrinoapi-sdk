<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \NeutrinoAPISDK\Collections\GeocodeAddressResponseLocations;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class GeocodeAddressResponse extends DTO
{
    #[Required, Format('int32')]
    public int $found;

    #[Required]
    public GeocodeAddressResponseLocations $locations;
}
