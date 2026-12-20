<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ログイン | キヅキマップ</title>
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="../assets/auth.css">
</head>
<body class="auth-page">
  <header class="auth-header">
    <a class="auth-brand" href="index.php">
      <img src="../assets/images/logo.png" alt="">
      <span>キヅキマップ</span>
    </a>
  </header>

  <main class="auth-main">
    <section class="auth-card" aria-labelledby="login-title">
      <h1 id="login-title">ログイン</h1>
      <p class="auth-lead">見つけよう、地域の気づき。</p>

      <div class="auth-fields">
        <label class="auth-field">
          <span>メールアドレス</span>
          <input type="email" autocomplete="username" placeholder="例：name@example.com">
        </label>

        <label class="auth-field">
          <span>パスワード</span>
          <input type="password" autocomplete="current-password" placeholder="パスワードを入力">
        </label>

        <label class="remember-option">
          <input type="checkbox">
          <span>この端末で30日間ログイン状態を保持する<br><small>共用PCでは選択しないでください</small></span>
        </label>

        <button class="auth-submit" type="button">ログイン</button>
      </div>

      <div class="auth-links">
        <a href="forgot.php">パスワードを忘れた方</a>
        <p>アカウントをお持ちでない方は <a href="register.php">新規登録</a></p>
      </div>
    </section>
  </main>
</body>
</html>
