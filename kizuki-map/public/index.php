<?php require_once __DIR__.'/../app/bootstrap.php'; require_login(); render_header('地域の地図',true); ?>
<main class="map-layout">
  <section class="map-controls panel">
    <h1>地域の気づきを探す</h1>
    <label>キーワード<input id="search" placeholder="道路の陥没、街灯など"></label>
    <div class="two-col"><label>種類<select id="category"><option value="">すべて</option><option value="road">道路</option><option value="building">建物・設備</option><option value="nature">自然・生き物</option><option value="other">その他</option></select></label>
    <label>並び順<select id="sort"><option value="recent">新しい順</option><option value="near">現在地から近い順</option></select></label></div>
    <div class="two-col"><label>現場の状態<select id="issue"><option value="">すべて</option><option value="road_damage">道路の破損</option><option value="sidewalk">歩道の破損</option><option value="streetlight">街灯の故障</option><option value="building_damage">建物の破損</option><option value="fallen_tree">倒木</option><option value="pest">害虫</option><option value="flood">浸水</option><option value="other">その他</option></select></label><label>対応状況<select id="status"><option value="">すべて</option><option value="open">未対応</option><option value="in_progress">対応中</option><option value="resolved">対応済</option></select></label></div>
    <label>緊急度<select id="severity"><option value="">すべて</option><option value="high">高</option><option value="medium">中</option><option value="low">低</option></select></label>
    <div class="map-legend" aria-label="ピンの凡例"><span><i class="severity-dot high"></i> 高</span><span><i class="severity-dot medium"></i> 中</span><span><i class="severity-dot low"></i> 低</span><span>✓ 対応済</span><span>•• 対応中</span></div>
    <p class="muted small">形＝現場の状態、色＝投稿者が設定した緊急度、✓＝対応済を表します。</p>
    <button id="geolocate" class="secondary">📍 現在地を表示</button>
    <p id="map-status" class="muted small" aria-live="polite">投稿を読み込み中...</p>
    <h2 id="results-title">検索結果</h2><div id="results" class="result-list"></div>
  </section>
  <div id="map" class="main-map" aria-label="地域の投稿地図"></div>
</main>
<script>window.KIZUKI={csrf:<?=json_encode(csrf_token())?>};</script>
<?php render_footer(true, "/assets/map.js"); ?>
