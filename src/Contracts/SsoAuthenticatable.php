<?php

namespace UnimontesCead\SsoClient\Contracts;

use UnimontesCead\SsoClient\SsoUser;

/**
 * Implemented by this application's own Eloquent User model so the package
 * knows how to turn data received from the SSO into a local, persisted user.
 */
interface SsoAuthenticatable
{
    /**
     * Find or create the local user matching the given SSO identity, and
     * sync whatever fields this application cares about. Called on every
     * successful login, so implementations should be idempotent (typically
     * an `updateOrCreate()` keyed on `$ssoUser->id`).
     */
    public static function fromSsoData(SsoUser $ssoUser): static;

    /**
     * This user's identity on the SSO — the same value as the SSO's
     * `$ssoUser->id` this local user was created from, typically returning
     * a `sso_id` column. Used by SsoSyncClient to address the right SSO user
     * when pushing profile/password updates back (see
     * SsoSyncClient::updateProfile() / updatePassword()).
     */
    public function ssoId(): string;
}
