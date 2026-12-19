<?php
require_once __DIR__.'/../app/bootstrap.php';
$uid=require_login();$u=current_user();$message='';$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 check_csrf();
 $name=trim((string)($_POST['display_name']??''));$place=trim((string)($_POST['locality']??''));
 if (mb_strlen($name)<1 || mb_strlen($name)>80 || mb_strlen($place)>100) $error='表示名は1〜80文字、所在地は100文字以内にしてください。';
 else {
  $old=$u['avatar_path'];$avatar=null;
  try {$avatar=upload_image('avatar');}catch(RuntimeException $e){$error=$e->getMessage();}
  if (!$error) {
   $new=($avatar!==null)?$avatar:$old;
   $s=db()->prepare('UPDATE users SET display_name=?,locality=?,avatar_path=? WHERE id=?');
   try{$s->execute([$name,$place,$new,$uid]);if($avatar)unlink_upload($old);$message='プロフィールを更新しました。';$u=current_user();}
   catch(Throwable $e){unlink_upload($avatar);throw $e;}
  }
 }
}
$s=db()->prepare('SELECT COUNT(*) FROM posts WHERE user_id=?');$s->execute([$uid]);$total=(int)$s->fetchColumn();
$s=db()->prepare('SELECT COUNT(*) FROM likes l JOIN posts p ON p.id=l.post_id WHERE p.user_id=?');$s->execute([$uid]);$thanks=(int)$s->fetchColumn();
$s=db()->prepare("SELECT COUNT(*) FROM posts WHERE user_id=? AND status='resolved'");$s->execute([$uid]);$resolved=(int)$s->fetchColumn();
$tab=(string)($_GET['tab']??'posts');
if (!in_array($tab,['posts','likes','saves'],true)) $tab='posts';
if ($tab==='posts') {
 $s=db()->prepare('SELECT p.* FROM posts p WHERE p.user_id=? ORDER BY p.created_at DESC LIMIT 100');$s->execute([$uid]);
} elseif ($tab==='likes') {
 $s=db()->prepare("SELECT p.* FROM likes x JOIN posts p ON p.id=x.post_id WHERE x.user_id=? AND p.visibility='visible' AND NOT EXISTS(SELECT 1 FROM blocks b WHERE b.blocker_id=? AND b.blocked_id=p.user_id) ORDER BY x.created_at DESC LIMIT 100");$s->execute([$uid,$uid]);
} else {
 $s=db()->prepare("SELECT p.* FROM saves x JOIN posts p ON p.id=x.post_id WHERE x.user_id=? AND p.visibility='visible' AND NOT EXISTS(SELECT 1 FROM blocks b WHERE b.blocker_id=? AND b.blocked_id=p.user_id) ORDER BY x.created_at DESC LIMIT 100");$s->execute([$uid,$uid]);
}
$posts=$s->fetchAll();$statuses=['open'=>'未対応','in_progress'=>'対応中','resolved'=>'対応済'];
render_header('マイページ'); ?>
<main class="narrow panel"><h1>マイページ</h1><div class="profile-head">
<?php if ($u['avatar_path']): ?><img class="avatar" src="<?=h($u['avatar_path'])?>" alt="プロフィール画像"><?php else: ?><span class="avatar placeholder">👤</span><?php endif; ?>
<div><h2><?=h($u['display_name'])?></h2><p class="muted">所在地：<?=h($u['locality']?:'未設定')?>（自宅住所は登録しないでください）</p></div></div>
<div class="stat-row"><div><strong><?=$total?></strong><span>投稿</span></div><div><strong><?=$thanks?></strong><span>ありがとう</span></div><div><strong><?=$resolved?></strong><span>解決に貢献</span></div></div>
<details><summary>プロフィールを編集する</summary>
<?php if ($message): ?><p class="success"><?=h($message)?></p><?php endif; ?><?php if ($error): ?><p class="error"><?=h($error)?></p><?php endif; ?>
<form method="post" enctype="multipart/form-data"><?=csrf_field()?><label>表示名<input name="display_name" maxlength="80" value="<?=h($u['display_name'])?>" required></label><label>所在地（市区町村など）<input name="locality" maxlength="100" value="<?=h($u['locality'])?>"></label><label>プロフィール画像（任意・5MB以下）<input name="avatar" type="file" accept="image/jpeg,image/png,image/webp"></label><button class="primary">保存する</button></form>
</details><div class="tabs"><a class="<?=$tab==='posts'?'active':''?>" href="?tab=posts">投稿した</a><a class="<?=$tab==='likes'?'active':''?>" href="?tab=likes">いいね</a><a class="<?=$tab==='saves'?'active':''?>" href="?tab=saves">保存</a></div>
<?php if (!$posts): ?><p class="muted">まだ該当する投稿がありません。</p><?php endif; ?>
<?php foreach ($posts as $p): ?><a class="post-row" href="/detail.php?id=<?=(int)$p['id']?>"><span class="result-heading"><span class="type-tile severity-<?=h($p['severity'])?> status-<?=h($p['status'])?>"><?=issue_svg($p['issue_type'])?></span><strong><?=h($p['title'])?></strong></span><span class="muted"><?=h(issue_label($p['issue_type']))?> ｜ <?=h($p['location_name'])?> ｜ <?=h($statuses[$p['status']])?><?= $p['visibility']==='hidden'?' ｜ 非公開':'' ?></span></a><?php endforeach; ?>
</main><?php render_footer(); ?>
