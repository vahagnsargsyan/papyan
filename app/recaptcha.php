<?php

declare(strict_types=1);

if (!defined('COMMUNITY_APP')) {
    http_response_code(404);
    exit;
}

/** Fail closed; never log tokens, response bodies, credentials or transport messages. */
function verify_recaptcha(string $token): bool
{
    if ($token === '' || strlen($token) > 8192
        || preg_match('/\A[\x21-\x7E]+\z/D', $token) !== 1) {
        return false;
    }
    if (!form_configuration_ready()) {
        error_log('Participation: recaptcha configuration unavailable.');
        return false;
    }

    $recaptcha = app_config()['recaptcha'];
    $handle = null;
    try {
        $handle = curl_init('https://www.google.com/recaptcha/api/siteverify');
        if ($handle === false) {
            error_log('Participation: recaptcha transport failed.');
            return false;
        }
        $body = '';
        $optionsSet = curl_setopt_array($handle, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'secret' => $recaptcha['secret_key'],
                'response' => $token,
            ], '', '&', PHP_QUERY_RFC3986),
            CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_MAXREDIRS => 0,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_WRITEFUNCTION => static function ($curl, string $chunk) use (&$body): int {
                if (strlen($body) + strlen($chunk) > 16 * 1024) {
                    return 0;
                }
                $body .= $chunk;
                return strlen($chunk);
            },
        ]);
        if (!$optionsSet || curl_exec($handle) === false
            || curl_getinfo($handle, CURLINFO_HTTP_CODE) !== 200) {
            error_log('Participation: recaptcha transport failed.');
            return false;
        }
        $result = json_decode($body, true, 32);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($result)
            || ($result['success'] ?? null) !== true
            || !is_string($result['hostname'] ?? null) || $result['hostname'] === ''
            || !in_array($result['hostname'], $recaptcha['allowed_hostnames'], true)) {
            error_log('Participation: recaptcha verification rejected.');
            return false;
        }
        return true;
    } catch (Throwable $exception) {
        error_log('Participation: recaptcha verification failed.');
        return false;
    } finally {
        if ($handle !== null && $handle !== false) {
            curl_close($handle);
        }
    }
}
