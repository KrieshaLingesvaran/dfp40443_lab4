<?php
session_start();

// Display text safely
function escape(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Generate CSRF token
function csrfToken(): string
{
    $_SESSION['csrfToken'] ??= bin2hex(random_bytes(32));
    return $_SESSION['csrfToken'];
}

// Check CSRF token
function isValidToken(string $token): bool
{
    return hash_equals(csrfToken(), $token);
}

// Generate CAPTCHA
function newCaptcha(): string
{
    $first = random_int(1, 9);
    $second = random_int(1, 9);

    $_SESSION['captchaAnswer'] = $first + $second;

    return "$first + $second";
}

// Check CAPTCHA answer
function isCorrectCaptcha(string $answer): bool
{
    $correct = $_SESSION['captchaAnswer'] ?? null;
    unset($_SESSION['captchaAnswer']);

    return $correct !== null && $answer === (string) $correct;
} 
