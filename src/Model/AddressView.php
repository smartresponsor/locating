<?php

declare(strict_types=1);

namespace App\Locating\Model;

final readonly class AddressView
{
    public function __construct(
        private string $street,
        private string $city,
        private string $region,
        private string $postalCode,
        private string $countryCode,
        private ?string $house = null,
        private ?string $unit = null,
    ) {
    }

    /** @param array<string, mixed> $payload */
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

    /** @return array<string, string> */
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
