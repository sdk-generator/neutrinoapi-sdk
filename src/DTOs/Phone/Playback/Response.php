<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs\Phone\Playback;

/**
 * PhonePlaybackResponse
 */
final class Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'calling',
        'numberValid',
    ];

    /**
     * True if the call is being made now
     */
    public bool $calling;
    /**
     * True if this a valid phone number
     */
    #[\SDKGenerator\Runtime\Wire('number-valid')]
    public bool $numberValid;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'calling' => is_bool($value) ? $this->calling = $value : parent::assignMember($name, $value),
            'number-valid' => is_bool($value) ? $this->numberValid = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
