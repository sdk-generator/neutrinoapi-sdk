<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class UALookupResponse extends DTO
{
    #[Wire('browser-engine'), Required]
    public string $browserEngine;

    #[Wire('browser-release'), Required]
    public string $browserRelease;

    #[Wire('device-brand'), Required]
    public string $deviceBrand;

    #[Wire('device-height-px'), Required]
    public float $deviceHeightPx;

    #[Wire('device-model'), Required]
    public string $deviceModel;

    #[Wire('device-model-code'), Required]
    public string $deviceModelCode;

    #[Wire('device-pixel-ratio'), Required]
    public float $devicePixelRatio;

    #[Wire('device-ppi'), Required]
    public float $devicePpi;

    #[Wire('device-price'), Required]
    public float $devicePrice;

    #[Wire('device-release'), Required]
    public string $deviceRelease;

    #[Wire('device-resolution'), Required]
    public string $deviceResolution;

    #[Wire('device-width-px'), Required]
    public float $deviceWidthPx;

    #[Wire('is-mobile'), Required]
    public bool $isMobile;

    #[Wire('is-webview'), Required]
    public bool $isWebview;

    #[Required]
    public string $name;

    #[Required]
    public string $os;

    #[Wire('os-family'), Required]
    public string $osFamily;

    #[Wire('os-version'), Required]
    public string $osVersion;

    #[Wire('os-version-major'), Required]
    public string $osVersionMajor;

    #[Required]
    public string $type;

    #[Required]
    public string $ua;

    #[Required]
    public string $version;

    #[Wire('version-major'), Required]
    public string $versionMajor;
}
