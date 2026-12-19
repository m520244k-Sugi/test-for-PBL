<?php
require_once __DIR__.'/../app/bootstrap.php';
if (logged_in()) redirect('/index.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    check_csrf();
    $name=trim((string)($_POST['display_name']??''));
    $email=strtolower(trim((string)($_POST['email']??'')));
    $password=(string)($_POST['password']??'');
    if (mb_strlen($name)<1 || mb_strlen($name)>80) $error='表示名は1〜80文字で入力してください。';
    elseif (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>255) $error='正しいメールアドレスを入力してください。';
    elseif (strlen($password)<8 || strlen($password)>72) $error='パスワードは8〜72バイトで入力してください。';
    else {
        try {
            $s=db()->prepare('INSERT INTO users(email,password_hash,display_name) VALUES(?,?,?)');
            $s->execute([$email,password_hash($password,PASSWORD_DEFAULT),$name]);
            session_regenerate_id(true);
            $_SESSION['uid']=(int)db()->lastInsertId();
            redirect('/index.php');
        } catch (PDOException $e) {
            if ($e->getCode()==='23000') $error='そのメールアドレスは登録されています。';
            else throw $e;
        }
    }
}
render_header('新規登録'); ?>
<main class="auth panel"><h1>新規登録</h1><p class="muted">見つけよう、地域の気づき。</p>
<?php if ($error): ?><p class="error"><?=h($error)?></p><?php endif; ?>
<form method="post"><?=csrf_field()?>
<label>表示名<input name="display_name" maxlength="80" required value="<?=h((string)($_POST['display_name']??''))?>"></label>
<label>メールアドレス<input type="email" name="email" maxlength="255" required value="<?=h((string)($_POST['email']??''))?>"></label>
<label>パスワード（8文字以上を目安に）<input type="password" name="password" minlength="8" maxlength="72" required autocomplete="new-password"></label>
<button class="primary">登録して始める</button></form><p><a href="/login.php">ログインはこちら</a></p></main>
<?php render_footer(); ?>
