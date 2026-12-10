<?php
/**
 * php/crypto.php - hashing and encryption.
 * HASHING (one way - things we only COMPARE: passwords, security answers, OTPs): bcrypt, cost 12.
 * ENCRYPTION (two way - data we must SHOW again: the contact number): AES-256-GCM, new random IV each time.
 */
declare(strict_types=1);

const CIPHER = 'aes-256-gcm';

function enc_key(): string
{
    $key = base64_decode((string)app_config('enc_key', ''), true);
    if ($key === false || strlen($key) !== 32) {
        fail_page('The system is not configured yet.', 503, 'enc_key in config.php must be base64 of exactly 32 random bytes');
    }
    return $key;
}

/** plain text -> base64( iv . tag . ciphertext ) */
function encrypt_field(string $plain): string
{
    $iv  = random_bytes(12);
    $tag = '';
    $ct  = openssl_encrypt($plain, CIPHER, enc_key(), OPENSSL_RAW_DATA, $iv, $tag, '', 16);
    if ($ct === false) {
        throw new RuntimeException('encryption failed');
    }
    return base64_encode($iv . $tag . $ct);
}

/** Returns the plain text, or null if the value was changed or the key is wrong. */
function decrypt_field(?string $stored): ?string
{
    if ($stored === null || $stored === '') {
        return null;
    }
    $raw = base64_decode($stored, true);
    if ($raw === false || strlen($raw) < 29) {
        return null;
    }
    $plain = openssl_decrypt(substr($raw, 28), CIPHER, enc_key(), OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16));
    return $plain === false ? null : $plain;
}

function hash_secret(string $plain): string
{
    return password_hash($plain, PASSWORD_BCRYPT, ['cost' => 12]);
}

/** Fake hash used when the username does not exist, so the response TIME looks the same. */
function dummy_hash(): string
{
    static $h = null;
    return $h ??= password_hash('not-a-real-password', PASSWORD_BCRYPT, ['cost' => 12]);
}

/** Security answers are lowercased and trimmed first, so "Bantay" and "bantay" match. */
function normalize_answer(string $answer): string
{
    return mb_strtolower(trim($answer));
}
