<?php

namespace UnimontesCead\SsoClient\Socialite;

use Illuminate\Support\Arr;
use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\ProviderInterface;
use UnimontesCead\SsoClient\SsoUser;

/**
 * Talks to the UNIMONTES CEAD SSO's own OAuth2 endpoints
 * (/oauth/authorize, /oauth/token, /api/user — all Laravel Passport).
 *
 * `user()` is overridden (rather than just `mapUserToObject()`) because it
 * returns our own typed {@see SsoUser} DTO instead of Socialite's generic
 * `Two\User`, so callers get real properties (cpf, phone, role, ...)
 * instead of digging through ->raw.
 */
class SsoProvider extends AbstractProvider implements ProviderInterface
{
    /**
     * Every data scope the SSO knows how to grant. Always requesting all of
     * them means which fields actually come back is controlled entirely by
     * what an admin configured for this client on the SSO's own "Aplicações"
     * screen — this app never needs its own scope list. The SSO's
     * ScopeRepository::finalizeScopes() clips the token down to the
     * intersection of "requested" and "allowed" regardless of what's asked
     * for here, so requesting everything is safe: you only ever actually
     * receive what the SSO admin already granted this client.
     */
    protected $scopes = ['name', 'email', 'cpf', 'phone', 'avatar', 'role'];

    protected $scopeSeparator = ' ';

    protected function getAuthUrl($state): string
    {
        return $this->buildAuthUrlFromBase($this->baseUrl().'/oauth/authorize', $state);
    }

    protected function getTokenUrl(): string
    {
        return $this->baseUrl().'/oauth/token';
    }

    /**
     * @param  string  $token
     * @return array<string, mixed>
     */
    protected function getUserByToken($token): array
    {
        $response = $this->getHttpClient()->get($this->baseUrl().'/api/user', [
            'headers' => [
                'Authorization' => 'Bearer '.$token,
                'Accept' => 'application/json',
            ],
        ]);

        return (array) json_decode((string) $response->getBody(), true);
    }

    /**
     * @param  array<string, mixed>  $user
     */
    protected function mapUserToObject(array $user): SsoUser
    {
        return SsoUser::fromApiResponse($user, '', null);
    }

    public function user(): SsoUser
    {
        if ($this->hasInvalidState()) {
            throw new InvalidStateException;
        }

        $response = $this->getAccessTokenResponse($this->getCode());

        $payload = $this->getUserByToken(Arr::get($response, 'access_token'));

        return SsoUser::fromApiResponse(
            $payload,
            Arr::get($response, 'access_token'),
            Arr::get($response, 'refresh_token'),
        );
    }

    private function baseUrl(): string
    {
        return rtrim((string) config('sso.base_url'), '/');
    }
}
