<?php
require_once __DIR__.'/../app/bootstrap.php';
$uid=require_login();$message='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    check_csrf();$notify=isset($_POST['notify_enabled'])?1:0;
    $s=db()->prepare('UPDATE users SET notify_enabled=? WHERE id=?');$s->execute([$notify,$uid]);$message='設定を保存しました。';
}
$u=current_user();
$s=db()->prepare('SELECT u.id,u.display_name FROM blocks b JOIN users u ON u.id=b.blocked_id WHERE b.blocker_id=? ORDER BY b.created_at DESC');$s->execute([$uid]);$blocks=$s->fetchAll();
render_header('設定'); ?>
<main class="narrow panel"><h1>設定</h1><?php if ($message): ?><p class="success"><?=h($message)?></p><?php endif; ?>
<h2>通知</h2><form method="post"><?=csrf_field()?><label class="check"><input type="checkbox" name="notify_enabled" value="1" <?= $u['notify_enabled']?'checked':'' ?>>アプリ内通知を受け取る</label><button class="primary">設定を保存</button></form>
<h2>ブロックリスト</h2><?php if (!$blocks): ?><p class="muted">ブロック中のユーザーはいません。</p><?php endif; ?>
<?php foreach ($blocks as $b): ?><form method="post" action="/block.php" class="block-row"><?=csrf_field()?><span><?=h($b['display_name'])?></span><input type="hidden" name="blocked_id" value="<?=(int)$b['id']?>"><input type="hidden" name="operation" value="unblock"><button class="secondary">解除</button></form><?php endforeach; ?>
<h2>キヅキマップについて</h2><p>地域で見つけた問題や気づきを地図上で共有するためのWebアプリです。投稿は公開範囲の利用者に共有されます。現実の危険、事故、事件への対応を保証するものではありません。</p>
<p class="muted small">公開前には運用者・連絡先・プライバシーポリシー・利用規約・通報機能を整備してください。</p>
</main><?php render_footer(); ?>
