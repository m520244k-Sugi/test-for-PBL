<?php
require_once __DIR__.'/../app/bootstrap.php';$uid=require_login();require_post();
$id=filter_var($_POST['post_id']??null,FILTER_VALIDATE_INT);
$reason=(string)($_POST['reason']??'');$detail=trim((string)($_POST['detail']??''));
if (!$id || !valid_enum($reason,['personal','false','offensive','other']) || mb_strlen($detail)>500) {http_response_code(422);exit('通報内容を確認してください。');}
$s=db()->prepare("SELECT id FROM posts WHERE id=? AND visibility='visible'");$s->execute([$id]);
if (!$s->fetchColumn()) {http_response_code(404);exit('投稿がありません。');}
$s=db()->prepare('INSERT INTO reports(post_id,reporter_id,reason,detail) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE reason=VALUES(reason),detail=VALUES(detail),status=\'pending\'');$s->execute([$id,$uid,$reason,$detail]);
redirect('/detail.php?id='.$id.'&reported=1');
