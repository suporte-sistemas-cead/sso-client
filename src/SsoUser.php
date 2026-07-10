<?php

namespace UnimontesCead\SsoClient;

/**
 * The user data returned by the SSO's `GET /api/user` endpoint, mapped into
 * a typed object. Every field besides `id` is nullable: the SSO omits a
 * field entirely when this client hasn't been granted the matching scope
 * (see config/sso.php `scopes` and the SSO's own DataScope enum), so a
 * missing value here almost always means "not authorized to see this",
 * not "empty".
 */
final readonly class SsoUser
{
    public function __construct(
        public string $id,
        public ?string $name,
        public ?string $email,
        public ?string $cpf,
        public ?string $phone,
        public ?string $avatarUrl,
        /** @var ?array<int, SsoUserRole> */
        public ?array $roles,
        public string $accessToken,
        public ?string $refreshToken,
        /** @var array<string, mixed> */
        public array $raw,
    ) {
    }

    /**
     * @param  array<string, mixed>  $payload  Decoded JSON body from GET /api/user.
     */
    public static function fromApiResponse(array $payload, string $accessToken, ?string $refreshToken): self
    {
        return new self(
            id: (string) $payload['id'],
            name: $payload['name'] ?? null,
            email: $payload['email'] ?? null,
            cpf: $payload['cpf'] ?? null,
            phone: $payload['phone'] ?? null,
            avatarUrl: $payload['avatar_url'] ?? null,
            roles: isset($payload['roles']) ? array_map(SsoUserRole::fromArray(...), $payload['roles']) : null,
            accessToken: $accessToken,
            refreshToken: $refreshToken,
            raw: $payload,
        );
    }

    /**
     * Whether the user currently holds the SSO role with this backing value.
     * `roles` is null when the `role` scope wasn't granted to this client —
     * always false in that case, not "unknown".
     */
    public function hasRole(int $value): bool
    {
        return $this->roles !== null && in_array($value, array_map(fn (SsoUserRole $role) => $role->value, $this->roles), true);
    }
}
