<?php
require_once __DIR__.'/../app/bootstrap.php';$uid=require_login();
if ($_SERVER['REQUEST_METHOD']==='POST') {check_csrf();$s=db()->prepare('UPDATE notifications SET is_read=1 WHERE user_id=?');$s->execute([$uid]);redirect('/notifications.php');}
$s=db()->prepare('SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 100');$s->execute([$uid]);$rows=$s->fetchAll();
render_header('通知'); ?>
<main class="narrow panel"><h1>通知</h1><form method="post"><?=csrf_field()?><button class="secondary">すべて既読にする</button></form>
<?php if (!$rows): ?><p class="muted">通知はありません。</p><?php endif; ?>
<?php foreach ($rows as $n): ?><div class="notification <?= $n['is_read']?'':'unread' ?>"><strong><?=h($n['message'])?></strong>
<small><?=h($n['created_at'])?></small><?php if ($n['post_id']): ?><a href="/detail.php?id=<?=(int)$n['post_id']?>">投稿を見る</a><?php endif; ?></div><?php endforeach; ?>
</main><?php render_footer(); ?>
