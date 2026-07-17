<?php

namespace UnimontesCead\SsoClient\Exceptions;

use Exception;
use GuzzleHttp\Exception\RequestException;

/**
 * Thrown by SsoSyncClient when a profile/password sync call to the SSO
 * fails — network failure, invalid client credentials, or the SSO
 * rejecting the payload (e.g. a validation error, or password sync
 * disabled for this client).
 */
class SsoSyncException extends Exception
{
    public static function fromRequestException(RequestException $e): self
    {
        $response = $e->getResponse();
        $status = $response?->getStatusCode();
        $body = $response ? (string) $response->getBody() : null;

        $message = 'Failed to sync with the SSO'.($status ? " (HTTP {$status})" : '').($body ? ": {$body}" : '.');

        return new self($message, previous: $e);
    }
}
