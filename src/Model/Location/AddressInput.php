<?php

declare(strict_types=1);

/*
 * Marketing America Corp. Oleksandr Tishchenko
 * dev@highhopesamerica.com
 */

namespace App\Locating\Model\Location;

use App\Locating\ModelInterface\Location\AddressInputInterface;

final class AddressInput implements AddressInputInterface
{
    /**
     * @param array<string, mixed> $data
     */
    public function __construct(
        private readonly string $raw,
        array|string|null $data = [],
        ?string $countryCode = null,
        ?string $region = null,
        ?string $city = null,
        ?string $postalCode = null,
        ?string $street = null,
        ?string $house = null,
        ?string $unit = null,
    ) {
        if (is_array($data) && ([] !== $data || null === ($countryCode ?? $region ?? $city ?? $postalCode ?? $street ?? $house ?? $unit))) {
            $this->data = $data;
        } else {
            $this->data = array_filter([
                'countryCode' => self::normalizeCountryCode(is_string($data) ? $data : $countryCode),
                'region' => $region, 'city' => $city, 'postalCode' => $postalCode,
                'street' => $street, 'house' => $house, 'unit' => $unit,
            ], static fn (?string $value): bool => null !== $value && '' !== $value);
        }
    }

    /** @var array<string, mixed> */
    private readonly array $data;

    public function rawLine(): string
    {
        return $this->raw;
    }

    public function countryCode(): ?string
    {
        return self::normalizeCountryCode($this->data['countryCode'] ?? null);
    }

    private static function normalizeCountryCode(mixed $value): ?string
    {
        return is_string($value) && '' !== trim($value) ? strtoupper(trim($value)) : null;
    }

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        $raw = is_string($payload['raw'] ?? null) ? $payload['raw'] : '';
        $data = [];
        if (is_array($payload['data'] ?? null)) {
            foreach ($payload['data'] as $key => $value) {
                if (is_string($key)) {
                    $data[$key] = $value;
                }
            }
        }

        return new self($raw, $data);
    }

    public function raw(): string
    {
        return $this->raw;
    }

    public function data(): array
    {
        return $this->data;
    }

    public function toArray(): array
    {
        return [
            'raw' => $this->raw,
            'data' => $this->data,
        ];
    }
}
