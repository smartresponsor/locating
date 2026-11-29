<?php

declare(strict_types=1);

/*
 * Marketing America Corp. Oleksandr Tishchenko
 * dev@highhopesamerica.com
 */

namespace App\Locating\Model\Location;

use App\Locating\ModelInterface\Location\AddressViewInterface;

final class AddressView implements AddressViewInterface
{
    public function __construct(
        private readonly string $street,
        private readonly string $city,
        private readonly string $region,
        private readonly string $postalCode,
        private readonly string $countryCode,
        private readonly ?string $house = null,
        private readonly ?string $unit = null,
    ) {
    }

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        $string = static fn (mixed $value): string => is_string($value) ? $value : '';

        return new self(
            $string($payload['street'] ?? null),
            $string($payload['city'] ?? null),
            $string($payload['region'] ?? null),
            $string($payload['postalCode'] ?? null),
            $string($payload['countryCode'] ?? null),
            $string($payload['house'] ?? null),
            $string($payload['unit'] ?? null),
        );
    }

    public function street(): string
    {
        return $this->street;
    }

    public function city(): string
    {
        return $this->city;
    }

    public function region(): string
    {
        return $this->region;
    }

    public function postalCode(): string
    {
        return $this->postalCode;
    }

    public function countryCode(): string
    {
        return $this->countryCode;
    }

    public function house(): ?string
    {
        return $this->house;
    }

    public function unit(): ?string
    {
        return $this->unit;
    }

    /** @return array<string, string> */
    public function toComponentMap(): array
    {
        return array_filter($this->toArray(), static fn (string $value): bool => '' !== $value);
    }

    public function toArray(): array
    {
        return [
            'street' => $this->street,
            'city' => $this->city,
            'region' => $this->region,
            'postalCode' => $this->postalCode,
            'countryCode' => $this->countryCode,
        ] + array_filter(['house' => $this->house, 'unit' => $this->unit], static fn (?string $value): bool => null !== $value && '' !== $value);
    }
}
