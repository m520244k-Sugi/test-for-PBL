<?php
require_once __DIR__ . '/../app/helpers.php';

$notifications = [
    [
        'message' => 'あなたの投稿に「ありがとう」が届きました。',
        'date' => '2026年12月20日 10:42',
        'post_id' => 1,
        'unread' => true,
        'type' => 'thanks',
    ],
    [
        'message' => 'あなたの投稿に新しいコメントがつきました。',
        'date' => '2026年12月20日 09:18',
        'post_id' => 1,
        'unread' => true,
        'type' => 'comment',
    ],
    [
        'message' => '投稿「公園の照明が点灯していない」が対応済みになりました。',
        'date' => '2026年12月19日 16:05',
        'post_id' => 2,
        'unread' => false,
        'type' => 'resolved',
    ],
    [
        'message' => 'あなたの投稿に「ありがとう」が届きました。',
        'date' => '2026年12月18日 13:27',
        'post_id' => 2,
        'unread' => false,
        'type' => 'thanks',
    ],
];

render_header('通知', false, 'notifications.css');
render_app_layout_start('');
?>
  <div class="notifications-heading">
    <div>
      <h1 class="page-title">通知</h1>
      <p class="notifications-subtitle">あなたの投稿に関するお知らせ</p>
    </div>
    <button class="button mark-read-button" type="button">すべて既読にする</button>
  </div>

  <section class="content-card notifications-card" aria-label="通知一覧">
    <?php if (!$notifications): ?>
      <p class="notifications-empty">通知はありません。</p>
    <?php else: ?>
      <div class="notification-list">
        <?php foreach ($notifications as $notification): ?>
          <article class="notification-item<?= $notification['unread'] ? ' is-unread' : '' ?>">
            <span class="notification-icon notification-icon-<?= h($notification['type']) ?>" aria-hidden="true">
              <?php if ($notification['type'] === 'thanks'): ?>♥<?php elseif ($notification['type'] === 'comment'): ?>…<?php else: ?>✓<?php endif; ?>
            </span>
            <div class="notification-content">
              <p class="notification-message"><?= h($notification['message']) ?></p>
              <time class="notification-date"><?= h($notification['date']) ?></time>
              <?php if ($notification['post_id']): ?>
                <a class="notification-link" href="detail.php?id=<?= (int)$notification['post_id'] ?>">投稿を見る <span aria-hidden="true">→</span></a>
              <?php endif; ?>
            </div>
            <?php if ($notification['unread']): ?>
              <span class="unread-indicator" aria-label="未読"></span>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
<?php
render_app_layout_end();
render_mobile_nav('');
render_footer();
