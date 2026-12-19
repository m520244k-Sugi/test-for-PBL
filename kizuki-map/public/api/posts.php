<?php
require_once __DIR__.'/../../app/bootstrap.php';
$uid=require_login();
header('Content-Type: application/json; charset=utf-8');
// 初期版では最大300件。大規模運用では表示範囲とページネーションで取得する。
$sql='SELECT p.id,p.user_id,p.title,p.body,p.category,p.issue_type,p.severity,p.status,p.location_name,p.latitude,p.longitude,p.occurred_on,p.image_path,p.created_at,u.display_name AS author,
  (SELECT COUNT(*) FROM likes l WHERE l.post_id=p.id) AS like_count,
  EXISTS(SELECT 1 FROM likes l WHERE l.post_id=p.id AND l.user_id=?) AS liked,
  EXISTS(SELECT 1 FROM saves s WHERE s.post_id=p.id AND s.user_id=?) AS saved
 FROM posts p JOIN users u ON u.id=p.user_id
 WHERE p.visibility=\'visible\' AND NOT EXISTS(SELECT 1 FROM blocks b WHERE b.blocker_id=? AND b.blocked_id=p.user_id)
 ORDER BY p.created_at DESC LIMIT 300';
$s=db()->prepare($sql); $s->execute([$uid,$uid,$uid]);
header('Cache-Control: private, max-age=0');
echo json_encode(['posts'=>$s->fetchAll()],JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
