<?php
require_once __DIR__.'/../app/bootstrap.php';$uid=require_login();$u=current_user();
if (!$u || (int)$u['is_admin']!==1) {http_response_code(403);exit('管理者のみアクセスできます');}
$info='';$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 check_csrf();$action=(string)($_POST['action']??'status');
 if ($action==='status') {
  $id=filter_var($_POST['post_id']??null,FILTER_VALIDATE_INT);$status=(string)($_POST['status']??'');
  if (!$id || !valid_enum($status,['open','in_progress','resolved'])) $error='入力内容が正しくありません。';
  else {
   $s=db()->prepare('SELECT status,title FROM posts WHERE id=?');$s->execute([$id]);$p=$s->fetch();
   if (!$p) $error='投稿が見つかりません。';
   else {
    $s=db()->prepare('UPDATE posts SET status=? WHERE id=?');$s->execute([$status,$id]);
    if ($status==='resolved' && $p['status']!=='resolved') {
     $s=db()->prepare('SELECT DISTINCT user_id FROM saves WHERE post_id=?');$s->execute([$id]);
     foreach ($s->fetchAll() as $v) notify_user((int)$v['user_id'],$id,'resolved','保存した気づきが「対応済」になりました。');
    }
    $info='対応状況を更新しました。';
   }
  }
 } elseif($action==='visibility') {
  $id=filter_var($_POST['post_id']??null,FILTER_VALIDATE_INT);$visibility=(string)($_POST['visibility']??'');
  if (!$id || !valid_enum($visibility,['visible','hidden'])) $error='入力内容が正しくありません。';
  else {$s=db()->prepare('UPDATE posts SET visibility=? WHERE id=?');$s->execute([$visibility,$id]);$info='公開状態を変更しました。';}
 } elseif($action==='report') {
  $id=filter_var($_POST['report_id']??null,FILTER_VALIDATE_INT);$status=(string)($_POST['report_status']??'');
  if (!$id || !valid_enum($status,['reviewed','dismissed']))$error='入力内容が正しくありません。';
  else {$s=db()->prepare('UPDATE reports SET status=? WHERE id=?');$s->execute([$status,$id]);$info='通報の確認結果を記録しました。';}
 } else $error='不正な処理です。';
}
$s=db()->query('SELECT r.*,p.title,u.display_name AS reporter FROM reports r JOIN posts p ON p.id=r.post_id JOIN users u ON u.id=r.reporter_id WHERE r.status=\'pending\' ORDER BY r.created_at LIMIT 100');$reports=$s->fetchAll();
$s=db()->query('SELECT p.id,p.title,p.issue_type,p.severity,p.status,p.visibility,p.created_at,u.display_name FROM posts p JOIN users u ON u.id=p.user_id ORDER BY p.created_at DESC LIMIT 100');$posts=$s->fetchAll();
$reasons=['personal'=>'個人情報','false'=>'事実の誤り','offensive'=>'不適切','other'=>'その他'];
render_header('投稿の管理'); ?>
<main class="narrow panel"><h1>投稿管理（管理者）</h1><p class="muted">投稿内容と通報を確認し、対応状況を更新してください。行政・自治体の対応状況と誤認させないようにしてください。</p>
<?php if ($info): ?><p class="success"><?=h($info)?></p><?php endif; ?><?php if ($error): ?><p class="error"><?=h($error)?></p><?php endif; ?>
<h2>未処理の通報（<?=count($reports)?>件）</h2>
<?php if (!$reports): ?><p class="muted">未処理の通報はありません。</p><?php endif; ?>
<?php foreach ($reports as $r): ?><div class="admin-row"><div><a href="/detail.php?id=<?=(int)$r['post_id']?>"><strong><?=h($r['title'])?></strong></a><small>理由：<?=h($reasons[$r['reason']]??'その他')?>／通報者：<?=h($r['reporter'])?>／<?=h($r['detail'])?></small></div>
<form method="post"><?=csrf_field()?><input type="hidden" name="action" value="report"><input type="hidden" name="report_id" value="<?=(int)$r['id']?>"><select name="report_status"><option value="reviewed">確認済み</option><option value="dismissed">問題なし</option></select><button class="secondary">処理</button></form></div><?php endforeach; ?>
<h2>投稿の対応状況と公開設定</h2>
<?php foreach ($posts as $p): ?><div class="admin-row"><div class="result-heading"><span class="type-tile severity-<?=h($p['severity'])?> status-<?=h($p['status'])?>"><?=issue_svg($p['issue_type'])?></span><div><a href="/detail.php?id=<?=(int)$p['id']?>"><strong><?=h($p['title'])?></strong></a><small><?=h($p['display_name'])?> ・ <?=h($p['created_at'])?> ・ <?=h($p['visibility']==='visible'?'公開':'非公開')?></small></div></div>
<div class="admin-actions"><form method="post"><?=csrf_field()?><input type="hidden" name="action" value="status"><input type="hidden" name="post_id" value="<?=(int)$p['id']?>"><select name="status"><option value="open" <?=$p['status']==='open'?'selected':''?>>未対応</option><option value="in_progress" <?=$p['status']==='in_progress'?'selected':''?>>対応中</option><option value="resolved" <?=$p['status']==='resolved'?'selected':''?>>対応済</option></select><button class="secondary">更新</button></form>
<form method="post"><?=csrf_field()?><input type="hidden" name="action" value="visibility"><input type="hidden" name="post_id" value="<?=(int)$p['id']?>"><input type="hidden" name="visibility" value="<?=$p['visibility']==='visible'?'hidden':'visible'?>"><button class="secondary"><?=$p['visibility']==='visible'?'非公開に':'再公開'?></button></form></div></div><?php endforeach; ?>
</main><?php render_footer(); ?>
