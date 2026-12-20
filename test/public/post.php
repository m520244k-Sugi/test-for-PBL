<?php
require_once __DIR__ . '/../app/helpers.php';

render_header('投稿画面プレビュー', false, 'post.css');
render_app_layout_start('post');
?>
  <h1 class="page-title">地域の気づきを投稿</h1>

  <section class="content-card">
    <p class="form-help post-safety-note">
      個人が特定できる顔・氏名・住所などは投稿しないでください。
      緊急時は110番・119番など適切な窓口に連絡してください。
    </p>

    <form class="post-form">
      <label class="form-field">
        <span class="field-label">タイトル <span class="required">必須</span></span>
        <input type="text" name="title" maxlength="120" required
          placeholder="例：歩道のタイルが破損">
      </label>

      <label class="form-field">
        <span class="field-label">内容 <span class="required">必須</span></span>
        <textarea name="body" maxlength="3000" rows="5" required
          placeholder="どのような問題がありましたか？"></textarea>
      </label>

      <div class="two-col">
        <label class="form-field">
          <span class="field-label">種類 <span class="required">必須</span></span>
          <select name="category" required>
            <option value="road" selected>道路</option>
            <option value="building">建物・設備</option>
            <option value="nature">自然・生き物</option>
            <option value="other">その他</option>
          </select>
        </label>

        <label class="form-field">
          <span class="field-label">緊急度 <span class="required">必須</span></span>
          <select name="severity" required>
            <option value="low">低（緑）</option>
            <option value="medium" selected>中（黄）</option>
            <option value="high">高（赤）</option>
          </select>
        </label>
      </div>

      <label class="form-field">
        <span class="field-label">
          現場の状態（ピクトグラムの種類）
          <span class="required">必須</span>
        </span>
        <select name="issue_type" required>
          <option value="sidewalk" selected>歩道・タイル破損</option>
          <option value="road_damage">道路の陥没・破損</option>
          <option value="flood">浸水・水たまり</option>
        </select>
      </label>
      <p class="form-help">
        地図上のピクトグラムは現場の状態、色は緊急度を表します。
        解決済みにはチェックマークが付きます。
      </p>

      <label class="form-field">
        <span class="field-label">場所名 <span class="required">必須</span></span>
        <input type="text" name="location_name" maxlength="150" required
          placeholder="例：松山城付近">
      </label>

      <label class="form-field">
        <span class="field-label">気づいた日付 <span class="required">必須</span></span>
        <input type="date" name="occurred_on" required>
      </label>

      <div class="form-field">
        <span class="field-label">現場の位置 <span class="required">必須</span></span>
        <p class="form-help">地図をクリックして場所を指定してください。</p>
        <div class="post-map">地図の表示領域（プレビュー用）</div>
        <p class="selected-location">まだ場所が選択されていません。</p>
      </div>

      <label class="form-field">
        <span class="field-label">写真 <span class="optional">任意・5MBまで</span></span>
        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
      </label>

      <div class="form-actions">
        <button class="button button-primary" type="button">投稿する</button>
      </div>
    </form>
  </section>
<?php
render_app_layout_end();
render_mobile_nav('post');
render_footer();
