<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare('SELECT id, name, email, role, created_at FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function is_admin(): bool
{
    $user = current_user();
    return $user && $user['role'] === 'admin';
}

function require_auth(): void
{
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void
{
    if (!is_admin()) {
        header('Location: account.php');
        exit;
    }
}

function active_link(string $page, string $current): string
{
    return $page === $current ? 'active' : '';
}

function rating_options(int $selected = 0): string
{
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $checked = $selected === $i ? 'checked' : '';
        $html .= '<label class="rating-chip"><input type="radio" name="__NAME__" value="' . $i . '" ' . $checked . ' required><span>' . $i . '</span></label>';
    }
    return $html;
}

function get_user_response_count(int $userId): int
{
    $stmt = db()->prepare('SELECT COUNT(*) FROM survey_responses WHERE user_id = ?');
    $stmt->execute([$userId]);
    return (int)$stmt->fetchColumn();
}
