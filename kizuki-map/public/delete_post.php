<?php
require_once __DIR__.'/../app/bootstrap.php';$uid=require_login();require_post();
$id=filter_var($_POST['post_id']??null,FILTER_VALIDATE_INT);if (!$id){http_response_code(400);exit('IDエラー');}
$s=db()->prepare('SELECT user_id,image_path FROM posts WHERE id=?');$s->execute([$id]);$p=$s->fetch();
if (!$p || ((int)$p['user_id']!==$uid && (int)(current_user()['is_admin']??0)!==1)) {http_response_code(403);exit('削除権限がありません。');}
$s=db()->prepare('DELETE FROM posts WHERE id=?');$s->execute([$id]);unlink_upload($p['image_path']);
redirect('/profile.php');
