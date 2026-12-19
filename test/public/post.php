<?php
require_once __DIR__.'/../app/bootstrap.php';
$uid=require_login(); $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    check_csrf();
    $title=trim((string)($_POST['title']??''));
    $body=trim((string)($_POST['body']??''));
    $category=(string)($_POST['category']??'');
    $issue=(string)($_POST['issue_type']??'');
    $severity=(string)($_POST['severity']??'');
    $place=trim((string)($_POST['location_name']??''));
    $date=(string)($_POST['occurred_on']??'');
    $lat=filter_var($_POST['latitude']??null,FILTER_VALIDATE_FLOAT);
    $lng=filter_var($_POST['longitude']??null,FILTER_VALIDATE_FLOAT);
    $dt=DateTimeImmutable::createFromFormat('!Y-m-d',$date);
    if (mb_strlen($title)<2 || mb_strlen($title)>120) $error='タイトルを2〜120文字で入力してください。';
    elseif (mb_strlen($body)<2 || mb_strlen($body)>3000) $error='内容を2〜3000文字で入力してください。';
    elseif (!valid_enum($category,['road','building','nature','other'])) $error='種類を選択してください。';
    elseif (!isset(issue_types()[$issue]) || issue_types()[$issue][1]!==$category) $error='問題の種類を正しく選択してください。';
    elseif (!valid_enum($severity,['low','medium','high'])) $error='緊急度を選択してください。';
    elseif (!$place || mb_strlen($place)>150) $error='場所名を1〜150文字で入力してください。';
    elseif (!$dt || $dt->format('Y-m-d')!==$date || $date>date('Y-m-d')) $error='日付を確認してください。';
    elseif ($lat===false || $lng===false || $lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) $error='地図をクリックして場所を指定してください。';
    else {
        $imagePath=null;
        if (!$error) {
          try { $imagePath=upload_image('photo'); }
          catch (RuntimeException $e) { $error=$e->getMessage(); }
        }
        if (!$error) {
            try {
              $stmt=db()->prepare('INSERT INTO posts(user_id,title,body,category,issue_type,severity,location_name,latitude,longitude,occurred_on,image_path) VALUES(?,?,?,?,?,?,?,?,?,?,?)');
              $stmt->execute([$uid,$title,$body,$category,$issue,$severity,$place,$lat,$lng,$date,$imagePath]);
            } catch (Throwable $e) {unlink_upload($imagePath);throw $e;}
            $postId=(int)db()->lastInsertId();
            notify_user($uid,$postId,'posted','投稿が完了しました！');
            redirect('/detail.php?id='.$postId);
        }
    }
}
render_header('気づきを投稿', true); ?>
<main class="main-content">
  <h1 class="page-title">地域の気づきを投稿</h1>

  <section class="content-card">
    <p class="form-help">
      個人が特定できる顔・氏名・住所などは投稿しないでください。
      緊急時は110番・119番など適切な窓口に連絡してください。
    </p>

    <?php if ($error): ?>
      <p class="form-error" role="alert"><?= h($error) ?></p>
    <?php endif; ?>

    <form class="post-form" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <label class="form-field">
        <span class="field-label">タイトル <span class="required">必須</span></span>
        <input type="text" name="title" maxlength="120" required
          value="<?= h((string)($_POST['title'] ?? '')) ?>"
          placeholder="例：歩道のタイルが破損">
      </label>

      <label class="form-field">
        <span class="field-label">内容 <span class="required">必須</span></span>
        <textarea name="body" maxlength="3000" rows="5" required
          placeholder="どのような問題がありましたか？"><?= h((string)($_POST['body'] ?? '')) ?></textarea>
      </label>

      <div class="two-col">
        <label class="form-field">
          <span class="field-label">種類 <span class="required">必須</span></span>
          <select name="category" required>
            <option value="road" <?= ($_POST['category'] ?? 'road') === 'road' ? 'selected' : '' ?>>道路</option>
            <option value="building" <?= ($_POST['category'] ?? '') === 'building' ? 'selected' : '' ?>>建物・設備</option>
            <option value="nature" <?= ($_POST['category'] ?? '') === 'nature' ? 'selected' : '' ?>>自然・生き物</option>
            <option value="other" <?= ($_POST['category'] ?? '') === 'other' ? 'selected' : '' ?>>その他</option>
          </select>
        </label>

        <label class="form-field">
          <span class="field-label">緊急度 <span class="required">必須</span></span>
          <select name="severity" required>
            <option value="low" <?= ($_POST['severity'] ?? 'medium') === 'low' ? 'selected' : '' ?>>低（緑）</option>
            <option value="medium" <?= ($_POST['severity'] ?? 'medium') === 'medium' ? 'selected' : '' ?>>中（黄）</option>
            <option value="high" <?= ($_POST['severity'] ?? 'medium') === 'high' ? 'selected' : '' ?>>高（赤）</option>
          </select>
        </label>
      </div>

      <label class="form-field">
        <span class="field-label">現場の状態（ピクトグラムの種類） <span class="required">必須</span></span>
        <select id="issue_type" name="issue_type" required
          data-selected="<?= h((string)($_POST['issue_type'] ?? '')) ?>"></select>
      </label>
      <p class="form-help">地図上のピクトグラムは現場の状態、色は緊急度を表します。解決済みにはチェックマークが付きます。</p>

      <label class="form-field">
        <span class="field-label">場所名 <span class="required">必須</span></span>
        <input type="text" name="location_name" maxlength="150" required
          value="<?= h((string)($_POST['location_name'] ?? '')) ?>"
          placeholder="例：松山城付近">
      </label>

      <label class="form-field">
        <span class="field-label">気づいた日付 <span class="required">必須</span></span>
        <input type="date" name="occurred_on" max="<?= date('Y-m-d') ?>" required
          value="<?= h((string)($_POST['occurred_on'] ?? date('Y-m-d'))) ?>">
      </label>

      <div class="form-field">
        <span class="field-label">現場の位置 <span class="required">必須</span></span>
        <p class="form-help">地図をクリックして場所を指定してください。</p>
        <div id="post-map" class="post-map"></div>
        <p id="coordinates" class="selected-location">まだ場所が選択されていません。</p>
        <input type="hidden" id="latitude" name="latitude"
          value="<?= h((string)($_POST['latitude'] ?? '')) ?>">
        <input type="hidden" id="longitude" name="longitude"
          value="<?= h((string)($_POST['longitude'] ?? '')) ?>">
      </div>

      <label class="form-field">
        <span class="field-label">写真 <span class="optional">任意・5MBまで</span></span>
        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
      </label>

      <div class="form-actions">
        <button class="button button-primary" type="submit">投稿する</button>
      </div>
    </form>
  </section>
</main>

<script src="/assets/issue-form.js" defer></script>
<?php render_footer(true, "/assets/post-map.js"); ?>
