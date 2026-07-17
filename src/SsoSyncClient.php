<?php

namespace UnimontesCead\SsoClient;

use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Exception\RequestException;
use UnimontesCead\SsoClient\Contracts\SsoAuthenticatable;
use UnimontesCead\SsoClient\Exceptions\SsoSyncException;

/**
 * Pushes local edits back up to the SSO, so it stays the source of truth
 * even when the user changed their data from this application's own "my
 * profile" / "change password" screens — the mirror image of what
 * SsoProvider/SsoUser pull down at login.
 *
 * Authenticated with this client's own API token (config('sso.api_token'),
 * from the SSO's "Aplicações" screen), sent as HTTP Basic Auth alongside
 * the client ID — not a user's OAuth access token, so there's nothing to
 * refresh or expire. Only fields this client was actually granted the
 * matching data scope for are ever written; anything else is silently
 * ignored by the SSO (see the `updated` field of the return value).
 */
final class SsoSyncClient
{
    public function __construct(
        private readonly HttpClient $http,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data  Any subset of ['name', 'email', 'cpf', 'phone', 'avatar_url'].
     *                                       `avatar_url` must be a URL the SSO itself can reach — it
     *                                       downloads the image from there and stores it as the user's
     *                                       new avatar, rather than this method uploading the file
     *                                       itself. Pass `avatar_url: null` to clear the avatar.
     * @return string[] The field names the SSO actually applied — a field
     *                   you sent can be missing here if this client wasn't
     *                   granted the matching scope on the SSO.
     *
     * @throws SsoSyncException
     */
    public function updateProfile(SsoAuthenticatable $user, array $data): array
    {
        $response = $this->request('PUT', 'api/sync/users/'.$user->ssoId(), $data);

        return $response['updated'] ?? [];
    }

    /**
     * @throws SsoSyncException If the SSO rejects the request — including
     *                           when this client hasn't been granted the
     *                           "Permitir sincronização de senha" permission.
     */
    public function updatePassword(SsoAuthenticatable $user, string $password): void
    {
        $this->request('PUT', 'api/sync/users/'.$user->ssoId().'/password', ['password' => $password]);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function request(string $method, string $path, array $payload): array
    {
        try {
            $response = $this->http->request($method, $path, [
                'auth' => [config('sso.client_id'), config('sso.api_token')],
                'headers' => ['Accept' => 'application/json'],
                'json' => $payload,
            ]);
        } catch (RequestException $e) {
            throw SsoSyncException::fromRequestException($e);
        }

        return (array) json_decode((string) $response->getBody(), true);
    }
}
