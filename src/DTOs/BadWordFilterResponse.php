<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

/**
 * BadWordFilterResponse
 */
final class BadWordFilterResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'badWordsList',
        'badWordsTotal',
        'censoredContent',
        'isBad',
    ];

    protected const array VALIDATION = [
        'badWordsTotal' => [
            'format' => 'int32',
        ],
    ];

    /**
     * An array of the bad words found
     */
    #[\SDKGenerator\Runtime\Wire('bad-words-list')]
    public \TypedArray\StringArray $badWordsList;
    /**
     * Total number of bad words detected
     * Format: int32
     */
    #[\SDKGenerator\Runtime\Wire('bad-words-total')]
    public int $badWordsTotal {
        set {
            $this->assigning('badWordsTotal', $value);
            $this->badWordsTotal = $value;
        }
    }
    /**
     * The censored content (only set if censor-character has been set)
     */
    #[\SDKGenerator\Runtime\Wire('censored-content')]
    public string $censoredContent;
    /**
     * Does the text contain bad words
     */
    #[\SDKGenerator\Runtime\Wire('is-bad')]
    public bool $isBad;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'bad-words-list' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->badWordsList = $list : parent::assignMember($name, $value),
            'bad-words-total' => is_int($value) ? $this->badWordsTotal = $value : parent::assignMember($name, $value),
            'censored-content' => is_string($value) ? $this->censoredContent = $value : parent::assignMember($name, $value),
            'is-bad' => is_bool($value) ? $this->isBad = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
