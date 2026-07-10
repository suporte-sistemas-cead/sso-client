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
}
