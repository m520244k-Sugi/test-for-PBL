<?php
require_once __DIR__.'/../app/bootstrap.php';
header('Referrer-Policy: no-referrer');
$done=false;
if ($_SERVER['REQUEST_METHOD']==='POST') {
 check_csrf();
 $email=strtolower(trim((string)($_POST['email']??'')));
 if (filter_var($email,FILTER_VALIDATE_EMAIL) && strlen($email)<=255) {
  $s=db()->prepare('SELECT id FROM users WHERE email=?');$s->execute([$email]);$uid=$s->fetchColumn();
  if ($uid) {
   $s=db()->prepare('SELECT MAX(created_at) FROM password_resets WHERE user_id=?');$s->execute([$uid]);$last=$s->fetchColumn();
   if (!$last || strtotime($last)<time()-120) {
    $token=bin2hex(random_bytes(32));
    $s=db()->prepare('INSERT INTO password_resets(user_id,token_hash,expires_at) VALUES(?,?,DATE_ADD(NOW(),INTERVAL 30 MINUTE))');
    $s->execute([$uid,hash('sha256',$token)]);
    $link=origin_url().'/reset.php?token='.$token;
    reset_link_send($email,$link);
   }
  }
 }
 $done=true;
}
render_header('パスワード再設定'); ?>
<main class="auth panel"><h1>パスワードを忘れた方</h1>
<?php if ($done): ?>
<p class="success">登録済みのメールアドレスなら、再設定の案内を送信します。届かない場合は迷惑メールもご確認ください。</p>
<?php else: ?>
<form method="post"><?=csrf_field()?><label>登録済みメールアドレス<input name="email" type="email" maxlength="255" autocomplete="email" required></label><button class="primary">再設定の案内を送信</button></form>
<?php endif; ?><p><a href="/login.php">ログインに戻る</a></p></main><?php render_footer(); ?>
