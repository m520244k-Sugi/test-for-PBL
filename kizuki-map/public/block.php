<?php
require_once __DIR__.'/../app/bootstrap.php';
$uid=require_login();require_post();
$other=filter_var($_POST['blocked_id']??null,FILTER_VALIDATE_INT);
$operation=(string)($_POST['operation']??'block');
if (!$other || $other===$uid) { http_response_code(422); exit('不正なユーザー'); }
if ($operation==='unblock') {
    $s=db()->prepare('DELETE FROM blocks WHERE blocker_id=? AND blocked_id=?'); $s->execute([$uid,$other]);
} else {
    $s=db()->prepare('INSERT IGNORE INTO blocks(blocker_id,blocked_id) SELECT ?,id FROM users WHERE id=?'); $s->execute([$uid,$other]);
}
redirect('/settings.php');
