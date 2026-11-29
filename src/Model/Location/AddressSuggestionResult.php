<?php

declare(strict_types=1);

/*
 * Marketing America Corp. Oleksandr Tishchenko
 * dev@highhopesamerica.com
 */

namespace App\Locating\Model\Location;

use App\Locating\ModelInterface\Location\AddressSuggestionResultInterface;
use App\Locating\ModelInterface\Location\AddressViewInterface;

final class AddressSuggestionResult implements AddressSuggestionResultInterface
{
    public function __construct(
        private readonly string $label,
        private readonly AddressViewInterface $address,
        private readonly ?string $providerKey,
        private readonly ?float $score = null,
        /** @var array<string, float> */
        private readonly array $rankReason = [],
    ) {
    }

    public function label(): string
    {
        return $this->label;
    }

    public function address(): AddressViewInterface
    {
        return $this->address;
    }

    public function providerKey(): ?string
    {
        return $this->providerKey;
    }

    public function score(): ?float
    {
        return $this->score;
    }

    /** @return array<string, float> */
    public function rankReason(): array
    {
        return $this->rankReason;
    }

    /** @param array<string, float> $reason */
    public function withScore(float $score, array $reason): self
    {
        return new self($this->label, $this->address, $this->providerKey, $score, $reason);
    }

    public function toArray(): array
    {
        return [
            'label' => $this->label,
            'address' => $this->address->toArray(),
            'providerKey' => $this->providerKey,
        ] + (null === $this->score && [] === $this->rankReason ? [] : ['score' => $this->score, 'rankReason' => $this->rankReason]);
    }
}
