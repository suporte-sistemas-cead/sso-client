<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SSO server URL
    |--------------------------------------------------------------------------
    |
    | Base URL of the UNIMONTES CEAD SSO server (no trailing slash). The
    | driver appends /oauth/authorize, /oauth/token and /api/user to it.
    |
    */

    'base_url' => env('SSO_BASE_URL', 'https://sso.unimontes.example'),

    /*
    |--------------------------------------------------------------------------
    | Client credentials
    |--------------------------------------------------------------------------
    |
    | The OAuth client ID/secret issued for THIS application by an admin on
    | the SSO's "Aplicações" screen. Keep the secret out of source control.
    |
    */

    'client_id' => env('SSO_CLIENT_ID'),

    'client_secret' => env('SSO_CLIENT_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | API token
    |--------------------------------------------------------------------------
    |
    | A separate credential (not the OAuth client_secret) issued for THIS
    | application on the SSO's "Aplicações" screen, under "Token de API".
    | Used by SsoSyncClient to authenticate server-to-server calls that push
    | local profile/password edits back up to the SSO — see
    | SsoSyncClient::updateProfile() / updatePassword(). Only needed if you
    | actually call those.
    |
    */

    'api_token' => env('SSO_API_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | Redirect URI
    |--------------------------------------------------------------------------
    |
    | Must exactly match one of the redirect URIs registered for this client
    | on the SSO. Defaults to the package's own callback route, which is
    | registered automatically when `routes.enabled` is true below.
    |
    */

    'redirect' => env('SSO_REDIRECT_URI'),

    /*
    |--------------------------------------------------------------------------
    | Local user model
    |--------------------------------------------------------------------------
    |
    | The Eloquent model in THIS application that represents an authenticated
    | user. It must implement
    | \UnimontesCead\SsoClient\Contracts\SsoAuthenticatable.
    |
    */

    'user_model' => env('SSO_USER_MODEL', \App\Models\User::class),

    /*
    |--------------------------------------------------------------------------
    | Built-in login routes
    |--------------------------------------------------------------------------
    |
    | The package can register a ready-made GET {prefix}/redirect and
    | GET {prefix}/callback pair for you. Disable this if you'd rather call
    | Socialite::driver('sso') yourself from your own controller.
    |
    */

    'routes' => [
        'enabled' => env('SSO_ROUTES_ENABLED', true),
        'prefix' => 'auth/sso',
        'redirect_after_login' => '/',
    ],

];
