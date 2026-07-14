<?php

namespace UnimontesCead\SsoClient;

/**
 * One of the SSO's date-ranged roles currently active for a user (see the
 * SSO's own `role` scope / `UserResource`). `value` is typed as {@see
 * SsoRole}, the SSO's own closed set of possible roles, so a client app
 * knows exactly what it can ever receive here and can map its own local
 * roles against it (e.g. with a `match` on `$role->value`) instead of
 * guessing at what an opaque int might mean.
 */
final readonly class SsoUserRole
{
    public function __construct(
        public string $name,
        public SsoRole $value,
        public ?string $startDate,
        public ?string $endDate,
    ) {
    }

    /**
     * @param  array<string, mixed>  $item  One entry of the SSO's `roles` payload array.
     */
    public static function fromArray(array $item): self
    {
        return new self(
            name: $item['name'],
            value: SsoRole::from($item['value']),
            startDate: $item['start_date'] ?? null,
            endDate: $item['end_date'] ?? null,
        );
    }
}
