<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs\IP\Blocklist;

/**
 * IPBlocklistResponse
 */
final class Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'blocklists',
        'cidr',
        'ip',
        'isBot',
        'isDshield',
        'isExploitBot',
        'isHijacked',
        'isListed',
        'isMalware',
        'isProxy',
        'isSpamBot',
        'isSpider',
        'isSpyware',
        'isTor',
        'isVpn',
        'lastSeen',
        'listCount',
        'sensors',
    ];

    protected const array VALIDATION = [
        'lastSeen' => [
            'format' => 'int32',
        ],
        'listCount' => [
            'format' => 'int32',
        ],
    ];

    /**
     * An array of strings indicating which blocklist categories this IP is listed on
     */
    public \TypedArray\StringArray $blocklists;
    /**
     * The CIDR address for this listing (only set if the IP is listed)
     */
    public string $cidr;
    /**
     * The IP address
     */
    public string $ip;
    /**
     * IP is hosting a malicious bot or is part of a botnet. This is a broad category which includes brute-force crackers
     */
    #[\SDKGenerator\Runtime\Wire('is-bot')]
    public bool $isBot;
    /**
     * IP has been flagged as a significant attack source by DShield (dshield.org)
     */
    #[\SDKGenerator\Runtime\Wire('is-dshield')]
    public bool $isDshield;
    /**
     * IP is hosting an exploit finding bot or is running exploit scanning software
     */
    #[\SDKGenerator\Runtime\Wire('is-exploit-bot')]
    public bool $isExploitBot;
    /**
     * IP is part of a hijacked netblock or a netblock controlled by a criminal organization
     */
    #[\SDKGenerator\Runtime\Wire('is-hijacked')]
    public bool $isHijacked;
    /**
     * Is this IP on a blocklist
     */
    #[\SDKGenerator\Runtime\Wire('is-listed')]
    public bool $isListed;
    /**
     * IP is involved in distributing or is running malware
     */
    #[\SDKGenerator\Runtime\Wire('is-malware')]
    public bool $isMalware;
    /**
     * IP has been detected as an anonymous web proxy or anonymous HTTP proxy
     */
    #[\SDKGenerator\Runtime\Wire('is-proxy')]
    public bool $isProxy;
    /**
     * IP address is hosting a spam bot, comment spamming or any other spamming type software
     */
    #[\SDKGenerator\Runtime\Wire('is-spam-bot')]
    public bool $isSpamBot;
    /**
     * IP is running a hostile web spider / web crawler
     */
    #[\SDKGenerator\Runtime\Wire('is-spider')]
    public bool $isSpider;
    /**
     * IP is involved in distributing or is running spyware
     */
    #[\SDKGenerator\Runtime\Wire('is-spyware')]
    public bool $isSpyware;
    /**
     * IP is a Tor node or running a Tor related service
     */
    #[\SDKGenerator\Runtime\Wire('is-tor')]
    public bool $isTor;
    /**
     * IP belongs to a public VPN provider (only set if the 'vpn-lookup' option is enabled)
     */
    #[\SDKGenerator\Runtime\Wire('is-vpn')]
    public bool $isVpn;
    /**
     * The unix time when this IP was last seen on any blocklist. IPs are automatically removed after 7 days therefor this value will never be older than 7 days
     * Format: int32
     */
    #[\SDKGenerator\Runtime\Wire('last-seen')]
    public int $lastSeen {
        set {
            $this->assigning('lastSeen', $value);
            $this->lastSeen = $value;
        }
    }
    /**
     * The number of blocklists the IP is listed on
     * Format: int32
     */
    #[\SDKGenerator\Runtime\Wire('list-count')]
    public int $listCount {
        set {
            $this->assigning('listCount', $value);
            $this->listCount = $value;
        }
    }
    /**
     * An array of objects containing details on which specific sensors detected the IP
     */
    public \NeutrinoAPISDK\Collections\BlocklistSensorArray $sensors;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'blocklists' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->blocklists = $list : parent::assignMember($name, $value),
            'cidr' => is_string($value) ? $this->cidr = $value : parent::assignMember($name, $value),
            'ip' => is_string($value) ? $this->ip = $value : parent::assignMember($name, $value),
            'is-bot' => is_bool($value) ? $this->isBot = $value : parent::assignMember($name, $value),
            'is-dshield' => is_bool($value) ? $this->isDshield = $value : parent::assignMember($name, $value),
            'is-exploit-bot' => is_bool($value) ? $this->isExploitBot = $value : parent::assignMember($name, $value),
            'is-hijacked' => is_bool($value) ? $this->isHijacked = $value : parent::assignMember($name, $value),
            'is-listed' => is_bool($value) ? $this->isListed = $value : parent::assignMember($name, $value),
            'is-malware' => is_bool($value) ? $this->isMalware = $value : parent::assignMember($name, $value),
            'is-proxy' => is_bool($value) ? $this->isProxy = $value : parent::assignMember($name, $value),
            'is-spam-bot' => is_bool($value) ? $this->isSpamBot = $value : parent::assignMember($name, $value),
            'is-spider' => is_bool($value) ? $this->isSpider = $value : parent::assignMember($name, $value),
            'is-spyware' => is_bool($value) ? $this->isSpyware = $value : parent::assignMember($name, $value),
            'is-tor' => is_bool($value) ? $this->isTor = $value : parent::assignMember($name, $value),
            'is-vpn' => is_bool($value) ? $this->isVpn = $value : parent::assignMember($name, $value),
            'last-seen' => is_int($value) ? $this->lastSeen = $value : parent::assignMember($name, $value),
            'list-count' => is_int($value) ? $this->listCount = $value : parent::assignMember($name, $value),
            'sensors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->sensors = new \NeutrinoAPISDK\Collections\BlocklistSensorArray(\SDKGenerator\Runtime\Hydrator::models($value, \NeutrinoAPISDK\DTOs\BlocklistSensor::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
