<?php
require_once __DIR__.'/../app/bootstrap.php';
header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store');
$token=(string)($_POST['token']??$_GET['token']??'');
$valid=preg_match('/^[a-f0-9]{64}$/D',$token)===1;
$row=null;
if ($valid) {
 $s=db()->prepare('SELECT id,user_id FROM password_resets WHERE token_hash=? AND expires_at>NOW()');
 $s->execute([hash('sha256',$token)]);$row=$s->fetch();
}
$error='';$done=false;
if ($_SERVER['REQUEST_METHOD']==='POST') {
 check_csrf();
 $pass=(string)($_POST['password']??'');
 if (!$row) $error='リンクが無効または期限切れです。';
 elseif (strlen($pass)<8 || strlen($pass)>72) $error='パスワードは8〜72バイトで設定してください。';
 else {
  db()->beginTransaction();
  try {
   // 同時実行で使い回されないようにロックして確認。
   $s=db()->prepare('SELECT user_id FROM password_resets WHERE id=? AND token_hash=? AND expires_at>NOW() FOR UPDATE');
   $s->execute([$row['id'],hash('sha256',$token)]);$found=$s->fetchColumn();
   if (!$found) throw new RuntimeException('リンクの使用期限が切れています。');
   $s=db()->prepare('UPDATE users SET password_hash=? WHERE id=?');$s->execute([password_hash($pass,PASSWORD_DEFAULT),$found]);
   $s=db()->prepare('DELETE FROM password_resets WHERE user_id=?');$s->execute([$found]);
   $s=db()->prepare('DELETE FROM remember_tokens WHERE user_id=?');$s->execute([$found]);
   db()->commit();$done=true;
  } catch(Throwable $e) {db()->rollBack();$error='再設定できませんでした。新しいリンクを発行してください。';}
 }
}
render_header('新しいパスワード'); ?>
<main class="auth panel"><h1>パスワード再設定</h1>
<?php if ($done): ?><p class="success">パスワードを変更しました。新しいパスワードでログインしてください。</p><a href="/login.php">ログインへ</a>
<?php elseif (!$row): ?><p class="error">リンクが無効または期限切れです。</p><a href="/forgot.php">再設定リンクを再発行する</a>
<?php else: ?><?php if ($error): ?><p class="error"><?=h($error)?></p><?php endif; ?>
<form method="post"><?=csrf_field()?><input type="hidden" name="token" value="<?=h($token)?>"><label>新しいパスワード<input name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required></label><button class="primary">変更する</button></form>
<?php endif; ?></main><?php render_footer(); ?>
