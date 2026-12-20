<?php
require_once __DIR__ . '/../app/helpers.php';

render_header('マイページ', false, 'profile.css');
render_app_layout_start('profile');
?>
  <h1 class="page-title">マイページ</h1>

  <div class="profile-page">
    <section class="content-card" aria-label="プロフィール">
      <div class="profile-overview">
        <div class="profile-avatar" aria-hidden="true">花</div>
        <div class="profile-identity">
          <h2>高橋 花子</h2>
          <p>所在地：松山市</p>
          <p class="form-help">自宅の住所は登録しないでください。</p>
        </div>
      </div>

      <div class="profile-stats" aria-label="活動状況">
        <div class="profile-stat"><strong>2</strong><span>投稿</span></div>
        <div class="profile-stat"><strong>28</strong><span>ありがとう</span></div>
        <div class="profile-stat"><strong>2</strong><span>解決に貢献</span></div>
      </div>
    </section>

    <section class="content-card profile-edit-card">
      <details>
        <summary>プロフィールを編集する</summary>
        <form class="profile-edit-form">
          <label class="form-field">
            <span class="field-label">表示名</span>
            <input type="text" maxlength="80" value="高橋 花子">
          </label>
          <label class="form-field">
            <span class="field-label">所在地（市区町村など）</span>
            <input type="text" maxlength="100" value="松山市">
          </label>
          <label class="form-field">
            <span class="field-label">プロフィール画像 <span class="optional">任意・5MB以下</span></span>
            <input type="file" accept="image/jpeg,image/png,image/webp">
          </label>
          <div class="form-actions">
            <button class="button button-primary" type="button">保存する</button>
          </div>
        </form>
      </details>
    </section>

    <section class="content-card profile-posts-card" aria-labelledby="profile-posts-title">
      <h2 id="profile-posts-title" class="profile-section-title">投稿一覧</h2>
      <nav class="profile-tabs" aria-label="投稿の種類">
        <a class="is-current" href="?tab=posts" aria-current="page">投稿済み</a>
        <a href="?tab=likes">いいね</a>
        <a href="?tab=saves">保存</a>
      </nav>

      <div class="profile-post-list">
        <a class="profile-post-link" href="detail.php?id=1">
          <article class="profile-post">
            <div class="profile-post-heading">
              <h3>歩道のタイルが破損</h3>
              <span class="profile-status">対応中</span>
            </div>
            <p class="profile-post-meta">歩道・タイル破損 ・ 松山市 ・ 2026年12月18日</p>
          </article>
        </a>

        <a class="profile-post-link" href="detail.php?id=2">
          <article class="profile-post">
            <div class="profile-post-heading">
              <h3>公園の照明が点灯していない</h3>
              <span class="profile-status is-resolved">対応済</span>
            </div>
            <p class="profile-post-meta">街灯・設備故障 ・ 松山市 ・ 2026年12月12日</p>
          </article>
        </a>
      </div>
    </section>
  </div>
<?php
render_app_layout_end();
render_mobile_nav('profile');
render_footer();
