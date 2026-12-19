<?php
require_once __DIR__.'/../app/bootstrap.php';
if (logged_in()) redirect('/index.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 check_csrf();
 $email=strtolower(trim((string)($_POST['email']??'')));
 $password=(string)($_POST['password']??'');
 $ip=hash('sha256',($_SERVER['REMOTE_ADDR']??'unknown'));
 $s=db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip_hash=? AND created_at>NOW()-INTERVAL 15 MINUTE');$s->execute([$ip]);
 if ((int)$s->fetchColumn()>=10) $error='ログイン試行が多すぎます。15分ほど後に再試行してください。';
 else {
  $s=db()->prepare('SELECT id,password_hash FROM users WHERE email=?');$s->execute([$email]);$u=$s->fetch();
  if ($u && password_verify($password,$u['password_hash'])) {
   session_regenerate_id(true);$_SESSION['uid']=(int)$u['id'];
   if (!empty($_POST['remember'])) remember_login((int)$u['id']);
   redirect('/index.php');
  }
  $s=db()->prepare('INSERT INTO login_attempts(ip_hash) VALUES(?)');$s->execute([$ip]);
  $error='メールアドレスまたはパスワードが違います。';
 }
}
render_header('ログイン'); ?>
<main class="auth panel"><h1>キヅキマップ</h1><p class="muted">見つけよう、地域の気づき。</p>
<?php if ($error): ?><p class="error"><?=h($error)?></p><?php endif; ?>
<form method="post"><?=csrf_field()?>
<label>メールアドレス<input type="email" name="email" required autocomplete="username"></label>
<label>パスワード<input type="password" name="password" required autocomplete="current-password"></label>
<label class="check"><input type="checkbox" name="remember" value="1">この端末で30日間ログイン状態を保持する（共用PCでは選択しない）</label>
<button class="primary">ログイン</button></form>
<p><a href="/forgot.php">パスワードを忘れた方</a></p>
<p>アカウントをお持ちでない方は <a href="/register.php">新規登録</a></p></main>
<?php render_footer(); ?>
