<?php
require_once __DIR__ . '/../app/helpers.php';

render_header('投稿画面プレビュー');
?>

<div class="app-layout">
  <?php render_sidebar_nav('post'); ?>

  <main class="main-content">
    <h1 class="page-title">地域の気づきを投稿</h1>

    <section class="content-card">
      <p class="form-help">
        個人が特定できる顔・氏名・住所などは投稿しないでください。
        緊急時は110番・119番など適切な窓口に連絡してください。
      </p>

      <form class="post-form">
        <label class="form-field">
          <span class="field-label">タイトル <span class="required">必須</span></span>
          <input type="text" maxlength="120" value="歩道のタイルが破損"
            placeholder="例：歩道のタイルが破損">
        </label>

        <label class="form-field">
          <span class="field-label">内容 <span class="required">必須</span></span>
          <textarea maxlength="3000" rows="5"
            placeholder="どのような問題がありましたか？">歩道のタイルが一部割れています。</textarea>
        </label>

        <div class="two-col">
          <label class="form-field">
            <span class="field-label">種類 <span class="required">必須</span></span>
            <select>
              <option selected>道路</option>
              <option>建物・設備</option>
              <option>自然・生き物</option>
              <option>その他</option>
            </select>
          </label>

          <label class="form-field">
            <span class="field-label">緊急度 <span class="required">必須</span></span>
            <select>
              <option>低（緑）</option>
              <option selected>中（黄）</option>
              <option>高（赤）</option>
            </select>
          </label>
        </div>

        <label class="form-field">
          <span class="field-label">
            現場の状態（ピクトグラムの種類）
            <span class="required">必須</span>
          </span>
          <select>
            <option selected>道路の破損</option>
            <option>障害物</option>
            <option>その他</option>
          </select>
        </label>
        <p class="form-help">
          地図上のピクトグラムは現場の状態、色は緊急度を表します。
          解決済みにはチェックマークが付きます。
        </p>

        <label class="form-field">
          <span class="field-label">場所名 <span class="required">必須</span></span>
          <input type="text" maxlength="150" value="松山城付近"
            placeholder="例：松山城付近">
        </label>

        <label class="form-field">
          <span class="field-label">気づいた日付 <span class="required">必須</span></span>
          <input type="date" value="2026-12-19">
        </label>

        <div class="form-field">
          <span class="field-label">現場の位置 <span class="required">必須</span></span>
          <p class="form-help">地図をクリックして場所を指定してください。</p>
          <div class="post-map">地図の表示領域（プレビュー用）</div>
          <p class="selected-location">選択した場所：松山城付近</p>
        </div>

        <label class="form-field">
          <span class="field-label">
            写真 <span class="optional">任意・5MBまで</span>
          </span>
          <input type="file" accept="image/jpeg,image/png,image/webp">
        </label>

        <div class="form-actions">
          <button class="button button-primary" type="button">投稿する</button>
        </div>
      </form>
    </section>
  </main>
</div>

<?php
render_mobile_nav('post');
render_footer();