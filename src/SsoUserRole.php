<?php

namespace UnimontesCead\SsoClient;

/**
 * One of the SSO's date-ranged roles currently active for a user (see the
 * SSO's own `role` scope / `UserResource`). `value` is the SSO's internal
 * role enum backing value — stable across renames of `name` — so it's the
 * safer thing to persist if you want to correlate against your own local
 * roles.
 */
final readonly class SsoUserRole
{
    public function __construct(
        public string $name,
        public int $value,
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
            value: $item['value'],
            startDate: $item['start_date'] ?? null,
            endDate: $item['end_date'] ?? null,
        );
    }
}
