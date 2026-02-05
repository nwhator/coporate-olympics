<?php
declare(strict_types=1);

session_start();
require __DIR__ . '/config.php';

function redirect_with_status(string $status): never
{
    header('Location: index.php?status=' . rawurlencode($status) . '#register');
    exit;
}

function safe_header_value(string $value): string
{
    // Prevent header injection: strip CR/LF.
    $value = str_replace(["\r", "\n"], ' ', $value);
    return trim($value);
}

function send_email(string $to, string $subject, string $body, array $headers): bool
{
    $transport = defined('MAIL_TRANSPORT') ? (string)MAIL_TRANSPORT : 'mail';

    if ($transport === 'log') {
        $path = defined('MAIL_LOG_PATH') ? (string)MAIL_LOG_PATH : (__DIR__ . '/storage/mail.log');
        $dir = dirname($path);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        $entry = [];
        $entry[] = '---- ' . gmdate('Y-m-d H:i:s') . ' UTC ----';
        $entry[] = 'TO: ' . $to;
        $entry[] = 'SUBJECT: ' . $subject;
        $entry[] = 'HEADERS:';
        $entry[] = implode("\n", $headers);
        $entry[] = 'BODY:';
        $entry[] = $body;
        $entry[] = "";

        return @file_put_contents($path, implode("\n", $entry), FILE_APPEND | LOCK_EX) !== false;
    }

    return @mail($to, $subject, $body, implode("\r\n", $headers));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_with_status('invalid');
}

// Basic bot trap
$honeypot = isset($_POST['website']) ? (string)$_POST['website'] : '';
if (trim($honeypot) !== '') {
    redirect_with_status('ok'); // act like success to bots
}

// Rate limit (session-based)
$now = time();
$last = isset($_SESSION['last_submit_ts']) ? (int)$_SESSION['last_submit_ts'] : 0;
if ($last > 0 && ($now - $last) < MIN_SECONDS_BETWEEN_SUBMITS) {
    redirect_with_status('rate');
}

// CSRF
$csrf = isset($_POST['csrf_token']) ? (string)$_POST['csrf_token'] : '';
$expected = isset($_SESSION['csrf_token']) ? (string)$_SESSION['csrf_token'] : '';
if ($csrf === '' || $expected === '' || !hash_equals($expected, $csrf)) {
    redirect_with_status('invalid');
}

$name = trim((string)filter_input(INPUT_POST, 'name', FILTER_UNSAFE_RAW));
$email = trim((string)filter_input(INPUT_POST, 'email', FILTER_UNSAFE_RAW));
$phone = trim((string)filter_input(INPUT_POST, 'phone', FILTER_UNSAFE_RAW));
$company = trim((string)filter_input(INPUT_POST, 'company', FILTER_UNSAFE_RAW));
$teamSize = trim((string)filter_input(INPUT_POST, 'team_size', FILTER_UNSAFE_RAW));
$sport = trim((string)filter_input(INPUT_POST, 'sport', FILTER_UNSAFE_RAW));
$message = trim((string)filter_input(INPUT_POST, 'message', FILTER_UNSAFE_RAW));

if ($name === '' || $company === '' || $teamSize === '' || $sport === '') {
    redirect_with_status('invalid');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect_with_status('invalid');
}

// Length limits (server-side)
$name = mb_substr($name, 0, 80);
$email = mb_substr($email, 0, 120);
$phone = mb_substr($phone, 0, 40);
$company = mb_substr($company, 0, 120);
$teamSize = mb_substr($teamSize, 0, 40);
$sport = mb_substr($sport, 0, 80);
$message = mb_substr($message, 0, 1000);

$cleanName = safe_header_value($name);
$cleanEmail = safe_header_value($email);

$adminSubject = safe_header_value('New Corporate Olympics registration: ' . $cleanName);

$adminBodyLines = [
    'New registration interest received:',
    '',
    'Name: ' . $name,
    'Email: ' . $email,
    'Phone: ' . ($phone !== '' ? $phone : '(none)'),
    'Company: ' . $company,
    'Team size: ' . $teamSize,
    'Primary interest: ' . $sport,
    '',
    'Message:',
    ($message !== '' ? $message : '(none)'),
    '',
    'Submitted at (UTC): ' . gmdate('Y-m-d H:i:s'),
    'IP: ' . (isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : '(unknown)'),
];
$adminBody = implode("\n", $adminBodyLines);

$headers = [];
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-Type: text/plain; charset=UTF-8';
$headers[] = 'From: ' . safe_header_value(SITE_NAME) . ' <' . safe_header_value(FROM_EMAIL) . '>';
$headers[] = 'Reply-To: ' . $cleanName . ' <' . $cleanEmail . '>';

$adminOk = send_email(ADMIN_EMAIL, $adminSubject, $adminBody, $headers);

$userSubject = safe_header_value('You’re registered for updates — ' . SITE_NAME);
$userBodyLines = [
    'Hi ' . $name . ',',
    '',
    'Thanks for registering your interest in ' . SITE_NAME . '.',
    'We’ll reach out with the next event details and registration steps.',
    '',
    'Your details:',
    '- Company: ' . $company,
    '- Team size: ' . $teamSize,
    '- Primary interest: ' . $sport,
];
if ($message !== '') {
    $userBodyLines[] = '';
    $userBodyLines[] = 'Your message:';
    $userBodyLines[] = $message;
}
$userBodyLines[] = '';
$userBodyLines[] = '— ' . SITE_NAME;
$userBody = implode("\n", $userBodyLines);

$userHeaders = [];
$userHeaders[] = 'MIME-Version: 1.0';
$userHeaders[] = 'Content-Type: text/plain; charset=UTF-8';
$userHeaders[] = 'From: ' . safe_header_value(SITE_NAME) . ' <' . safe_header_value(FROM_EMAIL) . '>';

$userOk = send_email($cleanEmail, $userSubject, $userBody, $userHeaders);

$_SESSION['last_submit_ts'] = $now;

if ($adminOk && $userOk) {
    // Rotate CSRF token after successful submission.
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    redirect_with_status('ok');
}

redirect_with_status('error');
