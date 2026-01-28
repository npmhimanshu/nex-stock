<?php
function is_post(): bool {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

function e($str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
