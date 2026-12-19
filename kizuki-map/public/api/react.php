<?php
require_once __DIR__.'/../../app/bootstrap.php';
$uid=require_login(); require_post();
header('Content-Type: application/json; charset=utf-8');
$id=filter_var($_POST['post_id']??null,FILTER_VALIDATE_INT);
$kind=(string)($_POST['kind']??'');
if (!$id || !in_array($kind,['like','save'],true)) { http_response_code(422); echo json_encode(['error'=>'入力エラー']); exit; }
$table=$kind==='like'?'likes':'saves';
$s=db()->prepare("SELECT p.id,p.user_id,p.title FROM posts p WHERE p.id=? AND p.visibility='visible' AND NOT EXISTS(SELECT 1 FROM blocks b WHERE b.blocker_id=? AND b.blocked_id=p.user_id)");
$s->execute([$id,$uid]); $post=$s->fetch();
if (!$post) { http_response_code(404); echo json_encode(['error'=>'投稿がありません']); exit; }
$s=db()->prepare("SELECT 1 FROM {$table} WHERE user_id=? AND post_id=?"); $s->execute([$uid,$id]);
$enabled=false;
if ($s->fetchColumn()) {
    $s=db()->prepare("DELETE FROM {$table} WHERE user_id=? AND post_id=?"); $s->execute([$uid,$id]);
} else {
    $s=db()->prepare("INSERT INTO {$table}(user_id,post_id) VALUES(?,?)"); $s->execute([$uid,$id]);
    $enabled=true;
    if ($kind==='like' && (int)$post['user_id']!==$uid) notify_user((int)$post['user_id'],(int)$id,'liked','あなたの投稿に「いいね」が付きました。');
}
$s=db()->prepare('SELECT COUNT(*) FROM likes WHERE post_id=?'); $s->execute([$id]);
echo json_encode(['enabled'=>$enabled,'like_count'=>(int)$s->fetchColumn()]);
