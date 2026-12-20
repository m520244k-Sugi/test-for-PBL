<?php
require_once __DIR__ . '/../app/helpers.php';

$blockedUsers = ['田中 はなこ', '山本 けん'];

render_header('設定', false, 'settings.css');
render_app_layout_start('');
?>
  <h1 class="page-title">設定</h1>

  <section class="content-card settings-section" aria-labelledby="notification-settings-title">
    <div class="settings-section-heading">
      <span class="settings-section-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M18 9a6 6 0 0 0-12 0c0 7-2 7-2 9h16c0-2-2-2-2-9Z"/><path d="M10 21h4"/></svg></span>
      <div>
        <h2 id="notification-settings-title">通知</h2>
        <p>アプリ内で受け取る通知を設定できます。</p>
      </div>
    </div>
    <label class="settings-toggle-row">
      <span class="settings-toggle-copy">
        <strong>アプリ内通知を受け取る</strong>
        <span>投稿へのコメントや対応状況をお知らせします。</span>
      </span>
      <input type="checkbox" checked aria-label="アプリ内通知を受け取る">
    </label>
    <button class="settings-button" type="button">設定を保存</button>
  </section>

  <section class="content-card settings-section" aria-labelledby="blocked-users-title">
    <div class="settings-section-heading">
      <span class="settings-section-icon" aria-hidden="true">⊘</span>
      <div>
        <h2 id="blocked-users-title">ブロックリスト</h2>
        <p>ブロックしたユーザーを確認できます。</p>
      </div>
    </div>
    <?php if (!$blockedUsers): ?>
      <p class="settings-empty">ブロック中のユーザーはいません。</p>
    <?php else: ?>
      <ul class="blocked-user-list">
        <?php foreach ($blockedUsers as $name): ?>
          <li class="blocked-user-row">
            <span class="blocked-user-avatar" aria-hidden="true"><?= h(mb_substr($name, 0, 1)) ?></span>
            <span class="blocked-user-name"><?= h($name) ?></span>
            <button class="settings-button secondary" type="button">解除</button>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>

  <section class="content-card settings-section about-section" aria-labelledby="about-title">
    <div class="settings-section-heading">
      <span class="settings-section-icon" aria-hidden="true">ⓘ</span>
      <div>
        <h2 id="about-title">キヅキマップについて</h2>
      </div>
    </div>
    <p class="about-description">地域で見つけた問題や気づきを地図上で共有するためのWebアプリです。投稿は公開範囲の利用者に共有されます。現実の危険、事故、事件への対応を保証するものではありません。</p>
  </section>
<?php
render_app_layout_end();
render_mobile_nav('');
render_footer();
