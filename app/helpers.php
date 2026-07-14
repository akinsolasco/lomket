<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$config = require __DIR__ . '/config.php';
$siteData = require __DIR__ . '/data.php';

date_default_timezone_set($config['timezone'] ?? 'Africa/Lagos');

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function site_config(?string $key = null)
{
    global $config;
    return $key === null ? $config : ($config[$key] ?? null);
}

function site_data(?string $key = null)
{
    global $siteData;
    return $key === null ? $siteData : ($siteData[$key] ?? null);
}

function storage_path(string $path = ''): string
{
    $base = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage';
    return $path === '' ? $base : $base . DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR);
}

function ensure_storage_ready(): void
{
    $directories = [storage_path(), storage_path('receipts')];
    foreach ($directories as $directory) {
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
    }

    $file = storage_path('enrollments.json');
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([], JSON_PRETTY_PRINT));
    }
}

function admin_account_path(): string
{
    return storage_path('admin.json');
}

function load_admin_account(): array
{
    ensure_storage_ready();

    $admin = site_config('admin');
    $account = [
        'username' => $admin['username'] ?? 'admin',
        'password_hash' => $admin['password_hash'] ?? '',
        'updated_at' => '',
        'uses_storage' => false,
    ];

    if (is_file(admin_account_path())) {
        $json = file_get_contents(admin_account_path());
        $saved = json_decode($json ?: '{}', true);

        if (is_array($saved)) {
            $account['username'] = trim((string) ($saved['username'] ?? $account['username'])) ?: $account['username'];
            $account['password_hash'] = (string) ($saved['password_hash'] ?? $account['password_hash']);
            $account['updated_at'] = (string) ($saved['updated_at'] ?? '');
            $account['uses_storage'] = !empty($account['password_hash']);
        }
    }

    return $account;
}

