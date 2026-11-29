<?php

declare(strict_types=1);

namespace App\Locating\Integration\Provider\Location\Provider\Dsn;

final class LocatorDsn
{
    public string $scheme;
    /** @var array<string,string> */
    public array $query;
    public function __construct(public string $dsn)
    {
        // Historical provider DSNs omit an authority: osm://?priority=100.
        $p = preg_match('~^([a-z][a-z0-9+.-]*)://(?:\?([^#]*))?$~iD', $dsn, $matches)
            ? ['scheme' => $matches[1], 'query' => $matches[2] ?? '']
            : parse_url($dsn);
        if (!$p || !isset($p['scheme'])) {
            throw new \InvalidArgumentException('Invalid DSN: '.$dsn);
        }
        $this->scheme = strtolower($p['scheme']);
        $q = [];
        if (isset($p['query'])) {
            parse_str($p['query'], $q);
        }
        $query = [];
        foreach ($q as $key => $value) {
            if (is_string($key) && is_scalar($value)) {
                $query[$key] = (string) $value;
            }
        }
        $this->query = $query;
    }
    public function get(string $key, ?string $default = null): ?string
    {
        return $this->query[$key] ?? $default;
    }
}
