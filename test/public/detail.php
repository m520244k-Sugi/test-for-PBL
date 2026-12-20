<?php
require_once __DIR__ . '/../app/helpers.php';

$posts = [
    1 => [
        'title' => '歩道のタイルが破損',
        'issue' => '歩道・タイル破損',
        'severity' => '中',
        'status' => '対応中',
        'location' => '松山市・大街道付近',
        'date' => '2026年12月18日',
        'body' => '歩道のタイルが一部割れていて、通行するときにつまずきそうになりました。通行する方は足元にお気をつけください。',
        'likes' => 8,
        'comments' => [
            ['name' => '佐藤 太郎', 'date' => '2026年12月19日 10:30', 'body' => '情報ありがとうございます。近くを通るときに気をつけます。'],
            ['name' => '山本 次郎', 'date' => '2026年12月19日 14:15', 'body' => '市の窓口にも連絡してみます。'],
        ],
    ],
    2 => [
        'title' => '公園の照明が点灯していない',
        'issue' => '街灯・設備故障',
        'severity' => '低',
        'status' => '対応済',
        'location' => '松山市・城山公園',
        'date' => '2026年12月12日',
        'body' => '公園の通路にある照明が点灯していませんでした。現在は修理され、点灯することを確認しています。',
        'likes' => 5,
        'comments' => [
            ['name' => '高橋 花子', 'date' => '2026年12月13日 09:00', 'body' => '対応済みになったことを確認しました。'],
        ],
    ],
];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$post = $posts[$id] ?? $posts[1];

render_header('投稿の詳細', false, 'detail.css');
render_app_layout_start('profile');
?>
  <a class="detail-back-link" href="profile.php">← マイページに戻る</a>

  <article class="detail-page">
    <section class="content-card detail-card" aria-labelledby="detail-title">
      <div class="detail-heading">
        <div class="detail-pictogram" aria-hidden="true">!</div>
        <div class="detail-title-group">
          <h1 id="detail-title"><?= h($post['title']) ?></h1>
          <div class="detail-badges">
            <span class="detail-badge"><?= h($post['issue']) ?></span>
            <span class="detail-badge">緊急度：<?= h($post['severity']) ?></span>
            <span class="detail-badge detail-status"><?= h($post['status']) ?></span>
          </div>
        </div>
      </div>

      <div class="detail-photo-placeholder" role="img" aria-label="現場写真のプレビュー">
        現場写真（プレビュー）
      </div>

      <p class="detail-body"><?= h($post['body']) ?></p>

      <dl class="detail-info">
        <div><dt>場所</dt><dd><?= h($post['location']) ?></dd></div>
        <div><dt>気づいた日</dt><dd><?= h($post['date']) ?></dd></div>
      </dl>

      <div class="detail-author">
        <div class="detail-avatar" aria-hidden="true">花</div>
        <div><strong>高橋 花子</strong><span>投稿者 ・ <?= h($post['date']) ?></span></div>
      </div>

      <div class="detail-reactions" aria-label="投稿への反応">
        <button class="button" type="button">👍 いいね（<?= (int)$post['likes'] ?>）</button>
        <button class="button" type="button">🔖 保存</button>
      </div>
    </section>

    <section class="content-card detail-comments" aria-labelledby="comments-title">
      <h2 id="comments-title">コメント（<?= count($post['comments']) ?>件）</h2>
      <?php foreach ($post['comments'] as $comment): ?>
        <article class="detail-comment">
          <div class="detail-comment-author">
            <strong><?= h($comment['name']) ?></strong>
            <time><?= h($comment['date']) ?></time>
          </div>
          <p><?= h($comment['body']) ?></p>
        </article>
      <?php endforeach; ?>

      <form class="detail-comment-form">
        <label class="form-field">
          <span class="field-label">コメントする</span>
          <textarea rows="3" placeholder="コメントを入力"></textarea>
        </label>
        <button class="button button-primary" type="button">送信</button>
      </form>
    </section>
  </article>
<?php
render_app_layout_end();
render_mobile_nav('profile');
render_footer();
