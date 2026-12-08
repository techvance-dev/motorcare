<?php

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return rtrim((string) config('base_url'), '/') . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

function pull_flash(): array
{
    $items = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);

    return $items;
}

function with_old(array $data): void
{
    $_SESSION['_old'] = $data;
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old_now'][$key] ?? $default;
}

function with_errors(array $errors): void
{
    $_SESSION['_errors'] = $errors;
}

function error_for(string $key): ?string
{
    return $_SESSION['_errors_now'][$key] ?? null;
}

function has_error(string $key): string
{
    return isset($_SESSION['_errors_now'][$key]) ? ' is-invalid' : '';
}

function error_html(string $key): string
{
    $msg = error_for($key);

    return $msg ? '<div class="invalid-feedback">' . e($msg) . '</div>' : '';
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function format_km(int|float|null $km): string
{
    return number_format((float) $km, 0, ',', '.') . ' km';
}

function format_rupiah(int|float|string|null $value): string
{
    if ($value === null || $value === '') {
        return '-';
    }

    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}

function format_date(?string $date): string
{
    if (!$date) {
        return '-';
    }
    $ts = strtotime($date);

    return $ts ? date('d/m/Y', $ts) : '-';
}

function format_datetime(?string $date): string
{
    if (!$date) {
        return '-';
    }
    $ts = strtotime($date);

    return $ts ? date('d/m/Y H:i', $ts) : '-';
}

function status_badge(string $status): string
{
    $map = [
        'ok'         => ['success', 'Aman'],
        'warning'    => ['warning text-dark', 'Mendekati jadwal'],
        'overdue'    => ['danger', 'Terlambat'],
        'no_history' => ['secondary', 'Belum ada riwayat'],
        'inactive'   => ['light text-dark border', 'Tidak aktif'],
    ];
    [$class, $label] = $map[$status] ?? ['secondary', $status];

    return '<span class="badge bg-' . $class . '">' . e($label) . '</span>';
}
