<?php
require_once __DIR__.'/../app/bootstrap.php';
$uid=require_login();$id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT);
if (!$id) {http_response_code(400);exit('不正な投稿ID');}
$s=db()->prepare("SELECT p.*,u.display_name AS author,u.avatar_path, (SELECT COUNT(*) FROM likes l WHERE l.post_id=p.id) AS like_count,
 EXISTS(SELECT 1 FROM likes l WHERE l.post_id=p.id AND l.user_id=?) AS liked,
 EXISTS(SELECT 1 FROM saves v WHERE v.post_id=p.id AND v.user_id=?) AS saved
 FROM posts p JOIN users u ON u.id=p.user_id
 WHERE p.id=? AND (p.visibility='visible' OR p.user_id=? OR ?=1)
 AND NOT EXISTS(SELECT 1 FROM blocks b WHERE b.blocker_id=? AND b.blocked_id=p.user_id)");
$admin=(int)(current_user()['is_admin']??0);
$s->execute([$uid,$uid,$id,$uid,$admin,$uid]);$p=$s->fetch();
if (!$p) {http_response_code(404);exit('投稿が見つかりません。');}
$s=db()->prepare('SELECT c.body,c.created_at,u.display_name,u.avatar_path FROM comments c JOIN users u ON u.id=c.user_id WHERE c.post_id=? AND NOT EXISTS(SELECT 1 FROM blocks b WHERE b.blocker_id=? AND b.blocked_id=c.user_id) ORDER BY c.created_at ASC LIMIT 150');
$s->execute([$id,$uid]);$comments=$s->fetchAll();
$cat=['road'=>'道路','building'=>'建物・設備','nature'=>'自然・生き物','other'=>'その他'];
$sevs=['low'=>'低','medium'=>'中','high'=>'高'];
$statuses=['open'=>'未対応','in_progress'=>'対応中','resolved'=>'対応済'];
render_header($p['title']); ?>
<main class="narrow panel"><p><a href="/index.php">← 地図に戻る</a></p>
<div class="detail-heading"><div class="type-tile severity-<?=h($p['severity'])?> status-<?=h($p['status'])?>"><?=issue_svg($p['issue_type'])?></div>
<div><h1><?=h($p['title'])?></h1><p class="muted"><?=h(issue_label($p['issue_type']))?> ｜ 緊急度：<?=h($sevs[$p['severity']])?> ｜ <span class="status"><?=h($statuses[$p['status']])?></span></p></div></div>
<?php if ($p['visibility']==='hidden'): ?><p class="error">この投稿は管理者により非公開にされています。</p><?php endif; ?>
<?php if ($p['image_path']): ?><img class="detail-image" src="<?=h($p['image_path'])?>" alt="投稿された現場写真"><?php endif; ?>
<p class="body-text"><?=nl2br(h($p['body']))?></p><p>📍 <?=h($p['location_name'])?>（<?=h($p['occurred_on'])?>）</p>
<div class="author-inline"><?php if ($p['avatar_path']): ?><img class="avatar small-avatar" src="<?=h($p['avatar_path'])?>" alt=""><?php endif; ?><p class="muted">投稿者：<?=h($p['author'])?> ｜ 投稿日：<?=h($p['created_at'])?></p></div>
<?php if ($p['visibility']==='visible'): ?>
<div class="reaction-row"><button class="secondary reaction" data-kind="like" data-id="<?=(int)$p['id']?>">👍 <span class="reaction-label"><?= $p['liked']?'いいね済み':'いいね' ?></span>（<span class="likes-count"><?=(int)$p['like_count']?></span>）</button>
<button class="secondary reaction" data-kind="save" data-id="<?=(int)$p['id']?>">🔖 <span class="reaction-label"><?= $p['saved']?'保存済み':'保存' ?></span></button></div>
<?php endif; ?>
<?php if ((int)$p['user_id']===$uid || $admin): ?><form method="post" action="/delete_post.php" onsubmit="return confirm('この投稿を削除しますか？関連するコメントや評価も削除されます。')"><?=csrf_field()?><input type="hidden" name="post_id" value="<?=(int)$id?>"><button class="text-button">投稿を削除する</button></form><?php endif; ?>
<?php if ((int)$p['user_id']!==$uid): ?>
<details><summary>この投稿を通報する</summary><?php if (isset($_GET['reported'])): ?><p class="success">通報を受け付けました。</p><?php endif; ?>
<form method="post" action="/report.php"><?=csrf_field()?><input type="hidden" name="post_id" value="<?=(int)$id?>">
<label>理由<select name="reason"><option value="personal">個人情報が含まれる</option><option value="false">事実と異なる可能性がある</option><option value="offensive">不適切な内容</option><option value="other">その他</option></select></label>
<label>補足（任意）<textarea name="detail" maxlength="500" rows="3"></textarea></label><button class="secondary">通報する</button></form></details>
<form method="post" action="/block.php" onsubmit="return confirm('この投稿者をブロックしますか？')"><?=csrf_field()?><input type="hidden" name="blocked_id" value="<?=(int)$p['user_id']?>"><button class="text-button">この投稿者をブロック</button></form>
<?php endif; ?>
<section id="comments"><h2>コメント（<?=count($comments)?>件）</h2>
<?php if (!$comments): ?><p class="muted">まだコメントがありません。</p><?php endif; ?>
<?php foreach ($comments as $c): ?><div class="comment"><div class="author-inline"><?php if ($c['avatar_path']): ?><img class="avatar small-avatar" src="<?=h($c['avatar_path'])?>" alt=""><?php endif; ?><strong><?=h($c['display_name'])?></strong><small class="muted"><?=h($c['created_at'])?></small></div><p><?=nl2br(h($c['body']))?></p></div><?php endforeach; ?>
<?php if ($p['visibility']==='visible'): ?><form method="post" action="/comment.php"><?=csrf_field()?><input type="hidden" name="post_id" value="<?=(int)$id?>"><label>コメントする<textarea name="body" rows="3" maxlength="1000" required></textarea></label><button class="primary">送信</button></form><?php endif; ?>
</section></main><script>window.KIZUKI={csrf:<?=json_encode(csrf_token())?>};</script><script src="/assets/reaction.js" defer></script>
<?php render_footer(); ?>
