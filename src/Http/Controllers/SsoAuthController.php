<?php

namespace UnimontesCead\SsoClient\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use RuntimeException;
use UnimontesCead\SsoClient\Contracts\SsoAuthenticatable;
use UnimontesCead\SsoClient\SsoUser;

/**
 * Optional, ready-to-use redirect/callback/logout trio. Registered
 * automatically when config('sso.routes.enabled') is true — see
 * routes/web.php. Skip this entirely and drive Socialite::driver('sso')
 * yourself if you need a different flow (e.g. also fetching/storing offline
 * data, custom onboarding, API-only clients, ...).
 */
class SsoAuthController
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('sso')->redirect();
    }

    public function callback(): RedirectResponse
    {
        /** @var SsoUser $ssoUser */
        $ssoUser = Socialite::driver('sso')->user();

        $userModel = config('sso.user_model');

        if (! is_subclass_of($userModel, SsoAuthenticatable::class)) {
            throw new RuntimeException(
                "config('sso.user_model') [{$userModel}] must implement ".SsoAuthenticatable::class,
            );
        }

        $user = $userModel::fromSsoData($ssoUser);

        Auth::login($user, remember: true);

        return redirect()->to(config('sso.routes.redirect_after_login', '/'));
    }

    /**
     * Ends the local session, then hands off to the SSO's own single-logout
     * endpoint so the SSO's session ends too — otherwise the SSO would keep
     * silently vouching for the user on their next "entrar com o SSO"
     * anywhere, defeating the point of logging out. This does not (and,
     * without a back-channel-logout protocol, cannot) force-close sessions
     * already open in OTHER client apps; it only makes sure the SSO stops
     * being able to re-authenticate the user without fresh credentials.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $ssoLogoutUrl = rtrim((string) config('sso.base_url'), '/').'/oauth/logout/'.config('sso.client_id');

        return redirect()->away($ssoLogoutUrl);
    }
}
