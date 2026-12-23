<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \NeutrinoAPISDK\Collections\{IPBlocklistResponseSensors, Strings};
use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Models\DTO;

final class IPBlocklistResponse extends DTO
{
    #[Required]
    public Strings $blocklists;

    #[Required]
    public string $cidr;

    #[Required]
    public string $ip;

    #[Wire('is-bot'), Required]
    public bool $isBot;

    #[Wire('is-dshield'), Required]
    public bool $isDshield;

    #[Wire('is-exploit-bot'), Required]
    public bool $isExploitBot;

    #[Wire('is-hijacked'), Required]
    public bool $isHijacked;

    #[Wire('is-listed'), Required]
    public bool $isListed;

    #[Wire('is-malware'), Required]
    public bool $isMalware;

    #[Wire('is-proxy'), Required]
    public bool $isProxy;

    #[Wire('is-spam-bot'), Required]
    public bool $isSpamBot;

    #[Wire('is-spider'), Required]
    public bool $isSpider;

    #[Wire('is-spyware'), Required]
    public bool $isSpyware;

    #[Wire('is-tor'), Required]
    public bool $isTor;

    #[Wire('is-vpn'), Required]
    public bool $isVpn;

    #[Wire('last-seen'), Required, Format('int32')]
    public int $lastSeen;

    #[Wire('list-count'), Required, Format('int32')]
    public int $listCount;

    #[Required]
    public IPBlocklistResponseSensors $sensors;
}
