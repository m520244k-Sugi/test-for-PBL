<?php
function h(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function logged_in(): bool { return isset($_SESSION['uid']) && is_numeric($_SESSION['uid']); }
function require_login(): int {
    if (!logged_in()) { header('Location: /login.php'); exit; }
    return (int)$_SESSION['uid'];
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.h(csrf_token()).'">'; }
function check_csrf(): void {
    $submitted = (string)($_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!hash_equals(csrf_token(), $submitted)) {
        http_response_code(403); exit('不正なリクエストです（CSRF）。');
    }
}
function require_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method Not Allowed'); }
    check_csrf();
}
function redirect(string $path): void { header('Location: '.$path, true, 303); exit; }
function valid_enum(string $value, array $allowed): bool { return in_array($value, $allowed, true); }
function current_user(): ?array {
    if (!logged_in()) return null;
    $s = db()->prepare('SELECT id,email,display_name,locality,avatar_path,notify_enabled,is_admin FROM users WHERE id=?');
    $s->execute([(int)$_SESSION['uid']]);
    return $s->fetch() ?: null;
}
function notify_user(int $userId, ?int $postId, string $type, string $message): void {
    $s = db()->prepare('INSERT INTO notifications(user_id,post_id,type,message) SELECT id,?,?,? FROM users WHERE id=? AND notify_enabled=1');
    $s->execute([$postId,$type,$message,$userId]);
}
function render_header(string $pageTitle, bool $includeMap = false): void {
    $user = current_user();
    echo '<!doctype html><html lang="ja"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>'.h($pageTitle).' | キヅキマップ</title>';
    echo '<link rel="stylesheet" href="/assets/style.css">';
    if ($includeMap) {
        echo '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">';
    }
    echo '</head><body><header class="site-header"><a class="logo" href="/index.php">📍 キヅキマップ</a>';
    if ($user) {
        echo '<nav><a href="/index.php">地図</a><a href="/post.php">投稿</a><a href="/profile.php">マイページ</a><a href="/notifications.php">通知</a><a href="/settings.php">設定</a>';
        if ((int)$user['is_admin'] === 1) echo '<a href="/admin.php">管理</a>';
        echo '<form method="post" action="/logout.php" class="inline-form">'.csrf_field().'<button class="nav-button">ログアウト</button></form></nav>';
    } else {
        echo '<nav><a href="/login.php">ログイン</a><a href="/register.php">新規登録</a></nav>';
    }
    echo '</header>';
}
function render_footer(bool $includeMap = false, ?string $pageScript = null): void {
    if ($includeMap) echo '<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>';
    if ($pageScript) echo '<script src="'.h($pageScript).'" defer></script>';
    echo '</body></html>';
}
