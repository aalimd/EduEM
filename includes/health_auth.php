<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Shared helpers for health-check authentication.
 * Tokens must be supplied via headers, never the query string.
 */

function getAuthorizationHeaderValue()
{
    $authorization = trim((string) ($_SERVER['HTTP_AUTHORIZATION'] ?? ''));
    if ($authorization !== '') {
        return $authorization;
    }

    if (function_exists('getallheaders')) {
        foreach ((array) getallheaders() as $name => $value) {
            if (strcasecmp((string) $name, 'Authorization') === 0) {
                return trim((string) $value);
            }
        }
    }

    if (function_exists('apache_request_headers')) {
        foreach ((array) apache_request_headers() as $name => $value) {
            if (strcasecmp((string) $name, 'Authorization') === 0) {
                return trim((string) $value);
            }
        }
    }

    return '';
}

function extractBearerToken($authorizationHeader)
{
    $authorizationHeader = trim((string) $authorizationHeader);
    if ($authorizationHeader === '') {
        return '';
    }

    if (preg_match('/^Bearer\s+(.+)$/i', $authorizationHeader, $matches)) {
        return trim((string) $matches[1]);
    }

    return '';
}

function getHealthRequestToken(array $customHeaderKeys = [])
{
    $queryToken = trim((string) ($_GET['token'] ?? ''));
    if ($queryToken !== '') {
        return [
            'token' => '',
            'query_token_supplied' => true,
        ];
    }

    $bearerToken = extractBearerToken(getAuthorizationHeaderValue());
    if ($bearerToken !== '') {
        return [
            'token' => $bearerToken,
            'query_token_supplied' => false,
        ];
    }

    foreach ($customHeaderKeys as $headerKey) {
        $value = trim((string) ($_SERVER[$headerKey] ?? ''));
        if ($value !== '') {
            return [
                'token' => $value,
                'query_token_supplied' => false,
            ];
        }
    }

    return [
        'token' => '',
        'query_token_supplied' => false,
    ];
}

function validateHealthRequestToken($expectedToken, array $customHeaderKeys = [])
{
    $tokenData = getHealthRequestToken($customHeaderKeys);
    $providedToken = (string) ($tokenData['token'] ?? '');

    $tokenData['valid'] = $expectedToken !== ''
        && $providedToken !== ''
        && hash_equals((string) $expectedToken, $providedToken);

    return $tokenData;
}
