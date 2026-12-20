<?php
function h(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function render_header(string $pageTitle, bool $includeMap = false, ?string $pageStylesheet = null): void {
    echo '<!doctype html><html lang="ja"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>'.h($pageTitle).' | キヅキマップ</title>';
    echo '<link rel="stylesheet" href="../assets/style.css">';
    if ($pageStylesheet !== null) {
        echo '<link rel="stylesheet" href="../assets/'.h($pageStylesheet).'">';
    }
    if ($includeMap) {
        echo '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">';
    }
    echo '</head><body>';
    echo '<header class="site-header">';
    echo '<a class="header-action settings-action" href="settings.php" aria-label="設定">';
    echo '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h10M18 7h2M4 17h2M10 17h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/></svg>';
    echo '</a>';
    echo '<a class="site-title" href="index.php"><img class="site-logo" src="../assets/images/logo.png" alt=""><span>キヅキマップ</span></a>';
    echo '<a class="header-action" href="notifications.php" aria-label="通知">';
    echo '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-2 7-2 9h16c0-2-2-2-2-9Z"/><path d="M10 21h4"/></svg>';
    echo '</a>';
    echo '</header>';
}

function main_nav_items(): array {
    return [
        ['page' => 'map', 'href' => 'index.php', 'label' => '地図', 'icon' => '▦'],
        ['page' => 'post', 'href' => 'post.php', 'label' => '投稿', 'icon' => '＋'],
        ['page' => 'profile', 'href' => 'profile.php', 'label' => 'マイページ', 'icon' => null],
    ];
}

function render_main_nav_links(string $currentPage, bool $mobile = false): void {
    $linkClass = $mobile ? 'mobile-nav-link' : 'nav-link';
    $iconClass = $mobile ? 'mobile-nav-icon' : 'nav-icon';

    foreach (main_nav_items() as $item) {
        $isCurrent = $item['page'] === $currentPage;
        echo '<a class="'. $linkClass . ($isCurrent ? ' is-current' : '') .'" href="'.h($item['href']).'"';
        if ($isCurrent) echo ' aria-current="page"';
        echo '>';

        if ($item['page'] === 'profile') {
            echo '<svg class="'. $iconClass .' person-icon" viewBox="0 0 24 24" aria-hidden="true">';
            echo '<circle cx="12" cy="8" r="3"/><path d="M5.5 20c.6-4.2 2.8-6.3 6.5-6.3s5.9 2.1 6.5 6.3"/>';
            echo '</svg>';
        } else {
            echo '<span class="'. $iconClass .'" aria-hidden="true">'.h($item['icon']).'</span>';
        }

        echo '<span>'.h($item['label']).'</span></a>';
    }
}

function render_sidebar_nav(string $currentPage): void {
    echo '<nav class="sidebar" aria-label="メインメニュー">';
    render_main_nav_links($currentPage);
    echo '</nav>';
}

function render_mobile_nav(string $currentPage): void {
    echo '<nav class="mobile-nav" aria-label="メインメニュー">';
    render_main_nav_links($currentPage, true);
    echo '</nav>';
}

function render_app_layout_start(string $currentPage): void {
    echo '<div class="app-layout">';
    render_sidebar_nav($currentPage);
    echo '<main class="main-content">';
}

function render_app_layout_end(): void {
    echo '</main></div>';
}

function render_footer(bool $includeMap = false, ?string $pageScript = null): void {
    if ($includeMap) {
        echo '<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>';
    }
    if ($pageScript !== null) {
        echo '<script src="'.h($pageScript).'" defer></script>';
    }
    echo '</body></html>';
}
