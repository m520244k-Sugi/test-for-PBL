<?php
require_once __DIR__.'/../app/bootstrap.php';$uid=require_login();require_post();
$id=filter_var($_POST['post_id']??null,FILTER_VALIDATE_INT);
$body=trim((string)($_POST['body']??''));
if (!$id || mb_strlen($body)<1 || mb_strlen($body)>1000) {http_response_code(422);exit('コメントは1〜1000文字で入力してください。');}
$s=db()->prepare("SELECT user_id FROM posts p WHERE p.id=? AND p.visibility='visible' AND NOT EXISTS(SELECT 1 FROM blocks b WHERE b.blocker_id=? AND b.blocked_id=p.user_id)");$s->execute([$id,$uid]);$owner=$s->fetchColumn();
if (!$owner) {http_response_code(404);exit('投稿がありません。');}
$s=db()->prepare('INSERT INTO comments(post_id,user_id,body) VALUES(?,?,?)');$s->execute([$id,$uid,$body]);
if ((int)$owner!==$uid) notify_user((int)$owner,$id,'commented','投稿にコメントが届きました。');
redirect('/detail.php?id='.$id.'#comments');