function save_admin_account(string $username, string $password): bool
{
    ensure_storage_ready();

    $username = trim($username);
    if ($username === '') {
        return false;
    }

    $payload = json_encode([
        'username' => $username,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'updated_at' => date('c'),
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

    if ($payload === false) {
        return false;
    }

    $file = admin_account_path();
    $temp = $file . '.tmp';
    $handle = fopen($temp, 'wb');

    if ($handle === false) {
        return false;
    }

    $locked = flock($handle, LOCK_EX);
    if ($locked) {
        fwrite($handle, $payload);
        fflush($handle);
        flock($handle, LOCK_UN);
    }

    fclose($handle);

    return $locked && rename($temp, $file);
}

function current_admin_username(): string
{
    return load_admin_account()['username'] ?? 'admin';
}

function admin_uses_default_password(): bool
{
    $admin = site_config('admin');
    $account = load_admin_account();

    return empty($account['uses_storage']) && ($admin['password'] ?? '') === 'change-this-password';
}

function load_enrollments(): array
{
    ensure_storage_ready();
    $json = file_get_contents(storage_path('enrollments.json'));
    $records = json_decode($json ?: '[]', true);
    return is_array($records) ? $records : [];
}

function save_enrollments(array $records): bool
{
    ensure_storage_ready();
    $file = storage_path('enrollments.json');
    $payload = json_encode(array_values($records), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

    if ($payload === false) {
        return false;
    }

    $temp = $file . '.tmp';
    $handle = fopen($temp, 'wb');

    if ($handle === false) {
        return false;
    }

    $locked = flock($handle, LOCK_EX);
    if ($locked) {
        fwrite($handle, $payload);
        fflush($handle);
        flock($handle, LOCK_UN);
    }

    fclose($handle);

    return $locked && rename($temp, $file);
}

function find_enrollment(string $id): ?array
{
    foreach (load_enrollments() as $record) {
        if (($record['id'] ?? '') === $id) {
            return $record;
        }
    }

    return null;
}

function course_by_slug(string $slug): ?array
{
    foreach (site_data('courses') as $course) {
        if (($course['slug'] ?? '') === $slug) {
            return $course;
        }
    }

    return null;
}

function generate_tracking_id(): string
{
    return 'LOM-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

function redirect_to(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash_set(string $key, $value): void
{
    $_SESSION['flash'][$key] = $value;
}

function flash_get(string $key, $default = null)
{
    $value = $_SESSION['flash'][$key] ?? $default;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_is_valid(?string $token): bool
{
    return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function admin_is_logged_in(): bool
{
    return !empty($_SESSION['admin_logged_in']);
}

function require_admin(): void
{
    if (!admin_is_logged_in()) {
        redirect_to('admin.php');
    }
}

function verify_admin_credentials(string $username, string $password): bool
{
    $admin = site_config('admin');
    $account = load_admin_account();

    if (!hash_equals($account['username'] ?? ($admin['username'] ?? ''), $username)) {
        return false;
    }

    if (!empty($account['password_hash']) && password_get_info($account['password_hash'])['algo'] !== 0) {
        return password_verify($password, $account['password_hash']);
    }

    return hash_equals($admin['password'] ?? '', $password);
}

function whatsapp_link(string $message = ''): string
{
    $contact = site_config('contact');
    $phone = preg_replace('/\D+/', '', $contact['whatsapp'] ?? $contact['phone_primary'] ?? '');
    return 'https://wa.me/' . $phone . ($message !== '' ? '?text=' . rawurlencode($message) : '');
}

function absolute_url(string $path = ''): string
{
    $configured = trim((string) (site_config('site_url') ?? ''));
    $isPlaceholder = $configured === '' || str_contains($configured, 'your-subdomain.example.com');

    if (!$isPlaceholder) {
        return rtrim($configured, '/') . '/' . ltrim($path, '/');
    }

    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';

    return $scheme . '://' . $host . '/' . ltrim($path, '/');
}

function email_notifications_enabled(): bool
{
    $email = site_config('email');
    return !empty($email['enabled']);
}

function send_site_email(string $to, string $subject, string $body): bool
{
    if (!email_notifications_enabled() || trim($to) === '') {
        return false;
    }

    $email = site_config('email');
    $fromEmail = trim((string) ($email['from_email'] ?? ''));
    $fromName = trim((string) ($email['from_name'] ?? site_config('site_name')));

    if ($fromEmail === '') {
        return false;
    }

    $headers = [
        'From: ' . $fromName . ' <' . $fromEmail . '>',
        'Reply-To: ' . $fromEmail,
        'Content-Type: text/plain; charset=UTF-8',
    ];

    return @mail($to, $subject, $body, implode("\r\n", $headers));
}

function notify_new_enrollment(array $record): void
{
    if (!email_notifications_enabled()) {
        return;
    }

    $email = site_config('email');
    $statusLink = absolute_url('confirmation.php?id=' . rawurlencode((string) ($record['id'] ?? '')));

    if (!empty($email['send_admin_notice'])) {
        $adminBody = "New Lomket registration received.\n\n"
            . 'Tracking ID: ' . ($record['id'] ?? '') . "\n"
            . 'Student: ' . ($record['full_name'] ?? '') . "\n"
            . 'Phone: ' . ($record['phone'] ?? '') . "\n"
            . 'Email: ' . ($record['email'] ?? '') . "\n"
            . 'Course: ' . ($record['course_title'] ?? '') . "\n"
            . 'Learning mode: ' . ($record['learning_mode'] ?? '') . "\n"
            . 'Amount paid: ' . ($record['amount_paid'] ?? '') . "\n\n"
            . 'Review this registration in the admin dashboard.';

        send_site_email((string) ($email['admin_email'] ?? ''), 'New Lomket registration: ' . ($record['id'] ?? ''), $adminBody);
    }

    if (!empty($email['send_student_receipt'])) {
        $studentBody = "Hello " . ($record['full_name'] ?? 'student') . ",\n\n"
            . "Your Lomket registration and transfer receipt have been received.\n\n"
            . 'Tracking ID: ' . ($record['id'] ?? '') . "\n"
            . 'Course: ' . ($record['course_title'] ?? '') . "\n"
            . 'Current status: ' . ($record['status'] ?? 'Pending confirmation') . "\n\n"
            . 'Check your status here: ' . $statusLink . "\n\n"
            . 'Lomket will contact you after payment confirmation.';

        send_site_email((string) ($record['email'] ?? ''), 'Lomket registration received: ' . ($record['id'] ?? ''), $studentBody);
    }
}

function notify_status_update(array $record): void
{
    if (!email_notifications_enabled()) {
        return;
    }

    $email = site_config('email');
    if (empty($email['send_status_update'])) {
        return;
    }

    $body = "Hello " . ($record['full_name'] ?? 'student') . ",\n\n"
        . 'Your Lomket registration status has been updated.' . "\n\n"
        . 'Tracking ID: ' . ($record['id'] ?? '') . "\n"
        . 'Status: ' . ($record['status'] ?? '') . "\n"
        . 'Course: ' . ($record['course_title'] ?? '') . "\n";

    if (!empty($record['admin_note'])) {
        $body .= "\nAdmin note:\n" . $record['admin_note'] . "\n";
    }

    if (!empty($record['class_details'])) {
        $body .= "\nClass details:\n" . $record['class_details'] . "\n";
    }

    if (!empty($record['zoom_link'])) {
        $body .= "\nZoom link: " . $record['zoom_link'] . "\n";
    }

    $body .= "\nCheck your status here: " . absolute_url('confirmation.php?id=' . rawurlencode((string) ($record['id'] ?? '')));

    send_site_email((string) ($record['email'] ?? ''), 'Lomket registration update: ' . ($record['id'] ?? ''), $body);
}
